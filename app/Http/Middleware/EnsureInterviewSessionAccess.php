<?php

namespace App\Http\Middleware;

use App\Models\InterviewSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInterviewSessionAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var InterviewSession|null $session */
        $session = $request->route('session');
        if (! $session instanceof InterviewSession) {
            abort(404);
        }

        $allowedSessionId = (int) $request->session()->get('interview_session_id');
        if ($allowedSessionId !== (int) $session->id) {
            abort(403, 'You are not authorized to access this interview session.');
        }

        return $next($request);
    }
}

