<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\Chef;

class MenuSeeder extends Seeder
{
    public function run()
    {
        // Pastikan kategori dan chef sudah ada
        $kategori1 = KategoriMenu::first();
        $chef1 = Chef::first();

        if (!$kategori1 || !$chef1) {
            $this->command->warn('Harap jalankan KategoriMenuSeeder dan ChefSeeder terlebih dahulu!');
            return;
        }

        $menus = [
            [
                'nama_menu' => 'Nasi Goreng Spesial',
                'kategori_menu_id' => $kategori1->id,
                'chef_id' => $chef1->id,
                'harga' => 25000,
                'deskripsi' => 'Nasi goreng dengan telur, ayam, dan sayuran segar',
                'waktu_masak' => 15,
                'tingkat_pedas' => 'Pedas Sedang',
                'tersedia' => true,
            ],
            [
                'nama_menu' => 'Mie Goreng Seafood',
                'kategori_menu_id' => $kategori1->id,
                'chef_id' => $chef1->id,
                'harga' => 30000,
                'deskripsi' => 'Mie goreng dengan udang, cumi, dan sayuran',
                'waktu_masak' => 20,
                'tingkat_pedas' => 'Tidak Pedas',
                'tersedia' => true,
            ],
            [
                'nama_menu' => 'Ayam Betutu',
                'kategori_menu_id' => $kategori1->id,
                'chef_id' => $chef1->id,
                'harga' => 45000,
                'deskripsi' => 'Ayam utuh dengan bumbu khas Bali',
                'waktu_masak' => 60,
                'tingkat_pedas' => 'Pedas',
                'tersedia' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }

        $this->command->info('Menu berhasil ditambahkan!');
    }
}