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
                'gambar' => 'images/menu-roti-bakar.jpg',
                'harga' => 7000,
                'is_active' => true,
                'kuota_po' => 8,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Baso Aci',
                'kategori' => 'makanan',
                'gambar' => 'images/menus/baso-aci.jpg',
                'harga' => 15000,
                'is_active' => true,
                'kuota_po' => 12,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Es Kopi',
                'kategori' => 'minuman',
                'gambar' => 'images/menu-es-kopi.jpg',
                'harga' => 15000,
                'is_active' => true,
                'kuota_po' => 20,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Dimsum',
                'kategori' => 'snack',
                'gambar' => 'images/menu-dimsum.jpg',
                'harga' => 16000,
                'is_active' => true,
                'kuota_po' => 5,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Pangsit Chili Oil',
                'kategori' => 'makanan',
                'gambar' => 'images/menus/pangsit-chili-oil.jpg',
                'harga' => 12000,
                'is_active' => true,
                'kuota_po' => 15,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Pisang Bakar',
                'kategori' => 'snack',
                'gambar' => 'images/menus/pisang-bakar.jpg',
                'harga' => 10000,
                'is_active' => true,
                'kuota_po' => 15,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Basreng',
                'kategori' => 'snack',
                'gambar' => 'images/menus/basreng.jpg',
                'harga' => 8000,
                'is_active' => true,
                'kuota_po' => 20,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Otak Otak',
                'kategori' => 'snack',
                'gambar' => 'images/menus/otak-otak.jpg',
                'harga' => 10000,
                'is_active' => true,
                'kuota_po' => 20,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Matcha',
                'kategori' => 'minuman',
                'gambar' => 'images/menus/matcha.jpg',
                'harga' => 15000,
                'is_active' => true,
                'kuota_po' => 20,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Choco',
                'kategori' => 'minuman',
                'gambar' => 'images/menus/choco.jpg',
                'harga' => 14000,
                'is_active' => true,
                'kuota_po' => 20,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Teh Tarik',
                'kategori' => 'minuman',
                'gambar' => 'images/menus/teh-tarik.jpg',
                'harga' => 10000,
                'is_active' => true,
                'kuota_po' => 20,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
            [
                'nama_menu' => 'Coffe',
                'kategori' => 'minuman',
                'gambar' => 'images/menus/coffe.jpg',
                'harga' => 12000,
                'is_active' => true,
                'kuota_po' => 20,
                'terjual_po' => 0,
                'maks_per_order' => 5,
            ],
        ];

        foreach ($defaultMenus as $menuData) {
            $menu = \App\Models\Menu::firstOrCreate(['nama_menu' => $menuData['nama_menu']], $menuData);
            if (! $menu->gambar && isset($menuData['gambar'])) {
                $menu->update(['gambar' => $menuData['gambar']]);
            }
        }
        
    }
}
