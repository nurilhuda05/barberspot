<?php

namespace App\Filament\Resources\ManagerApplications\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ManagerApplicationForm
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

                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),

                TextInput::make('phone')
                    ->label('Nomor Telepon / WhatsApp')
                    ->tel()
                    ->maxLength(20)
                    ->required(),

                Textarea::make('reason')
                    ->label('Alasan Menjadi Pengelola')
                    ->rows(4)
                    ->required()
                    ->columnSpanFull(),

                Select::make('status')
                    ->label('Status Pengajuan')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending')
                    ->required(),

                Textarea::make('rejection_reason')
                    ->label('Alasan Penolakan (Jika Ditolak)')
                    ->rows(2)
                    ->visible(fn ($get) => $get('status') === 'rejected')
                    ->columnSpanFull(),

                Select::make('reviewed_by')
                    ->label('Diperiksa Oleh')
                    ->relationship('reviewer', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),

                DateTimePicker::make('reviewed_at')
                    ->label('Waktu Pemeriksaan')
                    ->nullable(),
            ]);
    }
}
