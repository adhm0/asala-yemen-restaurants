<?php

namespace Database\Factories;

use App\Models\MediaDefault;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MediaDefault>
 */
class MediaDefaultFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->randomElement(array_keys(MediaDefault::KEYS)),
            'image_path' => null,
        ];
    }
}
