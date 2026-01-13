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
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin');
            $table->text('alamat_asal');
            $table->string('Nim');
            $table->string('jurusan');
            $table->string('nomor_kontak');
            $table->string('hobi');
            $table->string('cita_cita');
            $table->string('moto_hidup');
            $table->string('info_program_dari');
            $table->string('pendidikan_sd');
            $table->year('pendidikan_sd_tahun');
            $table->string('pendidikan_sltp');
            $table->year('pendidikan_sltp_tahun');
            $table->string('pendidikan_slta');
            $table->year('pendidikan_slta_tahun');
            $table->string('organisasi_1');
            $table->string('jabatan_1');
            $table->year('tahun_1');
            $table->string('organisasi_2');
            $table->string('jabatan_2');
            $table->year('tahun_2');
            $table->string('organisasi_3');
            $table->string('jabatan_3');
            $table->year('tahun_3');
            $table->string('organisasi_4');
            $table->string('jabatan_4');
            $table->year('tahun_4');
            $table->string('program_pilihan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
