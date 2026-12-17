![Content Translations для Filament от Gordeev.Pro](docs/cover.jpg)

# Content Translations для Filament

Хранение переводов Eloquent-моделей в JSON-колонках и переключение языка редактируемого контента прямо в панели Filament без смены языка интерфейса.

**Filament 5** · Laravel 13 · PHP 8.4+ · Apache-2.0 · [English documentation](README.md)

![Редактирование английской версии новости в Filament](docs/preview.png)

*Редактирование английской версии новости в панели Filament.*

## Установка

Установите пакет через Composer (зависимость `gordeevpro/filament-panel-locale` подтянется автоматически):

```sh
composer require gordeevpro/filament-content-translations
```

## Использование

Переводы хранятся в JSON-колонках таблицы. Если вы подключаете пакет к существующей таблице со строковыми полями, заранее сделайте резервную копию и преобразуйте текстовые значения в JSON — пакет не изменяет схему базы данных автоматически. Список доступных языков настраивается через `gordeevpro/filament-panel-locale`.

Подключите трейт `HasTranslations` к модели и перечислите переводимые поля:

```php
use GordeevPro\StarterKit\Translations\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasTranslations;

    protected array $translatable = ['title', 'body'];
}
```

Для ресурса и страниц Filament подключите классы из пространства имён `GordeevPro\StarterKit\Filament\Translations`:

- `TranslatableResource` — для класса ресурса;
- `TranslatableListPage`, `TranslatableCreatePage` и `TranslatableEditPage` — для соответствующих страниц;
- `GordeevPro\StarterKit\Filament\Actions\ContentLocaleSwitcher::make()` — в действиях шапки страниц для переключения языка контента.

## Проверка работы

Сохраните русскую и английскую версии записи, затем прочитайте оба значения через `getTranslation()` и убедитесь, что редактирование одного языка не затрагивает переводы на остальных.

## Совместимость

Пакет проверен автономно на Filament 5.11.4, Laravel 13 и PHP 8.4+. Он не требует установки Gordeev Starter Kit целиком и сохраняет пространство имён `GordeevPro\StarterKit` для совместимости с существующими интеграциями.

## Поддержка проекта

Пакет распространяется бесплатно под лицензией Apache 2.0. Если он экономит время вашей команде в продакшене, поддержать выпуск обновлений совместимости и развитие документации можно на Boosty:

[![Поддержать на Boosty](https://img.shields.io/badge/%D0%9F%D0%BE%D0%B4%D0%B4%D0%B5%D1%80%D0%B6%D0%B0%D1%82%D1%8C_%D0%BD%D0%B0-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Лицензия Apache-2.0](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
