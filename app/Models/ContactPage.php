<?php

namespace App\Models;

use App\Models\Concerns\BustsCmsCache;
use App\Models\Concerns\HasCmsMedia;
use App\Models\Concerns\IsSingleton;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

class ContactPage extends Model implements HasMedia
{
    use BustsCmsCache, HasCmsMedia, IsSingleton;

    protected $table = 'contact_page';

    protected $fillable = ['hero_headline', 'hero_subtext', 'hero_bg_image', 'address', 'phone', 'email', 'map_embed_url', 'form_headline', 'form_subtext'];

    public function cmsMediaFields(): array
    {
        return ['hero_bg_image'];
    }
}
