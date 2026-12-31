<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('farmasis', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('farmasi_id')->nullable()->constrained('farmasis')->cascadeOndelete();
            $table->integer('stok_tersedia')->default(0);
            $table->string('kode_obat')->unique(); // OBT-001
            $table->string('nama_obat')->unique();
            $table->string('generik')->nullable();
            $table->string('kategori'); // Antibiotik, Analgesik, Alkes
            $table->string('satuan'); // Tablet, Botol, Ampul, Box
            $table->integer('stok_minimum')->default(10); // for low stock alert
            $table->unsignedBigInteger('harga_beli')->default(0);
            $table->unsignedBigInteger('harga_jual')->default(0);
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmasis');
    }
};
