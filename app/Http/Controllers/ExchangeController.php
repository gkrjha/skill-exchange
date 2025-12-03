<?php

namespace App\Http\Controllers;

use App\Models\Exchange;
use App\Models\User;
use App\Models\UserSkill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExchangeController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $status = $request->status ?? 'all';

        $query = Exchange::where(function ($q) use ($user) {
            $q->where('requester_id', $user->id)
                ->orWhere('provider_id', $user->id);
        })->with(['requester', 'provider', 'requestedSkill.skill', 'offeredSkill.skill']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $exchanges = $query->latest()->paginate(15);

        return view('exchanges.index', compact('exchanges', 'status'));
    }

    public function create($userId)
    {
        $user = User::with(['offeredSkills.skill'])->findOrFail($userId);
        $currentUser = Auth::user();

        // Find matching skills
        $matchingSkills = [];

        foreach ($currentUser->offeredSkills as $offeredSkill) {
            foreach ($user->wantedSkills as $wantedSkill) {
                if ($offeredSkill->skill_id === $wantedSkill->skill_id) {
                    $matchingSkills[] = [
                        'offered' => $offeredSkill,
                        'wanted' => $wantedSkill
                    ];
                }
            }
        }

        if (empty($matchingSkills)) {
            return back()->with('error', 'No matching skills found for exchange.');
        }

        return view('exchanges.create', compact('user', 'matchingSkills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'provider_id' => 'required|exists:users,id',
            'requested_skill_id' => 'required|exists:user_skills,id',
            'offered_skill_id' => 'required|exists:user_skills,id',
            'proposed_date' => 'required|date|after:now',
            'duration_minutes' => 'required|integer|min:30|max:480',
            'message' => 'required|string|max:1000',
        ]);

        // Check if user is trying to exchange with themselves
        if ($request->provider_id == Auth::id()) {
            return back()->with('error', 'Cannot create exchange with yourself.');
        }

        // Check if the requested skill belongs to the provider
        $requestedSkill = UserSkill::findOrFail($request->requested_skill_id);
        if ($requestedSkill->user_id != $request->provider_id || $requestedSkill->type != 'offer') {
            return back()->with('error', 'Invalid requested skill.');
        }

        // Check if the offered skill belongs to the requester
        $offeredSkill = UserSkill::findOrFail($request->offered_skill_id);
        if ($offeredSkill->user_id != Auth::id() || $offeredSkill->type != 'offer') {
            return back()->with('error', 'Invalid offered skill.');
        }

        $exchange = Exchange::create([
            'requester_id' => Auth::id(),
            'provider_id' => $request->provider_id,
            'requested_skill_id' => $request->requested_skill_id,
            'offered_skill_id' => $request->offered_skill_id,
            'proposed_date' => $request->proposed_date,
            'duration_minutes' => $request->duration_minutes,
            'message' => $request->message,
            'status' => 'pending'
        ]);

        // Create conversation
        $conversation = $exchange->conversation()->create([
            'title' => 'Exchange: ' . $offeredSkill->skill->name . ' for ' . $requestedSkill->skill->name
        ]);

        $conversation->addParticipant(Auth::id());
        $conversation->addParticipant($request->provider_id);

        // Send notification
        event(new \App\Events\ExchangeRequested($exchange));

        return redirect('/exchanges/' . $exchange->id)->with('success', 'Exchange request sent!');
    }

    public function show($id)
    {
        $exchange = Exchange::with([
            'requester',
            'provider',
            'requestedSkill.skill',
            'offeredSkill.skill',
            'reviews',
            'conversation'
        ])->findOrFail($id);

        $user = Auth::user();

        // Check if user is part of this exchange
        if ($exchange->requester_id != $user->id && $exchange->provider_id != $user->id) {
            abort(403);
        }

        $canReview = $exchange->canReview($user);

        return view('exchanges.show', compact('exchange', 'canReview'));
    }

    public function updateStatus(Request $request, $id)
    {
        $exchange = Exchange::findOrFail($id);
        $user = Auth::user();

        // Check if user can update status
        if ($exchange->provider_id != $user->id && !$user->isModerator()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:accepted,cancelled',
            'notes' => 'nullable|string|max:500'
        ]);

        $oldStatus = $exchange->status;
        $exchange->update([
            'status' => $request->status,
            'notes' => $request->notes ?? $exchange->notes
        ]);

        // Send notification
        event(new \App\Events\ExchangeStatusUpdated($exchange, $oldStatus));

        return back()->with('success', 'Exchange status updated!');
    }

    public function complete($id)
    {
        $exchange = Exchange::findOrFail($id);
        $user = Auth::user();

        // Check if user can complete
        if (($exchange->requester_id != $user->id && $exchange->provider_id != $user->id)
            || $exchange->status != 'accepted'
        ) {
            abort(403);
        }

        $exchange->update(['status' => 'completed']);

        // Award points
        $exchange->requester->increment('points', 50);
        $exchange->provider->increment('points', 50);

        // Check for badge achievements
        $this->checkBadges($exchange->requester);
        $this->checkBadges($exchange->provider);

        return back()->with('success', 'Exchange marked as completed! You can now leave reviews.');
    }

    private function checkBadges(User $user)
    {
        $badges = \App\Models\Badge::all();

        foreach ($badges as $badge) {
            if ($this->qualifiesForBadge($user, $badge) && !$user->badges()->where('badge_id', $badge->id)->exists()) {
                $user->badges()->attach($badge->id, ['earned_at' => now()]);
            }
        }
    }

    private function qualifiesForBadge(User $user, $badge)
    {
        switch ($badge->type) {
            case 'exchange_count':
                return $user->exchanges()->where('status', 'completed')->count() >= $badge->threshold;
            case 'rating':
                return $user->averageRating() >= $badge->threshold;
            case 'skill_count':
                return $user->offeredSkills()->count() >= $badge->threshold;
            default:
                return false;
        }
    }
}
