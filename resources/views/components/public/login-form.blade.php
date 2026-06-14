@props([
    'from' => null,
    'idPrefix' => 'login',
    'autofocus' => false,
])

@once('login-form-styles')
    @push('styles')
        @vite('resources/css/login-form.css')
    @endpush
@endonce

@php
    $emailId = "{$idPrefix}-email";
    $passwordId = "{$idPrefix}-password";
@endphp

<form
    class="login-form"
    method="POST"
    action="{{ route('login') }}"
>
    @csrf

    @if ($from)
        <input type="hidden" name="from" value="{{ $from }}">
    @endif

    <div class="login-form__field">
        <label class="login-form__label" for="{{ $emailId }}">
            {{ __('validation.attributes.email') }}
        </label>
        <input
            class="login-form__input @error('email') is-invalid @enderror"
            type="email"
            id="{{ $emailId }}"
            name="email"
            value="{{ old('email') }}"
            autocomplete="email"
            @if ($autofocus) autofocus @endif
            required
        >
        @error('email')
            <p class="login-form__error">{{ $message }}</p>
        @enderror
    </div>

    <div class="login-form__field">
        <label class="login-form__label" for="{{ $passwordId }}">
            {{ __('validation.attributes.password') }}
        </label>
        <x-public.password-input
            :id="$passwordId"
            name="password"
            variant="login-form"
            autocomplete="current-password"
            required
            :invalid="$errors->has('password')"
        />
        @error('password')
            <p class="login-form__error">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="button login-form__submit">
        {{ __('public.auth.login_submit') }}
    </button>
</form>
