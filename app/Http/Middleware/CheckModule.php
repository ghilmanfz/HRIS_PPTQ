<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModule
{
    /**
     * Handle an incoming request.
     * Usage: middleware('module:nama_modul') atau middleware('module:nama_modul,create')
     */
    public function handle(Request $request, Closure $next, string $module, string $action = 'read'): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        if (!$request->user()->hasPermission($module, $action)) {
            abort(403, 'Anda tidak memiliki akses ke modul ini. Hubungi administrator untuk pengaturan hak akses.');
        }

        return $next($request);
    }
}
