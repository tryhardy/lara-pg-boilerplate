<?php

namespace App\Http\Controllers\Public;

use App\DTO\PageMeta;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

/**
 * Страница «404 Not Found».
 */
class NotFoundController extends Controller
{
    /**
     * Возвращает HTML-страницу с кодом 404.
     */
    public function show(): View|Response
    {
        $pageMeta = PageMeta::fromLangFile('404', false);

        return response()->view('pages.404', compact('pageMeta'), 404);
    }
}
