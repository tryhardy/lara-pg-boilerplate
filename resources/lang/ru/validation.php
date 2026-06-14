<?php

return [
    'attributes' => [
        'name' => 'Имя',
        'email' => 'E-mail',
        'password' => 'Пароль',
        'password_confirmation' => 'Подтверждение пароля',
    ],

    'client' => [
        'required' => 'Заполните поле «:field».',
        'email' => 'Укажите корректный e-mail.',
        'password_min' => 'Пароль должен быть не менее 8 символов.',
        'password_confirmed' => 'Пароли не совпадают.',
    ],
];
