@props(['config' => []])

@php
    $menu = $config['menu'] ?? [];
    $show_burger_button = $config['show_burger_button'] ?? false;
    $logo_url = $config['logo_url'] ?? asset('images/logo.svg');
    $show_root_link = $config['show_root_link'] ?? false;
    $root_url = $config['root_url'] ?? '/';
@endphp

<header class="header bg-white raw">
    <div class="container">
        <div class="row flex justify-between items-center">
            <div class="header__logo col-5 col-md-3 col-lg-3">
                @if($show_root_link)
                    <a href="{{ $root_url }}" aria-label="{{ __('public.common.home_aria_label') }}">
                        <img src="{{ $logo_url }}" alt="logo">
                    </a>
                @else
                    <img src="{{ $logo_url }}" alt="logo">
                @endif
            </div>
            <div class="header__menu col-7 flex justify-content-center" id="header-menu">
                <ul class="flex items-center space-x-4">
                    @foreach($menu as $item)
                        <li class="header__menu-item"><a href="{{ $item['url'] ?? '/' }}">{{ $item['label'] ?? '' }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="header__buttons col-2 ">
                <ul class="flex items-center space-x-4 justify-content-end">
                    @if($show_burger_button)
                        <li class="header__buttons-item burger-button">
                            <button
                                class="header__burger"
                                type="button"
                                aria-label="{{ __('public.header.burger_open_menu_aria_label') }}"
                                aria-controls="header-menu"
                                aria-expanded="false"
                            >
                                <span></span>
                                <span></span>
                                <span></span>
                            </button>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</header>

@once
    @push('scripts')
        @vite('resources/js/header-menu.js')
    @endpush
@endonce
