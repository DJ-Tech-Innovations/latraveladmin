<?php

namespace App\Models;

use App\Models\Concerns\BustsCmsCache;
use App\Models\Concerns\HasCmsMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

class HomeDestination extends Model implements HasMedia
{
    use BustsCmsCache, HasCmsMedia;

    protected $table = 'home_destinations';

    protected $fillable = ['name', 'image', 'tours_count', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'tours_count' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function cmsMediaFields(): array
    {
        return ['image'];
    }
}
