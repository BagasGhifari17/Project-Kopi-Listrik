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
        Schema::create('locations', function (Blueprint $table) {
            $table->id(); // ID unik lokasi
            $table->string('name'); // Nama lokasi/cabang/titik keliling
            $table->string('whatsapp_number'); // Nomor WhatsApp
            $table->string('address'); // Alamat lengkap
            $table->text('gmaps_link'); // Link Google Maps
            $table->timestamps();
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};