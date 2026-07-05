<?php

use App\Models\Package;
use Illuminate\Http\UploadedFile;

use function Pest\Laravel\getJson;

it('lists only active packages sorted by sort_order', function () {
    Package::factory()->create(['id' => 'second', 'sort_order' => 2]);
    Package::factory()->create(['id' => 'first', 'sort_order' => 1]);
    Package::factory()->inactive()->create(['id' => 'hidden', 'sort_order' => 0]);

    getJson('/api/packages')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.id', 'first')
        ->assertJsonPath('data.1.id', 'second');
});

it('returns the expected package shape', function () {
    Package::factory()->create([
        'id' => 'boracay-getaway',
        'title' => 'Boracay White Beach Getaway',
        'price' => 8999,
        'highlights' => ['Island hopping tour'],
    ]);

    getJson('/api/packages/boracay-getaway')
        ->assertOk()
        ->assertJsonStructure(['data' => ['id', 'title', 'location', 'duration', 'price', 'image', 'description', 'highlights']])
        ->assertJsonPath('data.id', 'boracay-getaway')
        ->assertJsonPath('data.price', 8999)
        ->assertJsonPath('data.highlights', ['Island hopping tour']);
});

it('returns a public media url for the package image', function () {
    $package = Package::factory()->create(['id' => 'with-image']);
    $package->addMedia(UploadedFile::fake()->image('beach.jpg'))
        ->usingFileName('beach.jpg')
        ->toMediaCollection(Package::MEDIA_COLLECTION);

    $response = getJson('/api/packages/with-image')->assertOk();

    expect($response->json('data.image'))
        ->toBeString()
        ->toStartWith('http')
        ->toContain('beach.jpg');
});

it('returns 404 json for missing or inactive packages', function () {
    Package::factory()->inactive()->create(['id' => 'hidden']);

    getJson('/api/packages/hidden')->assertNotFound();
    getJson('/api/packages/nope')->assertNotFound();
});
