@props([
    'idPrefix' => 'register',
    'autofocus' => false,
    'validation' => [],
])

@php
    $nameId = "{$idPrefix}-name";
    $emailId = "{$idPrefix}-email";
    $passwordId = "{$idPrefix}-password";
    $passwordConfirmationId = "{$idPrefix}-password-confirmation";
@endphp

@once('register-form-styles')
    @push('styles')
        @vite('resources/css/register-form.css')
    @endpush
@endonce

@once('register-form-script')
    @push('scripts')
        @vite('resources/js/form-validation.js')
    @endpush
@endonce

<form
    class="register-form"
    method="POST"
    action="{{ route('register') }}"
    data-form-validate
    data-form-validation='@json($validation)'
>
    @csrf

    <div class="register-form__field" data-field-wrap="name">
        <label class="register-form__label" for="{{ $nameId }}">
            {{ __('validation.attributes.name') }}
        </label>
        <input
            class="register-form__input @error('name') is-invalid @enderror"
            type="text"
            id="{{ $nameId }}"
            name="name"
            value="{{ old('name') }}"
            autocomplete="name"
            data-field-input
            @if ($autofocus) autofocus @endif
        >
        <p class="register-form__error" data-field-error role="alert" @if (! $errors->has('name')) hidden @endif>
            @error('name'){{ $message }}@enderror
        </p>
    </div>

    <div class="register-form__field" data-field-wrap="email">
        <label class="register-form__label" for="{{ $emailId }}">
            {{ __('validation.attributes.email') }}
        </label>
        <input
            class="register-form__input @error('email') is-invalid @enderror"
            type="email"
            id="{{ $emailId }}"
            name="email"
            value="{{ old('email') }}"
            autocomplete="email"
            data-field-input
        >
        <p class="register-form__error" data-field-error role="alert" @if (! $errors->has('email')) hidden @endif>
            @error('email'){{ $message }}@enderror
        </p>
    </div>

    <div class="register-form__field" data-field-wrap="password">
        <label class="register-form__label" for="{{ $passwordId }}">
            {{ __('validation.attributes.password') }}
        </label>
        <x-public.password-input
            :id="$passwordId"
            name="password"
            variant="register-form"
            autocomplete="new-password"
            data-field-input
            :invalid="$errors->has('password')"
        />
        <p class="register-form__error" data-field-error role="alert" @if (! $errors->has('password')) hidden @endif>
            @error('password'){{ $message }}@enderror
        </p>
    </div>

    <div class="register-form__field" data-field-wrap="password_confirmation">
        <label class="register-form__label" for="{{ $passwordConfirmationId }}">
            {{ __('validation.attributes.password_confirmation') }}
        </label>
        <x-public.password-input
            :id="$passwordConfirmationId"
            name="password_confirmation"
            variant="register-form"
            autocomplete="new-password"
            data-field-input
            :invalid="$errors->has('password_confirmation')"
        />
        <p class="register-form__error" data-field-error role="alert" @if (! $errors->has('password_confirmation')) hidden @endif>
            @error('password_confirmation'){{ $message }}@enderror
        </p>
    </div>

    <button type="submit" class="button register-form__submit">
        {{ __('public.auth.register_submit') }}
    </button>
</form>
