<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdministrator
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses dashboard administrator.');
        }

        if (! auth()->user()->isAdministrator()) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk Administrator PC PMII Wonosobo.');
        }

        return $next($request);
    }
}
