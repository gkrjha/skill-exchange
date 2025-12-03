<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\UserSkill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SkillController extends Controller
{
    public function index(Request $request)
    {
        $query = Skill::where('is_active', true);

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $skills = $query->paginate(20);
        $categories = Skill::distinct('category')->pluck('category');

        return view('skills.index', compact('skills', 'categories'));
    }

    public function show($slug)
    {
        $skill = Skill::where('slug', $slug)->firstOrFail();

        $usersOffering = UserSkill::where('skill_id', $skill->id)
            ->where('type', 'offer')
            ->where('is_active', true)
            ->with(['user', 'user.reviewsReceived'])
            ->paginate(10);

        $usersWanting = UserSkill::where('skill_id', $skill->id)
            ->where('type', 'want')
            ->where('is_active', true)
            ->with(['user', 'user.reviewsReceived'])
            ->paginate(10);

        return view('skills.show', compact('skill', 'usersOffering', 'usersWanting'));
    }

    public function manage()
    {
        $user = Auth::user();
        $skills = Skill::where('is_active', true)->get();

        return view('skills.manage', compact('user', 'skills'));
    }

    public function updateSkills(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'offered_skills' => 'array',
            'offered_skills.*.skill_id' => 'required|exists:skills,id',
            'offered_skills.*.level' => 'required|in:beginner,intermediate,advanced,expert',
            'offered_skills.*.hours_available' => 'nullable|integer|min:0',
            'offered_skills.*.description' => 'nullable|string|max:500',
            'wanted_skills' => 'array',
            'wanted_skills.*.skill_id' => 'required|exists:skills,id',
            'wanted_skills.*.level' => 'required|in:beginner,intermediate,advanced,expert',
            'wanted_skills.*.description' => 'nullable|string|max:500',
        ]);

        // Remove all existing skills
        $user->skills()->detach();

        // Add offered skills
        if ($request->has('offered_skills')) {
            foreach ($request->offered_skills as $skillData) {
                $user->skills()->attach($skillData['skill_id'], [
                    'type' => 'offer',
                    'level' => $skillData['level'],
                    'hours_available' => $skillData['hours_available'] ?? 0,
                    'description' => $skillData['description'] ?? null,
                    'is_active' => true
                ]);
            }
        }

        // Add wanted skills
        if ($request->has('wanted_skills')) {
            foreach ($request->wanted_skills as $skillData) {
                $user->skills()->attach($skillData['skill_id'], [
                    'type' => 'want',
                    'level' => $skillData['level'],
                    'description' => $skillData['description'] ?? null,
                    'is_active' => true
                ]);
            }
        }

        return back()->with('success', 'Skills updated successfully!');
    }
}
