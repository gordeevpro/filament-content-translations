![Content Translations for Filament by Gordeev.Pro](docs/cover.jpg)

# Content Translations for Filament

Store model translations in JSON columns and switch the content editing language right in Filament without changing the panel UI language.

**Filament 5** · Laravel 13 · PHP 8.4+ · Apache-2.0 · [Русская инструкция](README.ru.md)

![Editing the English translation of a news article](docs/preview.png)

*Editing the English translation of a news article in Filament.*

## Installation

Install the package via Composer (automatically installs `gordeevpro/filament-panel-locale` as well):

```sh
composer require gordeevpro/filament-content-translations
```

## Usage

Store translatable attributes in JSON columns. If you are migrating an existing table, back up the data and convert scalar text values to JSON before enabling the trait. Configure available locales in `gordeevpro/filament-panel-locale`.

Add the `HasTranslations` trait to your Eloquent model and list its translatable attributes:

```php
use GordeevPro\StarterKit\Translations\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasTranslations;

    protected array $translatable = ['title', 'body'];
}
```

In your Filament resource and pages, use the classes from `GordeevPro\StarterKit\Filament\Translations`:

- `TranslatableResource` on the resource class;
- `TranslatableListPage`, `TranslatableCreatePage`, and `TranslatableEditPage` on the corresponding pages;
- `GordeevPro\StarterKit\Filament\Actions\ContentLocaleSwitcher::make()` in page header actions.

## Verification

Save English and Russian versions of a record, then read each locale with `getTranslation()` and verify that updating one locale preserves all other translations intact.

## Compatibility

Tested standalone with Filament 5.11.4, Laravel 13, and PHP 8.4+. The package does not require the full Gordeev Starter Kit application and keeps the `GordeevPro\StarterKit` namespace for backward compatibility.

## Support

This package is open source and free to use under the Apache 2.0 license. If it saves your team time in production, you can support ongoing maintenance and compatibility releases on Boosty:

[![Support on Boosty](https://img.shields.io/badge/Support_on-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Apache-2.0 license](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
