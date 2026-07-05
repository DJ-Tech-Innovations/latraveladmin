<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use App\Notifications\NewBookingReceived;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Permission;

class BookingController extends Controller
{
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $packageLabel = $validated['package'];
        $packageId = Package::query()->whereKey($packageLabel)->exists()
            ? $packageLabel
            : null;

        $booking = Booking::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'contact_method' => $validated['contactMethod'] ?? '',
            'package_id' => $packageId,
            'package_label' => $packageLabel,
            'departure_city' => $validated['departureCity'],
            'trip_type' => $validated['tripType'] ?? '',
            'departure_date' => $validated['departureDate'],
            'return_date' => $validated['returnDate'] ?? null,
            'adults' => $validated['adults'],
            'children' => $validated['children'] ?? 0,
            'infants' => $validated['infants'] ?? 0,
            'budget' => $validated['budget'] ?? '',
            'hotel' => $validated['hotel'] ?? '',
            'notes' => $validated['notes'] ?? null,
        ]);

        if (Permission::query()->where('name', 'view bookings')->exists()) {
            $admins = User::query()->permission('view bookings')->get();
            Notification::send($admins, new NewBookingReceived($booking));
        }

        return response()->json([
            'data' => [
                'id' => $booking->id,
                'status' => $booking->status->value,
            ],
        ], 201);
    }
}
