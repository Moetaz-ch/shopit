<?php

namespace App\Models\Concerns;

trait Translatable
{
    /** Value of {field}_{locale}, falling back to French when empty. */
    public function tr(string $field): string
    {
        return (string) ($this->{$field.'_'.app()->getLocale()} ?: $this->{$field.'_fr'});
    }
}
