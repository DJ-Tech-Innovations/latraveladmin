<?php

use App\Models\Booking;
use App\Models\Package;

use function Pest\Laravel\postJson;

function validBookingPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Juan Dela Cruz',
        'email' => 'juan@example.com',
        'phone' => '+63 917 123 4567',
        'contactMethod' => 'Viber',
        'package' => 'boracay-getaway',
        'departureCity' => 'Manila',
        'tripType' => 'Round trip',
        'departureDate' => '2026-08-01',
        'returnDate' => '2026-08-04',
        'adults' => 2,
        'children' => 0,
        'infants' => 0,
        'budget' => '₱10,000 – ₱30,000',
        'hotel' => '4-star (Comfort)',
        'notes' => 'Anniversary trip',
    ], $overrides);
}

it('creates a booking and links a known package', function () {
    Package::factory()->create(['id' => 'boracay-getaway']);

    postJson('/api/bookings', validBookingPayload())
        ->assertCreated()
        ->assertJsonPath('data.status', 'new');

    $booking = Booking::sole();
    expect($booking->package_id)->toBe('boracay-getaway')
        ->and($booking->package_label)->toBe('boracay-getaway')
        ->and($booking->departure_city)->toBe('Manila')
        ->and($booking->contact_method)->toBe('Viber');
});

it('stores a custom package label without linking', function () {
    postJson('/api/bookings', validBookingPayload(['package' => 'Somewhere custom']))
        ->assertCreated();

    $booking = Booking::sole();
    expect($booking->package_id)->toBeNull()
        ->and($booking->package_label)->toBe('Somewhere custom');
});

it('validates required fields', function () {
    postJson('/api/bookings', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone', 'package', 'departureCity', 'departureDate', 'adults']);
});

it('rejects a return date before the departure date', function () {
    postJson('/api/bookings', validBookingPayload(['returnDate' => '2026-07-01']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['returnDate']);
});

it('requires at least one adult', function () {
    postJson('/api/bookings', validBookingPayload(['adults' => 0]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['adults']);
});
