<?php

namespace App\DTO;

/**
 * Элемент навигационной цепочки (хлебной крошки).
 */
class Breadcrumb
{
    /**
     * @param  string  $label  Текст ссылки или текущей страницы.
     * @param  string  $url  Пустая строка — текущая страница без ссылки.
     */
    public function __construct(
        public readonly string $label,
        public readonly string $url = '',
    ) {}

    /**
     * Преобразует элемент в массив для передачи в шаблон.
     *
     * @return array{label: string, url: string}
     */
    public function toArray(): array
    {
        return [
            'label' => $this->label,
            'url' => $this->url,
        ];
    }
}
