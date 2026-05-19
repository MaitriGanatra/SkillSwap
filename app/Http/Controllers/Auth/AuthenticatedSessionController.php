<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function adminLogin(): View
    {
        return view('auth.admin-login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // Check if the account is soft-deleted BEFORE attempting full auth
        $deletedUser = \App\Models\User::withTrashed()
            ->where('email', $request->input('email'))
            ->whereNotNull('deleted_at')
            ->first();

        if ($deletedUser) {
            // Still within recovery window?
            if ($deletedUser->scheduled_delete_at && now()->lt($deletedUser->scheduled_delete_at)) {
                $daysLeft = now()->diffInDays($deletedUser->scheduled_delete_at);
                return back()->with('deleted_account_email', $request->input('email'))
                             ->with('days_left', $daysLeft);
            }

            // Past 15 days — permanently gone
            return back()->withErrors([
                'email' => 'This account has been permanently deleted.',
            ]);
        }

        $request->authenticate();
        $request->session()->regenerate();

        // BLOCK CHECK
        if (Auth::user()->is_blocked) {
            Auth::logout();

            return back()->withErrors([
                'email' => 'Your account has been blocked by admin.',
            ]);
        }

        // USER LOGIN ONLY
        if (Auth::user()->role !== 'user') {
            Auth::logout();

            return back()->withErrors([
                'email' => 'Access denied. This is user login.',
            ]);
        }

        return redirect()->route('dashboard');
    }

    public function adminStore(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // BLOCK CHECK
        if (Auth::user()->is_blocked) {
            Auth::logout();

            return back()->withErrors([
                'email' => 'Your account has been blocked by admin.',
            ]);
        }

        // ADMIN LOGIN ONLY
        if (Auth::user()->role !== 'admin') {
            Auth::logout();

            return back()->withErrors([
                'email' => 'Access denied. This is admin login.',
            ]);
        }

        return redirect()->route('admin.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}