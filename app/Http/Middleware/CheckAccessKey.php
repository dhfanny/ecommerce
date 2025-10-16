<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAccessKey
{
    public function handle(Request $request, Closure $next)
    {
        $accessKey = $request->header('accessKey');
        if ($accessKey !== env('ACCESS_KEY')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        return $next($request);
    }
}

