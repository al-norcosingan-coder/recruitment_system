<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\PortalSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restricts routes to specific portal roles (applicant vs HR/hiring manager/admin).
 */
class EnsurePortalRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = PortalSession::currentUser($request);

        if (! $user) {
            $requiresApplicant = in_array(User::ROLE_APPLICANT, $roles, true) && count($roles) === 1;

            return redirect()
                ->route($requiresApplicant ? 'applicant.login' : 'hr.login')
                ->with('auth_notice', $requiresApplicant
                    ? 'Please create an applicant account or sign in before sending your application.'
                    : 'Please sign in with your HR account to inspect applicant information.');
        }

        if (! empty($roles) && ! in_array($user['role'], $roles, true)) {
            $redirectRoute = PortalSession::isHrRole($user['role'])
                ? 'hr.applicants.index'
                : 'apply.create';

            return redirect()
                ->route($redirectRoute)
                ->with('auth_notice', 'Access restricted: your current role cannot open that portal.');
        }

        return $next($request);
    }
}
