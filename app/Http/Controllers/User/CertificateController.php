<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SkillRequest;
use Illuminate\Support\Facades\Auth;

class CertificateController extends Controller
{
    public function show(int $id)
    {
        $req = SkillRequest::with(['skill', 'sender', 'receiver'])->findOrFail($id);

        // Admin can view any certificate; learners can only view their own
        $isAdmin = Auth::user()->role === 'admin';
        if (!$isAdmin && $req->sender_id !== Auth::id()) {
            abort(403, 'This certificate is not yours.');
        }

        if ($req->status !== 'completed') {
            abort(403, 'Skill swap not completed yet.');
        }

        return view('user.certificate', compact('req'));
    }
}
