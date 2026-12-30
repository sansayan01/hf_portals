<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountActive
{
    /**
     * If an authenticated user's account has been deactivated by an admin,
     * terminate the session immediately (database sessions are deleted too)
     * so the next request lands on the login screen with an explanation.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && !$user->isAccountActive()) {
            DB::table('sessions')->where('user_id', $user->id)->delete();

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = 'Your account has been deactivated. Please contact the administrator.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => $message,
                    'account_deactivated' => true,
                ], 401);
            }

            return redirect()->route('login')->with('error', $message);
        }

        return $next($request);
    }
}
