<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageViews
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            PageView::create([
                'path' => '/'.$request->path(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 500),
            ]);
        }

        return $response;
    }

    /**
     * Determine if the current request should be tracked.
     */
    protected function shouldTrack(Request $request, Response $response): bool
    {
        if (!$request->isMethod('GET')) {
            return false;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return false;
        }

        if ($response->isRedirection() || $response->isClientError() || $response->isServerError()) {
            return false;
        }

        $routeName = optional($request->route())->getName();

        if (in_array($routeName, ['login', 'password.request', 'password.email', 'password.reset', 'register', 'verification.notice'])) {
            return false;
        }

        if ($routeName === 'dashboard') {
            return false;
        }

        if ($request->is('admin/*')) {
            return false;
        }

        if ($request->is('up') || $request->is('telescope*') || $request->is('horizon*')) {
            return false;
        }

        return true;
    }
}

