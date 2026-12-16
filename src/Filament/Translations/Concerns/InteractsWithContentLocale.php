<?php

namespace GordeevPro\StarterKit\Filament\Translations\Concerns;

use Closure;
use GordeevPro\StarterKit\Filament\Translations\ContentDriver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

trait InteractsWithContentLocale
{
    public ?string $activeLocale = null;

    public function getFilamentTranslatableContentDriver(): ?string
    {
        return ContentDriver::class;
    }

    public function getActiveSchemaLocale(): ?string
    {
        return in_array($this->activeLocale, $this->getTranslatableLocales(), true) ? $this->activeLocale : null;
    }

    public function getActiveActionsLocale(): ?string
    {
        return $this->activeLocale;
    }

    public function getTranslatableLocales(): array
    {
        return static::getResource()::getTranslatableLocales();
    }

    public function switchContentLocale(string $locale): void
    {
        if ($locale === $this->activeLocale || ! in_array($locale, $this->getTranslatableLocales(), true)) {
            return;
        }

        if (! property_exists($this, 'otherLocaleData')) {
            $this->activeLocale = $locale;

            return;
        }

        $attributes = $this->getTranslatableAttributes();

        $this->resetValidation();
        $this->otherLocaleData[$this->activeLocale] = Arr::only($this->getUnvalidatedFormState(), $attributes);
        $this->activeLocale = $locale;

        $this->fillTranslatableFormState([
            ...array_fill_keys($attributes, null),
            ...($this->otherLocaleData[$locale] ?? []),
        ]);

        unset($this->otherLocaleData[$locale]);
    }

    protected function getTranslatableAttributes(): array
    {
        return static::getResource()::getTranslatableAttributes();
    }

    protected function preferredContentLocale(): string
    {
        $locale = app()->getLocale();

        return in_array($locale, $this->getTranslatableLocales(), true)
            ? $locale
            : static::getResource()::getDefaultTranslatableLocale();
    }

    protected function applyOtherLocaleData(Model $record, Closure $mutate, array $localesThatMustBeValid): void
    {
        $attributes = $this->getTranslatableAttributes();
        $originalData = $this->data;

        foreach (array_keys($this->otherLocaleData) as $locale) {
            if ($locale === $this->activeLocale) {
                continue;
            }

            $localeData = $this->otherLocaleData[$locale] ?? [];
            $this->fillTranslatableFormState($localeData);

            try {
                $this->form->validate();
            } catch (ValidationException $exception) {
                if (! in_array($locale, $localesThatMustBeValid, true)) {
                    continue;
                }

                $failedLocaleState = $this->data;
                $this->data = $originalData;
                $this->otherLocaleData[$this->activeLocale] = Arr::only($this->getUnvalidatedFormState(false), $attributes);
                $this->data = $failedLocaleState;

                unset($this->otherLocaleData[$locale]);
                $this->activeLocale = $locale;

                throw $exception;
            }

            foreach (Arr::only($mutate($localeData), $attributes) as $attribute => $value) {
                $record->setTranslation($attribute, $locale, $value);
            }
        }

        $this->data = $originalData;
    }

    protected function fillRecordForActiveLocale(Model $record, array $data): Model
    {
        $attributes = $this->getTranslatableAttributes();

        $record->fill(Arr::except($data, $attributes));

        foreach (Arr::only($data, $attributes) as $attribute => $value) {
            $record->setTranslation($attribute, $this->activeLocale, $value);
        }

        return $record;
    }

    protected function fillTranslatableFormState(array $data): void
    {
        $data = Arr::only($data, $this->getTranslatableAttributes());
        $statePath = $this->form->getStatePath();

        $this->form->partialRawState($data);
        $this->form->hydrateStatePartially(array_map(
            fn (string $attribute): string => filled($statePath) ? "{$statePath}.{$attribute}" : $attribute,
            array_keys($data),
        ));
    }

    protected function getUnvalidatedFormState(bool $shouldCallHooksBefore = true): array
    {
        if ($shouldCallHooksBefore) {
            $this->validateNewUploads();
        }

        $statePath = $this->form->getStatePath();
        $state = [];

        data_set($state, $statePath, $this->form->getRawState());

        if ($shouldCallHooksBefore) {
            $this->form->callBeforeStateDehydrated($state);
        }

        $this->form->dehydrateState($state);
        $this->form->mutateDehydratedState($state);

        return data_get($state, $statePath) ?? [];
    }

    protected function validateNewUploads(): void
    {
        $rules = array_filter(
            $this->form->getValidationRules(),
            fn (string $statePath): bool => collect(Arr::flatten(Arr::wrap(data_get($this, $statePath))))
                ->contains(fn (mixed $file): bool => $file instanceof TemporaryUploadedFile),
            ARRAY_FILTER_USE_KEY,
        );

        if ($rules !== []) {
            $this->validate($rules, $this->form->getValidationMessages(), $this->form->getValidationAttributes());
        }
    }
}
