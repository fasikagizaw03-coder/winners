<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureKpiMember
{
    /**
     * Company users and company admins (both log KPIs).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! $user->company_id) {
            abort(Response::HTTP_FORBIDDEN, 'You must belong to a company.');
        }
        if (! in_array($user->role, [UserRole::Admin, UserRole::User], true)) {
            abort(Response::HTTP_FORBIDDEN, 'Invalid role.');
        }

        return $next($request);
    }
}
