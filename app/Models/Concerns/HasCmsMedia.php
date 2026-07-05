<?php

namespace App\Models\Concerns;

use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * One single-file media collection per image field, named after the column.
 * The column value remains as a fallback URL when no media is uploaded.
 */
trait HasCmsMedia
{
    use InteractsWithMedia;

    /**
     * @return array<int, string> image columns backed by media collections
     */
    abstract public function cmsMediaFields(): array;

    public function registerMediaCollections(): void
    {
        foreach ($this->cmsMediaFields() as $field) {
            $this->addMediaCollection($field)->singleFile();
        }
    }

    public function mediaUrl(string $field): ?string
    {
        return $this->getFirstMedia($field)?->getFullUrl();
    }

    /**
     * Media URL when uploaded, otherwise the stored fallback URL.
     */
    public function imageOr(string $field): string
    {
        return $this->mediaUrl($field) ?? ($this->getAttribute($field) ?? '');
    }
}
