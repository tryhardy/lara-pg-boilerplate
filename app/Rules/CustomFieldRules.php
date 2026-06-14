<?php

namespace App\Rules;

/**
 * Переиспользуемые правила валидации полей форм.
 */
final class CustomFieldRules
{
    /**
     * Правила для поля «имя».
     *
     * @return list<string>
     */
    public static function name(): array
    {
        return [
            'required',
            'string',
            'max:255',
        ];
    }

    /**
     * Правила для поля «email».
     *
     * @return list<string>
     */
    public static function email(): array
    {
        return [
            'required',
            'email',
            'max:255',
        ];
    }

    /**
     * Правила для поля «пароль».
     *
     * @param  bool  $confirmed  Добавить правило {@code confirmed} для поля подтверждения.
     * @return list<string>
     */
    public static function password(bool $confirmed = false): array
    {
        $rules = [
            'required',
            'string',
            'min:8',
        ];

        if ($confirmed) {
            $rules[] = 'confirmed';
        }

        return $rules;
    }

    /**
     * Конфигурация клиентской валидации для формы регистрации.
     *
     * Передаётся в шаблон через атрибут {@code data-form-validation}.
     *
     * @return array{fields: list<array{name: string, label: string, rules: list<string>}>, messages: array<string, string>}
     */
    public static function registerClientValidation(): array
    {
        return [
            'fields' => [
                ['name' => 'name', 'label' => __('validation.attributes.name'), 'rules' => ['required']],
                ['name' => 'email', 'label' => __('validation.attributes.email'), 'rules' => ['required', 'email']],
                ['name' => 'password', 'label' => __('validation.attributes.password'), 'rules' => ['required', 'password_min']],
                ['name' => 'password_confirmation', 'label' => __('validation.attributes.password_confirmation'), 'rules' => ['required', 'password_confirmed']],
            ],
            'messages' => [
                'required' => __('validation.client.required'),
                'email' => __('validation.client.email'),
                'password_min' => __('validation.client.password_min'),
                'password_confirmed' => __('validation.client.password_confirmed'),
            ],
        ];
    }
}
