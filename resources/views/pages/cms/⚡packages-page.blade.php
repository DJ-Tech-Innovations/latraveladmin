<?php

use App\Models\PackagesPage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Packages Page')] class extends Component
{
    use WithFileUploads;

    /** @var array<string, string> */
    public array $page = [];

    public $heroBgUpload = null;

    public ?string $heroBgMediaUrl = null;

    public function mount(): void
    {
        $this->page = array_map(fn ($value) => $value ?? '', PackagesPage::current()->only([
            'hero_headline', 'hero_subtext', 'hero_bg_image',
        ]));

        $this->heroBgMediaUrl = PackagesPage::current()->mediaUrl('hero_bg_image');
    }

    public function updatedHeroBgUpload(): void
    {
        $this->validate(['heroBgUpload' => ['image', 'max:5120']]);

        $page = PackagesPage::query()->updateOrCreate(['id' => PackagesPage::current()->id], $this->page);
        $page->addMedia($this->heroBgUpload->getRealPath())
            ->usingFileName($this->heroBgUpload->getClientOriginalName())
            ->toMediaCollection('hero_bg_image');
        $page->touch();

        $this->heroBgMediaUrl = $page->mediaUrl('hero_bg_image');
        $this->heroBgUpload = null;
    }

    public function removeHeroBg(): void
    {
        $page = PackagesPage::current();
        $page->clearMediaCollection('hero_bg_image');
        $page->touch();
        $this->heroBgMediaUrl = null;
    }

    public function save(): void
    {
        PackagesPage::query()->updateOrCreate(['id' => PackagesPage::current()->id], $this->page);

        Flux::toast(__('Packages page saved.'), variant: 'success');
    }
}; ?>

<div class="mx-auto flex w-full max-w-2xl flex-1 flex-col gap-6">
    <div>
        <flux:heading size="xl">{{ __('Packages Page') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Hero section of the packages listing page.') }}</flux:text>
    </div>

    <form wire:submit="save" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
        <flux:input wire:model="page.hero_headline" :label="__('Hero headline')" />
        <flux:textarea wire:model="page.hero_subtext" :label="__('Hero subtext')" rows="2" />
        <flux:field>
            <flux:label>{{ __('Hero background image') }}</flux:label>
            @if ($heroBgMediaUrl)
                    <div class="mb-2">
                        <img src="{{ $heroBgMediaUrl }}" alt="" class="h-28 w-full rounded-lg object-cover" />
                        <flux:button type="button" size="sm" variant="ghost" icon="trash" wire:click="removeHeroBg" wire:confirm="{{ __('Remove the uploaded image? The fallback URL will be used instead.') }}" class="mt-1">{{ __('Remove uploaded image') }}</flux:button>
                    </div>
                @elseif ($page['hero_bg_image'])
                    <img src="{{ $page['hero_bg_image'] }}" alt="" class="mb-2 h-28 w-full rounded-lg object-cover" />
                @endif
                <input type="file" wire:model="heroBgUpload" accept="image/*" class="block text-sm text-zinc-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 dark:file:bg-indigo-950 dark:file:text-indigo-300" />
                <flux:error name="heroBgUpload" />
                <flux:input wire:model="page.hero_bg_image" :label="__('Fallback image URL')" placeholder="https://…" class="mt-2" />
        </flux:field>
        <div class="flex justify-end">
            <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
        </div>
    </form>
</div>
