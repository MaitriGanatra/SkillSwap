<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkillRequest;

class RequestController extends Controller
{
    public function index()
    {
        // 🔥 REAL DATA FROM DATABASE
       $requests = SkillRequest::with(['sender', 'receiver', 'skill'])->latest()->get();

        return view('admin.requests', compact('requests'));
    }
}