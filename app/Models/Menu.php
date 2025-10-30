<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menus';
    
    protected $fillable = [
        'nama_menu',
        'kategori_menu_id',
        'chef_id',
        'harga',
        'deskripsi',
        'waktu_masak',
        'tingkat_pedas',
        'tersedia',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'waktu_masak' => 'integer',
        'tersedia' => 'boolean',
    ];

    // Relasi ke KategoriMenu
    public function kategoriMenu()
    {
        return $this->belongsTo(KategoriMenu::class, 'kategori_menu_id');
    }

    // Relasi ke Chef
    public function chef()
    {
        return $this->belongsTo(Chef::class, 'chef_id');
    }
}