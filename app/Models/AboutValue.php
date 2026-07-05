<?php

namespace App\Models;

use App\Models\Concerns\BustsCmsCache;
use Illuminate\Database\Eloquent\Model;

class AboutValue extends Model
{
    use BustsCmsCache;

    protected $table = 'about_values';

    protected $fillable = ['icon', 'title', 'text', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
