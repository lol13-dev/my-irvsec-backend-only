<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AccessDeniedAuth
{
    // MIDDLEWARE STATUS (done)
    public function handle(Request $request, Closure $next): Response
    {
        if(!Auth::check()) {
            return response('ACCESS DENIED.', 403);
        }

        return $next($request);
    }
}
