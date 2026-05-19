<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\SkillRequest;
use Illuminate\Support\Facades\Auth;

class BrowseController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // All skills except the logged-in user's own skills
        $skills = Skill::with(['user' => fn($q) => $q->withTrashed()])
            ->where('user_id', '!=', $user->id)
            ->latest()
            ->get();

        // IDs of skills this user has already requested
        $requestedSkillIds = SkillRequest::where('sender_id', $user->id)
            ->pluck('skill_id')
            ->toArray();

        // Tag each skill with already_requested flag
        $skills->each(function ($skill) use ($requestedSkillIds) {
            $skill->already_requested = in_array($skill->id, $requestedSkillIds);
        });

        // Unique categories for filter dropdown
        $categories = Skill::where('user_id', '!=', $user->id)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();

        return view('user.browse', compact('skills', 'categories'));
    }
}