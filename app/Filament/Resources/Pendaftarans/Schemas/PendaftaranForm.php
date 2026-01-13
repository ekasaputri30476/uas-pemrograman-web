<?php

namespace App\Filament\Resources\Pendaftarans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PendaftaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_lengkap')
                    ->required()
                    ->default(null),
                TextInput::make('nama_panggilan')
                    ->label('Nama Panggilan')
                    ->default(null),
                TextInput::make('tempat_lahir')
                     ->label('Tempat, tanggal lahir')
                    ->default(null),
                TextInput::make('jenis_kelamin')
                    ->default(null),
                Textarea::make('alamat_asal')
                    ->label('alamat asal')
                    ->default(null),
                Textarea::make('alamat_saat_ini')
                    ->label('alamat saat ini')
                    ->default(null),
                TextInput::make('Nim')
                    ->label('Nim')
                    ->default(null),
                TextInput::make('jurusan')
                    ->label('Jurusan')
                    ->default(null),
                TextInput::make('nomor_kontak')
                    ->label('Nomor Kontak')
                    ->default(null),
                TextInput::make('pos_el')
                    ->label('Pos-El')
                    ->default(null),
                TextInput::make('hobi')
                    ->label('Hobi')
                    ->default(null),
                TextInput::make('cita_cita')
                   ->label(' Cita Cita')
                    ->default(null),
                TextInput::make('moto_hidup')
                     ->label('Moto Hidup')
                    ->default(null),
                TextInput::make('info_program_dari')
                    ->label('Info Program Dari')
                    ->default(null),
                // Riwayat Pendidikan tanpa label
                TextInput::make('pendidikan_sd')
                    ->label('Pendidikan SD')
                    ->default(null),
                TextInput::make('pendidikan_sd')
                    ->label('Pendidikan SD')
                    ->label('Tahun')
                    ->default(null),
                TextInput::make('pendidikan_sltp')
                    ->label('Pendidikan SLTP')
                    ->default(null),
                TextInput::make('tahun')
                    ->label('Tahun')
                    ->default(null),
                TextInput::make('pendidikan_slta')
                    ->label('Pendidikan SLTA')
                    ->default(null),
                TextInput::make('tahun')
                    ->label('Tahun')
                    ->default(null),
              // Riwayat Organisasi tanpa label
                TextInput::make('organisasi_1')->label('Nama Organisasi 1'),
                TextInput::make('jabatan_1')->label('Jabatan'),
                TextInput::make('tahun_1')->label('Tahun'),
                TextInput::make('organisasi_2')->label('Nama Organisasi 2'),
                TextInput::make('jabatan_2')->label('Jabatan'),
                TextInput::make('tahun_2')->label('Tahun'),
                TextInput::make('organisasi_3')->label('Nama Organisasi 3'),
                TextInput::make('jabatan_3')->label('Jabatan'),
                TextInput::make('tahun_3')->label('Tahun'),
                TextInput::make('organisasi_4')->label('Nama Organisasi 4'),
                TextInput::make('jabatan_4')->label('Jabatan'),
                TextInput::make('tahun_4')->label('Tahun'),
                TextInput::make('program_pilihan')
                        ->label('Program Pilihan')
                    ->default(null),
                Textarea::make('alasan_motivasi_dakwah')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('pandangan_tentang_dakwah')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('pandangan_tentang_tahfidz')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('harapan_mengikuti_program')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
