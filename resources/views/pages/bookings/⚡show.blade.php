<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Booking details')] class extends Component
{
    public Booking $booking;

    public string $status = '';

    public function mount(): void
    {
        $this->status = $this->booking->status->value;
    }

    public function updateStatus(): void
    {
        abort_unless(auth()->user()->can('update bookings'), 403);

        $this->validate([
            'status' => ['required', Illuminate\Validation\Rule::enum(BookingStatus::class)],
        ]);

        $this->booking->update(['status' => $this->status]);

        Flux::toast(__('Status updated.'), variant: 'success');
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col">
    <div class="mx-auto flex w-full max-w-3xl flex-1 flex-col gap-6">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">{{ $booking->name }}</flux:heading>
                <flux:text class="mt-1">{{ __('Booking #:id · received :when', ['id' => $booking->id, 'when' => $booking->created_at->diffForHumans()]) }}</flux:text>
            </div>
            <flux:badge :color="$booking->status->color()">{{ $booking->status->label() }}</flux:badge>
        </div>

        @can('update bookings')
            <div class="flex items-end gap-3 rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:select wire:model="status" :label="__('Status')" class="w-48">
                    @foreach (BookingStatus::cases() as $case)
                        <flux:select.option value="{{ $case->value }}">{{ $case->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:button variant="primary" wire:click="updateStatus">{{ __('Update status') }}</flux:button>
            </div>
        @endcan

        <div class="grid gap-6 md:grid-cols-2">
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="lg" class="mb-4">{{ __('Contact') }}</flux:heading>
                <dl class="space-y-3 text-sm">
                    <div><dt class="text-zinc-500 dark:text-zinc-400">{{ __('Email') }}</dt><dd class="font-medium">{{ $booking->email }}</dd></div>
                    <div><dt class="text-zinc-500 dark:text-zinc-400">{{ __('Phone') }}</dt><dd class="font-medium">{{ $booking->phone }}</dd></div>
                    <div><dt class="text-zinc-500 dark:text-zinc-400">{{ __('Preferred contact') }}</dt><dd class="font-medium">{{ $booking->contact_method ?: '—' }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="lg" class="mb-4">{{ __('Trip') }}</flux:heading>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Package') }}</dt>
                        <dd class="font-medium">
                            @if ($booking->package)
                                <a href="{{ route('packages.edit', $booking->package) }}" wire:navigate class="text-indigo-600 hover:underline dark:text-indigo-400">{{ $booking->package_label }}</a>
                            @else
                                {{ $booking->package_label }} <span class="text-xs text-zinc-500">({{ __('custom') }})</span>
                            @endif
                        </dd>
                    </div>
                    <div><dt class="text-zinc-500 dark:text-zinc-400">{{ __('Trip type') }}</dt><dd class="font-medium">{{ $booking->trip_type ?: '—' }}</dd></div>
                    <div><dt class="text-zinc-500 dark:text-zinc-400">{{ __('Departure') }}</dt><dd class="font-medium">{{ $booking->departure_city }} · {{ $booking->departure_date->format('M j, Y') }}</dd></div>
                    <div><dt class="text-zinc-500 dark:text-zinc-400">{{ __('Return') }}</dt><dd class="font-medium">{{ $booking->return_date?->format('M j, Y') ?? '—' }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="lg" class="mb-4">{{ __('Travelers') }}</flux:heading>
                <dl class="space-y-3 text-sm">
                    <div><dt class="text-zinc-500 dark:text-zinc-400">{{ __('Adults') }}</dt><dd class="font-medium">{{ $booking->adults }}</dd></div>
                    <div><dt class="text-zinc-500 dark:text-zinc-400">{{ __('Children') }}</dt><dd class="font-medium">{{ $booking->children }}</dd></div>
                    <div><dt class="text-zinc-500 dark:text-zinc-400">{{ __('Infants') }}</dt><dd class="font-medium">{{ $booking->infants }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="lg" class="mb-4">{{ __('Preferences') }}</flux:heading>
                <dl class="space-y-3 text-sm">
                    <div><dt class="text-zinc-500 dark:text-zinc-400">{{ __('Budget') }}</dt><dd class="font-medium">{{ $booking->budget ?: '—' }}</dd></div>
                    <div><dt class="text-zinc-500 dark:text-zinc-400">{{ __('Hotel') }}</dt><dd class="font-medium">{{ $booking->hotel ?: '—' }}</dd></div>
                </dl>
            </div>
        </div>

        @if ($booking->notes)
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="lg" class="mb-2">{{ __('Notes') }}</flux:heading>
                <flux:text>{{ $booking->notes }}</flux:text>
            </div>
        @endif

        <div>
            <flux:button :href="route('bookings.index')" wire:navigate variant="ghost" icon="arrow-left">{{ __('Back to bookings') }}</flux:button>
        </div>
    </div>
</div>
