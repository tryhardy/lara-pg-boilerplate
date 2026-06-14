<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

/**
 * Панель управления авторизованного пользователя.
 */
class DashboardController extends Controller
{
    /**
     * Отображает пустую страницу панели.
     */
    public function index(): View
    {
        return view('pages.dashboard');
    }
}
