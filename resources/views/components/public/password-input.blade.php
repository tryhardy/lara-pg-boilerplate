@props([
    'invalid' => false,
    'variant' => 'auth',
])

@php
    $prefix = match ($variant) {
        'login-form' => 'login-form',
        'register-form' => 'register-form',
        default => 'auth',
    };
@endphp

@once('password-toggle-script')
    @push('scripts')
        @vite('resources/js/password-toggle.js')
    @endpush
@endonce

<div
    class="{{ $prefix }}__password"
    data-password-field
    data-password-label-show="{{ __('public.auth.password_show') }}"
    data-password-label-hide="{{ __('public.auth.password_hide') }}"
>
    <input
        type="password"
        {{ $attributes->class([
            "{$prefix}__input",
            "{$prefix}__password-input",
            'is-invalid' => $invalid,
        ]) }}
    />
    <button
        type="button"
        class="{{ $prefix }}__password-toggle"
        data-password-toggle
        aria-label="{{ __('public.auth.password_show') }}"
        aria-pressed="false"
    >
        <span class="{{ $prefix }}__password-icon {{ $prefix }}__password-icon--closed" aria-hidden="true">
            <img
                src="{{ asset('images/hide.png') }}"
                alt=""
                width="20"
                height="20"
                decoding="async"
            >
        </span>
        <span class="{{ $prefix }}__password-icon {{ $prefix }}__password-icon--open" aria-hidden="true">
            <img
                src="{{ asset('images/show.png') }}"
                alt=""
                width="20"
                height="20"
                decoding="async"
            >
        </span>
    </button>
</div>
