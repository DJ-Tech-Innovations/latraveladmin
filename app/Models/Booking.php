<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $contact_method
 * @property string|null $package_id
 * @property string $package_label
 * @property string $departure_city
 * @property string $trip_type
 * @property Carbon $departure_date
 * @property Carbon|null $return_date
 * @property int $adults
 * @property int $children
 * @property int $infants
 * @property string $budget
 * @property string $hotel
 * @property string|null $notes
 * @property BookingStatus $status
 */
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => 'new',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'contact_method',
        'package_id',
        'package_label',
        'departure_city',
        'trip_type',
        'departure_date',
        'return_date',
        'adults',
        'children',
        'infants',
        'budget',
        'hotel',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'return_date' => 'date',
            'adults' => 'integer',
            'children' => 'integer',
            'infants' => 'integer',
            'status' => BookingStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Package, $this>
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
