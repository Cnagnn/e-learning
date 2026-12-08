<?php

namespace App\Filament\Resources\Courses\Schemas;

use App\Enums\CourseStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi course')
                    ->description('Judul dan deskripsi ini yang dilihat student di katalog.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(120)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                $set('slug', Str::slug((string) $state));
                            })
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(120)
                            ->unique(ignoreRecord: true)
                            ->helperText('Dipakai pada alamat halaman, misalnya /courses/dasar-web.')
                            ->columnSpanFull(),

                        Select::make('status')
                            ->label('Status publikasi')
                            ->options(CourseStatus::class)
                            ->default(CourseStatus::Draft)
                            ->required()
                            ->native(false)
                            ->helperText('Course draft hanya terlihat oleh admin.'),

                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->required()
                            ->rows(5)
                            ->maxLength(2000)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
