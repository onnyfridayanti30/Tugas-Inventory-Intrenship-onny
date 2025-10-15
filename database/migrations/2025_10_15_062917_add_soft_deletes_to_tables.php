<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategori_barang', function (Blueprint $table) {
            $table->softDeletes();
        });
        
        Schema::table('barang', function (Blueprint $table) {
            $table->softDeletes();
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('kategori_barang', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        
        Schema::table('barang', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};