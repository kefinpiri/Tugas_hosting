<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // user belum login
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // user bukan admin
        if ($request->user()->role !== 'admin') {
            abort(403, 'ANDA BUKAN ADMIN');
        }

        return $next($request);
    }
}
