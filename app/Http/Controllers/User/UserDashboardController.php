<?php

namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\Skill;
use App\Models\SkillRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $skills = Skill::where('user_id', $user->id)->get();

        $sentRequests = SkillRequest::with(['skill', 'receiver'])
            ->where('sender_id', $user->id)
            ->latest()
            ->get();

        $receivedRequests = SkillRequest::with(['skill', 'sender'])
            ->whereHas('skill', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->get();

        $totalPlatformUsers = User::where('role', 'user')->count();

        $totalPlatformSkills = Skill::count();

        $totalAcceptedSwaps = SkillRequest::where('status', 'accepted')->count();

        $topSwappers = User::withCount([
            'sentRequests as accepted_count' => function ($q) {
                $q->where('status', 'accepted');
            }
        ])
        ->orderByDesc('accepted_count')
        ->take(5)
        ->get();

        $weeklyActivity = [];
        $days = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);

            $weeklyActivity[] = SkillRequest::whereDate('created_at', $date)->count();

            $days[] = $date->format('D'); // Mon Tue Wed
        }

        return view('user.dashboard', compact(
            'skills',
            'sentRequests',
            'receivedRequests',
            'totalPlatformUsers',
            'totalPlatformSkills',
            'totalAcceptedSwaps',
            'topSwappers',
            'weeklyActivity',
            'days'
        ));
    }
    public function skills()
    {
        $skills = Skill::where('user_id', Auth::id())->get();

        return view('user.skills', compact('skills'));
    }

    public function browse()
    {
        $skills = Skill::with('user')
            ->where('user_id', '!=', Auth::id())
            ->latest()
            ->get();

        return view('user.browse', compact('skills'));
    }

    public function requests()
    {
        $user = Auth::user();

        $sentRequests = SkillRequest::with(['skill', 'receiver'])
            ->where('sender_id', $user->id)
            ->latest()
            ->get();

        $receivedRequests = SkillRequest::with(['skill', 'sender'])
            ->whereHas('skill', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->latest()
            ->get();

        return view('user.requests', compact('sentRequests', 'receivedRequests'));
    }

    public function profile()
    {
        $user = Auth::user();

        return view('user.profile', compact('user'));
    }
    public function updateSkill(Request $request, $id)
{
    $skill = Skill::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'nullable|string|max:255',
    ]);

    $skill->update([
        'name' => $request->name,
        'category' => $request->category,
    ]);

    return redirect()->back()->with('success', 'Skill updated successfully.');
}

public function deleteSkill($id)
{
    $skill = Skill::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $skill->delete();

    return redirect()->back()->with('success', 'Skill deleted successfully.');
}
public function storeSkill(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'nullable|string|max:255',
    ]);

    Skill::create([
        'name' => $request->name,
        'category' => $request->category,
        'user_id' => Auth::id(),
    ]);

    return redirect()->back()->with('success', 'Skill added successfully.');
}
public function updateProfile(Request $request)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $request->validate([
        'name'  => 'required|string|max:100',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:20',
        'bio'   => 'nullable|string|max:500',
    ]);

    $user->name  = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->bio   = $request->bio;

    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    $user->save();

    return back()->with('success', 'Profile updated successfully!');
}
public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:6|confirmed',
    ]);

    $user = Auth::user();

    // Check current password
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->with('password_error', 'Current password is incorrect.');
    }

    // Update password
    $user->password = Hash::make($request->new_password);
    $user->save();

    return back()->with('password_success', 'Password updated successfully.');
}

}