<?php

namespace GordeevPro\StarterKit\Filament\Translations;

use Filament\Support\Contracts\TranslatableContentDriver;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

use function Filament\Support\generate_search_column_expression;
use function Filament\Support\generate_search_term_expression;

class ContentDriver implements TranslatableContentDriver
{
    public function __construct(protected string $activeLocale) {}

    public function isAttributeTranslatable(string $model, string $attribute): bool
    {
        $instance = app($model);

        return method_exists($instance, 'isTranslatableAttribute') && $instance->isTranslatableAttribute($attribute);
    }

    public function getRecordAttributesToArray(Model $record): array
    {
        $attributes = $record->attributesToArray();

        if (! method_exists($record, 'getTranslatableAttributes')) {
            return $attributes;
        }

        foreach ($record->getTranslatableAttributes() as $attribute) {
            $attributes[$attribute] = $record->getTranslation($attribute, $this->activeLocale, false);
        }

        return $attributes;
    }

    public function makeRecord(string $model, array $data): Model
    {
        return $this->fillRecord(new $model, $data);
    }

    public function setRecordLocale(Model $record): Model
    {
        return method_exists($record, 'setLocale') ? $record->setLocale($this->activeLocale) : $record;
    }

    public function updateRecord(Model $record, array $data): Model
    {
        $this->fillRecord($record, $data)->save();

        return $record;
    }

    public function applySearchConstraintToQuery(Builder $query, string $column, string $search, string $whereClause, ?bool $isSearchForcedCaseInsensitive = null): Builder
    {
        $connection = $query->getConnection();
        $isSearchForcedCaseInsensitive ??= true;

        $localizedColumn = match ($connection->getDriverName()) {
            'pgsql' => "{$column}->>'{$this->activeLocale}'",
            default => "json_extract({$column}, '$.\"{$this->activeLocale}\"')",
        };

        return $query->{$whereClause}(
            generate_search_column_expression($localizedColumn, $isSearchForcedCaseInsensitive, $connection),
            'like',
            '%'.generate_search_term_expression($search, $isSearchForcedCaseInsensitive, $connection).'%',
        );
    }

    protected function fillRecord(Model $record, array $data): Model
    {
        if (! method_exists($record, 'getTranslatableAttributes')) {
            return $record->fill($data);
        }

        $record->setLocale($this->activeLocale);

        $translatable = $record->getTranslatableAttributes();
        $record->fill(Arr::except($data, $translatable));

        foreach (Arr::only($data, $translatable) as $attribute => $value) {
            $record->setTranslation($attribute, $this->activeLocale, $value);
        }

        return $record;
    }
}
