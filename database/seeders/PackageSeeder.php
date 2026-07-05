<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'id' => 'boracay-white-beach-getaway',
                'title' => 'Boracay White Beach Getaway',
                'location' => 'Boracay, Aklan',
                'duration' => '3 Days / 2 Nights',
                'price' => 8999,
                'description' => 'Powdery white sand, turquoise waters, and unforgettable island vibes on the world-famous White Beach.',
                'highlights' => ['Island hopping tour', 'Sunset paraw sailing', 'Beachfront accommodation', 'Daily breakfast'],
            ],
            [
                'id' => 'el-nido-island-escape',
                'title' => 'El Nido Island Escape',
                'location' => 'El Nido, Palawan',
                'duration' => '4 Days / 3 Nights',
                'price' => 13499,
                'description' => 'Dramatic limestone cliffs, hidden lagoons, and pristine beaches in the crown jewel of Palawan.',
                'highlights' => ['Big Lagoon kayaking', 'Island hopping Tour A', 'Secret beach snorkeling', 'Roundtrip transfers'],
            ],
            [
                'id' => 'bohol-countryside-adventure',
                'title' => 'Bohol Countryside Adventure',
                'location' => 'Panglao, Bohol',
                'duration' => '3 Days / 2 Nights',
                'price' => 9499,
                'description' => 'Chocolate Hills, tarsiers, and the Loboc River cruise — Bohol\'s best in one relaxed itinerary.',
                'highlights' => ['Chocolate Hills tour', 'Tarsier sanctuary visit', 'Loboc River lunch cruise', 'Panglao beach stay'],
            ],
            [
                'id' => 'bali-tropical-retreat',
                'title' => 'Bali Tropical Retreat',
                'location' => 'Bali, Indonesia',
                'duration' => '5 Days / 4 Nights',
                'price' => 42999,
                'description' => 'Temples, rice terraces, and beach clubs — experience the Island of the Gods in style.',
                'highlights' => ['Ubud rice terraces', 'Uluwatu temple sunset', 'Nusa Penida day trip', 'Private villa stay'],
            ],
            [
                'id' => 'santorini-sunset-dream',
                'title' => 'Santorini Sunset Dream',
                'location' => 'Santorini, Greece',
                'duration' => '6 Days / 5 Nights',
                'price' => 89999,
                'description' => 'Whitewashed villages, caldera views, and the most famous sunsets in the Mediterranean.',
                'highlights' => ['Oia sunset viewing', 'Caldera catamaran cruise', 'Wine tasting tour', 'Cliffside hotel stay'],
            ],
            [
                'id' => 'swiss-alps-explorer',
                'title' => 'Swiss Alps Explorer',
                'location' => 'Interlaken, Switzerland',
                'duration' => '7 Days / 6 Nights',
                'price' => 119999,
                'description' => 'Snow-capped peaks, alpine villages, and scenic rail journeys through the heart of Switzerland.',
                'highlights' => ['Jungfraujoch excursion', 'Lake Brienz cruise', 'Grindelwald village tour', 'Scenic train rides'],
            ],
            [
                'id' => 'maldives-overwater-luxury',
                'title' => 'Maldives Overwater Luxury',
                'location' => 'Malé, Maldives',
                'duration' => '5 Days / 4 Nights',
                'price' => 134999,
                'description' => 'Crystal-clear lagoons and overwater villas — the ultimate tropical luxury escape.',
                'highlights' => ['Overwater villa stay', 'Snorkeling with mantas', 'Sunset dolphin cruise', 'Full-board dining'],
            ],
            [
                'id' => 'dubai-city-of-gold',
                'title' => 'Dubai City of Gold',
                'location' => 'Dubai, UAE',
                'duration' => '5 Days / 4 Nights',
                'price' => 49999,
                'description' => 'Futuristic skylines, desert safaris, and world-class shopping in the City of Gold.',
                'highlights' => ['Burj Khalifa at the top', 'Desert safari with dinner', 'Dubai Marina cruise', 'Old Dubai souk tour'],
            ],
            [
                'id' => 'japan-golden-route',
                'title' => 'Japan Golden Route',
                'location' => 'Tokyo – Kyoto – Osaka, Japan',
                'duration' => '7 Days / 6 Nights',
                'price' => 99999,
                'description' => 'Neon cities, ancient temples, and bullet trains — the classic Japan experience end to end.',
                'highlights' => ['Tokyo city tour', 'Mt. Fuji day trip', 'Fushimi Inari shrine', 'Shinkansen ride to Osaka'],
            ],
        ];

        foreach ($packages as $index => $package) {
            Package::query()->updateOrCreate(
                ['id' => $package['id']],
                [...$package, 'is_active' => true, 'sort_order' => $index],
            );
        }
    }
}
