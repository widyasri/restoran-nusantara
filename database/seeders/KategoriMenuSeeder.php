<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use Illuminate\Database\Seeder;

class KategoriMenuSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Makanan Pembuka', 'deskripsi' => 'Hidangan untuk membuka selera makan', 'icon' => '🥗'],
            ['nama_kategori' => 'Makanan Utama', 'deskripsi' => 'Hidangan utama restoran', 'icon' => '🍽️'],
            ['nama_kategori' => 'Minuman Panas', 'deskripsi' => 'Berbagai minuman hangat', 'icon' => '☕'],
            ['nama_kategori' => 'Minuman Dingin', 'deskripsi' => 'Minuman segar dan dingin', 'icon' => '🥤'],
            ['nama_kategori' => 'Dessert', 'deskripsi' => 'Hidangan penutup manis', 'icon' => '🍰'],
            ['nama_kategori' => 'Nasi & Mie', 'deskripsi' => 'Makanan berbasis karbohidrat', 'icon' => '🍜'],
            ['nama_kategori' => 'Seafood', 'deskripsi' => 'Hidangan dari hasil laut', 'icon' => '🦐'],
            ['nama_kategori' => 'Ayam', 'deskripsi' => 'Berbagai olahan ayam', 'icon' => '🍗'],
            ['nama_kategori' => 'Daging', 'deskripsi' => 'Hidangan daging sapi dan kambing', 'icon' => '🥩'],
            ['nama_kategori' => 'Vegetarian', 'deskripsi' => 'Menu khusus vegetarian', 'icon' => '🥬'],
        ];

        foreach ($kategoris as $kategori) {
            KategoriMenu::create($kategori);
        }
    }
}