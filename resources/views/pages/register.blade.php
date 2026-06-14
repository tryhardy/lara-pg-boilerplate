@extends('layouts.public')

@section('content')
    <div class="container register-form-page">
        <h1>{{ $pageMeta->h1 }}</h1>

        <x-public.register-form :autofocus="true" :validation="$validation" />

        <p class="register-form-page__login">
            {{ __('public.auth.login_prompt') }}
            <a class="register-form-page__login-link" href="{{ route('login') }}">
                {{ __('public.auth.login_link') }}
            </a>
        </p>
    </div>
@endsection
