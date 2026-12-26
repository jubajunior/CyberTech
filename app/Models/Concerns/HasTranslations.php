<?php

namespace App\Models\Concerns;

trait HasTranslations
{
    public function translated(string $field, ?string $locale = null): string
    {
        $translations = $this->getAttribute('translations') ?? [];
        $locale ??= app()->getLocale();
        $value = data_get($translations, "{$field}.{$locale}");

        if (is_string($value)) {
            return $value;
        }

        $fallbackValue = data_get($translations, "{$field}.".config('app.fallback_locale'));

        if (is_string($fallbackValue)) {
            return $fallbackValue;
        }

        return (string) ($this->getAttribute($field) ?? '');
    }
}
