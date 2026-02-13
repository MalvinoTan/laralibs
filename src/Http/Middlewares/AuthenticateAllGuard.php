<?php

namespace PsiMikroskil\Laralibs\Http\Middlewares;

use Closure;
use Illuminate\Http\Request;
use PsiMikroskil\Laralibs\Auth\Auth;
use PsiMikroskil\Laralibs\Auth\Exceptions\UnauthenticatedException;

/**
 * Middleware to check if the current user is authenticated or not in all given guard
 */
class AuthenticateAllGuard
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @param string[] ...$guards
     * @return mixed
     *
     * @throws UnauthenticatedException
     */
    public function handle(Request $request, Closure $next, ...$guards): mixed
    {
        if (empty($guards)) {
            $guards = [null];
        }

        foreach ($guards as $guard) {
            if (!Auth::guard($guard)->check()) {
                throw new UnauthenticatedException();
            }
        }

        return $next($request);
    }
}