<?php

namespace Database\Factories;

use App\Models\Bundle;
use Illuminate\Database\Eloquent\Factories\Factory;

class BundleFactory extends Factory
{
    protected $model = Bundle::class;

    public function definition()
    {
        $title = $this->faker->sentence(3);
        return [
            'title' => $title,
            'slug' => \Str::slug($title) . '-' . $this->faker->unique()->numerify('##'),
            'description' => $this->faker->paragraph(),
            'number_of_courses' => $this->faker->numberBetween(1, 12),
            'price' => $this->faker->randomFloat(2, 0, 499),
            'expires_on' => $this->faker->optional()->dateTimeBetween('now', '+6 months')->format('Y-m-d'),
            'feature_image' => null,
        ];
    }
}
