<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkillRequest;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = SkillRequest::with(['skill', 'sender', 'receiver'])
            ->where('status', 'completed')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.certificates', compact('certificates'));
    }
}
