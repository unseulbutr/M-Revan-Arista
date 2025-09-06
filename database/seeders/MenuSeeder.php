<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::insert([
            [
                'name' => 'Brownies',
                'category' => 'makanan',
                'price' => 15000,
                'description' => 'Brownies Lembut Isi Strawberry',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Americano',
                'category' => 'minuman',
                'price' => 5000,
                'description' => 'Kopi Americano Panas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Roti Panggang',
                'category' => 'makanan',
                'price' => 20000,
                'description' => 'Roti Panggang Coklat Keju',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
