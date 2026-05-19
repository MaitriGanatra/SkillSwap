<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ❌ Not logged in → redirect to correct login page
        if (!Auth::check()) {
            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Please login as admin first']);
        }

        // ❌ Logged in but NOT admin → logout + block
        if (Auth::user()->role !== 'admin') {

            Auth::logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Access denied. Admins only.']);
        }

        // ✅ Allow admin access
        return $next($request);
    }
}