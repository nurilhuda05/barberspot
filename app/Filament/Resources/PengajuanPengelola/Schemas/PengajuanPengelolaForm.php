<?php

namespace App\Filament\Resources\PengajuanPengelola\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PengajuanPengelolaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Akun Pengguna')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('nama')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),

                TextInput::make('telepon')
                    ->label('Nomor Telepon / WhatsApp')
                    ->tel()
                    ->maxLength(20)
                    ->required(),

                Textarea::make('alasan')
                    ->label('Alasan Menjadi Pengelola')
                    ->rows(4)
                    ->required()
                    ->columnSpanFull(),

                Select::make('status')
                    ->label('Status Pengajuan')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                    ])
                    ->default('menunggu')
                    ->required(),

                Textarea::make('alasan_penolakan')
                    ->label('Alasan Penolakan (Jika Ditolak)')
                    ->rows(2)
                    ->visible(fn ($get) => in_array($get('status'), ['ditolak', 'rejected'], true))
                    ->columnSpanFull(),

                Select::make('ditinjau_oleh')
                    ->label('Diperiksa Oleh')
                    ->relationship('peninjau', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),

                DateTimePicker::make('ditinjau_pada')
                    ->label('Waktu Pemeriksaan')
                    ->nullable(),
            ]);
    }
}
