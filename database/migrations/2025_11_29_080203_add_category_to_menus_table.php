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
        Schema::table('menus', function (Blueprint $table) {
            // Menambahkan kolom 'category' di samping kolom 'product_name'
            $table->string('category')->nullable()->after('product_name'); 
        });
    }

    /**
     * Balikkan migrasi (menghapus kolom).
     */
    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            // Drop kolom 'category'
            $table->dropColumn('category');
        });
    }
};