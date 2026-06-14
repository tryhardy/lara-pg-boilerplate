<?php

namespace App\Collections;

use App\DTO\Breadcrumb;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Коллекция хлебных крошек.
 *
 * @extends Collection<int, Breadcrumb>
 */
final class BreadcrumbCollection extends Collection
{
    /**
     * @param  iterable<mixed>  $items  Элементы: {@see Breadcrumb}, массив {@code {label, url?}} или строка-метка.
     */
    public function __construct($items = [])
    {
        parent::__construct(self::normalizeItems($items));
    }

    /**
     * Создаёт коллекцию из переданных элементов.
     *
     * @param  BreadcrumbCollection|Breadcrumb|array<int, mixed>|null  $items
     */
    public static function from(mixed $items): self
    {
        if ($items === null) {
            return self::empty();
        }

        if ($items instanceof self) {
            return $items;
        }

        if ($items instanceof Breadcrumb) {
            return new self([$items]);
        }

        if (is_array($items)) {
            return new self($items);
        }

        throw new InvalidArgumentException(
            'Breadcrumbs must be BreadcrumbCollection, Breadcrumb, array or null, got: '.get_debug_type($items)
        );
    }

    /**
     * Возвращает пустую коллекцию.
     */
    public static function empty(): self
    {
        return new self([]);
    }

    /**
     * Добавляет крошку «Главная» в начало цепочки.
     */
    public function withHome(): self
    {
        return new self([
            new Breadcrumb(
                label: __('public.breadcrumbs.home'),
                url: route('home'),
            ),
            ...$this->all(),
        ]);
    }

    /**
     * Приводит элементы к объектам {@see Breadcrumb}.
     *
     * @param  iterable<mixed>  $items
     * @return list<Breadcrumb>
     */
    private static function normalizeItems(iterable $items): array
    {
        $result = [];

        foreach ($items as $item) {
            $result[] = self::normalizeItem($item);
        }

        return $result;
    }

    /**
     * Приводит один элемент к {@see Breadcrumb}.
     *
     * @throws InvalidArgumentException
     */
    private static function normalizeItem(mixed $item): Breadcrumb
    {
        if ($item instanceof Breadcrumb) {
            return $item;
        }

        if (is_array($item)) {
            return new Breadcrumb(
                label: (string) ($item['label'] ?? ''),
                url: (string) ($item['url'] ?? ''),
            );
        }

        if (is_string($item)) {
            return new Breadcrumb(label: $item);
        }

        throw new InvalidArgumentException(
            'Breadcrumb item must be Breadcrumb, array{label, url?} or string, got: '.get_debug_type($item)
        );
    }
}
