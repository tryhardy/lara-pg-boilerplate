<?php

namespace App\Helpers;

/**
 * Вспомогательные утилиты общего назначения.
 */
final class Helper
{
    /** Путь к изображению-заглушке по умолчанию. */
    public const IMAGE_PLACEHOLDER = '/images/empty-image.svg';

    /**
     * Нормализует список строк: убирает пустые и не-строки, дубликаты, сортирует.
     * Удобно для стабильных ключей кэша и whereIn.
     *
     * @param array<int, mixed> $values
     * @return array<int, string>
     */
    public static function normalizeArray(array $values): array
    {
        $values = array_values(array_filter($values, static fn ($value) => is_string($value) && $value !== ''));
        $values = array_values(array_unique($values));
        sort($values);

        return $values;
    }

    /**
     * Число с правильным склонением: «1 элемент», «2 элемента», «5 элементов».
     *
     * @param  string  $one  Форма для 1, 21, 31…
     * @param  string  $few  Форма для 2–4, 22–24…
     * @param  string  $many  Форма для 0, 5–20, 25–30…
     */
    public static function format(
        int $count,
        string $one,
        string $few,
        string $many,
    ): string {
        $n = abs($count) % 100;
        $n1 = $n % 10;

        if ($n > 10 && $n < 20) {
            $form = $many;
        } elseif ($n1 > 1 && $n1 < 5) {
            $form = $few;
        } elseif ($n1 === 1) {
            $form = $one;
        } else {
            $form = $many;
        }

        return "{$count} {$form}";
    }
}
