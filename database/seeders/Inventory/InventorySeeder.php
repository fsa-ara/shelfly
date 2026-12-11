<?php

namespace Database\Seeders\Inventory;

use App\Models\Inventory\Inventory;
use App\Models\Inventory\Product;
use App\Models\Inventory\StorageArea;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::with('storageAreas')->get();

        foreach ($users as $user) {
            Inventory::factory()
                ->for($user)
                ->recycle(Product::all())
                ->count(10)
                ->create();
        }
    }
}
