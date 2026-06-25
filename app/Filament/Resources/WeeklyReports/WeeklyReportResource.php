<?php

namespace App\Filament\Resources\WeeklyReports;

use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Utilities\Get;
use App\Filament\Resources\WeeklyReports\Pages\CreateWeeklyReport;
use App\Filament\Resources\WeeklyReports\Pages\EditWeeklyReport;
use App\Filament\Resources\WeeklyReports\Pages\ListWeeklyReports;
use App\Filament\Resources\WeeklyReports\Schemas\WeeklyReportForm;
use App\Filament\Resources\WeeklyReports\Tables\WeeklyReportsTable;
use App\Models\WeeklyReport;
use BackedEnum;
use Filament\Forms\Components\Hidden;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WeeklyReportResource extends Resource
{
    protected static ?string $model = WeeklyReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'week_number';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Wizard::make([
                    // LANGKAH 1: INFORMASI UMUM
                    Step::make('Informasi Laporan')
                        ->description('Tentukan minggu dan periode tanggal laporan')
                        ->icon('heroicon-o-calendar')
                        ->schema([
                            // Hidden field untuk menyimpan relasi tanpa harus diinput manual
                            Hidden::make('project_id')
                                ->default(request()->query('project_id')),
                            Hidden::make('user_id')
                                ->default(auth()->id()),

                            TextInput::make('week_number')
                                ->label('Laporan Minggu Ke-')
                                ->numeric()
                                ->required()
                                ->prefix('Minggu ke-'),

                            TextInput::make('video_url')
                                ->label('Link Video YouTube (Opsional)')
                                ->url()
                                ->placeholder('https://youtube.com/...'),

                            DatePicker::make('start_date')
                                ->label('Tanggal Mulai')
                                ->required()
                                ->displayFormat('d M Y'),

                            DatePicker::make('end_date')
                                ->label('Tanggal Selesai')
                                ->required()
                                ->displayFormat('d M Y')
                                ->afterOrEqual('start_date'),
                        ])->columns(2),

                    // LANGKAH 2: PEMILIHAN FOTO PER BANGUNAN
                    Step::make('Dokumentasi Bangunan')
                        ->description('Pilih 4 foto terbaik untuk masing-masing bangunan/pekerjaan')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            Repeater::make('details') // Sesuai dengan nama relasi di Model WeeklyReport
                                ->relationship()
                                ->label('Daftar Bangunan & Pekerjaan')
                                ->addActionLabel('Tambah Bangunan/Pekerjaan Lain')
                                ->schema([
                                    Select::make('building_id')
                                        ->label('Pilih Bangunan / Pekerjaan')
                                        ->required()
                                        ->options(function (Get $get) {
                                            // Mengambil ID Proyek dari root form
                                            $projectId = $get('../../project_id');
                                            if (!$projectId)
                                                return [];

                                            // Hanya memunculkan bangunan yang ada di proyek ini
                                            return \App\Models\Building::where('project_id', $projectId)
                                                ->pluck('name', 'id');
                                        })
                                        ->searchable()
                                        ->reactive(), // Memicu update agar select foto di bawahnya bisa filter (jika diperlukan nanti)

                                    Select::make('selected_photo_ids')
                                        ->label('Pilih 4 Foto Utama')
                                        ->multiple()
                                        ->required()
                                        ->minItems(4)
                                        ->maxItems(4)
                                        ->validationMessages([
                                            'min' => 'Bangunan ini belum lengkap! Anda harus memilih tepat 4 foto.',
                                            'max' => 'Terlalu banyak! Anda hanya boleh memilih 4 foto.',
                                        ])
                                        ->allowHtml()
                                        ->options(function (Get $get) {
                                            $projectId = $get('../../project_id');
                                            $buildingId = $get('building_id');

                                            // AMBIL NILAI TANGGAL DARI LANGKAH 1
                                            $startDate = $get('../../start_date');
                                            $endDate = $get('../../end_date');

                                            if (!$projectId)
                                                return [];

                                            // Query dasar: Ambil foto dari proyek ini
                                            $query = \App\Models\ProjectPhoto::where('project_id', $projectId);

                                            // FILTER BANGUNAN
                                            if ($buildingId) {
                                                $query->where('building_id', $buildingId);
                                            }

                                            // FILTER RENTANG TANGGAL
                                            if ($startDate && $endDate) {
                                                // Memastikan foto yang tampil hanya yang diambil (taken_at) di antara tanggal mulai dan akhir
                                                $query->whereBetween('taken_at', [$startDate, $endDate]);
                                            }

                                            // TAMBAHAN TERBARU: Urutkan dari yang terbaru ke terlama berdasarkan tanggal pengambilan
                                            $query->orderByDesc('taken_at')->orderByDesc('id');

                                            $photos = $query->get();

                                            return $photos->mapWithKeys(function ($photo) {
                                                // Menggunakan 'photo_path' sesuai migration Anda
                                                $url = \Illuminate\Support\Facades\Storage::url($photo->photo_path);

                                                // Menggunakan 'taken_at' karena lebih representatif untuk laporan lapangan
                                                $tanggal = $photo->taken_at ? $photo->taken_at->format('d M Y') : 'Tanggal tidak diketahui';

                                                // Menggunakan 'caption' sesuai migration Anda
                                                $caption = htmlspecialchars($photo->caption ?? 'Tanpa Keterangan');

                                                // Desain UI Card Kecil di dalam Dropdown
                                                $html = "
                                                    <div style='display: flex; align-items: center; gap: 12px;'>
                                                        <img src='{$url}' alt='thumbnail' style='width: 48px; height: 48px; object-fit: cover; border-radius: 6px; border: 1px solid #e5e7eb;' />
                                                        <div style='display: flex; flex-direction: column;'>
                                                            <span style='font-weight: 600; font-size: 0.875rem;'>{$caption}</span>
                                                            <span style='font-size: 0.75rem; color: #6b7280;'>Tanggal Pengambilan: {$tanggal}</span>
                                                        </div>
                                                    </div>
                                                ";

                                                return [$photo->id => $html];
                                            })->toArray();
                                        })
                                        ->searchable()
                                        ->preload(),
                                ])
                                ->columns(2)
                                ->collapsible() // Agar bisa diciutkan jika sudah banyak
                                ->itemLabel(
                                    fn(array $state): ?string =>
                                    $state['building_id'] ? \App\Models\Building::find($state['building_id'])?->name : null
                                ),
                        ]),
                ])
                    ->columnSpanFull() // Memastikan wizard memenuhi lebar layar
                    ->submitAction(new \Illuminate\Support\HtmlString('<button type="submit" style="color: #ffffff; background-color: #28a745; border: 1px solid transparent; padding: 10px 16px; font-size: 0.875rem; font-weight: 500; line-height: 1.25; border-radius: 0.375rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); cursor: pointer; transition: all 0.2s;" onmouseover="this.style.backgroundColor=\'#218838\'" onmouseout="this.style.backgroundColor=\'#28a745\'" onfocus="this.style.boxShadow=\'0 0 0 4px rgba(40, 167, 69, 0.4)\'; this.style.outline=\'none\'" onblur="this.style.boxShadow=\'0 1px 2px 0 rgba(0, 0, 0, 0.05)\'">Simpan Laporan Mingguan</button>')), // Menangani bug tombol submit wizard
            ]);
    }

    public static function table(Table $table): Table
    {
        return WeeklyReportsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWeeklyReports::route('/'),
            'create' => CreateWeeklyReport::route('/create'),
            'edit' => EditWeeklyReport::route('/{record}/edit'),
        ];
    }

    // Tetap sembunyikan dari sidebar
    protected static bool $shouldRegisterNavigation = false; 

    // Batasi siapa yang boleh membuka halaman/URL form ini
    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'admin_lapangan', 'project_manager']);
    }
}
