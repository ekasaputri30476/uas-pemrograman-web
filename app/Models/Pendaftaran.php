<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    //
    protected $fillable = [
        'nama_lengkap',
        'nama_panggilan',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat_asal',
        'alamat_saat_ini',
        'nim_jurusan',
        'nomor_kontak',
        'hobi',
        'cita_cita',
        'moto_hidup',
        'info_program_dari',
        'pendidikan_sd',
        'pendidikan_sd_tahun',
        'pendidikan_sltp',
        'pendidikan_sltp_tahun',
        'pendidikan_slta',
        'pendidikan_slta_tahun',
        'organisasi_1',
        'jabatan_1',
        'tahun_1',
        'organisasi_2',
        'jabatan_2',
        'tahun_2',
        'organisasi_3',
        'jabatan_3',
        'tahun_3',
        'organisasi_4',
        'jabatan_4',
        'tahun_4',
        'program_pilihan',
        'alasan_motivasi_dakwah',
        'pandangan_tentang_dakwah',
        'pandangan_tentang_tahfidz',
        'harapan_mengikuti_program',
    ];
}
