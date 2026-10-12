<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Support\CurrentTenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $request->route('tenant');

        if(!$tenant instanceof Tenant) {
            $tenant = Tenant::where('slug', $tenant)->firstOrFail();
        }

        $user = $request->user();
        
        if ($user->tenant_id !== $tenant->id) {
            abort(404);
        }

        app(CurrentTenant::class)->set($tenant);

        return $next($request);
    }
}