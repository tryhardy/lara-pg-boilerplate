@props(['items'])

@if($items->isNotEmpty())
    <nav class="breadcrumbs" aria-label="{{ __('public.breadcrumbs.aria_label') }}">
        <ol class="breadcrumbs__list">
            @foreach($items as $item)
                <li class="breadcrumbs__item">
                    @if($item->url)
                        <a class="breadcrumbs__link" href="{{ $item->url }}">{{ $item->label }}</a>
                    @else
                        <span class="breadcrumbs__current" aria-current="page">{{ $item->label }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
