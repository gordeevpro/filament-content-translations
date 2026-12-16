<?php

namespace GordeevPro\StarterKit\Filament\Actions;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Icons\Heroicon;
use GordeevPro\StarterKit\Locales\Locales;

class ContentLocaleSwitcher
{
    public static function make(): ActionGroup
    {
        $actions = [];

        foreach (Locales::all() as $code => $label) {
            $actions[] = Action::make('contentLocale'.str_replace('_', '', $code))
                ->label($label)
                ->color(fn ($livewire): string => ($livewire->activeLocale ?? null) === $code ? 'primary' : 'gray')
                ->extraAttributes(fn ($livewire): array => [
                    'lang' => Locales::htmlLang($code),
                    'aria-label' => __('gsk-locale::locales.content_language', ['language' => $label]),
                    'aria-current' => ($livewire->activeLocale ?? null) === $code ? 'true' : null,
                    'data-content-locale' => $code,
                ])
                ->action(fn ($livewire) => $livewire->switchContentLocale($code));
        }

        return ActionGroup::make($actions)
            ->button()
            ->color('gray')
            ->icon(Heroicon::ChevronDown)
            ->iconPosition(IconPosition::After)
            ->label(fn ($livewire): string => Locales::short($livewire->activeLocale ?? Locales::default()))
            ->tooltip(fn ($livewire): string => __('gsk-locale::locales.content_language', ['language' => Locales::label($livewire->activeLocale ?? Locales::default())]))
            ->dropdownPlacement('bottom-end')
            ->dropdownWidth('fi-locale-menu')
            ->extraAttributes(fn ($livewire): array => [
                'data-locale-switch' => 'content',
                'aria-label' => __('gsk-locale::locales.content_language', [
                    'language' => Locales::label($livewire->activeLocale ?? Locales::default()),
                ]),
            ])
            ->visible(fn (): bool => Locales::multilingual());
    }
}
