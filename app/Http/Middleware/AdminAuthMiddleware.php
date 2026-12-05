<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Melindungi seluruh route /admin/* (kecuali halaman login).
 * Autentikasi manual berbasis Session: login menyimpan `admin_id` di session.
 */
class AdminAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = $request->session()->get('admin_id');
        $user    = $adminId ? User::find($adminId) : null;

        if (! $user) {
            $request->session()->forget('admin_id');

            // Simpan tujuan awal agar setelah login langsung diarahkan kembali.
            if ($request->isMethod('GET')) {
                $request->session()->put('url.intended', $request->fullUrl());
            }

            return redirect()
                ->route('admin.login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman admin.');
        }

        $request->attributes->set('admin_user', $user);
        View::share('adminUser', $user);

        $response = $next($request);

        // Cegah halaman admin muncul lagi dari cache tombol "Back" setelah logout.
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, private');

        return $response;
    }
}
