<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Показывает страницу обслуживания при включённом флаге {@see config('app.site_maintenance')}.
 *
 * Администраторы проходят без ограничений. Маршруты входа и выхода всегда доступны.
 */
class CheckMaintenance
{
    /**
     * URI-префиксы, исключённые из проверки режима обслуживания.
     *
     * @var list<string>
     */
    protected array $except = [
        'login',
        'logout',
    ];

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is(...$this->except)) {
            return $next($request);
        }

        if (! config('app.site_maintenance', false)) {
            return $next($request);
        }

        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            return response()->view('maintenance', [], 503);
        }

        return $next($request);
    }
}
