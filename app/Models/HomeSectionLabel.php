<?php

namespace App\Models;

use App\Models\Concerns\BustsCmsCache;
use App\Models\Concerns\IsSingleton;
use Illuminate\Database\Eloquent\Model;

class HomeSectionLabel extends Model
{
    use BustsCmsCache, IsSingleton;

    protected $table = 'home_section_labels';

    protected $fillable = ['destinations_headline', 'destinations_subheadline', 'why_us_headline', 'why_us_subheadline', 'why_us_body', 'featured_headline', 'featured_subheadline'];
}
