<?php

namespace Database\Factories\Inventory;

use App\Models\Inventory\StorageArea;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StorageArea>
 */
class StorageAreaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'uuid' => fake()->unique()->uuid(),
            'name' => fake()->unique()->randomElement(['Freeze', 'Fridge', 'Pantry', 'Cupboard', fake()->unique()->word()]),
        ];
    }
}
