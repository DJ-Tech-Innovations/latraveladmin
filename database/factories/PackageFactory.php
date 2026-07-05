<?php

namespace Database\Factories;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Package>
 */
class PackageFactory extends Factory
{
    protected $model = Package::class;

    public function definition(): array
    {
        $title = fake()->unique()->city().' Getaway';

        return [
            'id' => Str::slug($title),
            'title' => $title,
            'location' => fake()->city().', '.fake()->country(),
            'duration' => '3 Days / 2 Nights',
            'price' => fake()->numberBetween(5000, 150000),
            'description' => fake()->paragraph(),
            'highlights' => [fake()->sentence(3), fake()->sentence(3)],
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
