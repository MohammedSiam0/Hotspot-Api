<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->get('user');
        if (!$user || !$user->isAdmin()) {
            return response()->json(['message'=>'ليس لديك صلاحية الادمن'],403);
        }
        return $next($request);
    }
}
