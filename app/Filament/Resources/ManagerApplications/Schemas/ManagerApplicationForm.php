<?php

namespace App\Filament\Resources\ManagerApplications\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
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
                    ->label('Pemohon')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('business_name')
                    ->label('Nama Usaha / Barbershop')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Deskripsi Singkat')
                    ->rows(3)
                    ->columnSpanFull(),

                FileUpload::make('proof_file')
                    ->label('Bukti Usaha')
                    ->directory('manager-proofs')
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