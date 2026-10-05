<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (User::where('email', 'test@example.com')->doesntExist() && User::count() === 0) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        $defaultMenus = [
            [
                'nama_menu' => 'Roti Bakar',
                'kategori' => 'snack',
                'harga' => 7000,
                'is_active' => true,
                'kuota_po' => 8,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Baso Aci',
                'kategori' => 'makanan',
                'harga' => 15000,
                'is_active' => true,
                'kuota_po' => 12,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Es Kopi',
                'kategori' => 'minuman',
                'harga' => 15000,
                'is_active' => true,
                'kuota_po' => 20,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Dimsum',
                'kategori' => 'snack',
                'harga' => 16000,
                'is_active' => true,
                'kuota_po' => 5,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
        ];

        foreach ($defaultMenus as $menuData) {
            \App\Models\Menu::firstOrCreate(['nama_menu' => $menuData['nama_menu']], $menuData);
        }
    }
}
