<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DocumentationsRelationManager extends RelationManager
{
    protected static string $relationship = 'projectPhotos';

    protected static ?string $title = 'Kolam Dokumentasi';
    protected static ?string $modelLabel = 'Dokumentasi';
    protected static ?string $pluralModelLabel = 'Dokumentasi';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                // Menyimpan user_id secara otomatis di belakang layar
                Hidden::make('user_id')
                    ->default(fn() => auth()->id()),

                Select::make('building_id')
                    ->label('Pilih Bangunan')
                    ->relationship(
                        name: 'building',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn(Builder $query, RelationManager $livewire) =>
                        $query->where('project_id', $livewire->getOwnerRecord()->id)
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('caption')
                    ->label('Keterangan Foto (Caption)')
                    ->required()
                    ->maxLength(255),

                DatePicker::make('taken_at')
                    ->label('Tanggal Pengambilan')
                    ->default(now())
                    ->required(),

                FileUpload::make('photo_path')
                    ->label('Foto Dokumentasi')
                    ->image()
                    ->directory('project-photos')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('caption')
            ->columns([
                ImageColumn::make('photo_path')
                    ->label('Foto')
                    ->square()
                    ->size(60),

                TextColumn::make('caption')
                    ->label('Keterangan')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('building.name')
                    ->label('Bangunan')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('taken_at')
                    ->label('Tgl. Pengambilan')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Diunggah Oleh')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // 1. Filter Berdasarkan Bangunan (Hanya bangunan di proyek ini)
                SelectFilter::make('building_id')
                    ->label('Filter Bangunan')
                    ->options(fn($livewire) => $livewire->getOwnerRecord()->buildings()->pluck('name', 'id')->toArray())
                    ->searchable(),

                // 2. Filter Berdasarkan Rentang Tanggal Pengambilan
                Filter::make('taken_at')
                    ->form([
                        DatePicker::make('taken_from')
                            ->label('Dari Tanggal'),
                        DatePicker::make('taken_until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['taken_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('taken_at', '>=', $date),
                            )
                            ->when(
                                $data['taken_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('taken_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['taken_from'] ?? null) {
                            $indicators['taken_from'] = 'Dari: ' . \Carbon\Carbon::parse($data['taken_from'])->translatedFormat('d M Y');
                        }
                        if ($data['taken_until'] ?? null) {
                            $indicators['taken_until'] = 'Sampai: ' . \Carbon\Carbon::parse($data['taken_until'])->translatedFormat('d M Y');
                        }
                        return $indicators;
                    }),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Foto')
                    ->visible(fn () => auth()->user()->hasAnyRole(['super_admin', 'admin_lapangan'])),
            ])
            ->actions([
                EditAction::make()
                    ->visible(fn () => auth()->user()->hasAnyRole(['super_admin', 'admin_lapangan'])),
                DeleteAction::make()
                    ->visible(fn () => auth()->user()->hasAnyRole(['super_admin', 'admin_lapangan'])),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()->hasAnyRole(['super_admin', 'admin_lapangan'])),
                ]),
            ]);
    }

    public function isReadOnly(): bool
    {
        return false; // Memaksa tabel tetap interaktif meskipun di halaman View
    }
}
