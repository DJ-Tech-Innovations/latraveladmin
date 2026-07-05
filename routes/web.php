<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('dashboard', 'pages::dashboard')->name('dashboard');

    Route::middleware('can:manage packages')->group(function () {
        Route::livewire('packages', 'pages::packages.index')->name('packages.index');
        Route::livewire('packages/create', 'pages::packages.create')->name('packages.create');
        Route::livewire('packages/{package}/edit', 'pages::packages.edit')->name('packages.edit');
    });

    Route::middleware('can:manage content')->prefix('cms')->group(function () {
        Route::redirect('/', 'cms/site');
        Route::livewire('site', 'pages::cms.site')->name('cms.site');
        Route::livewire('home', 'pages::cms.home')->name('cms.home');
        Route::livewire('about', 'pages::cms.about')->name('cms.about');
        Route::livewire('contact', 'pages::cms.contact')->name('cms.contact');
        Route::livewire('packages-page', 'pages::cms.packages-page')->name('cms.packages-page');
        Route::livewire('inclusions', 'pages::cms.inclusions')->name('cms.inclusions');
    });

    Route::middleware('can:manage users')->group(function () {
        Route::livewire('users', 'pages::users.index')->name('users.index');
        Route::livewire('users/create', 'pages::users.create')->name('users.create');
        Route::livewire('users/{user}/edit', 'pages::users.edit')->name('users.edit');
        Route::livewire('roles', 'pages::roles.index')->name('roles.index');
    });

    Route::middleware('can:view bookings')->group(function () {
        Route::livewire('bookings', 'pages::bookings.index')->name('bookings.index');
        Route::livewire('bookings/{booking}', 'pages::bookings.show')->name('bookings.show');
    });
});

require __DIR__.'/settings.php';
