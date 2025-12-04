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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id(); // ID unik testimoni
            $table->string('name'); // Nama pemberi testimoni
            $table->text('message'); // Pesan testimoni
            $table->integer('rating')->default(5); // Rating (bintang 1-5)
            $table->timestamps();
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};