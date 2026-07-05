<?php

use App\Models\AboutPage;
use App\Models\AboutStat;
use App\Models\AboutValue;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('About Page')] class extends Component
{
    use WithFileUploads;

    public string $tab = 'hero';

    /** @var array<string, string> */
    public array $page = [];

    /** @var array<int, array<string, mixed>> */
    public array $stats = [];

    /** @var array<int, array<string, mixed>> */
    public array $values = [];

    public $heroBgUpload = null;

    public ?string $heroBgMediaUrl = null;

    public $storyImageUpload = null;

    public ?string $storyImageMediaUrl = null;

    public const array VALUE_ICONS = ['Heart', 'Award', 'Users', 'Globe2'];

    public function mount(): void
    {
        $this->page = array_map(fn ($value) => $value ?? '', AboutPage::current()->only([
            'hero_headline', 'hero_subtext', 'hero_bg_image', 'story_headline', 'story_subheadline',
            'story_body', 'story_body_2', 'story_image', 'values_headline', 'values_subheadline',
            'cta_headline', 'cta_subtext',
        ]));

        $this->stats = AboutStat::query()->orderBy('sort_order')->get()
            ->map(fn (AboutStat $stat) => $stat->only(['id', 'value', 'label', 'sort_order', 'is_active']))
            ->all();
        $this->values = AboutValue::query()->orderBy('sort_order')->get()
            ->map(fn (AboutValue $value) => $value->only(['id', 'icon', 'title', 'text', 'sort_order', 'is_active']))
            ->all();

        $this->heroBgMediaUrl = AboutPage::current()->mediaUrl('hero_bg_image');
        $this->storyImageMediaUrl = AboutPage::current()->mediaUrl('story_image');
    }

    protected function persisted(): AboutPage
    {
        return AboutPage::query()->updateOrCreate(['id' => AboutPage::current()->id], $this->page);
    }

    public function updatedHeroBgUpload(): void
    {
        $this->validate(['heroBgUpload' => ['image', 'max:5120']]);

        $about = $this->persisted();
        $about->addMedia($this->heroBgUpload->getRealPath())
            ->usingFileName($this->heroBgUpload->getClientOriginalName())
            ->toMediaCollection('hero_bg_image');
        $about->touch();

        $this->heroBgMediaUrl = $about->mediaUrl('hero_bg_image');
        $this->heroBgUpload = null;
    }

    public function removeHeroBg(): void
    {
        $about = AboutPage::current();
        $about->clearMediaCollection('hero_bg_image');
        $about->touch();
        $this->heroBgMediaUrl = null;
    }

    public function updatedStoryImageUpload(): void
    {
        $this->validate(['storyImageUpload' => ['image', 'max:5120']]);

        $about = $this->persisted();
        $about->addMedia($this->storyImageUpload->getRealPath())
            ->usingFileName($this->storyImageUpload->getClientOriginalName())
            ->toMediaCollection('story_image');
        $about->touch();

        $this->storyImageMediaUrl = $about->mediaUrl('story_image');
        $this->storyImageUpload = null;
    }

    public function removeStoryImage(): void
    {
        $about = AboutPage::current();
        $about->clearMediaCollection('story_image');
        $about->touch();
        $this->storyImageMediaUrl = null;
    }

    public function savePage(): void
    {
        AboutPage::query()->updateOrCreate(['id' => AboutPage::current()->id], $this->page);

        Flux::toast(__('About page saved.'), variant: 'success');
    }

    public function addStat(): void
    {
        $this->stats[] = ['id' => null, 'value' => '', 'label' => '', 'sort_order' => count($this->stats) + 1, 'is_active' => true];
    }

    public function removeStat(int $index): void
    {
        if ($id = $this->stats[$index]['id'] ?? null) {
            AboutStat::query()->whereKey($id)->delete();
        }
        unset($this->stats[$index]);
        $this->stats = array_values($this->stats);
    }

    public function saveStats(): void
    {
        $this->validate([
            'stats.*.value' => ['required', 'string', 'max:255'],
            'stats.*.label' => ['required', 'string', 'max:255'],
        ]);

        foreach ($this->stats as $index => $row) {
            $stat = AboutStat::query()->updateOrCreate(['id' => $row['id']], [
                'value' => $row['value'],
                'label' => $row['label'],
                'sort_order' => $index + 1,
                'is_active' => (bool) $row['is_active'],
            ]);
            $this->stats[$index]['id'] = $stat->id;
        }

        Flux::toast(__('Stats saved.'), variant: 'success');
    }

    public function addValue(): void
    {
        $this->values[] = ['id' => null, 'icon' => 'Heart', 'title' => '', 'text' => '', 'sort_order' => count($this->values) + 1, 'is_active' => true];
    }

    public function removeValue(int $index): void
    {
        if ($id = $this->values[$index]['id'] ?? null) {
            AboutValue::query()->whereKey($id)->delete();
        }
        unset($this->values[$index]);
        $this->values = array_values($this->values);
    }

    public function saveValues(): void
    {
        $this->validate([
            'values.*.title' => ['required', 'string', 'max:255'],
            'values.*.icon' => ['required', 'in:'.implode(',', self::VALUE_ICONS)],
        ]);

        foreach ($this->values as $index => $row) {
            $value = AboutValue::query()->updateOrCreate(['id' => $row['id']], [
                'icon' => $row['icon'],
                'title' => $row['title'],
                'text' => $row['text'] ?? '',
                'sort_order' => $index + 1,
                'is_active' => (bool) $row['is_active'],
            ]);
            $this->values[$index]['id'] = $value->id;
        }

        Flux::toast(__('Values saved.'), variant: 'success');
    }
}; ?>

<div class="mx-auto flex w-full max-w-3xl flex-1 flex-col gap-6">
    <div>
        <flux:heading size="xl">{{ __('About Page') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Content for the About Us page.') }}</flux:text>
    </div>

    <div x-data="{ tab: 'hero' }" class="flex flex-col gap-6">
        <div class="flex gap-6 border-b border-zinc-200 dark:border-zinc-700">
            <button type="button" x-on:click="tab = 'hero'" :class="tab === 'hero' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'" class="border-b-2 px-1 pb-2 text-sm font-medium">{{ __('Hero') }}</button>
            <button type="button" x-on:click="tab = 'story'" :class="tab === 'story' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'" class="border-b-2 px-1 pb-2 text-sm font-medium">{{ __('Our Story') }}</button>
            <button type="button" x-on:click="tab = 'stats'" :class="tab === 'stats' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'" class="border-b-2 px-1 pb-2 text-sm font-medium">{{ __('Stats') }}</button>
            <button type="button" x-on:click="tab = 'values'" :class="tab === 'values' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'" class="border-b-2 px-1 pb-2 text-sm font-medium">{{ __('Values') }}</button>
            <button type="button" x-on:click="tab = 'cta'" :class="tab === 'cta' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'" class="border-b-2 px-1 pb-2 text-sm font-medium">{{ __('CTA') }}</button>
        </div>

        <div x-show="tab === 'hero'" x-cloak>
            <form wire:submit="savePage" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:input wire:model="page.hero_headline" :label="__('Headline')" />
                <flux:textarea wire:model="page.hero_subtext" :label="__('Subtext')" rows="3" />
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
                <div class="flex justify-end"><flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button></div>
            </form>
        </div>

        <div x-show="tab === 'story'" x-cloak>
            <form wire:submit="savePage" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="grid gap-4 md:grid-cols-2">
                    <flux:input wire:model="page.story_headline" :label="__('Headline')" />
                    <flux:input wire:model="page.story_subheadline" :label="__('Subheadline')" />
                </div>
                <flux:textarea wire:model="page.story_body" :label="__('Body paragraph 1')" rows="3" />
                <flux:textarea wire:model="page.story_body_2" :label="__('Body paragraph 2')" rows="3" />
                <flux:field>
                    <flux:label>{{ __('Story image') }}</flux:label>
                    @if ($storyImageMediaUrl)
                        <div class="mb-2">
                            <img src="{{ $storyImageMediaUrl }}" alt="" class="h-28 rounded-lg object-cover" />
                            <flux:button type="button" size="sm" variant="ghost" icon="trash" wire:click="removeStoryImage" wire:confirm="{{ __('Remove the uploaded image? The fallback URL will be used instead.') }}" class="mt-1">{{ __('Remove uploaded image') }}</flux:button>
                        </div>
                    @elseif ($page['story_image'])
                        <img src="{{ $page['story_image'] }}" alt="" class="mb-2 h-28 rounded-lg object-cover" />
                    @endif
                    <input type="file" wire:model="storyImageUpload" accept="image/*" class="block text-sm text-zinc-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 dark:file:bg-indigo-950 dark:file:text-indigo-300" />
                    <flux:error name="storyImageUpload" />
                    <flux:input wire:model="page.story_image" :label="__('Fallback image URL')" placeholder="https://…" class="mt-2" />
                </flux:field>
                <div class="flex justify-end"><flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button></div>
            </form>
        </div>

        <div x-show="tab === 'stats'" x-cloak>
            <form wire:submit="saveStats" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                @foreach ($stats as $index => $stat)
                    <div class="grid items-end gap-3 md:grid-cols-4" wire:key="stat-{{ $index }}">
                        <flux:input wire:model="stats.{{ $index }}.value" :label="__('Value')" placeholder="12+" />
                        <flux:input wire:model="stats.{{ $index }}.label" :label="__('Label')" placeholder="{{ __('Years of experience') }}" />
                        <flux:field>
                            <flux:label>{{ __('Active') }}</flux:label>
                            <flux:switch wire:model="stats.{{ $index }}.is_active" />
                        </flux:field>
                        <flux:button type="button" variant="ghost" icon="trash" wire:click="removeStat({{ $index }})" wire:confirm="{{ __('Remove this stat?') }}" class="justify-self-start" />
                    </div>
                @endforeach
                <flux:button type="button" variant="subtle" icon="plus" wire:click="addStat" class="self-start">{{ __('Add stat') }}</flux:button>
                <div class="flex justify-end"><flux:button type="submit" variant="primary">{{ __('Save stats') }}</flux:button></div>
            </form>
        </div>

        <div x-show="tab === 'values'" x-cloak>
            <form wire:submit="saveValues" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="grid gap-4 md:grid-cols-2">
                    <flux:input wire:model="page.values_headline" :label="__('Section headline')" />
                    <flux:input wire:model="page.values_subheadline" :label="__('Section subheadline')" />
                </div>
                <flux:separator class="my-2" />
                @foreach ($values as $index => $value)
                    <div class="flex flex-col gap-3 rounded-lg border border-zinc-200 p-4 dark:border-zinc-700" wire:key="value-{{ $index }}">
                        <div class="flex items-center justify-between">
                            <flux:heading size="sm">{{ $value['title'] ?: __('New value') }}</flux:heading>
                            <flux:button type="button" size="xs" variant="ghost" icon="trash" wire:click="removeValue({{ $index }})" wire:confirm="{{ __('Remove this value?') }}" />
                        </div>
                        <div class="grid gap-3 md:grid-cols-3">
                            <flux:select wire:model="values.{{ $index }}.icon" :label="__('Icon')">
                                @foreach (['Heart', 'Award', 'Users', 'Globe2'] as $icon)
                                    <flux:select.option value="{{ $icon }}">{{ $icon }}</flux:select.option>
                                @endforeach
                            </flux:select>
                            <flux:input wire:model="values.{{ $index }}.title" :label="__('Title')" />
                            <flux:field>
                                <flux:label>{{ __('Active') }}</flux:label>
                                <flux:switch wire:model="values.{{ $index }}.is_active" />
                            </flux:field>
                        </div>
                        <flux:textarea wire:model="values.{{ $index }}.text" :label="__('Text')" rows="2" />
                    </div>
                @endforeach
                <flux:button type="button" variant="subtle" icon="plus" wire:click="addValue" class="self-start">{{ __('Add value') }}</flux:button>
                <div class="flex justify-end">
                    <flux:button type="button" variant="ghost" wire:click="savePage">{{ __('Save headings') }}</flux:button>
                    <flux:button type="submit" variant="primary" class="ml-2">{{ __('Save values') }}</flux:button>
                </div>
            </form>
        </div>

        <div x-show="tab === 'cta'" x-cloak>
            <form wire:submit="savePage" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <flux:input wire:model="page.cta_headline" :label="__('Headline')" />
                <flux:textarea wire:model="page.cta_subtext" :label="__('Subtext')" rows="2" />
                <div class="flex justify-end"><flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button></div>
            </form>
        </div>
    </div>
</div>
