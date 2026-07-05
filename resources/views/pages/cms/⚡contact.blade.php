<?php

use App\Models\ContactPage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Contact Page')] class extends Component
{
    use WithFileUploads;

    /** @var array<string, string> */
    public array $page = [];

    public $heroBgUpload = null;

    public ?string $heroBgMediaUrl = null;

    public function mount(): void
    {
        $this->page = array_map(fn ($value) => $value ?? '', ContactPage::current()->only([
            'hero_headline', 'hero_subtext', 'hero_bg_image', 'address', 'phone', 'email',
            'map_embed_url', 'form_headline', 'form_subtext',
        ]));

        $this->heroBgMediaUrl = ContactPage::current()->mediaUrl('hero_bg_image');
    }

    public function updatedHeroBgUpload(): void
    {
        $this->validate(['heroBgUpload' => ['image', 'max:5120']]);

        $page = ContactPage::query()->updateOrCreate(['id' => ContactPage::current()->id], $this->page);
        $page->addMedia($this->heroBgUpload->getRealPath())
            ->usingFileName($this->heroBgUpload->getClientOriginalName())
            ->toMediaCollection('hero_bg_image');
        $page->touch();

        $this->heroBgMediaUrl = $page->mediaUrl('hero_bg_image');
        $this->heroBgUpload = null;
    }

    public function removeHeroBg(): void
    {
        $page = ContactPage::current();
        $page->clearMediaCollection('hero_bg_image');
        $page->touch();
        $this->heroBgMediaUrl = null;
    }

    public function save(): void
    {
        $this->validate(['page.email' => ['nullable', 'email', 'max:255']]);

        ContactPage::query()->updateOrCreate(['id' => ContactPage::current()->id], $this->page);

        Flux::toast(__('Contact page saved.'), variant: 'success');
    }
}; ?>

<div class="mx-auto flex w-full max-w-2xl flex-1 flex-col gap-6">
    <div>
        <flux:heading size="xl">{{ __('Contact Page') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Content for the Contact Us page.') }}</flux:text>
    </div>

    <form wire:submit="save" class="flex flex-col gap-8">
        <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg">{{ __('Hero') }}</flux:heading>
            <flux:input wire:model="page.hero_headline" :label="__('Headline')" />
            <flux:textarea wire:model="page.hero_subtext" :label="__('Subtext')" rows="2" />
            <flux:field>
                <flux:label>{{ __('Background image') }}</flux:label>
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
        </div>

        <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg">{{ __('Contact info') }}</flux:heading>
            <flux:text class="text-sm">{{ __('Shown on the contact page. The footer uses Site Settings — keep them in sync if needed.') }}</flux:text>
            <flux:input wire:model="page.address" :label="__('Address')" />
            <div class="grid gap-4 md:grid-cols-2">
                <flux:input wire:model="page.phone" :label="__('Phone')" />
                <flux:input wire:model="page.email" :label="__('Email')" type="email" />
            </div>
            <flux:textarea wire:model="page.map_embed_url" :label="__('Map embed URL')" rows="2" :description="__('Paste a Google Maps embed URL')" />
        </div>

        <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg">{{ __('Form section') }}</flux:heading>
            <flux:input wire:model="page.form_headline" :label="__('Headline')" />
            <flux:input wire:model="page.form_subtext" :label="__('Subtext')" />
        </div>

        <div class="flex justify-end">
            <flux:button type="submit" variant="primary">{{ __('Save contact page') }}</flux:button>
        </div>
    </form>
</div>
