@props([
    'id' => null,
    'name',
    'options' => [],
    'value' => '',
    'placeholder' => '',
    'invalid' => false,
])

@php
    $selectedLabel = collect($options)->firstWhere('value', $value)['label'] ?? '';
@endphp

<div
    @class([
        'select select--single',
        'is-invalid' => $invalid,
        $attributes->get('class'),
    ])
    @if($id) id="{{ $id }}" @endif
>
    <div
        class="select__title"
        data-select-title="{{ $placeholder }}"
        role="button"
        tabindex="0"
        aria-haspopup="listbox"
    >
        {{ $selectedLabel !== '' ? $selectedLabel : $placeholder }}
    </div>

    <div class="select__content" role="listbox">
        @foreach($options as $option)
            <div
                @class(['select__option', 'active' => (string) $value === (string) ($option['value'] ?? '')])
                data-select-value="{{ $option['value'] ?? '' }}"
                role="option"
            >
                <span class="select__option-title">{{ $option['label'] ?? '' }}</span>
            </div>
        @endforeach
    </div>

    <input
        type="hidden"
        name="{{ $name }}"
        value="{{ $value }}"
        data-field-input
        {{ $attributes->except('class') }}
    >
</div>
