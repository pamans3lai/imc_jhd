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
        Schema::create('dokters', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // Optional link to login account
            $table->string('kode_dokter')->unique(); // e.g., DOK-001
            $table->string('nama_dokter');
            $table->string('spesialisasi'); // e.g., Umum, Gigi, Anak, Penyakit Dalam
            $table->string('no_str')->nullable(); // Surat Tanda Registrasi
            $table->string('no_sip')->nullable(); // Surat Izin Praktik
            $table->string('no_telepon')->nullable();
            $table->string('email')->nullable();
            $table->text('alamat')->nullable();
            $table->boolean('status_aktif')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokters');
    }
};
