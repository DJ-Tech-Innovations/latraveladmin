<?php

use App\Models\PackageInclusion;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Package Inclusions')] class extends Component
{
    /** @var array<int, array<string, mixed>> */
    public array $inclusions = [];

    public function mount(): void
    {
        $this->loadInclusions();
    }

    protected function loadInclusions(): void
    {
        $this->inclusions = PackageInclusion::query()->orderBy('sort_order')->get()
            ->map(fn (PackageInclusion $inclusion) => $inclusion->only(['id', 'label', 'sort_order', 'is_active']))
            ->all();
    }

    public function addInclusion(): void
    {
        $this->inclusions[] = ['id' => null, 'label' => '', 'sort_order' => count($this->inclusions) + 1, 'is_active' => true];
    }

    public function removeInclusion(int $index): void
    {
        if ($id = $this->inclusions[$index]['id'] ?? null) {
            PackageInclusion::query()->whereKey($id)->delete();
        }
        unset($this->inclusions[$index]);
        $this->inclusions = array_values($this->inclusions);
    }

    public function moveInclusion(int $index, int $direction): void
    {
        $target = $index + $direction;
        if (! isset($this->inclusions[$target])) {
            return;
        }
        [$this->inclusions[$index], $this->inclusions[$target]] = [$this->inclusions[$target], $this->inclusions[$index]];
    }

    public function save(): void
    {
        $this->validate(['inclusions.*.label' => ['required', 'string', 'max:255']]);

        foreach ($this->inclusions as $index => $row) {
            $inclusion = PackageInclusion::query()->updateOrCreate(['id' => $row['id']], [
                'label' => $row['label'],
                'sort_order' => $index + 1,
                'is_active' => (bool) $row['is_active'],
            ]);
            $this->inclusions[$index]['id'] = $inclusion->id;
        }

        Flux::toast(__('Inclusions saved.'), variant: 'success');
    }
}; ?>

<div class="mx-auto flex w-full max-w-2xl flex-1 flex-col gap-6">
    <div>
        <flux:heading size="xl">{{ __('Package Inclusions') }}</flux:heading>
        <flux:text class="mt-1">{{ __('The “What\'s Included” list shown on every package detail page.') }}</flux:text>
    </div>

    <form wire:submit="save" class="flex flex-col gap-3 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
        @foreach ($inclusions as $index => $inclusion)
            <div class="flex items-center gap-2" wire:key="inclusion-{{ $index }}">
                <div class="flex flex-col">
                    <flux:button type="button" size="xs" variant="ghost" icon="chevron-up" wire:click="moveInclusion({{ $index }}, -1)" />
                    <flux:button type="button" size="xs" variant="ghost" icon="chevron-down" wire:click="moveInclusion({{ $index }}, 1)" />
                </div>
                <flux:input wire:model="inclusions.{{ $index }}.label" class="flex-1" />
                <flux:switch wire:model="inclusions.{{ $index }}.is_active" />
                <flux:button type="button" size="sm" variant="ghost" icon="trash" wire:click="removeInclusion({{ $index }})" wire:confirm="{{ __('Remove this inclusion?') }}" />
            </div>
        @endforeach
        <flux:button type="button" variant="subtle" icon="plus" wire:click="addInclusion" class="mt-2 self-start">{{ __('Add inclusion') }}</flux:button>
        <div class="flex justify-end">
            <flux:button type="submit" variant="primary">{{ __('Save inclusions') }}</flux:button>
        </div>
    </form>
</div>
