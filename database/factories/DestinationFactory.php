<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DestinationFactory extends Factory
{
    public function definition(): array
    {
        $nameEn = $this->faker->unique()->city;
        return [
            'slug'       => Str::slug($nameEn),
            'name_en'    => $nameEn,
            'name_ar'    => $nameEn,               // أو استخدم faker بالعربية
            'intro_en'   => $this->faker->sentence(),
            'intro_ar'   => $this->faker->sentence(),
            'hero_image' => 'destinations/placeholder/hero.jpg',
            'lat'        => $this->faker->latitude,
            'lng'        => $this->faker->longitude,
        ];
    }
}
