<?php

namespace GordeevPro\StarterKit\Translations;

use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;

trait HasTranslations
{
    protected ?string $translationLocale = null;

    public function initializeHasTranslations(): void
    {
        $this->mergeCasts(array_fill_keys($this->getTranslatableAttributes(), 'array'));
    }

    public function getTranslatableAttributes(): array
    {
        return array_values(array_unique(is_array($this->translatable ?? null) ? $this->translatable : []));
    }

    public function isTranslatableAttribute(string $key): bool
    {
        return in_array($key, $this->getTranslatableAttributes(), true);
    }

    public function useFallbackLocale(): bool
    {
        return property_exists($this, 'useFallbackLocale') ? (bool) $this->useFallbackLocale : true;
    }

    public function setLocale(string $locale): static
    {
        $this->translationLocale = $locale;

        return $this;
    }

    public function getLocale(): string
    {
        return $this->translationLocale ?: (string) config('app.locale');
    }

    public function getAttributeValue($key): mixed
    {
        if (! $this->isTranslatableAttribute($key)) {
            return parent::getAttributeValue($key);
        }

        return $this->getTranslation($key, $this->getLocale(), $this->useFallbackLocale());
    }

    public function setAttribute($key, $value)
    {
        if (! $this->isTranslatableAttribute($key)) {
            return parent::setAttribute($key, $value);
        }

        if (is_array($value) && ($value === [] || ! array_is_list($value))) {
            return $this->setTranslations($key, $value);
        }

        return $this->setTranslation($key, $this->getLocale(), $value);
    }

    public function getTranslation(string $key, string $locale, bool $useFallbackLocale = true): mixed
    {
        $translations = $this->getTranslations($key);

        if ($this->getAttributeFromArray($key) === null) {
            return null;
        }

        return $translations[$this->resolveTranslationLocale($translations, $locale, $useFallbackLocale)] ?? '';
    }

    public function getTranslations(?string $key = null, ?array $allowedLocales = null): array
    {
        if ($key === null) {
            $all = [];

            foreach ($this->getTranslatableAttributes() as $attribute) {
                $all[$attribute] = $this->getTranslations($attribute, $allowedLocales);
            }

            return $all;
        }

        $this->guardAgainstNonTranslatableAttribute($key);

        return array_filter(
            $this->decodeTranslations($this->getAttributeFromArray($key)),
            fn (mixed $value, int|string $locale): bool => $value !== null
                && $value !== ''
                && ($allowedLocales === null || in_array($locale, $allowedLocales, true)),
            ARRAY_FILTER_USE_BOTH,
        );
    }

    public function setTranslation(string $key, string $locale, mixed $value): static
    {
        $translations = $this->getTranslations($key);
        $translations[$locale] = $value;

        $this->attributes[$key] = json_encode($translations, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return $this;
    }

    public function setTranslations(string $key, array $translations): static
    {
        $this->guardAgainstNonTranslatableAttribute($key);

        if ($translations === []) {
            $this->attributes[$key] = $this->asJson([]);

            return $this;
        }

        foreach ($translations as $locale => $translation) {
            $this->setTranslation($key, (string) $locale, $translation);
        }

        return $this;
    }

    public function forgetTranslation(string $key, string $locale): static
    {
        $translations = $this->getTranslations($key);
        unset($translations[$locale]);

        $this->attributes[$key] = $this->asJson([]);

        return $this->setTranslations($key, $translations);
    }

    public function hasTranslation(string $key, ?string $locale = null): bool
    {
        return array_key_exists($locale ?: $this->getLocale(), $this->getTranslations($key));
    }

    public function getTranslatedLocales(string $key): array
    {
        return array_keys($this->getTranslations($key));
    }

    public function scopeWhereLocale(Builder $query, string $column, string $locale): void
    {
        $query->whereNotNull("{$column}->{$locale}");
    }

    public function scopeWhereJsonContainsLocale(Builder $query, string $column, string $locale, mixed $value, string $operand = '='): void
    {
        $query->where("{$column}->{$locale}", $operand, $value);
    }

    protected function resolveTranslationLocale(array $translations, string $locale, bool $useFallbackLocale): string
    {
        if (array_key_exists($locale, $translations) || ! $useFallbackLocale) {
            return $locale;
        }

        $fallback = config('app.fallback_locale');

        return is_string($fallback) && array_key_exists($fallback, $translations) ? $fallback : $locale;
    }

    protected function decodeTranslations(mixed $raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }

        if (! is_string($raw) || $raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    protected function guardAgainstNonTranslatableAttribute(string $key): void
    {
        if (! $this->isTranslatableAttribute($key)) {
            throw new InvalidArgumentException(sprintf('Attribute [%s] of model [%s] is not translatable.', $key, static::class));
        }
    }
}
