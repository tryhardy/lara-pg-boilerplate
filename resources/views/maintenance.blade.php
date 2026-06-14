<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} — {{ __('public.maintenance.title') }}</title>
    @vite('resources/css/maintenance.css')
</head>
<body>
    <div class="maintenance__wrapper">
        <div class="maintenance__icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
            </svg>
        </div>
        <h1 class="maintenance__title">{{ __('public.maintenance.heading') }}</h1>
        <p class="maintenance__message">{{ __('public.maintenance.message') }}</p>
    </div>
</body>
</html>
