<?php

namespace App\Filament\Resources\PengajuanPengelola\Tables;

use App\Models\PengajuanPengelola;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class PengajuanPengelolaTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.email')
                    ->label('Email Akun')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('telepon')
                    ->label('No. Telepon / WA')
                    ->searchable(),

                TextColumn::make('alasan')
                    ->label('Alasan')
                    ->limit(35),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'disetujui', 'approved' => 'success',
                        'menunggu', 'pending' => 'warning',
                        'ditolak', 'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'disetujui', 'approved' => 'Disetujui',
                        'menunggu', 'pending' => 'Menunggu',
                        'ditolak', 'rejected' => 'Ditolak',
                        default => ucfirst($state),
                    })
                    ->sortable(),

                TextColumn::make('peninjau.name')
                    ->label('Pemeriksa')
                    ->placeholder('-'),

                TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Setujui')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (PengajuanPengelola $record) => in_array($record->status, ['menunggu', 'pending'], true))
                    ->action(function (PengajuanPengelola $record) {
                        $record->update([
                            'status' => 'disetujui',
                            'ditinjau_oleh' => Auth::id(),
                            'ditinjau_pada' => now(),
                        ]);

                        Notification::make()
                            ->title('Pengajuan Disetujui')
                            ->body("User {$record->user->name} kini menjadi Pengelola Barbershop.")
                            ->success()
                            ->send();
                    }),

                Action::make('reject')
                    ->label('Tolak')
                    ->color('danger')
                    ->form([
                        Textarea::make('alasan_penolakan')
                            ->label('Alasan Penolakan')
                            ->required(),
                    ])
                    ->visible(fn (PengajuanPengelola $record) => in_array($record->status, ['menunggu', 'pending'], true))
                    ->action(function (PengajuanPengelola $record, array $data) {
                        $record->update([
                            'status' => 'ditolak',
                            'alasan_penolakan' => $data['alasan_penolakan'],
                            'ditinjau_oleh' => Auth::id(),
                            'ditinjau_pada' => now(),
                        ]);

                        Notification::make()
                            ->title('Pengajuan Ditolak')
                            ->warning()
                            ->send();
                    }),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
