<?php

namespace App\Filament\Resources\Courses\RelationManagers;

use App\Models\Lesson;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LessonsRelationManager extends RelationManager
{
    protected static string $relationship = 'lessons';

    protected static ?string $title = 'Lesson';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul lesson')
                            ->required()
                            ->maxLength(140)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Deskripsi singkat')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),

                        FileUpload::make('video_path')
                            ->label('File video')
                            ->disk(config('elearning.video_disk'))
                            ->directory(config('elearning.video_directory'))
                            ->visibility('private')
                            ->acceptedFileTypes([
                                'video/mp4',
                                'video/webm',
                                'video/ogg',
                                'video/quicktime',
                            ])
                            ->maxSize(config('elearning.max_video_size_kb'))
                            ->storeFileNamesIn('video_original_name')
                            ->previewable(false)
                            ->openable(false)
                            ->downloadable(false)
                            ->helperText('MP4, WebM, OGG, atau MOV. File disimpan privat dan hanya diputar lewat halaman lesson.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->defaultSort('position')
            ->reorderable('position')
            ->columns([
                TextColumn::make('position')
                    ->label('#')
                    ->alignCenter()
                    ->width(40),
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('video_status')
                    ->label('Video')
                    ->badge(),
                TextColumn::make('duration_seconds')
                    ->label('Durasi')
                    ->formatStateUsing(fn (?int $state): string => Lesson::formatDuration($state) ?? '—'),
                TextColumn::make('video_size')
                    ->label('Ukuran')
                    ->formatStateUsing(fn (?int $state): string => $state
                        ? number_format($state / 1024 / 1024, 1).' MB'
                        : '—')
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah lesson')
                    ->modalHeading('Tambah lesson')
                    ->createAnother(false),
            ])
            ->recordActions([
                Action::make('preview')
                    ->label('Putar')
                    ->icon('heroicon-o-play')
                    ->url(fn (Lesson $record): string => route('courses.lessons.show', [
                        'course' => $record->course,
                        'lesson' => $record,
                    ]))
                    ->openUrlInNewTab()
                    ->visible(fn (Lesson $record): bool => $record->isReady()),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada lesson')
            ->emptyStateDescription('Tambahkan lesson pertama beserta videonya.');
    }
}
