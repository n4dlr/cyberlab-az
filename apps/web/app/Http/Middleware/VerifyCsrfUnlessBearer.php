<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;

class VerifyCsrfUnlessBearer extends PreventRequestForgery
{
    protected function inExceptArray($request): bool
    {
        if ($request->bearerToken() !== null && ! $request->hasCookie((string) config('session.cookie'))) {
            return true;
        }

        return parent::inExceptArray($request);
    }
}
