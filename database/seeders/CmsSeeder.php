<?php

namespace Database\Seeders;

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
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'L.A Travel and Tours',
            'site_tagline' => 'Explore the World with Confidence',
            'logo_url' => '/logo.png',
            'footer_about' => 'Reliable, affordable, and unforgettable travel experiences around the world.',
            'footer_address' => 'Unit 123, Ayala Avenue, Makati City, Metro Manila',
            'footer_phone' => '+63 917 123 4567',
            'footer_email' => 'hello@latravelandtours.com',
            'social_facebook' => '#',
            'social_instagram' => '#',
            'social_tiktok' => '#',
            'nav_book_now_label' => 'Book Now',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }

        HomeHero::query()->firstOrCreate([], [
            'badge_text' => 'Rated 4.9 by 10,000+ travelers',
            'headline' => 'Explore the World with L.A Travel and Tours',
            'subheadline' => 'Reliable, affordable, and unforgettable travel experiences — handcrafted by people who love the journey as much as you do.',
            'bg_image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=2000&q=80',
            'primary_cta_label' => 'View Tour Packages',
            'primary_cta_url' => '/packages',
            'secondary_cta_label' => 'Contact Us',
            'secondary_cta_url' => '/contact',
        ]);

        $destinations = [
            ['name' => 'Boracay', 'tours_count' => 5, 'sort_order' => 1, 'image' => 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'El Nido', 'tours_count' => 4, 'sort_order' => 2, 'image' => 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Bohol', 'tours_count' => 3, 'sort_order' => 3, 'image' => 'https://images.unsplash.com/photo-1591678370232-eaf137ab1c5b?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Bali', 'tours_count' => 6, 'sort_order' => 4, 'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Japan', 'tours_count' => 8, 'sort_order' => 5, 'image' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Dubai', 'tours_count' => 7, 'sort_order' => 6, 'image' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=800&q=80'],
        ];

        foreach ($destinations as $destination) {
            HomeDestination::query()->firstOrCreate(['name' => $destination['name']], $destination);
        }

        $features = [
            ['icon' => 'ShieldCheck', 'title' => 'Trusted & Secure', 'text' => 'Fully licensed, insured, and rated 4.9/5 by thousands of travelers.', 'sort_order' => 1],
            ['icon' => 'Wallet', 'title' => 'Best Price Guarantee', 'text' => "Transparent pricing with no hidden fees — or we'll match the difference.", 'sort_order' => 2],
            ['icon' => 'Headphones', 'title' => '24/7 Support', 'text' => 'Real humans on call before, during, and after every trip you take.', 'sort_order' => 3],
            ['icon' => 'Compass', 'title' => 'Expert-Crafted Tours', 'text' => 'Every itinerary designed by seasoned travelers who know the destinations.', 'sort_order' => 4],
        ];

        foreach ($features as $feature) {
            HomeFeature::query()->firstOrCreate(['title' => $feature['title']], $feature);
        }

        HomeCta::query()->firstOrCreate([], [
            'headline' => 'Your Next Adventure Starts Here',
            'subheadline' => 'Join thousands of travelers who trust L.A Travel and Tours for the trip of a lifetime.',
            'bg_image' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=2000&q=80',
            'button_label' => 'Plan Your Trip',
            'button_url' => '/packages',
        ]);

        HomeSectionLabel::query()->firstOrCreate([], [
            'destinations_headline' => 'Where will you go next?',
            'destinations_subheadline' => 'Popular Destinations',
            'why_us_headline' => 'Travel with total peace of mind',
            'why_us_subheadline' => 'Why Choose Us',
            'why_us_body' => "From your first search to your safe return home, we're with you every step of the way.",
            'featured_headline' => 'Hand-picked journeys',
            'featured_subheadline' => 'Featured Packages',
        ]);

        AboutPage::query()->firstOrCreate([], [
            'hero_headline' => 'We turn wanderlust into unforgettable journeys',
            'hero_subtext' => 'For over a decade, L.A Travel and Tours has been helping travelers discover the world through carefully crafted experiences, trusted service, and a genuine love of the journey.',
            'hero_bg_image' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=2000&q=80',
            'story_headline' => 'Built by travelers, for travelers',
            'story_subheadline' => 'Our Story',
            'story_body' => 'L.A Travel and Tours began with a simple idea: travel should be inspiring, not stressful. What started as a small team of friends planning trips for their community has grown into a trusted travel brand serving thousands of happy travelers each year.',
            'story_body_2' => "We're still guided by the same values — honesty, care, and a deep belief that the right trip can change how you see the world.",
            'story_image' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=1200&q=80',
            'values_headline' => 'What we stand for',
            'values_subheadline' => 'Our Values',
            'cta_headline' => 'Ready to travel with us?',
            'cta_subtext' => 'Browse our latest packages or reach out for a custom itinerary tailored to you.',
        ]);

        $stats = [
            ['value' => '12+', 'label' => 'Years of experience', 'sort_order' => 1],
            ['value' => '50k+', 'label' => 'Happy travelers', 'sort_order' => 2],
            ['value' => '80+', 'label' => 'Destinations', 'sort_order' => 3],
            ['value' => '4.9', 'label' => 'Average rating', 'sort_order' => 4],
        ];

        foreach ($stats as $stat) {
            AboutStat::query()->firstOrCreate(['label' => $stat['label']], $stat);
        }

        $values = [
            ['icon' => 'Heart', 'title' => 'Passion', 'text' => 'We love travel as much as you do — and it shows in every itinerary we craft.', 'sort_order' => 1],
            ['icon' => 'Award', 'title' => 'Quality', 'text' => 'Hand-picked hotels, vetted partners, and experiences that exceed expectations.', 'sort_order' => 2],
            ['icon' => 'Users', 'title' => 'People-first', 'text' => 'Real support from real people, before, during, and after every trip.', 'sort_order' => 3],
            ['icon' => 'Globe2', 'title' => 'Responsible', 'text' => 'We travel with respect for local communities and the environment.', 'sort_order' => 4],
        ];

        foreach ($values as $value) {
            AboutValue::query()->firstOrCreate(['title' => $value['title']], $value);
        }

        ContactPage::query()->firstOrCreate([], [
            'hero_headline' => "Let's plan your next journey",
            'hero_subtext' => "Have a question, a custom trip in mind, or ready to book? We'd love to hear from you.",
            'hero_bg_image' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=2000&q=80',
            'address' => 'Unit 123, Ayala Avenue, Makati City, Metro Manila',
            'phone' => '+63 917 123 4567',
            'email' => 'hello@latravelandtours.com',
            'map_embed_url' => 'https://www.google.com/maps?q=Makati+City,+Metro+Manila&output=embed',
            'form_headline' => 'Send us a message',
            'form_subtext' => "We'll get back to you within one business day.",
        ]);

        PackagesPage::query()->firstOrCreate([], [
            'hero_headline' => 'Adventures crafted for every kind of traveler',
            'hero_subtext' => 'From tropical islands to mountain peaks — find your next unforgettable journey.',
            'hero_bg_image' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=2000&q=80',
        ]);

        $inclusions = [
            'Accommodation in hand-picked hotels',
            'Daily breakfast & select meals',
            'All ground transport & transfers',
            'English-speaking tour guide',
            'Entrance fees to attractions',
            '24/7 on-trip support',
        ];

        foreach ($inclusions as $index => $label) {
            PackageInclusion::query()->firstOrCreate(['label' => $label], ['sort_order' => $index + 1]);
        }
    }
}
