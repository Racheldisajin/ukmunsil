<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if (! empty($roles) && ! in_array($request->user()->role, $roles, true)) {
            // Redirect to appropriate dashboard based on their role
            $dashboardRoute = match ($request->user()->role) {
                'admin' => 'admin.dashboard',
                'dosen' => 'dosen.dashboard',
                default => 'mahasiswa.dashboard',
            };

            return redirect()->route($dashboardRoute)->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        }

        if ($request->user()->isStudent() && $request->routeIs('mahasiswa.*') && ! $request->routeIs('mahasiswa.dashboard')) {
            if (! $request->user()->isCurrentPeriodRepresentative()) {
                return redirect()->route('mahasiswa.dashboard')->with('error', 'Akses dibatasi. Hak akses pengelolaan UKM hanya berlaku untuk perwakilan mahasiswa pada periode kepengurusan yang sedang aktif.');
            }
        }

        return $next($request);
    }
}
