<?php

namespace App\Http\Middleware;

use App\Models\UserSession;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateTokenOrSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $bearer = $request->bearerToken();
        if ($bearer) {
            $session = UserSession::query()
                ->with('user')
                ->where('token_hash', hash('sha256', $bearer))
                ->where('expires_at', '>', now())
                ->first();

            if (! $session || ! $session->user || $session->user->isDisabled()) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Sessiya etibarsızdır və ya ləğv edilib (Unauthenticated).'], 401);
                }

                return redirect()->route('login');
            }

            Auth::setUser($session->user);
            $request->attributes->set('api_session', $session);
        }

        $user = Auth::user();
        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Autentifikasiya tələb olunur (Unauthenticated).'], 401);
            }

            return redirect()->route('login');
        }

        if ($user->isDisabled()) {
            Auth::logout();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Hesab deaktiv edilib (Account disabled).'], 403);
            }

            return redirect()->route('login')->withErrors(['email' => 'Hesabınız deaktiv edilib.']);
        }

        return $next($request);
    }
}
