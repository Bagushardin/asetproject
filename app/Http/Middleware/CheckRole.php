<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, ...$roles)
    {
        // $user = auth()->user();
    
        // if (in_array($user->roles, $roles)) {
        //     return $next($request);
        // }
    
        // abort(403, 'Unauthorized action.');

        $user = auth()->user();
        if (!auth()->check()) {
            return redirect()->route('login')->with('alert.config', [
                'icon' => 'warning',
                'title' => 'Login Required',
                'text' => 'Silakan login terlebih dahulu'
            ]);
        }

        if(in_array($user->roles, $roles)) {
            return $next($request);
        }

        if (!in_array($user->role, $roles)) {
            return redirect()->back()->with('alert.config', [
                'icon' => 'error',
                'title' => 'Akses Ditolak',
                'text' => 'Anda tidak memiliki izin mengakses halaman ini'
            ]);
        }
    }

}
