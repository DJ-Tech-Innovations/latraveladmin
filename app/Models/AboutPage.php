<?php

namespace App\Models;

use App\Models\Concerns\BustsCmsCache;
use App\Models\Concerns\HasCmsMedia;
use App\Models\Concerns\IsSingleton;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

class AboutPage extends Model implements HasMedia
{
    use BustsCmsCache, HasCmsMedia, IsSingleton;

    protected $table = 'about_page';

    protected $fillable = ['hero_headline', 'hero_subtext', 'hero_bg_image', 'story_headline', 'story_subheadline', 'story_body', 'story_body_2', 'story_image', 'values_headline', 'values_subheadline', 'cta_headline', 'cta_subtext'];

    public function cmsMediaFields(): array
    {
        return ['hero_bg_image', 'story_image'];
    }
}
