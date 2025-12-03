<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function setup()
    {
        $skills = Skill::where('is_active', true)->get();
        return view('profile.setup', compact('skills'));
    }

    public function saveSetup(Request $request)
    {
        $request->validate([
            'offered_skills' => 'required|array',
            'offered_skills.*.skill_id' => 'required|exists:skills,id',
            'offered_skills.*.level' => 'required|in:beginner,intermediate,advanced,expert',
            'offered_skills.*.description' => 'nullable|string|max:500',
            'wanted_skills' => 'required|array',
            'wanted_skills.*.skill_id' => 'required|exists:skills,id',
            'wanted_skills.*.level' => 'required|in:beginner,intermediate,advanced,expert',
            'wanted_skills.*.description' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        // Sync offered skills
        foreach ($request->offered_skills as $skillData) {
            $user->skills()->attach($skillData['skill_id'], [
                'type' => 'offer',
                'level' => $skillData['level'],
                'description' => $skillData['description'] ?? null,
                'is_active' => true
            ]);
        }

        // Sync wanted skills
        foreach ($request->wanted_skills as $skillData) {
            $user->skills()->attach($skillData['skill_id'], [
                'type' => 'want',
                'level' => $skillData['level'],
                'description' => $skillData['description'] ?? null,
                'is_active' => true
            ]);
        }

        return redirect('/dashboard')->with('success', 'Profile setup complete!');
    }

    public function show($id)
    {
        $user = User::with(['offeredSkills.skill', 'wantedSkills.skill', 'badges', 'reviewsReceived.reviewer'])
                   ->findOrFail($id);
        
        $compatibility = $this->calculateCompatibility(Auth::user(), $user);
        
        return view('profile.show', compact('user', 'compatibility'));
    }

    public function edit()
    {
        $user = Auth::user();
        $skills = Skill::where('is_active', true)->get();
        return view('profile.edit', compact('user', 'skills'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'location' => 'required|string|max:255',
            'profile_photo' => 'nullable|image|max:2048',
            'offered_skills' => 'array',
            'wanted_skills' => 'array',
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::delete($user->profile_photo);
            }
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo = $path;
        }

        $user->update($request->only(['name', 'bio', 'location']));

        // Update skills
        if ($request->has('offered_skills')) {
            $user->offeredSkills()->sync([]);
            foreach ($request->offered_skills as $skillData) {
                $user->skills()->attach($skillData['skill_id'], [
                    'type' => 'offer',
                    'level' => $skillData['level'] ?? 'intermediate',
                    'description' => $skillData['description'] ?? null,
                    'is_active' => true
                ]);
            }
        }

        if ($request->has('wanted_skills')) {
            $user->wantedSkills()->sync([]);
            foreach ($request->wanted_skills as $skillData) {
                $user->skills()->attach($skillData['skill_id'], [
                    'type' => 'want',
                    'level' => $skillData['level'] ?? 'beginner',
                    'description' => $skillData['description'] ?? null,
                    'is_active' => true
                ]);
            }
        }

        return back()->with('success', 'Profile updated successfully!');
    }

    private function calculateCompatibility($user1, $user2)
    {
        if (!$user1 || !$user2) return 0;

        $matches = 0;
        $totalPossible = 0;

        // User1's wants vs User2's offers
        foreach ($user1->wantedSkills as $wantedSkill) {
            foreach ($user2->offeredSkills as $offeredSkill) {
                if ($wantedSkill->skill_id === $offeredSkill->skill_id) {
                    $matches++;
                    break;
                }
            }
            $totalPossible++;
        }

        // User2's wants vs User1's offers
        foreach ($user2->wantedSkills as $wantedSkill) {
            foreach ($user1->offeredSkills as $offeredSkill) {
                if ($wantedSkill->skill_id === $offeredSkill->skill_id) {
                    $matches++;
                    break;
                }
            }
            $totalPossible++;
        }

        return $totalPossible > 0 ? round(($matches / $totalPossible) * 100) : 0;
    }
}