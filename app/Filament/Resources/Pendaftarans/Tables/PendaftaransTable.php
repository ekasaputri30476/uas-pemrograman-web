<?php

namespace App\Filament\Resources\Pendaftarans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PendaftaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_lengkap')
                    ->searchable(),
                TextColumn::make('tempat_lahir')
                    ->label('Tempat, tanggal')
                     ->searchable(),
                TextColumn::make('jenis_kelamin')
                ->label('jenis kelamin')
                    ->searchable(),
                TextColumn::make('alamat_asal')
                    ->label('alamat asal')
                    ->searchable(),
                TextColumn::make('alamat_saat_ini')
                    ->label('alamat saat ini')
                    ->searchable(),
                TextColumn::make('Nim')
                    ->label('Nim')
                    ->searchable(),
                TextColumn::make('jurusan')
                    ->label('Jurusan')
                    ->searchable(),
                TextColumn::make('nomor_kontak')
                    ->label('Nomor Kontak')
                    ->searchable(),
                TextColumn::make('hobi')
                    ->label('Hobi')
                    ->searchable(),
                TextColumn::make('cita_cita')
                    ->label(' Cita Cita')
                    ->searchable(),
                TextColumn::make('moto_hidup')
                ->label('Moto Hidup')
                    ->searchable(),
                TextColumn::make('info_program_dari')
                    ->label('Info Program Dari')
                    ->searchable(),
                TextColumn::make('pendidikan_sd')
                    ->label('Pendidikan SD')
                    ->searchable(),
                TextColumn::make('pendidikan_sd_tahun')
                     ->label('Pendidikan SD Tahun')
                    ->searchable(),
                TextColumn::make('pendidikan_sltp')
                    ->label('Pendidikan SLTP')
                    ->searchable(),
                TextColumn::make('pendidikan_sltp_tahun')
                    ->searchable(),
                TextColumn::make('pendidikan_slta')
                    ->searchable(),
                TextColumn::make('pendidikan_slta_tahun')
                    ->searchable(),
                TextColumn::make('organisasi_1')
                    ->label('Organisasi 1')
                    ->searchable(),
                TextColumn::make('jabatan_1')
                    ->label('Jabatan 1')
                    ->searchable(),
                TextColumn::make('tahun_1')
                    ->label('Tahun 1')
                    ->searchable(),
                TextColumn::make('organisasi_2')
                    ->label('Organisasi 2')
                    ->searchable(),
                TextColumn::make('jabatan_2')
                    ->label('Jabatan 2')
                    ->searchable(),
                TextColumn::make('tahun_2')
                    ->label('Tahun 2')
                    ->searchable(),
                TextColumn::make('organisasi_3')
                    ->label('Organisasi 3')
                    ->searchable(),
                TextColumn::make('jabatan_3')
                    ->label('Jabatan 3')
                    ->searchable(),
                TextColumn::make('tahun_3')
                    ->label('Tahun 3')
                    ->searchable(),
                TextColumn::make('organisasi_4')
                    ->label('Organisasi 4')
                    ->searchable(),
                TextColumn::make('jabatan_4')
                    ->label('Jabatan 4')
                    ->searchable(),
                TextColumn::make('tahun_4')
                    ->label('Tahun 4')
                    ->searchable(),
                TextColumn::make('program_pilihan')
                
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
