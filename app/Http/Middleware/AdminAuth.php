<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pelindung halaman admin.
 * Autentikasi manual berbasis Session Laravel (tanpa Breeze/UI/Jetstream/Fortify).
 */
class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = $request->session()->get('admin_id');
        $admin = $adminId ? User::find($adminId) : null;

        if (! $admin) {
            $request->session()->forget('admin_id');

            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman admin.');
        }

        $request->attributes->set('admin', $admin);
        View::share('admin', $admin);

        $response = $next($request);

        // Halaman admin tidak boleh tampil dari cache browser setelah logout.
        $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}
