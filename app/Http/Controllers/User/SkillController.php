<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Skill;

class SkillController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $skills = $user->skills()->get();

        return view('user.skills', compact('skills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
        ]);

        Skill::create([
            'name'     => $request->name,
            'category' => $request->category,
            'user_id'  => Auth::id(),
        ]);

        return back()->with('success', 'Skill added successfully');
    }

    public function destroy($id)
    {
        $skill = Skill::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $skill->delete();

        return back()->with('success', 'Skill deleted successfully');
    }
}