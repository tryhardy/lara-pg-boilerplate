<?php

namespace App\Http\Requests\Auth;

use App\Rules\CustomFieldRules;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Запрос на вход в систему.
 */
class LoginRequest extends FormRequest
{
    /**
     * Форма доступна всем гостям.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'email' => CustomFieldRules::email(),
            'password' => CustomFieldRules::password(),
        ];
    }
}
