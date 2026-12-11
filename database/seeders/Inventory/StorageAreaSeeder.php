<?php

namespace Database\Seeders\Inventory;

use App\Models\Inventory\StorageArea;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StorageAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StorageArea::factory()
            ->recycle(User::all())
            ->count(50)
            ->create();
    }
}
