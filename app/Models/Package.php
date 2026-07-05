<?php

namespace App\Models;

use Database\Factories\PackageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property string $id
 * @property string $title
 * @property string $location
 * @property string $duration
 * @property int $price
 * @property array<int, string>|null $highlights
 * @property bool $is_active
 * @property int $sort_order
 */
class Package extends Model implements HasMedia
{
    /** @use HasFactory<PackageFactory> */
    use HasFactory, InteractsWithMedia;

    public const string MEDIA_COLLECTION = 'package_images';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'title',
        'location',
        'duration',
        'price',
        'description',
        'highlights',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'highlights' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(self::MEDIA_COLLECTION);
    }

    /**
     * @return HasMany<Booking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function imageUrl(): ?string
    {
        $media = $this->getFirstMedia(self::MEDIA_COLLECTION);

        return $media?->getFullUrl();
    }
}
