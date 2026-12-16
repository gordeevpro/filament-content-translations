<?php

namespace GordeevPro\StarterKit\Filament\Translations;

use GordeevPro\StarterKit\Filament\Translations\Concerns\InteractsWithContentLocale;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Locked;

trait TranslatableCreatePage
{
    use InteractsWithContentLocale;

    #[Locked]
    public array $otherLocaleData = [];

    public function mountTranslatableCreatePage(): void
    {
        $this->activeLocale = $this->preferredContentLocale();
    }

    protected function handleRecordCreation(array $data): Model
    {
        $record = $this->fillRecordForActiveLocale(new ($this->getModel())(), $data);

        $this->applyOtherLocaleData($record, fn (array $localeData): array => $this->mutateFormDataBeforeCreate($localeData), []);

        if ($parentRecord = $this->getParentRecord()) {
            return $this->associateRecordWithParent($record, $parentRecord);
        }

        $record->save();

        return $record;
    }
}
