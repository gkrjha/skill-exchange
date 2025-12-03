<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Exchange;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $matches = $this->getMatches($user);
        $pendingExchanges = Exchange::where(function ($query) use ($user) {
            $query->where('requester_id', $user->id)
                ->orWhere('provider_id', $user->id);
        })->where('status', 'pending')->count();

        $upcomingExchanges = Exchange::where(function ($query) use ($user) {
            $query->where('requester_id', $user->id)
                ->orWhere('provider_id', $user->id);
        })->where('status', 'accepted')
            ->where('proposed_date', '>=', now())
            ->orderBy('proposed_date')
            ->limit(5)
            ->get();

        $stats = [
            'total_exchanges' => $user->exchanges()->count(),
            'completed_exchanges' => $user->exchanges()->where('status', 'completed')->count(),
            'avg_rating' => $user->averageRating(),
            'points' => $user->points,
        ];

        return view('dashboard.index', compact(
            'user',
            'matches',
            'pendingExchanges',
            'upcomingExchanges',
            'stats'
        ));
    }

    private function getMatches(User $user)
    {
        $matches = [];

        // Get users who have skills I want
        foreach ($user->wantedSkills as $wantedSkill) {
            $usersWithSkill = User::whereHas('offeredSkills', function ($query) use ($wantedSkill) {
                $query->where('skill_id', $wantedSkill->skill_id)
                    ->where('is_active', true);
            })->where('id', '!=', $user->id)
                ->where('is_active', true)
                ->get();

            foreach ($usersWithSkill as $matchUser) {
                $compatibility = $this->calculateCompatibility($user, $matchUser);

                if ($compatibility >= 50) { // Minimum 50% compatibility
                    $matches[] = [
                        'user' => $matchUser,
                        'compatibility' => $compatibility,
                        'matching_skill' => $wantedSkill->skill,
                        'reason' => 'They offer ' . $wantedSkill->skill->name
                    ];
                }
            }
        }

        // Sort by compatibility score
        usort($matches, function ($a, $b) {
            return $b['compatibility'] <=> $a['compatibility'];
        });

        return array_slice($matches, 0, 10); // Return top 10 matches
    }

    private function calculateCompatibility($user1, $user2)
    {
        $score = 0;

        // Skill match score (60%)
        $skillMatches = 0;
        $possibleMatches = 0;

        foreach ($user1->wantedSkills as $wanted) {
            foreach ($user2->offeredSkills as $offered) {
                if ($wanted->skill_id === $offered->skill_id) {
                    $skillMatches++;
                    break;
                }
            }
        }

        foreach ($user2->wantedSkills as $wanted) {
            foreach ($user1->offeredSkills as $offered) {
                if ($wanted->skill_id === $offered->skill_id) {
                    $skillMatches++;
                    break;
                }
            }
        }

        $possibleMatches = $user1->wantedSkills->count() + $user2->wantedSkills->count();
        $skillScore = $possibleMatches > 0 ? ($skillMatches / $possibleMatches) * 60 : 0;

        // Location score (20%)
        $locationScore = 0;
        if ($user1->location && $user2->location && $user1->location === $user2->location) {
            $locationScore = 20;
        }

        // Rating score (20%)
        $ratingScore = ($user2->averageRating() / 5) * 20;

        return round($skillScore + $locationScore + $ratingScore);
    }
}
