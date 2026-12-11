<?php

namespace Database\Factories\Inventory;

use App\Models\Inventory\Category;
use App\Models\Inventory\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => fake()->boolean(50) ? fake()->randomElement(Category::pluck('id')->toArray()) : null,
            'uuid' => fake()->unique()->uuid(),
            'barcode' => fake()->unique()->numerify('#############'),
            'brand' => fake()->company(),
            'name' => fake()->words(3, true),
            'unit_count' => fake()->numberBetween(1, 50),
            'measure_value' => fake()->numberBetween(50, 1000),
            'measure_unit' => fake()->randomElement(['g', 'mL']),
            'image' => fake()->randomElement(['default.png', null]),
        ];
    }
}
