<?php

namespace App\Enums;

/**
 * Роли пользователей приложения.
 */
enum UserRole: string
{
    case Admin = 'admin';
    case User = 'user';

    /**
     * Локализованное название роли для интерфейса.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => __('roles.admin'),
            self::User => __('roles.user'),
        };
    }
}
