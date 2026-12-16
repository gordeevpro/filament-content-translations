<?php

namespace GordeevPro\StarterKit\Filament\Translations;

use GordeevPro\StarterKit\Filament\Translations\Concerns\InteractsWithContentLocale;

trait TranslatableListPage
{
    use InteractsWithContentLocale;

    public function mountTranslatableListPage(): void
    {
        $this->activeLocale = $this->preferredContentLocale();
    }

    public function getActiveTableLocale(): ?string
    {
        return $this->activeLocale;
    }
}
