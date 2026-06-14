<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;

/**
 * Базовый контроллер приложения.
 */
abstract class Controller extends BaseController
{
    /** HTTP-метод по умолчанию для маршрутов-заготовок. */
    const METHOD = 'get';

    /** Количество элементов на странице по умолчанию. */
    const LIMIT = 10;
}
