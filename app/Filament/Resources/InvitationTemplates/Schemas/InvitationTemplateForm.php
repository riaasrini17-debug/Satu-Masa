<?php

namespace App\Filament\Resources\InvitationTemplates\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;

class InvitationTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Template')
                    ->required()
                    ->maxLength(255),

                TextInput::make('slug')
                    ->label('Slug URL')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Select::make('category')
                    ->label('Kategori Acara')
                    ->options([
                        'ulang-tahun' => 'Ulang Tahun',
                        'pernikahan' => 'Pernikahan',
                        'wisuda' => 'Wisuda',
                        'acara-sekolah' => 'Acara Sekolah',
                        'corporate' => 'Corporate Event',
                        'lamaran' => 'Lamaran',
                        'lainnya' => 'Lainnya',
                    ])
                    ->searchable()
                    ->required(),

                Textarea::make('description')
                    ->label('Deskripsi Template')
                    ->rows(4),

                TextInput::make('price')
                    ->label('Harga Template')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0)
                    ->default(0)
                    ->required(),

                FileUpload::make('thumbnail')
                    ->label('Gambar Template')
                    ->image()
                    ->disk('public')
                    ->directory('invitation-templates'),

                TextInput::make('preview_url')
                    ->label('Link Preview')
                    ->url()
                    ->maxLength(255),

                Toggle::make('is_active')
                    ->label('Tampilkan Template')
                    ->default(true),
            ]);
    }
}