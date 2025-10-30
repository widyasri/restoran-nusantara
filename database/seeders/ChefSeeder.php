<?php

namespace Database\Seeders;

use App\Models\Chef;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ChefSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $chefs = [
            ['nama' => 'Chef Budi Santoso', 'spesialisasi' => 'Masakan Indonesia'],
            ['nama' => 'Chef Sarah Williams', 'spesialisasi' => 'Masakan Western'],
            ['nama' => 'Chef Kenji Tanaka', 'spesialisasi' => 'Masakan Jepang'],
            ['nama' => 'Chef Maria Rodriguez', 'spesialisasi' => 'Masakan Italia'],
            ['nama' => 'Chef Ahmad Fauzi', 'spesialisasi' => 'Masakan Timur Tengah'],
            ['nama' => 'Chef Linda Chen', 'spesialisasi' => 'Masakan Chinese'],
            ['nama' => 'Chef Ravi Kumar', 'spesialisasi' => 'Masakan India'],
            ['nama' => 'Chef Pierre Dubois', 'spesialisasi' => 'Masakan Perancis'],
            ['nama' => 'Chef Siti Nurhaliza', 'spesialisasi' => 'Dessert & Pastry'],
            ['nama' => 'Chef David Kim', 'spesialisasi' => 'Masakan Korea'],
        ];

        foreach ($chefs as $chef) {
            Chef::create([
                'nama_chef' => $chef['nama'],
                'spesialisasi' => $chef['spesialisasi'],
                'telepon' => $faker->phoneNumber,
                'email' => $faker->unique()->safeEmail,
                'pengalaman_tahun' => rand(3, 20),
                'bio' => $faker->paragraph(2),
            ]);
        }
    }
}