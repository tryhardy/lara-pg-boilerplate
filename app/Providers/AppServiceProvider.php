<?php

namespace App\Providers;

use App\View\Composers\PublicLayoutComposer;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

/**
 * Базовая конфигурация приложения при загрузке.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Регистрация сервисов в контейнере.
     */
    public function register(): void
    {
        //
    }

    /**
     * Инициализация схемы БД, пагинации и view-композиторов.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useTailwind();

        View::composer('layouts.public', PublicLayoutComposer::class);
    }
}
