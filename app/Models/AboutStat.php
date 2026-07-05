<?php

namespace App\Models;

use App\Models\Concerns\BustsCmsCache;
use Illuminate\Database\Eloquent\Model;

class AboutStat extends Model
{
    use BustsCmsCache;

    protected $table = 'about_stats';

    protected $fillable = ['value', 'label', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
