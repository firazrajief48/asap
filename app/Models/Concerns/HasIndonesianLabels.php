<?php

namespace App\Models\Concerns;

trait HasIndonesianLabels
{
    protected function labelFor(?string $value, array $labels): ?string
    {
        return $value === null ? null : ($labels[$value] ?? $value);
    }
}