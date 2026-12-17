# Content Translations for Filament

**Gordeev.Pro** · Filament 5 · Laravel 13 · PHP 8.4+ · Apache-2.0

Keep translations in JSON columns. Select an editing language without changing the panel language.

![Editing the English translation of a news article](docs/preview.png)

*Editing the English translation of a news article. Example from the Gordeev Starter Kit integration.*

## Installation

Install the package via Composer (this also installs `gordeevpro/filament-panel-locale`):

~~~sh
composer require gordeevpro/filament-content-translations
~~~

## Usage

Create JSON columns for title and body. Back up and convert existing scalar values first. Configure locales as described in Panel Locale. In the GordeevPro\StarterKit\Filament\Translations namespace, use TranslatableResource on your resource and TranslatableEditPage, TranslatableCreatePage and TranslatableListPage on the corresponding pages. Add GordeevPro\StarterKit\Filament\Actions\ContentLocaleSwitcher::make() to the page actions.

~~~php
use GordeevPro\StarterKit\Translations\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasTranslations;

    protected array $translatable = ['title', 'body'];
}
~~~

## Check the result

Save English and Russian titles. Read each with getTranslation and confirm that updating one preserves the other.

## По-русски

Переводы хранятся в JSON-полях записи. Для существующей таблицы сначала подготовьте преобразование текстовых данных. Пакет не меняет структуру таблиц автоматически.

## Compatibility

This package does not require the Starter Kit application. It retains the PHP namespace GordeevPro\StarterKit for existing integrations. The initial isolated check used Laravel 13 and Filament 5.11.4. Other framework versions have not been verified.

## Support

This package is open source and free to use under the Apache 2.0 license. If it saves your team time in production, you can support ongoing maintenance and compatibility releases on [Boosty](https://boosty.to/gordeevpro).

[Apache-2.0 license](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
