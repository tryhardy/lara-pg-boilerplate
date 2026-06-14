<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Проверяет роль авторизованного пользователя для защищённых маршрутов.
 *
 * Использование: {@code ->middleware('role:admin')} или {@code ->middleware('role:admin,user')}.
 */
class RoleMiddleware
{
    /**
     * Прерывает запрос с 403, если пользователь не авторизован или его роль не входит в список.
     *
     * @param  Closure(Request): Response  $next
     * @param  string  ...$roles  Допустимые значения {@see UserRole}
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role->value, $roles)) {
            abort(403);
        }

        return $next($request);
    }
}
