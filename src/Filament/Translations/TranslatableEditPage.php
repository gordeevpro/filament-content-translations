<?php

namespace GordeevPro\StarterKit\Filament\Translations;

use GordeevPro\StarterKit\Filament\Translations\Concerns\InteractsWithContentLocale;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Locked;

trait TranslatableEditPage
{
    use InteractsWithContentLocale;

    #[Locked]
    public array $otherLocaleData = [];

    public function getRecord(): Model
    {
        if (blank($this->activeLocale) || ! method_exists($this->record, 'setLocale')) {
            return $this->record;
        }

        return $this->record->setLocale($this->activeLocale);
    }

    protected function fillForm(): void
    {
        $this->activeLocale ??= $this->initialRecordLocale();

        $record = $this->getRecord();
        $attributes = $this->getTranslatableAttributes();

        foreach ($this->getTranslatableLocales() as $locale) {
            $translated = [];

            foreach ($attributes as $attribute) {
                $translated[$attribute] = $record->getTranslation($attribute, $locale, false);
            }

            if ($locale === $this->activeLocale) {
                $this->fillFormWithDataAndCallHooks($record, $translated);

                continue;
            }

            $this->otherLocaleData[$locale] = $this->mutateFormDataBeforeFill($translated);
        }
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $this->fillRecordForActiveLocale($record, $data);

        $this->applyOtherLocaleData(
            $record,
            fn (array $localeData): array => $this->mutateFormDataBeforeSave($localeData),
            $this->localesPresentIn($record),
        );

        $record->save();

        return $record;
    }

    protected function initialRecordLocale(): string
    {
        $preferred = $this->preferredContentLocale();
        $present = $this->localesPresentIn($this->record);

        if ($present === [] || in_array($preferred, $present, true)) {
            return $preferred;
        }

        return array_values(array_intersect($this->getTranslatableLocales(), $present))[0] ?? $preferred;
    }

    protected function localesPresentIn(Model $record): array
    {
        $locales = [];

        foreach ($this->getTranslatableAttributes() as $attribute) {
            $locales = [...$locales, ...array_keys($record->getTranslations($attribute))];
        }

        return array_values(array_unique($locales));
    }
}
