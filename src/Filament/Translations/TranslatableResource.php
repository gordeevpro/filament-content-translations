<?php

namespace GordeevPro\StarterKit\Filament\Translations;

use GordeevPro\StarterKit\Locales\Locales;
use RuntimeException;

trait TranslatableResource
{
    public static function getTranslatableAttributes(): array
    {
        $model = app(static::getModel());

        if (! method_exists($model, 'getTranslatableAttributes') || $model->getTranslatableAttributes() === []) {
            throw new RuntimeException(sprintf('Model [%s] has no translatable attributes.', static::getModel()));
        }

        return $model->getTranslatableAttributes();
    }

    public static function getTranslatableLocales(): array
    {
        return Locales::codes();
    }

    public static function getDefaultTranslatableLocale(): string
    {
        return Locales::default();
    }
}
