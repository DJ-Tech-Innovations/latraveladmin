<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value');
            $table->timestamps();
        });

        Schema::create('home_hero', function (Blueprint $table) {
            $table->id();
            $table->string('badge_text');
            $table->string('headline');
            $table->text('subheadline');
            $table->string('bg_image');
            $table->string('primary_cta_label');
            $table->string('primary_cta_url');
            $table->string('secondary_cta_label');
            $table->string('secondary_cta_url');
            $table->timestamps();
        });

        Schema::create('home_destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image');
            $table->unsignedInteger('tours_count')->default(0);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('home_features', function (Blueprint $table) {
            $table->id();
            $table->string('icon');
            $table->string('title');
            $table->text('text');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('home_cta', function (Blueprint $table) {
            $table->id();
            $table->string('headline');
            $table->text('subheadline');
            $table->string('bg_image');
            $table->string('button_label');
            $table->string('button_url');
            $table->timestamps();
        });

        Schema::create('home_section_labels', function (Blueprint $table) {
            $table->id();
            $table->string('destinations_headline');
            $table->string('destinations_subheadline');
            $table->string('why_us_headline');
            $table->string('why_us_subheadline');
            $table->text('why_us_body');
            $table->string('featured_headline');
            $table->string('featured_subheadline');
            $table->timestamps();
        });

        Schema::create('about_page', function (Blueprint $table) {
            $table->id();
            $table->string('hero_headline');
            $table->text('hero_subtext');
            $table->string('hero_bg_image');
            $table->string('story_headline');
            $table->string('story_subheadline');
            $table->text('story_body');
            $table->text('story_body_2');
            $table->string('story_image');
            $table->string('values_headline');
            $table->string('values_subheadline');
            $table->string('cta_headline');
            $table->text('cta_subtext');
            $table->timestamps();
        });

        Schema::create('about_stats', function (Blueprint $table) {
            $table->id();
            $table->string('value');
            $table->string('label');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('about_values', function (Blueprint $table) {
            $table->id();
            $table->string('icon');
            $table->string('title');
            $table->text('text');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('contact_page', function (Blueprint $table) {
            $table->id();
            $table->string('hero_headline');
            $table->text('hero_subtext');
            $table->string('hero_bg_image');
            $table->string('address');
            $table->string('phone');
            $table->string('email');
            $table->text('map_embed_url');
            $table->string('form_headline');
            $table->string('form_subtext');
            $table->timestamps();
        });

        Schema::create('packages_page', function (Blueprint $table) {
            $table->id();
            $table->string('hero_headline');
            $table->text('hero_subtext');
            $table->string('hero_bg_image');
            $table->timestamps();
        });

        Schema::create('package_inclusions', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_inclusions');
        Schema::dropIfExists('packages_page');
        Schema::dropIfExists('contact_page');
        Schema::dropIfExists('about_values');
        Schema::dropIfExists('about_stats');
        Schema::dropIfExists('about_page');
        Schema::dropIfExists('home_section_labels');
        Schema::dropIfExists('home_cta');
        Schema::dropIfExists('home_destinations');
        Schema::dropIfExists('home_features');
        Schema::dropIfExists('home_hero');
        Schema::dropIfExists('site_settings');
    }
};
