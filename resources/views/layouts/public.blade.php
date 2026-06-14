<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if(!empty($pageMeta))
        <title>{{ $pageMeta->title }}</title>
        <x-public.layout.page-meta :meta="$pageMeta" />
    @else
        <title>@yield('title', config('app.name', 'Laravel'))</title>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(!empty($hasBreadcrumbs))
        @vite('resources/css/breadcrumbs.css')
    @endif
    @stack('styles')
</head>
<body class="@yield('body_class', '')">
    <x-public.layout.header :config="$headerData ?? []" />

    <div class="wrapper flex-1">
        @if(!empty($hasBreadcrumbs))
            <x-public.breadcrumbs :items="$breadcrumbs" />
        @endif
        @yield('content')
    </div>

    <x-public.layout.footer :config="$footerData ?? []" />

    @stack('scripts')
</body>
</html>
