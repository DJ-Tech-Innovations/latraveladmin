<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\AboutStat;
use App\Models\AboutValue;
use App\Models\ContactPage;
use App\Models\HomeCta;
use App\Models\HomeDestination;
use App\Models\HomeFeature;
use App\Models\HomeHero;
use App\Models\HomeSectionLabel;
use App\Models\PackageInclusion;
use App\Models\PackagesPage;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class CmsController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Cache::remember('cms_data', 300, fn (): array => [
            'site' => $this->buildSite(),
            'home' => $this->buildHome(),
            'about' => $this->buildAbout(),
            'contact' => $this->buildContact(),
            'packages' => $this->buildPackagesPage(),
            'packageInclusions' => $this->buildInclusions(),
        ]);

        return response()->json(['data' => $data]);
    }

    /**
     * @return array<string, string>
     */
    protected function buildSite(): array
    {
        $settings = SiteSetting::query()->pluck('value', 'key');

        return [
            'siteName' => $settings['site_name'] ?? '',
            'tagline' => $settings['site_tagline'] ?? '',
            'logoUrl' => SiteSetting::logoMediaUrl() ?? $settings['logo_url'] ?? '',
            'footerAbout' => $settings['footer_about'] ?? '',
            'footerAddress' => $settings['footer_address'] ?? '',
            'footerPhone' => $settings['footer_phone'] ?? '',
            'footerEmail' => $settings['footer_email'] ?? '',
            'socialFacebook' => $settings['social_facebook'] ?? '#',
            'socialInstagram' => $settings['social_instagram'] ?? '#',
            'socialTiktok' => $settings['social_tiktok'] ?? '#',
            'navBookNowLabel' => $settings['nav_book_now_label'] ?? 'Book Now',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildHome(): array
    {
        $hero = HomeHero::current();
        $labels = HomeSectionLabel::current();
        $cta = HomeCta::current();

        return [
            'hero' => [
                'badgeText' => $hero->badge_text ?? '',
                'headline' => $hero->headline ?? '',
                'subheadline' => $hero->subheadline ?? '',
                'bgImage' => $hero->imageOr('bg_image'),
                'primaryCtaLabel' => $hero->primary_cta_label ?? '',
                'primaryCtaUrl' => $hero->primary_cta_url ?? '',
                'secondaryCtaLabel' => $hero->secondary_cta_label ?? '',
                'secondaryCtaUrl' => $hero->secondary_cta_url ?? '',
            ],
            'destinationsHeadline' => $labels->destinations_headline ?? '',
            'destinationsSubheadline' => $labels->destinations_subheadline ?? '',
            'destinations' => HomeDestination::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (HomeDestination $destination): array => [
                    'id' => $destination->id,
                    'name' => $destination->name,
                    'image' => $destination->imageOr('image'),
                    'toursCount' => $destination->tours_count,
                    'sortOrder' => $destination->sort_order,
                ])
                ->all(),
            'whyUsHeadline' => $labels->why_us_headline ?? '',
            'whyUsSubheadline' => $labels->why_us_subheadline ?? '',
            'whyUsBody' => $labels->why_us_body ?? '',
            'features' => HomeFeature::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (HomeFeature $feature): array => [
                    'id' => $feature->id,
                    'icon' => $feature->icon,
                    'title' => $feature->title,
                    'text' => $feature->text,
                    'sortOrder' => $feature->sort_order,
                ])
                ->all(),
            'featuredHeadline' => $labels->featured_headline ?? '',
            'featuredSubheadline' => $labels->featured_subheadline ?? '',
            'cta' => [
                'headline' => $cta->headline ?? '',
                'subheadline' => $cta->subheadline ?? '',
                'bgImage' => $cta->imageOr('bg_image'),
                'buttonLabel' => $cta->button_label ?? '',
                'buttonUrl' => $cta->button_url ?? '',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildAbout(): array
    {
        $about = AboutPage::current();

        return [
            'heroHeadline' => $about->hero_headline ?? '',
            'heroSubtext' => $about->hero_subtext ?? '',
            'heroBgImage' => $about->imageOr('hero_bg_image'),
            'storyHeadline' => $about->story_headline ?? '',
            'storySubheadline' => $about->story_subheadline ?? '',
            'storyBody' => $about->story_body ?? '',
            'storyBody2' => $about->story_body_2 ?? '',
            'storyImage' => $about->imageOr('story_image'),
            'stats' => AboutStat::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (AboutStat $stat): array => [
                    'id' => $stat->id,
                    'value' => $stat->value,
                    'label' => $stat->label,
                    'sortOrder' => $stat->sort_order,
                ])
                ->all(),
            'valuesHeadline' => $about->values_headline ?? '',
            'valuesSubheadline' => $about->values_subheadline ?? '',
            'values' => AboutValue::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (AboutValue $value): array => [
                    'id' => $value->id,
                    'icon' => $value->icon,
                    'title' => $value->title,
                    'text' => $value->text,
                    'sortOrder' => $value->sort_order,
                ])
                ->all(),
            'ctaHeadline' => $about->cta_headline ?? '',
            'ctaSubtext' => $about->cta_subtext ?? '',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function buildContact(): array
    {
        $contact = ContactPage::current();

        return [
            'heroHeadline' => $contact->hero_headline ?? '',
            'heroSubtext' => $contact->hero_subtext ?? '',
            'heroBgImage' => $contact->imageOr('hero_bg_image'),
            'address' => $contact->address ?? '',
            'phone' => $contact->phone ?? '',
            'email' => $contact->email ?? '',
            'mapEmbedUrl' => $contact->map_embed_url ?? '',
            'formHeadline' => $contact->form_headline ?? '',
            'formSubtext' => $contact->form_subtext ?? '',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function buildPackagesPage(): array
    {
        $page = PackagesPage::current();

        return [
            'heroHeadline' => $page->hero_headline ?? '',
            'heroSubtext' => $page->hero_subtext ?? '',
            'heroBgImage' => $page->imageOr('hero_bg_image'),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function buildInclusions(): array
    {
        return PackageInclusion::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (PackageInclusion $inclusion): array => [
                'id' => $inclusion->id,
                'label' => $inclusion->label,
                'sortOrder' => $inclusion->sort_order,
            ])
            ->all();
    }
}
