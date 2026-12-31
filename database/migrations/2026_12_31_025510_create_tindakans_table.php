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
        Schema::create('tindakans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tindakan')->unique();
            $table->string('nama_tindakan');
            $table->string('kategori')->nullable();
            $table->integer('jasa_dokter')->default(0);
            $table->integer('bhp')->default(0);
            $table->integer('jasa_sarana')->default(0);
            $table->integer('total_tarif')->default(0);
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tindakans');
    }
};
