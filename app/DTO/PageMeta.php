<?php

namespace App\DTO;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Lang;
use Illuminate\Database\Eloquent\Model;

/**
 * SEO-метаданные публичной страницы.
 */
class PageMeta
{
    /**
     * @param  string|null  $robots  Директива для meta robots, например {@code index, follow}.
     */
    public function __construct(
        public readonly string $title,
        public readonly string $h1,
        public readonly ?string $description = null,
        public readonly ?string $keywords = null,
        public readonly ?string $canonical = null,
        public readonly ?string $ogImage = null,
        public readonly ?string $robots = null,
    ) {}

    /**
     * SEO-метаданные для статических страниц из {@code resources/lang/ru/public.php}.
     *
     * @param  string  $langKey  Ключ секции {@code public.seo.*}
     * @param  bool  $isIndex  Разрешить индексацию ({@code index, follow} / {@code noindex, nofollow}).
     */
    public static function fromLangFile(string $langKey, bool $isIndex = true): self
    {
        return new self(
            title: __("public.seo.{$langKey}.title"),
            h1: __("public.seo.{$langKey}.h1"),
            description: __("public.seo.{$langKey}.description"),
            keywords: Lang::has("public.seo.{$langKey}.keywords")
                ? self::resolveKeywords(__("public.seo.{$langKey}.keywords"))
                : null,
            robots: $isIndex ? 'index, follow' : 'noindex, nofollow',
        );
    }

    /**
     * SEO-метаданные на основе полей Eloquent-модели.
     *
     * Ожидает атрибуты: meta_title, meta_description, meta_keywords, name/title, description, url, active, image.
     */
    public static function fromModel(Model $model): self
    {
        $description = self::resolveDescription(
            $model->meta_description,
            $model->description,
        );

        $ogImage = $model->image?->url;

        return new self(
            title: $model->meta_title ?: $model->name ?: $model->title ?: null,
            h1: $model->name ?: $model->title ?: null,
            description: $description,
            keywords: self::resolveKeywords($model?->meta_keywords ?: $model?->keywords ?: null),
            canonical: self::absoluteUrl($model->url ?? null),
            ogImage: self::absoluteUrl($ogImage),
            robots: $model->active ? 'index, follow' : 'noindex, nofollow',
        );
    }

    /**
     * Преобразует относительный путь в абсолютный URL; полный URL возвращает без изменений.
     */
    private static function absoluteUrl(?string $url): ?string
    {
        if ($url === null || $url === '') {
            return null;
        }

        return url($url);
    }

    /**
     * Определение описания страницы на основе мета-описания и описания раздела.
     */
    private static function resolveDescription(?string $metaDescription, ?string $description): ?string
    {
        if ($metaDescription !== null && $metaDescription !== '') {
            return Str::limit(trim(strip_tags($metaDescription)), 320, '');
        }

        if ($description !== null && $description !== '') {
            return Str::limit(trim(strip_tags($description)), 320, '');
        }

        return null;
    }

    /**
     * Определение ключевых слов на основе мета-ключевых слов и ключевых слов раздела.
     */
    private static function resolveKeywords(?string $keywords): ?string
    {
        if ($keywords === null || trim($keywords) === '') {
            return null;
        }

        return trim(strip_tags($keywords));
    }
}
