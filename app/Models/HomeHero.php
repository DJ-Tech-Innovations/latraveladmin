<?php

namespace App\Models;

use App\Models\Concerns\BustsCmsCache;
use App\Models\Concerns\HasCmsMedia;
use App\Models\Concerns\IsSingleton;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

class HomeHero extends Model implements HasMedia
{
    use BustsCmsCache, HasCmsMedia, IsSingleton;

    protected $table = 'home_hero';

    protected $fillable = ['badge_text', 'headline', 'subheadline', 'bg_image', 'primary_cta_label', 'primary_cta_url', 'secondary_cta_label', 'secondary_cta_url'];

    public function cmsMediaFields(): array
    {
        return ['bg_image'];
    }
}
