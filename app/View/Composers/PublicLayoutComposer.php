<?php

namespace App\View\Composers;

use App\Collections\BreadcrumbCollection;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Подготавливает данные шапки, футера и хлебных крошек для {@see layouts.public}.
 */
class PublicLayoutComposer
{
    /**
     * Добавляет в представление общие данные публичного layout.
     */
    public function compose(View $view): void
    {
        $hideBreadcrumbs = (bool) ($view->getData()['hideBreadcrumbs'] ?? false);
        $passedBreadcrumbs = $view->getData()['breadcrumbs'] ?? null;
        $breadcrumbs = $hideBreadcrumbs
            ? BreadcrumbCollection::empty()
            : $this->getBreadcrumbs($passedBreadcrumbs);

        $view->with([
            'headerData' => $this->headerData(),
            'footerData' => $this->footerData(),
            'breadcrumbs' => $breadcrumbs,
            'hasBreadcrumbs' => ! $hideBreadcrumbs && $breadcrumbs->isNotEmpty(),
        ]);
    }

    /**
     * Строит цепочку крошек: на главной — пустая, иначе с префиксом «Главная».
     */
    private function getBreadcrumbs(?BreadcrumbCollection $passedBreadcrumbs = null): BreadcrumbCollection
    {
        if (Route::currentRouteName() === 'home') {
            return BreadcrumbCollection::empty();
        }

        return BreadcrumbCollection::from($passedBreadcrumbs)->withHome();
    }

    /**
     * Конфигурация шапки: меню зависит от статуса авторизации.
     *
     * @return array<string, mixed>
     */
    private function headerData(): array
    {
        $menu = [
            ['url' => route('home'), 'label' => __('public.header.menu_home')],
        ];

        if (auth()->guest()) {
            $menu[] = ['url' => route('login'), 'label' => __('public.header.menu_login')];
            $menu[] = ['url' => route('register'), 'label' => __('public.header.menu_register')];
        } else {
            $menu[] = ['url' => route('dashboard'), 'label' => __('public.header.menu_dashboard')];
        }

        return [
            'menu' => $menu,
            'show_root_link' => true,
            'root_url' => route('home'),
            'show_burger_button' => true,
            'logo_url' => asset('images/logo.svg'),
        ];
    }

    /**
     * Минимальная конфигурация футера.
     *
     * @return array<string, mixed>
     */
    private function footerData(): array
    {
        return [
            'show_root_link' => true,
            'root_url' => route('home'),
            'menu' => [],
            'policyLinks' => [],
            'socials' => [],
            'logo_url' => asset('images/logo-white.svg'),
        ];
    }
}
