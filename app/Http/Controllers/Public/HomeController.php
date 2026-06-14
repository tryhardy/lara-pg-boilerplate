<?php

namespace App\Http\Controllers\Public;

use App\DTO\PageMeta;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/**
 * Главная страница публичной части сайта.
 */
class HomeController extends Controller
{
    /**
     * Отображает главную страницу.
     */
    public function show(): View
    {
        $pageMeta = PageMeta::fromLangFile('home');

        return view('pages.home', compact('pageMeta'));
    }
}
