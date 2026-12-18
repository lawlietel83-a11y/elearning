<?php

namespace App\Http\Middleware;

use App\Models\Sekolah;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $user->role === 'Murid') {
            $sekolah = Sekolah::first();
            if ($sekolah && $sekolah->mode_pemeliharaan) {
                return response()->view('errors.maintenance', ['sekolah' => $sekolah], 503);
            }
        }

        return $next($request);
    }
}
