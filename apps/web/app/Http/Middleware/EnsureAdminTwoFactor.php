<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        $isBearer = $request->attributes->has('api_session');

        if ($user->hasTwoFactorEnabled() && ! $isBearer && ! $request->session()->get('2fa_verified', false)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => '2FA təsdiqi tələb olunur (Two-factor verification required).',
                    'requires_2fa' => true,
                ], 403);
            }

            return redirect()->route('2fa.verify.view');
        }

        if ($user->isAdmin() && ! $user->hasTwoFactorEnabled()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Admin hesabı üçün 2FA aktivləşdirilməsi məcburidir (Admin 2FA required).',
                    'requires_2fa_setup' => true,
                ], 403);
            }

            return redirect()->route('2fa.setup.view');
        }

        if ($user->isAdmin() && ! $isBearer && ! $request->session()->get('2fa_verified', false)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Admin sessiyası üçün 2FA təsdiqi tələb olunur.',
                    'requires_2fa' => true,
                ], 403);
            }

            return redirect()->route('2fa.verify.view');
        }

        return $next($request);
    }
}
