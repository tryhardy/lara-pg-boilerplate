<?php

namespace App\Http\Requests\Auth;

use App\Rules\CustomFieldRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Запрос на регистрацию пользователя.
 */
class RegisterRequest extends FormRequest
{
    /**
     * Форма доступна всем гостям.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => CustomFieldRules::name(),
            'email' => [
                ...CustomFieldRules::email(),
                Rule::unique('users', 'email'),
            ],
            'password' => CustomFieldRules::password(confirmed: true),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => __('auth.email_unique'),
        ];
    }
}
