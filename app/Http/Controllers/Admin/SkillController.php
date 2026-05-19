<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;

class SkillController extends Controller
{
    public function index()
    {
        // withTrashed() ensures skills owned by soft-deleted users still show their name
        $skills = Skill::with(['user' => function ($query) {
            $query->withTrashed();
        }])->latest()->get();

        return view('admin.skills', compact('skills'));
    }
}