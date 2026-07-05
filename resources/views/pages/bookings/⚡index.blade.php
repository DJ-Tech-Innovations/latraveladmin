<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Bookings')] class extends Component
{
    use WithPagination;

    #[Url]
    public string $status = '';

    #[Url]
    public string $from = '';

    #[Url]
    public string $to = '';

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function updatedFrom(): void
    {
        $this->resetPage();
    }

    public function updatedTo(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $bookings = Booking::query()
            ->when($this->status !== '', fn ($query) => $query->where('status', $this->status))
            ->when($this->from !== '', fn ($query) => $query->whereDate('created_at', '>=', $this->from))
            ->when($this->to !== '', fn ($query) => $query->whereDate('created_at', '<=', $this->to))
            ->latest()
            ->paginate(15);

        return $this->view()->with([
            'bookings' => $bookings,
            'statuses' => BookingStatus::cases(),
        ]);
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        <div>
            <flux:heading size="xl">{{ __('Bookings') }}</flux:heading>
            <flux:text class="mt-1">{{ __('Booking requests submitted from the website.') }}</flux:text>
        </div>

        <div class="flex flex-wrap items-end gap-4">
            <flux:select wire:model.live="status" :label="__('Status')" class="w-44">
                <flux:select.option value="">{{ __('All statuses') }}</flux:select.option>
                @foreach ($statuses as $case)
                    <flux:select.option value="{{ $case->value }}">{{ $case->label() }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:input type="date" :label="__('From')" wire:model.live="from" class="w-44" />
            <flux:input type="date" :label="__('To')" wire:model.live="to" class="w-44" />
            @if ($status !== '' || $from !== '' || $to !== '')
                <flux:button variant="ghost" wire:click="$set('status', ''); $set('from', ''); $set('to', '')">{{ __('Clear') }}</flux:button>
            @endif
        </div>

        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 text-left text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                        <th class="px-4 py-3 font-medium">{{ __('Name') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Package') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Departure') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Travelers') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Received') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr class="border-b border-zinc-100 last:border-0 hover:bg-zinc-50 dark:border-zinc-800 dark:hover:bg-zinc-800/50" wire:key="booking-{{ $booking->id }}">
                            <td class="px-4 py-3">
                                <a href="{{ route('bookings.show', $booking) }}" wire:navigate class="font-medium text-indigo-600 hover:underline dark:text-indigo-400">{{ $booking->name }}</a>
                                <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $booking->email }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $booking->package_label }}</td>
                            <td class="px-4 py-3">{{ $booking->departure_city }} · {{ $booking->departure_date->format('M j, Y') }}</td>
                            <td class="px-4 py-3">{{ $booking->adults + $booking->children + $booking->infants }}</td>
                            <td class="px-4 py-3">{{ $booking->created_at->diffForHumans() }}</td>
                            <td class="px-4 py-3">
                                <flux:badge size="sm" :color="$booking->status->color()">{{ $booking->status->label() }}</flux:badge>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-zinc-500 dark:text-zinc-400">{{ __('No bookings found.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $bookings->links() }}
    </div>
</div>
