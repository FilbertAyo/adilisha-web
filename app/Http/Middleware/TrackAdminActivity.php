<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackAdminActivity
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldLog($request, $response)) {
            return $response;
        }

        activity('admin')
            ->causedBy($request->user())
            ->withProperties([
                'method' => $request->method(),
                'path' => '/'.$request->path(),
                'route_name' => optional($request->route())->getName(),
                'ip' => $request->ip(),
            ])
            ->log('Admin accessed '.$request->method().' /'.$request->path());

        return $response;
    }

    protected function shouldLog(Request $request, Response $response): bool
    {
        if (! $request->user()) {
            return false;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return false;
        }

        if (! $request->is('admin/*')) {
            return false;
        }

        if ($response->isClientError() || $response->isServerError()) {
            return false;
        }

        // Skip static assets and debug routes.
        if ($request->is('admin/storage/*') || $request->is('admin/telescope*') || $request->is('admin/horizon*')) {
            return false;
        }

        return true;
    }
}
