<?php

namespace App\Models;

use App\Models\Concerns\BustsCmsCache;
use Illuminate\Database\Eloquent\Model;

class HomeFeature extends Model
{
    use BustsCmsCache;

    protected $table = 'home_features';

    protected $fillable = ['icon', 'title', 'text', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
