<?php

use App\Models\Package;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Edit package')] class extends Component
{
    use WithFileUploads;

    public Package $package;

    public string $title = '';

    public string $location = '';

    public string $duration = '';

    public $price = '';

    public string $description = '';

    /** @var array<int, string> */
    public array $highlights = [];

    public bool $is_active = true;

    public $image = null;

    public function mount(): void
    {
        $this->title = $this->package->title;
        $this->location = $this->package->location;
        $this->duration = $this->package->duration;
        $this->price = $this->package->price;
        $this->description = $this->package->description;
        $this->highlights = $this->package->highlights ?: [''];
        $this->is_active = $this->package->is_active;
    }

    public function addHighlight(): void
    {
        $this->highlights[] = '';
    }

    public function removeHighlight(int $index): void
    {
        unset($this->highlights[$index]);
        $this->highlights = array_values($this->highlights);
    }

    public function removeImage(): void
    {
        $this->package->clearMediaCollection(Package::MEDIA_COLLECTION);
    }

    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'highlights' => ['array'],
            'highlights.*' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $this->package->update([
            'title' => $validated['title'],
            'location' => $validated['location'],
            'duration' => $validated['duration'],
            'price' => (int) $validated['price'],
            'description' => $validated['description'],
            'highlights' => array_values(array_filter(array_map('trim', $this->highlights))),
            'is_active' => $this->is_active,
        ]);

        if ($this->image) {
            $this->package->clearMediaCollection(Package::MEDIA_COLLECTION);
            $this->package->addMedia($this->image->getRealPath())
                ->usingFileName($this->image->getClientOriginalName())
                ->toMediaCollection(Package::MEDIA_COLLECTION);
        }

        Flux::toast(__('Package updated.'), variant: 'success');

        $this->redirectRoute('packages.index', navigate: true);
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col">
    <div class="mx-auto flex w-full max-w-2xl flex-1 flex-col gap-6">
        <div>
            <flux:heading size="xl">{{ __('Edit package') }}</flux:heading>
            <flux:text class="mt-1">{{ $package->id }}</flux:text>
        </div>

        <form wire:submit="save" class="flex flex-col gap-6 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:input wire:model="title" :label="__('Title')" required />

            <div class="grid gap-6 md:grid-cols-2">
                <flux:input wire:model="location" :label="__('Location')" required />
                <flux:input wire:model="duration" :label="__('Duration')" required />
            </div>

            <flux:input wire:model="price" type="number" min="0" step="1" :label="__('Price (₱, whole pesos)')" required />
            <flux:textarea wire:model="description" :label="__('Description')" rows="4" required />

            <flux:field>
                <flux:label>{{ __('Highlights') }}</flux:label>
                <div class="flex flex-col gap-2">
                    @foreach ($highlights as $index => $highlight)
                        <div class="flex items-center gap-2" wire:key="highlight-{{ $index }}">
                            <flux:input wire:model="highlights.{{ $index }}" class="flex-1" />
                            <flux:button type="button" size="sm" variant="ghost" icon="x-mark" wire:click="removeHighlight({{ $index }})" />
                        </div>
                    @endforeach
                </div>
                <flux:button type="button" size="sm" variant="subtle" icon="plus" wire:click="addHighlight" class="mt-2 self-start">{{ __('Add highlight') }}</flux:button>
                <flux:error name="highlights" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Image') }}</flux:label>
                @if ($url = $package->imageUrl())
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ $url }}" alt="{{ $package->title }}" class="h-24 rounded-lg object-cover" />
                        <flux:button type="button" size="sm" variant="ghost" icon="trash" wire:click="removeImage" wire:confirm="{{ __('Remove current image?') }}">{{ __('Remove') }}</flux:button>
                    </div>
                @endif
                <input type="file" wire:model="image" accept="image/*" class="block w-full text-sm text-zinc-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-950 dark:file:text-indigo-300" />
                <flux:error name="image" />
                @if ($image)
                    <img src="{{ $image->temporaryUrl() }}" alt="" class="mt-3 h-32 rounded-lg object-cover" />
                @endif
            </flux:field>

            <flux:switch wire:model="is_active" :label="__('Active (visible on the website)')" />

            <div class="flex items-center justify-end gap-3">
                <flux:button :href="route('packages.index')" wire:navigate variant="ghost">{{ __('Cancel') }}</flux:button>
                <flux:button type="submit" variant="primary">{{ __('Save changes') }}</flux:button>
            </div>
        </form>
    </div>
</div>
