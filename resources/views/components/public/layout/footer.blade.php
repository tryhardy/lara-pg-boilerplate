@props(['config' => []])

@php
    $address = $config['address'] ?? null;
    $phone = $config['phone'] ?? null;
    $phoneHref = $config['phoneHref'] ?? null;
    $email = $config['email'] ?? null;
    $emailHref = $config['emailHref'] ?? null;
    $menu = $config['menu'] ?? [];
    $policyLinks = $config['policyLinks'] ?? [];
    $socials = $config['socials'] ?? [];
    $cards = $config['cards'] ?? null;
    $logo_url = $config['logo_url'] ?? asset('images/logo-white.svg');
    $show_root_link = $config['show_root_link'] ?? false;
    $root_url = $config['root_url'] ?? '/';
@endphp

<footer class="footer">
    <div class="container footer__container">
        <div class="footer__top">
            <div class="footer__content">
                <div>
                    <div class="footer__content-left-logo">
                        @if($show_root_link)
                            <a href="{{ $root_url }}" aria-label="{{ __('public.common.home_aria_label') }}">
                                <img src="{{ $logo_url }}" alt="logo">
                            </a>
                        @else
                            <img src="{{ $logo_url }}" alt="logo">
                        @endif
                    </div>
                    <div class="socials">
                        <ul class="socials__list">
                            @foreach($socials as $social)
                                <li>
                                    <a class="socials__item socials__item--{{ $social['type'] ?? '' }}"
                                        href="{{ $social['url'] ?? '/' }}"></a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer__content">
                <div class="footer__content-menu">
                    @foreach($menu as $column)
                        <ul>
                            @foreach(($column ?? []) as $item)
                                <li><a href="{{ $item['url'] ?? '/' }}">{{ $item['label'] ?? '' }}</a></li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
                <div class="footer__content-item">
                    @if($address)
                        <div class="address">
                            <h3>{{ __('public.footer.address_label') }}</h3>
                            <p>{{ $address }}</p>
                        </div>
                    @endif
                    @if($phone)
                        <div class="address">
                            <h3>{{ __('public.footer.phone_label') }}</h3>
                            <p><a href="{{ $phoneHref }}">{{ $phone }}</a></p>
                        </div>
                    @endif
                    @if($email)
                        <div class="address">
                            <h3>{{ __('public.footer.email_label') }}</h3>
                            <p><a href="{{ $emailHref }}">{{ $email }}</a></p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="footer__bottom">
            <div class="footer__bottom-links">
                <ul>
                    @foreach($policyLinks as $item)
                        <li><a href="{{ $item['url'] ?? '/' }}">{{ $item['label'] ?? '' }}</a></li>
                    @endforeach
                </ul>
            </div>
            @if($cards)
                <div class="cards">
                    <h3 class="cards__title">
                        {{ __('public.footer.payments_title') }}
                    </h3>
                    <ul class="cards__list">
                        @foreach($cards as $card)
                            <li class="cards__item">
                                @if(!empty($card['image']))
                                    <img src="{{ asset($card['image']) }}" alt="{{ $card['type'] ?? '' }}">
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</footer>
