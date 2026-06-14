@extends('layouts.public')

@push('styles')
    @vite('resources/css/error-page.css')
@endpush

@section('content')
    <section class="py-16 sm:py-24">
        <div class="container">
            <div class="error-page">
                <div class="error-page__number">404</div>
                <h1 class="error-page__title">
                    {{ $pageMeta->h1 }}
                </h1>
                <p class="error-page__description">
                    {{ __('public.404.description') }}
                </p>

                <div class="error-page__buttons">
                    <a href="{{ route('home') }}" class="button">
                        {{ __('public.404.button_home') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
