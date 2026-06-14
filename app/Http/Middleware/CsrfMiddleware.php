<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Проверка CSRF с JSON-ответом 419 для API/fetch-запросов.
 *
 * Подключение:
 * - маршрут: ->middleware('csrf');
 * - контроллер: $this->middleware('csrf')->only('action');
 *
 * Маршруты с этим middleware следует добавить в validateCsrfTokens(except: [...]),
 * чтобы не дублировать проверку из web-группы.
 */
class CsrfMiddleware extends ValidateCsrfToken
{
    /**
     * Проверяет CSRF-токен; для JSON-запросов возвращает 419 вместо редиректа.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Closure  $next
     */
    public function handle($request, Closure $next): Response
    {
        try {
            return parent::handle($request, $next);
        } 
        catch (TokenMismatchException $exception) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => __('errors.csrf_mismatch'),
                ], 419);
            }

            throw $exception;
        }
    }
}
