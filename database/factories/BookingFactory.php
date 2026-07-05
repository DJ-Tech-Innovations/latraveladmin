<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'contact_method' => 'Viber',
            'package_id' => null,
            'package_label' => fake()->words(3, true),
            'departure_city' => 'Manila',
            'trip_type' => 'Round trip',
            'departure_date' => now()->addMonth()->toDateString(),
            'return_date' => now()->addMonth()->addDays(3)->toDateString(),
            'adults' => 2,
            'children' => 0,
            'infants' => 0,
            'budget' => '₱10,000 – ₱30,000',
            'hotel' => '4-star (Comfort)',
            'notes' => null,
            'status' => BookingStatus::New,
        ];
    }
}
