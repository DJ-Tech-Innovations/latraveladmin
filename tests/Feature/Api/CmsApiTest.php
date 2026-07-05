<?php

use App\Models\HomeDestination;
use App\Models\HomeHero;
use App\Models\SiteSetting;
use Database\Seeders\CmsSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;

use function Pest\Laravel\getJson;
use function Pest\Laravel\seed;

beforeEach(function () {
    Cache::forget('cms_data');
    seed(CmsSeeder::class);
});

it('returns all top-level cms sections', function () {
    $response = getJson('/api/cms')->assertOk();

    expect(array_keys($response->json('data')))
        ->toBe(['site', 'home', 'about', 'contact', 'packages', 'packageInclusions']);
});

it('returns camelCase site and home content', function () {
    getJson('/api/cms')
        ->assertOk()
        ->assertJsonPath('data.site.siteName', 'L.A Travel and Tours')
        ->assertJsonPath('data.site.navBookNowLabel', 'Book Now')
        ->assertJsonPath('data.home.hero.primaryCtaUrl', '/packages')
        ->assertJsonPath('data.home.destinations.0.name', 'Boracay')
        ->assertJsonPath('data.home.destinations.0.toursCount', 5)
        ->assertJsonPath('data.about.stats.0.value', '12+')
        ->assertJsonPath('data.contact.email', 'hello@latravelandtours.com')
        ->assertJsonPath('data.packageInclusions.0.label', 'Accommodation in hand-picked hotels');
});

it('excludes inactive rows from repeatable sections', function () {
    HomeDestination::query()->where('name', 'Boracay')->update(['is_active' => false]);
    Cache::forget('cms_data');

    $response = getJson('/api/cms')->assertOk();

    expect(collect($response->json('data.home.destinations'))->pluck('name'))
        ->not->toContain('Boracay');
});

it('serves the uploaded media library logo as logoUrl', function () {
    getJson('/api/cms')->assertJsonPath('data.site.logoUrl', '/logo.png');

    $holder = SiteSetting::logoHolder();
    $holder->addMedia(UploadedFile::fake()->image('logo.png'))
        ->toMediaCollection(SiteSetting::LOGO_COLLECTION);
    $holder->touch();

    $logoUrl = getJson('/api/cms')->json('data.site.logoUrl');
    expect($logoUrl)->toStartWith('http')->toContain('logo.png');

    $holder->clearMediaCollection(SiteSetting::LOGO_COLLECTION);
    $holder->touch();

    getJson('/api/cms')->assertJsonPath('data.site.logoUrl', '/logo.png');
});

it('serves media library images for cms sections with url fallbacks', function () {
    // Seeded fallback URLs are served when no media is uploaded.
    $response = getJson('/api/cms')->assertOk();
    expect($response->json('data.home.hero.bgImage'))->toContain('unsplash.com')
        ->and($response->json('data.home.destinations.0.image'))->toContain('unsplash.com');

    $hero = HomeHero::current();
    $hero->addMedia(UploadedFile::fake()->image('hero.jpg'))->toMediaCollection('bg_image');
    $hero->touch();

    $boracay = HomeDestination::query()->where('name', 'Boracay')->firstOrFail();
    $boracay->addMedia(UploadedFile::fake()->image('boracay.jpg'))->toMediaCollection('image');
    $boracay->touch();

    $response = getJson('/api/cms')->assertOk();
    expect($response->json('data.home.hero.bgImage'))->toStartWith('http')->toContain('hero.jpg')
        ->and($response->json('data.home.destinations.0.image'))->toContain('boracay.jpg');

    $hero->clearMediaCollection('bg_image');
    $hero->touch();

    getJson('/api/cms')->assertOk();
    expect(getJson('/api/cms')->json('data.home.hero.bgImage'))->toContain('unsplash.com');
});

it('busts the cache when a cms record is saved', function () {
    getJson('/api/cms')->assertJsonPath('data.site.siteName', 'L.A Travel and Tours');

    SiteSetting::set('site_name', 'Renamed Travel Co');

    getJson('/api/cms')->assertJsonPath('data.site.siteName', 'Renamed Travel Co');
});
