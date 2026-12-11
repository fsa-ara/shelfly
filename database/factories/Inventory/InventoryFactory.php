<?php

namespace Database\Factories\Inventory;

use App\Models\Inventory\Inventory;
use App\Models\Inventory\Product;
use App\Models\Inventory\StorageArea;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inventory>
 */
class InventoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'storage_area_id' => fake()->boolean(50) ? fake()->randomElement(StorageArea::pluck('id')->toArray()) : null,
            'quantity' => fake()->numberBetween(1, 10),
            'expiration_date' => fake()->randomElement([fake()->dateTimeBetween('-1 days', '+2 weeks')->format('Y-m-d'), null]),
        ];
    }
}
