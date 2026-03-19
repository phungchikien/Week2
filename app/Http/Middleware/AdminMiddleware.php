<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response{
        // Kiểm tra đã đăng nhập và là admin chưa
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect('/');
        }

        return $next($request);
    }
}
