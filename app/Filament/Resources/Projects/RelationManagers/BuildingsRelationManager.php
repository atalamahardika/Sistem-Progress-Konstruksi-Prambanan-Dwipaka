<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use Illuminate\Database\Eloquent\Model;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BuildingsRelationManager extends RelationManager
{
    protected static string $relationship = 'buildings';

    // Mengubah judul yang tampil di layar agar lebih rapi
    protected static ?string $title = 'Master Bangunan';
    protected static ?string $modelLabel = 'Bangunan';
    // Tambahkan baris ini untuk mencegah penambahan huruf "s"
    protected static ?string $pluralModelLabel = 'Bangunan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('name')
                    ->label('Nama Bangunan')
                    ->required()
                    ->placeholder('Contoh: Gedung Perkantoran Utama')
                    ->maxLength(255)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Bangunan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(), // Tombol untuk tambah bangunan
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        // Tab ini akan muncul asalkan user yang login memiliki role super_admin. Jika bukan, tab ini tidak akan muncul.
        return auth()->user()->hasRole('super_admin');
    }

    public function isReadOnly(): bool
    {
        return false; // Memaksa tabel tetap interaktif meskipun di halaman View
    }
}
