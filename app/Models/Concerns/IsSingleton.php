<?php

namespace App\Models\Concerns;

trait IsSingleton
{
    /**
     * The single CMS row for this table (an unsaved instance if not seeded yet).
     */
    public static function current(): static
    {
        return static::query()->firstOrNew();
    }
}
