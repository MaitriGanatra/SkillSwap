<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Skill;
use App\Models\SkillRequest;


class RequestController extends Controller
{
    // =========================
    // SEND REQUEST
    // =========================
    public function sendRequest(int $skill)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $skillModel = Skill::find($skill); /** @intelephense-ignore */

    if (!$skillModel) {
        return response()->json(['success' => false, 'message' => 'Skill not found']);
    }

    if ($skillModel->user_id == $user->id) {
        return response()->json(['success' => false, 'message' => 'You cannot request your own skill']);
    }

    $exists = SkillRequest::where('skill_id', $skillModel->id) /** @intelephense-ignore */
    ->where('sender_id', $user->id)
    ->exists();

    if ($exists) {
        return response()->json(['success' => false, 'message' => 'Already requested']);
    }

    SkillRequest::create([
        'skill_id'    => $skillModel->id,
        'sender_id'   => $user->id,
        'receiver_id' => $skillModel->user_id,
        'status'      => 'pending'
    ]);

    return response()->json(['success' => true]);
}

public function accept(int $id)
{
    $req = SkillRequest::findOrFail($id);

    if ($req->receiver_id != Auth::user()->id) {
        return back()->with('error', 'Unauthorized action');
    }

    $req->update(['status' => 'accepted']);

    return back()->with('success', 'Request accepted');
}

public function reject(int $id)
{
    $req = SkillRequest::findOrFail($id);

    if ($req->receiver_id != Auth::user()->id) {
        return back()->with('error', 'Unauthorized action');
    }

    $req->update(['status' => 'rejected']);

    return back()->with('success', 'Request rejected');
}

public function complete(int $id)
{
    $req = SkillRequest::findOrFail($id);

    // Only the sender (Janvi) can mark as complete
    if ($req->sender_id != Auth::user()->id) {
        return back()->with('error', 'Unauthorized action');
    }

    // Can only complete an accepted request
    if ($req->status !== 'accepted') {
        return back()->with('error', 'Only accepted requests can be marked complete');
    }

    $req->update(['status' => 'completed']);

    return back()->with('success', 'Swap marked as completed!');
}

public function createMeet(int $id)
{
    $req = SkillRequest::findOrFail($id);

    if (!$req->meeting_link) {
        $req->meeting_link = 'https://meet.google.com/' . substr(md5(uniqid()), 0, 10);
        $req->save();
    }

    return redirect($req->meeting_link);
}
  // index()
public function index()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $receivedRequests = $user->receivedRequests()->get();
    $sentRequests     = $user->sentRequests()->get();

    return view('user.requests', compact(
        'receivedRequests',
        'sentRequests'
    ));
}
}