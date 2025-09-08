<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;


class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request)
    {

     if (!$request->expectsJson()) {
            // Simpan config alert ke session terlebih dahulu
            session()->flash('alert.config', $this->getAlertConfig($request));
            
            return route('login');
        }
        
        return null;
    
    }
      protected function getAlertConfig(Request $request): array
    {
        return $request->is('logout') ? [
            'icon' => 'info',
            'title' => 'Anda telah logout',
            'timer' => 3000,
            'toast' => true
        ] : [
            'icon' => 'warning',
            'title' => 'Akses Ditolak',
            'text' => 'Silakan login terlebih dahulu',
            'timer' => 5000
        ];
    }
}
