<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\SkillRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
{
    /** @var \App\Models\User $user */
    $user = $request->user();

    return view('profile.edit', [
        'user' => $user,
    ]);
}

public function update(ProfileUpdateRequest $request): RedirectResponse
{
    /** @var \App\Models\User $user */
    $user = $request->user();

    $user->fill($request->validated());

    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    $user->save();

    return Redirect::route('profile.edit')->with('status', 'profile-updated');
}

/**
 * Schedule account for deletion in 15 days (soft delete).
 */
public function destroy(Request $request): RedirectResponse
{
    /** @var \App\Models\User $user */
    $user = $request->user();

    // Mark scheduled deletion date
    $user->scheduled_delete_at = now()->addDays(15);
    $user->save();

    // Soft-delete the account
    $user->delete();

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return Redirect::to('/')->with('account_scheduled_deleted', true);
}

/**
 * Recover a soft-deleted account if still within the 15-day window.
 */
public function recover(Request $request): RedirectResponse
{
    $email    = $request->input('email');
    $password = $request->input('password');

    // Find the soft-deleted user
    $user = \App\Models\User::withTrashed()
        ->where('email', $email)
        ->whereNotNull('deleted_at')
        ->first();

    if (! $user) {
        return back()->withErrors(['email' => 'No deleted account found with this email.']);
    }

    // Check 15-day window
    if ($user->scheduled_delete_at && now()->gt($user->scheduled_delete_at)) {
        return back()->withErrors(['email' => 'This account has already been permanently deleted and cannot be recovered.']);
    }

    // Verify password
    if (! \Illuminate\Support\Facades\Hash::check($password, $user->password)) {
        return back()->withErrors(['password' => 'Incorrect password.']);
    }

    // Restore the account
    $user->restore();
    $user->scheduled_delete_at = null;
    $user->save();

    // Log them in
    Auth::login($user);
    $request->session()->regenerate();

    return Redirect::route('user.dashboard')->with('success', 'Your account has been successfully recovered!');
}

/**
 * Export the authenticated user's data.
 * ?type=profile  → JSON with account info
 * ?type=skills   → CSV of all skills
 * ?type=requests → CSV of all swap requests
 */
public function exportData(Request $request): Response
{
    /** @var \App\Models\User $user */
    $user = $request->user();
    $type = $request->query('type', 'profile');

    switch ($type) {

        // ── Profile JSON ──────────────────────────────────────────────────
        case 'profile':
            $data = [
                'id'                => $user->id,
                'name'              => $user->name,
                'email'             => $user->email,
                'phone'             => $user->phone ?? null,
                'bio'               => $user->bio   ?? null,
                'role'              => $user->role,
                'email_verified_at' => $user->email_verified_at?->toIso8601String(),
                'member_since'      => $user->created_at->toIso8601String(),
                'last_updated'      => $user->updated_at->toIso8601String(),
                'exported_at'       => now()->toIso8601String(),
            ];

            return response(
                json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
                200,
                [
                    'Content-Type'        => 'application/json',
                    'Content-Disposition' => 'attachment; filename="profile_export_' . now()->format('Ymd_His') . '.json"',
                ]
            );

        // ── Skills CSV ────────────────────────────────────────────────────
        case 'skills':
            $skills = $user->skills()->orderBy('created_at')->get();

            $rows   = [];
            $rows[] = implode(',', ['ID', 'Name', 'Category', 'Created At']);

            foreach ($skills as $skill) {
                $rows[] = implode(',', [
                    $skill->id,
                    '"' . str_replace('"', '""', $skill->name)     . '"',
                    '"' . str_replace('"', '""', $skill->category ?? '') . '"',
                    $skill->created_at->toDateTimeString(),
                ]);
            }

            return response(
                implode("\n", $rows),
                200,
                [
                    'Content-Type'        => 'text/csv',
                    'Content-Disposition' => 'attachment; filename="skills_export_' . now()->format('Ymd_His') . '.csv"',
                ]
            );

        // ── Requests CSV ──────────────────────────────────────────────────
        case 'requests':
            $sent = SkillRequest::with(['skill', 'receiver'])
                ->where('sender_id', $user->id)
                ->orderBy('created_at')
                ->get();

            $received = SkillRequest::with(['skill', 'sender'])
                ->whereHas('skill', fn ($q) => $q->where('user_id', $user->id))
                ->orderBy('created_at')
                ->get();

            $rows   = [];
            $rows[] = implode(',', ['Direction', 'Skill', 'Other Party', 'Status', 'Created At']);

            foreach ($sent as $req) {
                $rows[] = implode(',', [
                    'Sent',
                    '"' . str_replace('"', '""', $req->skill->name ?? 'N/A')           . '"',
                    '"' . str_replace('"', '""', $req->receiver->name ?? 'N/A')         . '"',
                    $req->status,
                    $req->created_at->toDateTimeString(),
                ]);
            }

            foreach ($received as $req) {
                $rows[] = implode(',', [
                    'Received',
                    '"' . str_replace('"', '""', $req->skill->name ?? 'N/A')            . '"',
                    '"' . str_replace('"', '""', $req->sender->name ?? 'N/A')            . '"',
                    $req->status,
                    $req->created_at->toDateTimeString(),
                ]);
            }

            return response(
                implode("\n", $rows),
                200,
                [
                    'Content-Type'        => 'text/csv',
                    'Content-Disposition' => 'attachment; filename="requests_export_' . now()->format('Ymd_His') . '.csv"',
                ]
            );

        default:
            abort(400, 'Invalid export type. Use: profile, skills, or requests.');
    }
}
}
