<?php

namespace App\Models\Concerns;

trait Translatable
{
    public function tr(string $field): string
    {
        if (app()->getLocale() === 'my') {
            $translated = $this->getAttribute($field.'_my');
            if (is_string($translated) && trim($translated) !== '') {
                return $translated;
            }
        }

        return (string) ($this->getAttribute($field) ?? '');
    }
}
