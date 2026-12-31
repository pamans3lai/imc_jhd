<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use phpDocumentor\Reflection\Types\Nullable;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');

        Schema::create('pasien', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('nrm', 32)->unique(); // Nomor Induk Kependudukan
            $table->string('nik', 32)->unique()->nullable(); // Nomor Induk Kependudukan
            $table->string('nama_lengkap', 100)
            ->storedAs("trim(coalesce(nama_depan, '') || ' ' || coalesce(nama_tengah, '') || ' ' || coalesce(nama_belakang, ''))")
            ->nullable();
            $table->string('nama_depan', 80);
            $table->string('nama_tengah', 80)->nullable();
            $table->string('nama_belakang', 80);
            $table->date('tgl_lahir')->nullable();
            $table->integer('umur')->nullable();
            $table->string('jenis_kelamin');
            $table->string('tipe_darah', 10)->nullable();
            $table->string('status_perkawinan', 20)->nullable();
            $table->string('telp', 20);
            $table->string('email', 150)->nullable();
            $table->text('alamat')->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            // $table->string('kota_kabupaten', 100)->nullable();
            $table->string('status', 20)->default('activ');
            $table->foreignId('merged_into_patient_id')
                ->nullable()
                ->constrained('pasien')
                ->restrictOnDelete();
            // $table->timestampsTz();

            $table->index(['tgl_lahir', 'nama_belakang']);
        });

       // DB::statement("
       //     ALTER TABLE pasien
       //     ADD COLUMN full_name VARCHAR(250)
       //     GENERATED ALWAYS AS (TRIM(CONCAT_WS(' ', nama_depan, nama_tengah, nama_belakang))) STORED
       //     ");

       //     DB::statement('CREATE INDEX idx_pasien_full_name_trgm ON pasien USING gin (full_name gin_trgm_ops');

       //     DB::statement("
       //         ALTER TABLE pasien
       //         ADD CONTRAINT chk_patient_sex
       //         CHECK (jenis_kelamin IN ('L', 'P'))
       //     ");

       //     DB::statement("
       //         ALTER TABLE pasien
       //         ADD CONSTRAINT chk_patient_status
       //         CHECK (status IN ('aktif', 'tidak_aktif'))
       //     ");
    }

            /**
            * Reverse the migrations.
            */
    public function down(): void
    {
        Schema::dropIfExists('pasien');
    }
};
