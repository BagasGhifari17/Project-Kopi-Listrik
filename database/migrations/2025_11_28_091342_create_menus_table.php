<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id(); // ID unik menu
            $table->string('product_name'); // Nama produk
            $table->text('description'); // Deskripsi produk
            $table->integer('price'); // Harga produk (dalam integer)
            $table->string('photo_path')->nullable(); // Path/lokasi foto produk
            $table->timestamps();
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};