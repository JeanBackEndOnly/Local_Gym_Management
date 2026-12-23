<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /** Usage: ->middleware('role:Admin') or 'role:Admin,Cashier' */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! in_array($request->user()?->user_role, $roles, true)) {
            AuditLog::record('access_denied', 'Blocked from /'.$request->path());

            abort(403);
        }

        return $next($request);
    }
}