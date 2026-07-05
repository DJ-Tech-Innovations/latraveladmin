<?php

use App\Models\Package;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Packages')] class extends Component
{
    public function toggleActive(string $id): void
    {
        $package = Package::query()->findOrFail($id);
        $package->update(['is_active' => ! $package->is_active]);
    }

    public function deletePackage(string $id): void
    {
        Package::query()->findOrFail($id)->delete();

        Flux::toast(__('Package deleted.'), variant: 'success');
    }

    /**
     * Persist a new drag & drop order of package ids.
     *
     * @param  array<int, string>  $orderedIds
     */
    public function reorder(array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            Package::query()->whereKey($id)->update(['sort_order' => $index]);
        }
    }

    public function render()
    {
        return $this->view()->with([
            'packages' => Package::query()->orderBy('sort_order')->with('media')->get(),
        ]);
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">{{ __('Packages') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Drag rows to change the order shown on the website.') }}</flux:text>
            </div>
            <flux:button :href="route('packages.create')" wire:navigate variant="primary" icon="plus">{{ __('New package') }}</flux:button>
        </div>

        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 text-left text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                        <th class="w-10 px-4 py-3"></th>
                        <th class="px-4 py-3 font-medium">{{ __('Package') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Location') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Duration') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Price') }}</th>
                        <th class="px-4 py-3 font-medium">{{ __('Active') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody
                    x-data="{
                        dragging: null,
                        onDrop() {
                            const ids = Array.from($el.querySelectorAll('[data-package-id]')).map(row => row.dataset.packageId);
                            $wire.reorder(ids);
                        },
                    }"
                >
                    @foreach ($packages as $package)
                        <tr
                            wire:key="package-{{ $package->id }}"
                            data-package-id="{{ $package->id }}"
                            draggable="true"
                            x-on:dragstart="dragging = $el; $el.classList.add('opacity-50')"
                            x-on:dragend="dragging?.classList.remove('opacity-50'); dragging = null; onDrop()"
                            x-on:dragover.prevent="
                                if (dragging && dragging !== $el) {
                                    const rect = $el.getBoundingClientRect();
                                    const after = $event.clientY > rect.top + rect.height / 2;
                                    $el.parentNode.insertBefore(dragging, after ? $el.nextSibling : $el);
                                }
                            "
                            class="border-b border-zinc-100 last:border-0 dark:border-zinc-800"
                        >
                            <td class="cursor-grab px-4 py-3 text-zinc-400 active:cursor-grabbing">
                                <flux:icon.bars-2 class="size-4" />
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($url = $package->imageUrl())
                                        <img src="{{ $url }}" alt="{{ $package->title }}" class="size-10 rounded-lg object-cover" />
                                    @else
                                        <div class="flex size-10 items-center justify-center rounded-lg bg-zinc-100 dark:bg-zinc-800">
                                            <flux:icon.photo class="size-5 text-zinc-400" />
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-medium">{{ $package->title }}</div>
                                        <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $package->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $package->location }}</td>
                            <td class="px-4 py-3">{{ $package->duration }}</td>
                            <td class="px-4 py-3 font-medium">₱{{ number_format($package->price) }}</td>
                            <td class="px-4 py-3">
                                <flux:switch :checked="$package->is_active" wire:click="toggleActive('{{ $package->id }}')" />
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <flux:button :href="route('packages.edit', $package)" wire:navigate size="sm" variant="ghost" icon="pencil-square" />
                                    <flux:button
                                        size="sm"
                                        variant="ghost"
                                        icon="trash"
                                        wire:click="deletePackage('{{ $package->id }}')"
                                        wire:confirm="{{ __('Delete this package? Bookings will keep their submitted label.') }}"
                                    />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
