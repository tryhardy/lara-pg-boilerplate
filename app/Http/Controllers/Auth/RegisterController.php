<?php

namespace App\Http\Controllers\Auth;

use App\DTO\PageMeta;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Rules\CustomFieldRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Регистрация нового пользователя.
 */
class RegisterController extends Controller
{
    /**
     * Форма регистрации с конфигурацией клиентской валидации.
     */
    public function show(): View
    {
        $pageMeta = PageMeta::fromLangFile('register', false);

        return view('pages.register')
            ->with('hideBreadcrumbs', true)
            ->with('pageMeta', $pageMeta)
            ->with('validation', CustomFieldRules::registerClientValidation());
    }

    /**
     * Создаёт пользователя с ролью {@see UserRole::User} и выполняет вход.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            ...$request->validated(),
            'role' => UserRole::User,
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }
}
