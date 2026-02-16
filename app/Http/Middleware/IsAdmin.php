<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
       if (!auth()->check() || !auth()->user()->isAdmin()) {
        abort(403, 'Unauthorized');
    }

    return $next($request);
    }
}
