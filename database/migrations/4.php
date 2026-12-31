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
        Schema::create('kunjungan_tindakans', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('kunjungan_id')->constrained('kunjungans')->cascadeOnDelete();
            $table->foreignId('tindakan_id')->constrained('tindakans')->restrictOnDelete();
            $table->integer('qty')->default(1);
            $table->integer('jasa_dokter')->default(0);
            $table->integer('jasa_sarana')->default(0);
            $table->integer('bhp')->default(0);
            $table->integer('harga_satuan')->default(0);
            $table->integer('sub_total')->default(0);
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan_tindakans');
    }
};

// 2026_12_31_093623_create_kunjungan_tindakans_table