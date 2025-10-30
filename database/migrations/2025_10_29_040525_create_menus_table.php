<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu');
            $table->foreignId('kategori_menu_id')->nullable()->constrained('kategori_menus')->onDelete('set null');
            $table->foreignId('chef_id')->nullable()->constrained('chefs')->onDelete('set null');
            $table->decimal('harga', 10, 2);
            $table->text('deskripsi')->nullable();
            $table->integer('waktu_masak')->nullable(); // dalam menit
            $table->string('tingkat_pedas')->nullable();
            $table->boolean('tersedia')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('menus');
    }
};