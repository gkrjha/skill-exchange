<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Skill;
use App\Models\Exchange;
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_exchanges' => Exchange::count(),
            'completed_exchanges' => Exchange::where('status', 'completed')->count(),
            'pending_exchanges' => Exchange::where('status', 'pending')->count(),
            'total_skills' => Skill::count(),
        ];

        $recentUsers = User::latest()->limit(10)->get();
        $recentExchanges = Exchange::with(['requester', 'provider'])->latest()->limit(10)->get();

        $popularSkills = Skill::withCount(['users as offer_count' => function ($query) {
            $query->where('type', 'offer');
        }])->orderBy('offer_count', 'desc')->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentExchanges', 'popularSkills'));
    }

    public function users()
    {
        $users = User::withCount(['exchangesAsRequester', 'exchangesAsProvider', 'reviewsReceived'])
            ->latest()
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function updateUserStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'status' => 'required|in:active,inactive',
            'role' => 'required|in:user,moderator,admin'
        ]);

        $user->update([
            'is_active' => $request->status === 'active',
            'role' => $request->role
        ]);

        return back()->with('success', 'User updated successfully!');
    }

    public function skills()
    {
        $skills = Skill::withCount(['offeredBy', 'wantedBy'])->latest()->paginate(20);
        return view('admin.skills', compact('skills'));
    }

    public function createSkill(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:skills',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|string|max:100',
            'icon' => 'nullable|string|max:100'
        ]);

        Skill::create([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'description' => $request->description,
            'category' => $request->category,
            'icon' => $request->icon,
            'is_active' => true
        ]);

        return back()->with('success', 'Skill created successfully!');
    }

    public function updateSkill(Request $request, $id)
    {
        $skill = Skill::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:skills,name,' . $id,
            'description' => 'nullable|string|max:1000',
            'category' => 'required|string|max:100',
            'icon' => 'nullable|string|max:100',
            'is_active' => 'boolean'
        ]);

        $skill->update([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'description' => $request->description,
            'category' => $request->category,
            'icon' => $request->icon,
            'is_active' => $request->is_active ?? $skill->is_active
        ]);

        return back()->with('success', 'Skill updated successfully!');
    }

    public function badges()
    {
        $badges = Badge::withCount('users')->latest()->get();
        return view('admin.badges', compact('badges'));
    }

    public function createBadge(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'icon' => 'required|string|max:100',
            'color' => 'required|string|max:7',
            'type' => 'required|in:exchange_count,rating,skill_count,community_contributor',
            'threshold' => 'required|integer|min:1'
        ]);

        Badge::create($request->all());

        return back()->with('success', 'Badge created successfully!');
    }

    public function analytics()
    {
        // Monthly exchange statistics
        $monthlyExchanges = Exchange::selectRaw('
                DATE_FORMAT(created_at, "%Y-%m") as month,
                COUNT(*) as total,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed
            ')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // User growth
        $userGrowth = User::selectRaw('
                DATE_FORMAT(created_at, "%Y-%m") as month,
                COUNT(*) as count
            ')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Skill popularity
        $skillPopularity = Skill::withCount(['users as total_users'])
            ->orderBy('total_users', 'desc')
            ->limit(10)
            ->get();

        return view('admin.analytics', compact('monthlyExchanges', 'userGrowth', 'skillPopularity'));
    }
}
