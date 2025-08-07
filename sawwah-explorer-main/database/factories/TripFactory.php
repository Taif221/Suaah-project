<?php

namespace Database\Factories;

use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TripFactory extends Factory
{
    public function definition(): array
    {
        // أنشئ عنواناً وهمياً
        $title = $this->faker->sentence(3);

        return [
            'title'          => $title,
            'slug'           => Str::slug($title) . '-' . Str::random(4),
            'description'    => $this->faker->paragraph(),
            'price'          => $this->faker->numberBetween(500, 5000) * 100, // هللات
            'location'       => $this->faker->city,
            'image'          => 'https://picsum.photos/seed/' . Str::slug($title) . '/800/400',
            'destination_id' => Destination::inRandomOrder()->value('id') ?? Destination::factory(),
            'type'           => 'trip',
            'category'       => 'general',
        ];
    }
}
