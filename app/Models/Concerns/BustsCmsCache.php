<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Cache;

trait BustsCmsCache
{
    protected static function bootBustsCmsCache(): void
    {
        static::saved(fn () => Cache::forget('cms_data'));
        static::deleted(fn () => Cache::forget('cms_data'));
    }
}
