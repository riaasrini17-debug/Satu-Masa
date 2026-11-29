<?php

namespace App\Filament\Resources\InvitationTemplates\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Schema;

class InvitationTemplateInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('name')
                    ->label('Nama Template'),

                TextEntry::make('slug')
                    ->label('Slug URL'),

                TextEntry::make('category')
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
                    }),

                TextEntry::make('description')
                    ->label('Deskripsi Template')
                    ->placeholder('-')
                    ->columnSpanFull(),

                TextEntry::make('price')
                    ->label('Harga Template')
                    ->formatStateUsing(
                        fn ($state) => 'Rp ' .
                        number_format((float) $state, 0, ',', '.')
                    ),

                ImageEntry::make('thumbnail')
                    ->label('Gambar Template')
                    ->disk('public')
                    ->height(180)
                    ->placeholder('Belum ada gambar'),

                TextEntry::make('preview_url')
                    ->label('Link Preview')
                    ->url(
                        fn ($state) => $state ?: null,
                        shouldOpenInNewTab: true
                    )
                    ->placeholder('Belum ada preview'),

                TextEntry::make('is_active')
                    ->label('Status Template')
                    ->formatStateUsing(
                        fn ($state) => $state ? 'Aktif' : 'Nonaktif'
                    )
                    ->badge()
                    ->color(
                        fn ($state) => $state ? 'success' : 'danger'
                    ),

                TextEntry::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d M Y, H:i'),

                TextEntry::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i'),

            ]);
    }
}
