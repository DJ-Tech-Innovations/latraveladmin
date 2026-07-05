<?php

use App\Models\Package;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('New package')] class extends Component
{
    use WithFileUploads;

    public string $title = '';

    public string $slug = '';

    public bool $slugEdited = false;

    public string $location = '';

    public string $duration = '';

    public $price = '';

    public string $description = '';

    /** @var array<int, string> */
    public array $highlights = [''];

    public bool $is_active = true;

    public $image = null;

    public function updatedTitle(): void
    {
        if (! $this->slugEdited) {
            $this->slug = Str::slug($this->title);
        }
    }

    public function updatedSlug(): void
    {
        $this->slugEdited = true;
        $this->slug = Str::slug($this->slug);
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

    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:packages,id'],
            'location' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'highlights' => ['array'],
            'highlights.*' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $package = Package::create([
            'id' => $validated['slug'],
            'title' => $validated['title'],
            'location' => $validated['location'],
            'duration' => $validated['duration'],
            'price' => (int) $validated['price'],
            'description' => $validated['description'],
            'highlights' => array_values(array_filter(array_map('trim', $this->highlights))),
            'is_active' => $this->is_active,
            'sort_order' => (int) Package::query()->max('sort_order') + 1,
        ]);

        if ($this->image) {
            $package->addMedia($this->image->getRealPath())
                ->usingFileName($this->image->getClientOriginalName())
                ->toMediaCollection(Package::MEDIA_COLLECTION);
        }

        Flux::toast(__('Package created.'), variant: 'success');

        $this->redirectRoute('packages.index', navigate: true);
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col">
    <div class="mx-auto flex w-full max-w-2xl flex-1 flex-col gap-6">
        <div>
            <flux:heading size="xl">{{ __('New package') }}</flux:heading>
            <flux:text class="mt-1">{{ __('Create a tour package shown on the website.') }}</flux:text>
        </div>

        <form wire:submit="save" class="flex flex-col gap-6 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:input wire:model.live.debounce.300ms="title" :label="__('Title')" required />
            <flux:input wire:model.blur="slug" :label="__('Slug (URL id)')" :description="__('Auto-generated from the title. Used as the package id in the API.')" required />

            <div class="grid gap-6 md:grid-cols-2">
                <flux:input wire:model="location" :label="__('Location')" required />
                <flux:input wire:model="duration" :label="__('Duration')" placeholder="3 Days / 2 Nights" required />
            </div>

            <flux:input wire:model="price" type="number" min="0" step="1" :label="__('Price (₱, whole pesos)')" required />
            <flux:textarea wire:model="description" :label="__('Description')" rows="4" required />

            <flux:field>
                <flux:label>{{ __('Highlights') }}</flux:label>
                <div class="flex flex-col gap-2">
                    @foreach ($highlights as $index => $highlight)
                        <div class="flex items-center gap-2" wire:key="highlight-{{ $index }}">
                            <flux:input wire:model="highlights.{{ $index }}" placeholder="{{ __('e.g. Island hopping tour') }}" class="flex-1" />
                            <flux:button type="button" size="sm" variant="ghost" icon="x-mark" wire:click="removeHighlight({{ $index }})" />
                        </div>
                    @endforeach
                </div>
                <flux:button type="button" size="sm" variant="subtle" icon="plus" wire:click="addHighlight" class="mt-2 self-start">{{ __('Add highlight') }}</flux:button>
                <flux:error name="highlights" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Image') }}</flux:label>
                <input type="file" wire:model="image" accept="image/*" class="block w-full text-sm text-zinc-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-950 dark:file:text-indigo-300" />
                <flux:error name="image" />
                @if ($image)
                    <img src="{{ $image->temporaryUrl() }}" alt="" class="mt-3 h-32 rounded-lg object-cover" />
                @endif
            </flux:field>

            <flux:switch wire:model="is_active" :label="__('Active (visible on the website)')" />

            <div class="flex items-center justify-end gap-3">
                <flux:button :href="route('packages.index')" wire:navigate variant="ghost">{{ __('Cancel') }}</flux:button>
                <flux:button type="submit" variant="primary">{{ __('Create package') }}</flux:button>
            </div>
        </form>
    </div>
</div>
