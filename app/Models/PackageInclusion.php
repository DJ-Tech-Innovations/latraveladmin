<?php

namespace App\Models;

use App\Models\Concerns\BustsCmsCache;
use Illuminate\Database\Eloquent\Model;

class PackageInclusion extends Model
{
    use BustsCmsCache;

    protected $table = 'package_inclusions';

    protected $fillable = ['label', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
