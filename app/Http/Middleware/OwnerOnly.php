<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerOnly
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('admin')->check() || Auth::guard('admin')->user()->role !== 'owner') {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Hanya owner yang bisa mengakses halaman ini.');
        }
        return $next($request);
    }
}