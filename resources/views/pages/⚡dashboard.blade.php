<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Package;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Dashboard')] class extends Component
{
    public function render()
    {
        return $this->view()->with([
            'activePackages' => Package::query()->where('is_active', true)->count(),
            'bookingsThisMonth' => Booking::query()
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->count(),
            'newBookingsCount' => Booking::query()->where('status', BookingStatus::New)->count(),
            'latestNewBookings' => Booking::query()
                ->where('status', BookingStatus::New)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        <flux:heading size="xl">{{ __('Dashboard') }}</flux:heading>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:text class="text-sm">{{ __('Active packages') }}</flux:text>
                <flux:heading size="xl" class="mt-2 text-indigo-600 dark:text-indigo-400">{{ $activePackages }}</flux:heading>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:text class="text-sm">{{ __('Bookings this month') }}</flux:text>
                <flux:heading size="xl" class="mt-2 text-emerald-600 dark:text-emerald-400">{{ $bookingsThisMonth }}</flux:heading>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:text class="text-sm">{{ __('New bookings') }}</flux:text>
                <flux:heading size="xl" class="mt-2 text-blue-600 dark:text-blue-400">{{ $newBookingsCount }}</flux:heading>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center justify-between border-b border-zinc-200 px-6 py-4 dark:border-zinc-700">
                <flux:heading size="lg">{{ __('Latest new bookings') }}</flux:heading>
                @can('view bookings')
                    <flux:button :href="route('bookings.index')" wire:navigate size="sm" variant="ghost">{{ __('View all') }}</flux:button>
                @endcan
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-zinc-200 text-left text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                            <th class="px-6 py-3 font-medium">{{ __('Name') }}</th>
                            <th class="px-6 py-3 font-medium">{{ __('Package') }}</th>
                            <th class="px-6 py-3 font-medium">{{ __('Departure') }}</th>
                            <th class="px-6 py-3 font-medium">{{ __('Received') }}</th>
                            <th class="px-6 py-3 font-medium">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestNewBookings as $booking)
                            <tr class="border-b border-zinc-100 last:border-0 dark:border-zinc-800">
                                <td class="px-6 py-3">
                                    @can('view bookings')
                                        <a href="{{ route('bookings.show', $booking) }}" wire:navigate class="font-medium text-indigo-600 hover:underline dark:text-indigo-400">{{ $booking->name }}</a>
                                    @else
                                        <span class="font-medium">{{ $booking->name }}</span>
                                    @endcan
                                </td>
                                <td class="px-6 py-3">{{ $booking->package_label }}</td>
                                <td class="px-6 py-3">{{ $booking->departure_date->toFormattedDateString() }}</td>
                                <td class="px-6 py-3">{{ $booking->created_at->diffForHumans() }}</td>
                                <td class="px-6 py-3">
                                    <flux:badge size="sm" :color="$booking->status->color()">{{ $booking->status->label() }}</flux:badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-zinc-500 dark:text-zinc-400">{{ __('No new bookings yet.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
