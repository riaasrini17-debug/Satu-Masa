<?php

namespace App\Filament\Resources\InvitationTemplates\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InvitationTemplatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                ImageColumn::make('thumbnail')
                    ->label('Gambar')
                    ->disk('public')
                    ->square()
                    ->size(55),

                TextColumn::make('name')
                    ->label('Nama Template')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('category')
                    ->label('Kategori Acara')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'ulang-tahun' => 'Ulang Tahun',
                        'pernikahan' => 'Pernikahan',
                        'wisuda' => 'Wisuda',
                        'acara-sekolah' => 'Acara Sekolah',
                        'corporate' => 'Corporate Event',
                        'lamaran' => 'Lamaran',
                        'lainnya' => 'Lainnya',
                        default => $state,
                    })
                    ->badge()
                    ->color('info')
                    ->searchable(),

                TextColumn::make('price')
                    ->label('Harga')
                    ->formatStateUsing(
                        fn ($state) => 'Rp ' .
                        number_format((float) $state, 0, ',', '.')
                    )
                    ->sortable(),

                TextColumn::make('is_active')
                    ->label('Status')
                    ->formatStateUsing(
                        fn ($state) => $state ? 'Aktif' : 'Nonaktif'
                    )
                    ->badge()
                    ->color(
                        fn ($state) => $state ? 'success' : 'danger'
                    ),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->filters([

                SelectFilter::make('category')
                    ->label('Kategori Acara')
                    ->options([
                        'ulang-tahun' => 'Ulang Tahun',
                        'pernikahan' => 'Pernikahan',
                        'wisuda' => 'Wisuda',
                        'acara-sekolah' => 'Acara Sekolah',
                        'corporate' => 'Corporate Event',
                        'lamaran' => 'Lamaran',
                        'lainnya' => 'Lainnya',
                    ]),

                SelectFilter::make('is_active')
                    ->label('Status Template')
                    ->options([
                        '1' => 'Aktif',
                        '0' => 'Nonaktif',
                    ]),

            ])

            ->recordActions([
                ViewAction::make()
                    ->label('Lihat'),

                EditAction::make()
                    ->label('Edit'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->requiresConfirmation(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus Terpilih'),
                ]),
            ]);
    }
}
