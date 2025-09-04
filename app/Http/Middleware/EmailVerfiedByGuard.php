<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EmailVerfiedByGuard
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $guard): Response
    {
        if ($guard === 'admin') {
            return $next($request);
        }
        $user = Auth::guard($guard)->user();
        if (!$user) {
            return redirect()->route($guard . '.login');
        }
        // فقط web و freelancer مطالبين بالتحقق من الإيميل
        if (is_null($user->email_verified_at)) {
            return redirect()->route('confirm');
        }
        return $next($request);
    }
}
