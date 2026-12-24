<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEthicsAccepted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->hasAcceptedEthics()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Davam etmək üçün etik davranış qaydalarını qəbul etməlisiniz.',
                    'requires_ethics' => true,
                ], 403);
            }

            return redirect()->route('ethics.view');
        }

        return $next($request);
    }
}
