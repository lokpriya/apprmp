<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * perm:a,b      — needs a AND b
 * perm:a|b      — needs a OR b
 *
 * Sits beside the role middleware: the role is the ceiling of what a user
 * could ever reach, this is the checkbox on भूमिका अनुमति that narrows it.
 */
class RequirePermission
{
    public function handle(Request $request, Closure $next, string ...$required): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        foreach ($required as $anyOf) {
            $granted = array_filter(explode('|', $anyOf), fn ($perm) => $user->hasPermission($perm));
            if (! $granted) {
                abort(403, 'तपाईंको भूमिकालाई यो काम गर्ने अनुमति दिइएको छैन।');
            }
        }

        return $next($request);
    }
}
