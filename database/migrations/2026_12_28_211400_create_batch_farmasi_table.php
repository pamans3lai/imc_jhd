
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batch_farmasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmasi_id')->constrained('farmasis')->cascadeOnDelete();
            $table->string('nomor_batch')->nullable();
            $table->integer('stok_tersedia')->default(0);
            $table->date('tanggal_kadaluarsa')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batch_farmasi');// , function (Blueprint $table) {
           // $table->dropColumn('stok_tersedia');
    }
};
