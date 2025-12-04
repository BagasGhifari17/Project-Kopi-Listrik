<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi (menambahkan kolom).
     */
    public function up(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            // Menambahkan kolom 'category' di samping kolom 'name'
            $table->string('category')->nullable()->after('name'); 
        });
    }

    /**
     * Balikkan migrasi (menghapus kolom).
     */
    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            // Drop kolom 'category'
            $table->dropColumn('category');
        });
    }
};