@extends('layouts.public')

@props([
    'hideTitle' => false,
])

@section('content')
    <div class="container login-form-page">
        @if (! $hideTitle)
            <h1>{{ $pageMeta->h1 }}</h1>
        @endif

        <x-public.login-form :autofocus="true" />

        <p class="login-form-page__register">
            {{ __('public.auth.register_prompt') }}
            <a class="login-form-page__register-link" href="{{ route('register') }}">
                {{ __('public.auth.register_link') }}
            </a>
        </p>
    </div>
@endsection
