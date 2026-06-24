<?php

namespace App\Filament\Resources\Projects;

use Filament\Schemas\Components\Grid;
use Illuminate\Database\Eloquent\Attributes\Visible;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\Projects\RelationManagers\DocumentationsRelationManager;
use App\Filament\Resources\Projects\RelationManagers\BuildingsRelationManager;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Components\Section;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Resources\Projects\Pages\ViewProject;
use App\Filament\Resources\Projects\Schemas\ProjectForm;
use App\Filament\Resources\Projects\Schemas\ProjectInfolist;
use App\Filament\Resources\Projects\Tables\ProjectsTable;
use App\Models\Project;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Informasi Proyek')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('project_number')
                            ->label('Nomor Proyek')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->placeholder('Contoh: TRAK/637/IV/PUSKON'),
                        TextInput::make('name')
                            ->label('Nama Proyek')
                            ->required()
                            ->placeholder('Contoh: YTP 886 Tulungagung'),
                        TextInput::make('work_package')
                            ->label('Paket / Pekerjaan')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Durasi & Status')
                    ->columns(3)
                    // ->columnSpanFull()
                    ->schema([
                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->required(),
                        DatePicker::make('end_date')
                            ->label('Tanggal Selesai'),
                        Select::make('status')
                            ->label('Status Proyek')
                            ->options([
                                'Active' => 'Active',
                                'Completed' => 'Completed',
                            ])
                            ->default('Active')
                            ->required(),
                    ]),

                Section::make('Tim Proyek (Assign Users)')
                    ->columns(1)
                    ->description('Pilih siapa saja yang bertugas dan memiliki akses ke proyek ini.')
                    ->schema([
                        Select::make('users') // 'users' ini memanggil nama relasi belongsToMany di Model Project
                            ->relationship(name: 'users', titleAttribute: 'name') // 'name' adalah kolom nama di tabel users
                            ->multiple() // Mengizinkan pilih lebih dari 1 orang
                            ->preload()
                            ->searchable()
                            ->label('Anggota Tim Terlibat')
                            ->placeholder('Pilih PM, Admin Lapangan, atau Inspector...')
                            ->columnSpanFull(),
                    ]),

                Section::make('Pihak Terlibat & Logo')
                    ->description('Masukkan nama instansi beserta logonya untuk kop surat laporan')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('project_owner')
                            ->label('Nama Project Owner')
                            ->required(),
                        FileUpload::make('project_owner_logo')
                            ->label('Logo Project Owner')
                            ->image()
                            ->disk('public')
                            ->directory('project-logos'),

                        TextInput::make('construction_management')
                            ->label('Nama Construction Management (MK)')
                            ->required(),
                        FileUpload::make('construction_management_logo')
                            ->label('Logo Construction Management')
                            ->image()
                            ->disk('public')
                            ->directory('project-logos'),

                        TextInput::make('main_contractor')
                            ->label('Nama Main Contractor')
                            ->required(),
                        FileUpload::make('main_contractor_logo')
                            ->label('Logo Main Contractor')
                            ->image()
                            ->disk('public')
                            ->directory('project-logos')
                            ->moveFiles(false),
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        $isSuperAdmin = auth()->user()->hasRole('super_admin');

        return $schema
            ->schema([
                Section::make('Informasi Proyek')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('project_number')
                            ->label('Nomor Proyek'),
                        TextEntry::make('name')
                            ->label('Nama Proyek'),
                        TextEntry::make('work_package')
                            ->label('Paket / Pekerjaan')
                            ->columnSpanFull(),
                    ]),

                Grid::make([
                    'default' => 1,
                    'md' => 2,
                ])
                    ->columnSpanFull()
                    ->schema([

                        Section::make('Durasi & Status')
                            ->columns(3)
                            // Jika Super Admin, pakai 1 kolom grid (berbagi ruang). 
                            // Jika bukan, penuhi seluruh lebar layar (columnSpanFull).
                            ->columnSpan($isSuperAdmin ? 1 : 2)
                            ->schema([
                                TextEntry::make('start_date')
                                    ->label('Tanggal Mulai')
                                    ->date('d M Y'),
                                TextEntry::make('end_date')
                                    ->label('Tanggal Selesai')
                                    ->date('d M Y')
                                    ->placeholder('-'),
                                TextEntry::make('status')
                                    ->label('Status Proyek')
                                    ->badge()
                                    ->color(fn(string $state): string => match ($state) {
                                        'Active' => 'success',
                                        'Completed' => 'gray',
                                        default => 'primary',
                                    }),
                            ]),

                        Section::make('Tim Proyek (Assign Users)')
                            ->columns(1)
                            // Jika BUKAN Super Admin, sembunyikan section ini
                            ->hidden(!$isSuperAdmin)
                            ->columnSpan(1) // Ambil sisa 1 kolom grid jika tampil
                            ->schema([
                                TextEntry::make('users')
                                    ->label('Anggota Tim Terlibat')
                                    // Menampilkan badge daftar nama agar lebih rapi
                                    ->badge()
                                    ->getStateUsing(fn(Project $record) => $record->users->pluck('name')),
                            ]),
                    ]), // Akhir dari Grid pembungkus

                Section::make('Pihak Terlibat & Logo')
                    ->hidden(!$isSuperAdmin) // Hanya tampil untuk Super Admin
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('project_owner')
                            ->label('Nama Project Owner'),
                        ImageEntry::make('project_owner_logo')
                            ->label('Logo Project Owner')
                            ->extraImgAttributes([
                                'style' => 'max-width:100%; height:100; object-fit:contain;',
                            ]),
                        TextEntry::make('construction_management')
                            ->label('Nama Construction Management (MK)'),
                        ImageEntry::make('construction_management_logo')
                            ->label('Logo Construction Management')
                            ->extraImgAttributes([
                                'style' => 'max-width:100%; height:100; object-fit:contain;',
                            ]),

                        TextEntry::make('main_contractor')
                            ->label('Nama Main Contractor'),
                        ImageEntry::make('main_contractor_logo')
                            ->label('Logo Main Contractor')
                            ->extraImgAttributes([
                                'style' => 'max-width:100%; height:100; object-fit:contain;',
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('project_number')
                    ->label('Nomor Proyek')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama Proyek')
                    ->searchable(),
                TextColumn::make('project_owner')
                    ->label('Project Owner')
                    ->searchable(),
                TextColumn::make('start_date')
                    ->label('Tgl. Mulai')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Active' => 'success',
                        'Completed' => 'gray',
                    }),
            ])
            ->filters([
                // Nantinya bisa ditambahkan filter status (Active/Completed) di sini
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            BuildingsRelationManager::class,
            DocumentationsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjects::route('/'),
            'create' => CreateProject::route('/create'),
            'view' => ViewProject::route('/{record}'),
            'edit' => EditProject::route('/{record}/edit'),
        ];
    }

    // Tambahkan method ini untuk membatasi akses data proyek berdasarkan role user
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        // Jika BUKAN Super Admin, filter data berdasarkan assignment di pivot table
        if (!$user->hasRole('super_admin')) {
            $query->whereHas('users', function (Builder $q) use ($user) {
                $q->where('users.id', $user->id);
            });
        }

        return $query;
    }
}
