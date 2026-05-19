<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Skill;
use App\Models\SkillRequest;

class AdminDashboardController extends Controller
{
    public function index()
{
    $totalUsers = User::query()->where('role', 'user')->get()->count();

    $totalAdmins = User::query()->where('role', 'admin')->get()->count();

    $totalSkills = Skill::query()->get()->count();

    $totalRequests = SkillRequest::query()->get()->count();

    $users = User::query()->latest()->take(5)->get();

    return view('admin.dashboard', compact(
        'totalUsers',
        'totalAdmins',
        'totalSkills',
        'totalRequests',
        'users'
    ));
}
}