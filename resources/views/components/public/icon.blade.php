@props([
    'path' => '',
])

@php
    $relativePath = ltrim(str_replace('\\', '/', (string) $path), '/');
    $svg = '';

    if (
        $relativePath !== ''
        && ! str_contains($relativePath, '..')
        && str_ends_with(strtolower($relativePath), '.svg')
    ) {
        $fullPath = public_path($relativePath);

        if (is_file($fullPath)) {
            $svg = file_get_contents($fullPath);
            $class = e(trim((string) $attributes->get('class', '')));
            $svgOpen = '<svg aria-hidden="true" focusable="false"';

            if ($class !== '') {
                $svgOpen .= ' class="'.$class.'"';
            }

            $svg = preg_replace('/<svg\b/i', $svgOpen, $svg, 1);
            $svg = preg_replace('/fill="#[^"]+"/i', 'fill="currentColor"', $svg);
        }
    }
@endphp

@if ($svg !== '')
    {!! $svg !!}
@endif
