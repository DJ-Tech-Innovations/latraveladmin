<?php

use App\Models\SiteSetting;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Site Settings')] class extends Component
{
    use WithFileUploads;

    /** @var array<string, string> */
    public array $settings = [];

    public $logoUpload = null;

    public ?string $logoMediaUrl = null;

    private const array KEYS = [
        'site_name', 'site_tagline', 'logo_url', 'footer_about', 'footer_address',
        'footer_phone', 'footer_email', 'social_facebook', 'social_instagram',
        'social_tiktok', 'nav_book_now_label',
    ];

    public function mount(): void
    {
        $stored = SiteSetting::query()->pluck('value', 'key');

        foreach (self::KEYS as $key) {
            $this->settings[$key] = $stored[$key] ?? '';
        }

        $this->logoMediaUrl = SiteSetting::logoMediaUrl();
    }

    public function updatedLogoUpload(): void
    {
        $this->validate(['logoUpload' => ['image', 'max:2048']]);

        $holder = SiteSetting::logoHolder();
        $holder->addMedia($this->logoUpload->getRealPath())
            ->usingFileName($this->logoUpload->getClientOriginalName())
            ->toMediaCollection(SiteSetting::LOGO_COLLECTION);
        $holder->touch();

        $this->logoMediaUrl = SiteSetting::logoMediaUrl();
        $this->settings['logo_url'] = $this->logoMediaUrl ?? $this->settings['logo_url'];
        $this->logoUpload = null;

        Flux::toast(__('Logo uploaded.'), variant: 'success');
    }

    public function removeLogo(): void
    {
        $holder = SiteSetting::logoHolder();
        $holder->clearMediaCollection(SiteSetting::LOGO_COLLECTION);
        $holder->touch();

        $this->logoMediaUrl = null;

        Flux::toast(__('Uploaded logo removed.'), variant: 'success');
    }

    public function save(): void
    {
        $this->validate([
            'settings.site_name' => ['required', 'string', 'max:255'],
            'settings.footer_email' => ['nullable', 'email', 'max:255'],
        ]);

        foreach ($this->settings as $key => $value) {
            SiteSetting::set($key, (string) $value);
        }

        Flux::toast(__('Site settings saved.'), variant: 'success');
    }
}; ?>

<div class="mx-auto flex w-full max-w-2xl flex-1 flex-col gap-6">
    <div>
        <flux:heading size="xl">{{ __('Site Settings') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Global website configuration — name, footer, and social links.') }}</flux:text>
    </div>

    <form wire:submit="save" class="flex flex-col gap-8">
        <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg">{{ __('General') }}</flux:heading>
            <flux:input wire:model="settings.site_name" :label="__('Site name')" required />
            <flux:input wire:model="settings.site_tagline" :label="__('Tagline')" />
            <flux:field>
                <flux:label>{{ __('Logo') }}</flux:label>
                <div class="flex items-center gap-4">
                    @if ($logoMediaUrl)
                        <img src="{{ $logoMediaUrl }}" alt="Logo" class="h-12 rounded bg-zinc-100 object-contain p-1 dark:bg-zinc-800" />
                        <flux:button type="button" size="sm" variant="ghost" icon="trash" wire:click="removeLogo" wire:confirm="{{ __('Remove the uploaded logo? The fallback URL below will be used instead.') }}">{{ __('Remove') }}</flux:button>
                    @elseif ($settings['logo_url'])
                        <img src="{{ $settings['logo_url'] }}" alt="Logo" class="h-12 rounded bg-zinc-100 object-contain p-1 dark:bg-zinc-800" />
                    @endif
                    <input type="file" wire:model="logoUpload" accept="image/*" class="block text-sm text-zinc-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-950 dark:file:text-indigo-300" />
                </div>
                <flux:description>{{ __('Uploads are stored in the media library and replace the previous logo automatically.') }}</flux:description>
                <flux:error name="logoUpload" />
                <flux:input wire:model="settings.logo_url" :label="__('Fallback logo URL (used when no logo is uploaded)')" class="mt-2" />
            </flux:field>
        </div>

        <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg">{{ __('Footer') }}</flux:heading>
            <flux:textarea wire:model="settings.footer_about" :label="__('About text')" rows="2" />
            <flux:input wire:model="settings.footer_address" :label="__('Address')" />
            <div class="grid gap-4 md:grid-cols-2">
                <flux:input wire:model="settings.footer_phone" :label="__('Phone')" />
                <flux:input wire:model="settings.footer_email" :label="__('Email')" type="email" />
            </div>
        </div>

        <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg">{{ __('Social links') }}</flux:heading>
            <flux:input wire:model="settings.social_facebook" :label="__('Facebook URL')" />
            <flux:input wire:model="settings.social_instagram" :label="__('Instagram URL')" />
            <flux:input wire:model="settings.social_tiktok" :label="__('TikTok URL')" />
        </div>

        <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg">{{ __('Navigation') }}</flux:heading>
            <flux:input wire:model="settings.nav_book_now_label" :label="__('“Book Now” button label')" />
        </div>

        <div class="flex justify-end">
            <flux:button type="submit" variant="primary">{{ __('Save settings') }}</flux:button>
        </div>
    </form>
</div>
