<?php

namespace App\Http\Controllers\Auth;

use App\DTO\PageMeta;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Вход в систему и выход из сессии.
 */
class LoginController extends Controller
{
    /**
     * Форма авторизации.
     */
    public function show(): View
    {
        $pageMeta = PageMeta::fromLangFile('login', false);

        return view('pages.login')
            ->with('hideBreadcrumbs', true)
            ->with('pageMeta', $pageMeta);
    }

    /**
     * Проверяет учётные данные и перенаправляет в панель.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        if (! Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors(['email' => __('auth.failed')])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    /**
     * Завершает сессию и возвращает на главную.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
