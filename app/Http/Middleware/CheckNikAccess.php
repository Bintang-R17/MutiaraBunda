<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckNikAccess
{
    /**
     * Middleware untuk memverifikasi akses ke NIK pasien
     * Hanya role tertentu yang boleh mengakses NIK penuh
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            abort(401, 'Unauthorized - Anda harus login terlebih dahulu');
        }

        // Role yang diizinkan akses NIK penuh
        // Tambahkan 'admin' sehingga admin dapat mengakses dan mengubah data pasien/NIK
        $allowedRoles = ['petugas', 'admin'];

        if (!in_array($user->role, $allowedRoles)) {
            abort(403, 'Forbidden - Anda tidak memiliki akses ke data NIK pasien');
        }

        // Log akses middleware
        Log::channel('single')->info('NIK Access Middleware Check', [
            'user_id' => $user->id,
            'user_name' => $user->username,
            'role' => $user->role,
            'route' => $request->path(),
            'ip_address' => $request->ip(),
            'timestamp' => now()->toDateTimeString(),
        ]);

        return $next($request);
    }
}
