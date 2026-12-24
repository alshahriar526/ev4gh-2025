<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Simple password protection for the New Year card admin pages
 * (the site has no admin login yet). Set in .env:
 *     NYCARD_ADMIN_USER=...
 *     NYCARD_ADMIN_PASSWORD=...
 * If either is empty, the admin pages return 404.
 */
class NewYearCardAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = (string) config('services.nycard.admin_user');
        $pass = (string) config('services.nycard.admin_password');

        if ($user === '' || $pass === '') {
            abort(404);
        }

        if (!hash_equals($user, (string) $request->getUser()) || !hash_equals($pass, (string) $request->getPassword())) {
            return response('Authentication required.', 401, [
                'WWW-Authenticate' => 'Basic realm="EV4GH New Year cards", charset="UTF-8"',
            ]);
        }

        return $next($request);
    }
}
