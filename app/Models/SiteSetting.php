<?php

namespace App\Models;

use App\Models\Concerns\BustsCmsCache;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property string $key
 * @property string $value
 */
class SiteSetting extends Model implements HasMedia
{
    use BustsCmsCache, InteractsWithMedia;

    public const string LOGO_COLLECTION = 'site_logo';

    protected $fillable = ['key', 'value'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::LOGO_COLLECTION)->singleFile();
    }

    public static function get(string $key, string $default = ''): string
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    public static function set(string $key, string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * The setting row the logo media is attached to.
     */
    public static function logoHolder(): static
    {
        return static::query()->firstOrCreate(['key' => 'logo_url'], ['value' => '/logo.png']);
    }

    /**
     * Public URL of the uploaded logo, or null when none was uploaded.
     */
    public static function logoMediaUrl(): ?string
    {
        return static::logoHolder()->getFirstMedia(self::LOGO_COLLECTION)?->getFullUrl();
    }
}
