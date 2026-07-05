<?php

use App\Models\HomeCta;
use App\Models\HomeDestination;
use App\Models\HomeFeature;
use App\Models\HomeHero;
use App\Models\HomeSectionLabel;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Home Page')] class extends Component
{
    use WithFileUploads;

    public string $tab = 'hero';

    /** @var array<string, string> */
    public array $hero = [];

    public $heroBgUpload = null;

    public ?string $heroBgMediaUrl = null;

    /** @var array<string, string> */
    public array $labels = [];

    /** @var array<int, array<string, mixed>> */
    public array $destinations = [];

    /** @var array<int, array<string, mixed>> */
    public array $features = [];

    /** @var array<string, string> */
    public array $cta = [];

    public $ctaBgUpload = null;

    public ?string $ctaBgMediaUrl = null;

    /** @var array<int, mixed> */
    public array $destinationUploads = [];

    public const array FEATURE_ICONS = ['ShieldCheck', 'Wallet', 'Headphones', 'Compass'];

    public function mount(): void
    {
        $this->hero = HomeHero::current()->only([
            'badge_text', 'headline', 'subheadline', 'bg_image',
            'primary_cta_label', 'primary_cta_url', 'secondary_cta_label', 'secondary_cta_url',
        ]);
        $this->labels = HomeSectionLabel::current()->only([
            'destinations_headline', 'destinations_subheadline', 'why_us_headline',
            'why_us_subheadline', 'why_us_body', 'featured_headline', 'featured_subheadline',
        ]);
        $this->cta = HomeCta::current()->only([
            'headline', 'subheadline', 'bg_image', 'button_label', 'button_url',
        ]);
        $this->hero = array_map(fn ($value) => $value ?? '', $this->hero);
        $this->labels = array_map(fn ($value) => $value ?? '', $this->labels);
        $this->cta = array_map(fn ($value) => $value ?? '', $this->cta);

        $this->heroBgMediaUrl = HomeHero::current()->mediaUrl('bg_image');
        $this->ctaBgMediaUrl = HomeCta::current()->mediaUrl('bg_image');

        $this->destinations = HomeDestination::query()->orderBy('sort_order')->get()
            ->map(fn (HomeDestination $destination) => [
                ...$destination->only(['id', 'name', 'image', 'tours_count', 'sort_order', 'is_active']),
                'media_url' => $destination->mediaUrl('image'),
            ])
            ->all();
        $this->features = HomeFeature::query()->orderBy('sort_order')->get()
            ->map(fn (HomeFeature $feature) => $feature->only(['id', 'icon', 'title', 'text', 'sort_order', 'is_active']))
            ->all();
    }

    public function updatedHeroBgUpload(): void
    {
        $this->validate(['heroBgUpload' => ['image', 'max:5120']]);

        $hero = HomeHero::query()->updateOrCreate(['id' => HomeHero::current()->id], $this->hero);
        $hero->addMedia($this->heroBgUpload->getRealPath())
            ->usingFileName($this->heroBgUpload->getClientOriginalName())
            ->toMediaCollection('bg_image');
        $hero->touch();

        $this->heroBgMediaUrl = $hero->mediaUrl('bg_image');
        $this->heroBgUpload = null;
    }

    public function removeHeroBg(): void
    {
        $hero = HomeHero::current();
        $hero->clearMediaCollection('bg_image');
        $hero->touch();
        $this->heroBgMediaUrl = null;
    }

    public function updatedCtaBgUpload(): void
    {
        $this->validate(['ctaBgUpload' => ['image', 'max:5120']]);

        $cta = HomeCta::query()->updateOrCreate(['id' => HomeCta::current()->id], $this->cta);
        $cta->addMedia($this->ctaBgUpload->getRealPath())
            ->usingFileName($this->ctaBgUpload->getClientOriginalName())
            ->toMediaCollection('bg_image');
        $cta->touch();

        $this->ctaBgMediaUrl = $cta->mediaUrl('bg_image');
        $this->ctaBgUpload = null;
    }

    public function removeCtaBg(): void
    {
        $cta = HomeCta::current();
        $cta->clearMediaCollection('bg_image');
        $cta->touch();
        $this->ctaBgMediaUrl = null;
    }

    public function updatedDestinationUploads($file, $key): void
    {
        $index = (int) $key;
        $this->validate(['destinationUploads.'.$index => ['image', 'max:5120']]);

        $row = $this->destinations[$index];
        $destination = HomeDestination::query()->updateOrCreate(['id' => $row['id']], [
            'name' => $row['name'] !== '' ? $row['name'] : __('Untitled'),
            'image' => $row['image'] ?? '',
            'tours_count' => (int) ($row['tours_count'] ?? 0),
            'sort_order' => $index + 1,
            'is_active' => (bool) $row['is_active'],
        ]);
        $destination->addMedia($file->getRealPath())
            ->usingFileName($file->getClientOriginalName())
            ->toMediaCollection('image');
        $destination->touch();

        $this->destinations[$index]['id'] = $destination->id;
        $this->destinations[$index]['media_url'] = $destination->mediaUrl('image');
        unset($this->destinationUploads[$index]);
    }

    public function removeDestinationImage(int $index): void
    {
        if ($id = $this->destinations[$index]['id'] ?? null) {
            $destination = HomeDestination::query()->findOrFail($id);
            $destination->clearMediaCollection('image');
            $destination->touch();
        }
        $this->destinations[$index]['media_url'] = null;
    }

    public function saveHero(): void
    {
        $this->validate(['hero.headline' => ['required', 'string', 'max:255']]);

        HomeHero::query()->updateOrCreate(['id' => HomeHero::current()->id], $this->hero);

        Flux::toast(__('Hero saved.'), variant: 'success');
    }

    public function saveLabels(): void
    {
        HomeSectionLabel::query()->updateOrCreate(['id' => HomeSectionLabel::current()->id], $this->labels);

        Flux::toast(__('Section labels saved.'), variant: 'success');
    }

    public function saveCta(): void
    {
        HomeCta::query()->updateOrCreate(['id' => HomeCta::current()->id], $this->cta);

        Flux::toast(__('CTA banner saved.'), variant: 'success');
    }

    public function addDestination(): void
    {
        $this->destinations[] = ['id' => null, 'name' => '', 'image' => '', 'tours_count' => 0, 'sort_order' => count($this->destinations) + 1, 'is_active' => true, 'media_url' => null];
    }

    public function removeDestination(int $index): void
    {
        if ($id = $this->destinations[$index]['id'] ?? null) {
            HomeDestination::query()->whereKey($id)->delete();
        }
        unset($this->destinations[$index]);
        $this->destinations = array_values($this->destinations);
    }

    public function saveDestinations(): void
    {
        $this->validate([
            'destinations.*.name' => ['required', 'string', 'max:255'],
            'destinations.*.tours_count' => ['required', 'integer', 'min:0'],
        ]);

        $this->saveLabels();

        foreach ($this->destinations as $index => $row) {
            $attributes = [
                'name' => $row['name'],
                'image' => $row['image'] ?? '',
                'tours_count' => (int) $row['tours_count'],
                'sort_order' => $index + 1,
                'is_active' => (bool) $row['is_active'],
            ];
            $destination = HomeDestination::query()->updateOrCreate(['id' => $row['id']], $attributes);
            $this->destinations[$index]['id'] = $destination->id;
            $this->destinations[$index]['sort_order'] = $index + 1;
        }

        Flux::toast(__('Destinations saved.'), variant: 'success');
    }

    public function moveDestination(int $index, int $direction): void
    {
        $target = $index + $direction;
        if (! isset($this->destinations[$target])) {
            return;
        }
        [$this->destinations[$index], $this->destinations[$target]] = [$this->destinations[$target], $this->destinations[$index]];
    }

    public function addFeature(): void
    {
        $this->features[] = ['id' => null, 'icon' => 'ShieldCheck', 'title' => '', 'text' => '', 'sort_order' => count($this->features) + 1, 'is_active' => true];
    }

    public function removeFeature(int $index): void
    {
        if ($id = $this->features[$index]['id'] ?? null) {
            HomeFeature::query()->whereKey($id)->delete();
        }
        unset($this->features[$index]);
        $this->features = array_values($this->features);
    }

    public function saveFeatures(): void
    {
        $this->validate([
            'features.*.title' => ['required', 'string', 'max:255'],
            'features.*.icon' => ['required', 'in:'.implode(',', self::FEATURE_ICONS)],
        ]);

        $this->saveLabels();

        foreach ($this->features as $index => $row) {
            $attributes = [
                'icon' => $row['icon'],
                'title' => $row['title'],
                'text' => $row['text'] ?? '',
                'sort_order' => $index + 1,
                'is_active' => (bool) $row['is_active'],
            ];
            $feature = HomeFeature::query()->updateOrCreate(['id' => $row['id']], $attributes);
            $this->features[$index]['id'] = $feature->id;
            $this->features[$index]['sort_order'] = $index + 1;
        }

        Flux::toast(__('Why Choose Us saved.'), variant: 'success');
    }
}; ?>

<div class="mx-auto flex w-full max-w-3xl flex-1 flex-col gap-6">
    <div>
        <flux:heading size="xl">{{ __('Home Page') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Every section of the website homepage.') }}</flux:text>
    </div>

    <div x-data="{ tab: 'hero' }" class="flex flex-col gap-6">
        <div class="flex gap-6 border-b border-zinc-200 dark:border-zinc-700">
            <button type="button" x-on:click="tab = 'hero'" :class="tab === 'hero' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'" class="border-b-2 px-1 pb-2 text-sm font-medium">{{ __('Hero') }}</button>
            <button type="button" x-on:click="tab = 'destinations'" :class="tab === 'destinations' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'" class="border-b-2 px-1 pb-2 text-sm font-medium">{{ __('Destinations') }}</button>
            <button type="button" x-on:click="tab = 'why-us'" :class="tab === 'why-us' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'" class="border-b-2 px-1 pb-2 text-sm font-medium">{{ __('Why Choose Us') }}</button>
            <button type="button" x-on:click="tab = 'featured'" :class="tab === 'featured' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'" class="border-b-2 px-1 pb-2 text-sm font-medium">{{ __('Featured Packages') }}</button>
            <button type="button" x-on:click="tab = 'cta'" :class="tab === 'cta' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'" class="border-b-2 px-1 pb-2 text-sm font-medium">{{ __('CTA Banner') }}</button>
        </div>

        <div x-show="tab === 'hero'" x-cloak>
            <form wire:submit="saveHero" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:input wire:model="hero.badge_text" :label="__('Badge text')" />
                <flux:input wire:model="hero.headline" :label="__('Headline')" required />
                <flux:textarea wire:model="hero.subheadline" :label="__('Subheadline')" rows="2" />
                <flux:field>
                    <flux:label>{{ __('Background image') }}</flux:label>
                    @if ($heroBgMediaUrl)
                        <div class="mb-2">
                            <img src="{{ $heroBgMediaUrl }}" alt="" class="h-28 w-full rounded-lg object-cover" />
                            <flux:button type="button" size="sm" variant="ghost" icon="trash" wire:click="removeHeroBg" wire:confirm="{{ __('Remove the uploaded image? The fallback URL will be used instead.') }}" class="mt-1">{{ __('Remove uploaded image') }}</flux:button>
                        </div>
                    @elseif ($hero['bg_image'])
                        <img src="{{ $hero['bg_image'] }}" alt="" class="mb-2 h-28 w-full rounded-lg object-cover" />
                    @endif
                    <input type="file" wire:model="heroBgUpload" accept="image/*" class="block text-sm text-zinc-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 dark:file:bg-indigo-950 dark:file:text-indigo-300" />
                    <flux:error name="heroBgUpload" />
                    <flux:input wire:model="hero.bg_image" :label="__('Fallback image URL')" placeholder="https://…" class="mt-2" />
                </flux:field>
                <div class="grid gap-4 md:grid-cols-2">
                    <flux:input wire:model="hero.primary_cta_label" :label="__('Primary CTA label')" />
                    <flux:input wire:model="hero.primary_cta_url" :label="__('Primary CTA URL')" />
                    <flux:input wire:model="hero.secondary_cta_label" :label="__('Secondary CTA label')" />
                    <flux:input wire:model="hero.secondary_cta_url" :label="__('Secondary CTA URL')" />
                </div>
                <div class="flex justify-end"><flux:button type="submit" variant="primary">{{ __('Save hero') }}</flux:button></div>
            </form>
        </div>

        <div x-show="tab === 'destinations'" x-cloak>
            <form wire:submit="saveDestinations" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="grid gap-4 md:grid-cols-2">
                    <flux:input wire:model="labels.destinations_headline" :label="__('Section headline')" />
                    <flux:input wire:model="labels.destinations_subheadline" :label="__('Section subheadline')" />
                </div>
                <flux:separator class="my-2" />
                @foreach ($destinations as $index => $destination)
                    <div class="flex flex-col gap-3 rounded-lg border border-zinc-200 p-4 dark:border-zinc-700" wire:key="destination-{{ $index }}">
                        <div class="flex items-center justify-between">
                            <flux:heading size="sm">{{ $destination['name'] ?: __('New destination') }}</flux:heading>
                            <div class="flex items-center gap-1">
                                <flux:button type="button" size="xs" variant="ghost" icon="chevron-up" wire:click="moveDestination({{ $index }}, -1)" />
                                <flux:button type="button" size="xs" variant="ghost" icon="chevron-down" wire:click="moveDestination({{ $index }}, 1)" />
                                <flux:button type="button" size="xs" variant="ghost" icon="trash" wire:click="removeDestination({{ $index }})" wire:confirm="{{ __('Remove this destination?') }}" />
                            </div>
                        </div>
                        <div class="grid gap-3 md:grid-cols-3">
                            <flux:input wire:model="destinations.{{ $index }}.name" :label="__('Name')" />
                            <flux:input wire:model="destinations.{{ $index }}.tours_count" type="number" min="0" :label="__('Tours count')" />
                            <flux:field>
                                <flux:label>{{ __('Active') }}</flux:label>
                                <flux:switch wire:model="destinations.{{ $index }}.is_active" />
                            </flux:field>
                        </div>
                        <div class="flex items-end gap-3">
                            @if ($destination['media_url'] ?? null)
                                <div class="flex flex-col items-start gap-1">
                                    <img src="{{ $destination['media_url'] }}" alt="" class="h-14 w-20 rounded-lg object-cover" />
                                    <flux:button type="button" size="xs" variant="ghost" icon="trash" wire:click="removeDestinationImage({{ $index }})">{{ __('Remove') }}</flux:button>
                                </div>
                            @endif
                            <flux:input wire:model="destinations.{{ $index }}.image" :label="__('Fallback image URL')" placeholder="https://…" class="flex-1" />
                        </div>
                        <input type="file" wire:model="destinationUploads.{{ $index }}" accept="image/*" class="block text-sm text-zinc-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 dark:file:bg-indigo-950 dark:file:text-indigo-300" />
                        <flux:error name="destinationUploads.{{ $index }}" />
                    </div>
                @endforeach
                <flux:button type="button" variant="subtle" icon="plus" wire:click="addDestination" class="self-start">{{ __('Add destination') }}</flux:button>
                <div class="flex justify-end"><flux:button type="submit" variant="primary">{{ __('Save destinations') }}</flux:button></div>
            </form>
        </div>

        <div x-show="tab === 'why-us'" x-cloak>
            <form wire:submit="saveFeatures" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="grid gap-4 md:grid-cols-2">
                    <flux:input wire:model="labels.why_us_headline" :label="__('Section headline')" />
                    <flux:input wire:model="labels.why_us_subheadline" :label="__('Section subheadline')" />
                </div>
                <flux:textarea wire:model="labels.why_us_body" :label="__('Section body')" rows="2" />
                <flux:separator class="my-2" />
                @foreach ($features as $index => $feature)
                    <div class="flex flex-col gap-3 rounded-lg border border-zinc-200 p-4 dark:border-zinc-700" wire:key="feature-{{ $index }}">
                        <div class="flex items-center justify-between">
                            <flux:heading size="sm">{{ $feature['title'] ?: __('New card') }}</flux:heading>
                            <flux:button type="button" size="xs" variant="ghost" icon="trash" wire:click="removeFeature({{ $index }})" wire:confirm="{{ __('Remove this card?') }}" />
                        </div>
                        <div class="grid gap-3 md:grid-cols-3">
                            <flux:select wire:model="features.{{ $index }}.icon" :label="__('Icon')">
                                @foreach (['ShieldCheck', 'Wallet', 'Headphones', 'Compass'] as $icon)
                                    <flux:select.option value="{{ $icon }}">{{ $icon }}</flux:select.option>
                                @endforeach
                            </flux:select>
                            <flux:input wire:model="features.{{ $index }}.title" :label="__('Title')" />
                            <flux:field>
                                <flux:label>{{ __('Active') }}</flux:label>
                                <flux:switch wire:model="features.{{ $index }}.is_active" />
                            </flux:field>
                        </div>
                        <flux:textarea wire:model="features.{{ $index }}.text" :label="__('Text')" rows="2" />
                    </div>
                @endforeach
                <flux:button type="button" variant="subtle" icon="plus" wire:click="addFeature" class="self-start">{{ __('Add card') }}</flux:button>
                <div class="flex justify-end"><flux:button type="submit" variant="primary">{{ __('Save section') }}</flux:button></div>
            </form>
        </div>

        <div x-show="tab === 'featured'" x-cloak>
            <form wire:submit="saveLabels" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:text>{{ __('The packages shown here come from the Packages section. Only the headings are editable.') }}</flux:text>
                <div class="grid gap-4 md:grid-cols-2">
                    <flux:input wire:model="labels.featured_headline" :label="__('Section headline')" />
                    <flux:input wire:model="labels.featured_subheadline" :label="__('Section subheadline')" />
                </div>
                <div class="flex justify-end"><flux:button type="submit" variant="primary">{{ __('Save headings') }}</flux:button></div>
            </form>
        </div>

        <div x-show="tab === 'cta'" x-cloak>
            <form wire:submit="saveCta" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:input wire:model="cta.headline" :label="__('Headline')" />
                <flux:textarea wire:model="cta.subheadline" :label="__('Subheadline')" rows="2" />
                <flux:field>
                    <flux:label>{{ __('Background image') }}</flux:label>
                    @if ($ctaBgMediaUrl)
                        <div class="mb-2">
                            <img src="{{ $ctaBgMediaUrl }}" alt="" class="h-28 w-full rounded-lg object-cover" />
                            <flux:button type="button" size="sm" variant="ghost" icon="trash" wire:click="removeCtaBg" wire:confirm="{{ __('Remove the uploaded image? The fallback URL will be used instead.') }}" class="mt-1">{{ __('Remove uploaded image') }}</flux:button>
                        </div>
                    @elseif ($cta['bg_image'])
                        <img src="{{ $cta['bg_image'] }}" alt="" class="mb-2 h-28 w-full rounded-lg object-cover" />
                    @endif
                    <input type="file" wire:model="ctaBgUpload" accept="image/*" class="block text-sm text-zinc-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 dark:file:bg-indigo-950 dark:file:text-indigo-300" />
                    <flux:error name="ctaBgUpload" />
                    <flux:input wire:model="cta.bg_image" :label="__('Fallback image URL')" placeholder="https://…" class="mt-2" />
                </flux:field>
                <div class="grid gap-4 md:grid-cols-2">
                    <flux:input wire:model="cta.button_label" :label="__('Button label')" />
                    <flux:input wire:model="cta.button_url" :label="__('Button URL')" />
                </div>
                <div class="flex justify-end"><flux:button type="submit" variant="primary">{{ __('Save banner') }}</flux:button></div>
            </form>
        </div>
    </div>
</div>
