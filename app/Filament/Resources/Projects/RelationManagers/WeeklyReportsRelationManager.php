<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use Filament\Actions\Action;
use Illuminate\Database\Eloquent\Model;
use App\Filament\Resources\WeeklyReports\WeeklyReportResource;
use App\Models\WeeklyReport;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WeeklyReportsRelationManager extends RelationManager
{
    protected static string $relationship = 'weeklyReports';
    protected static ?string $title = 'Laporan Mingguan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('week_number')
                    ->required()
                    ->numeric(),
                DatePicker::make('start_date')
                    ->required(),
                DatePicker::make('end_date')
                    ->required(),
                TextInput::make('video_url')
                    ->url(),
                Select::make('status')
                    ->options([
                        'Draft' => 'Draft',
                        'Pending PM' => 'Pending Project Manager',
                        'Revisi PM' => 'Revisi Project Manager',
                        'Approved' => 'Approved',
                    ])
                    ->default('Draft')
                    ->required(),
                Textarea::make('pm_notes')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('week_number')
            ->columns([
                TextColumn::make('user_id')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('week_number')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('video_url')
                    ->searchable(),
                // TextColumn::make('status')
                //     ->badge(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Draft' => 'gray',
                        'Pending PM' => 'warning',
                        'Revisi PM' => 'danger',
                        'Approved' => 'success',
                    }),
                TextColumn::make('pm_notes')
                    ->label('Catatan PM')
                    ->limit(30)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return $state && strlen($state) > 30 ? $state : null;
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->url(fn($livewire) => WeeklyReportResource::getUrl('create', ['project_id' => $livewire->ownerRecord->id]))
                    ->visible(fn() => auth()->user()->hasAnyRole(['super_admin', 'admin_lapangan'])),
            ])
            ->recordActions([
                // -------------------------------------------------------------
                // AKSES ADMIN LAPANGAN
                // -------------------------------------------------------------
                EditAction::make()
                    ->url(fn(WeeklyReport $record): string => WeeklyReportResource::getUrl('edit', ['record' => $record]))
                    // HANYA BISA DIEDIT JIKA STATUS DRAFT ATAU REVISI PM
                    ->visible(fn(Model $record) => auth()->user()->hasAnyRole(['super_admin', 'admin_lapangan']) && in_array($record->status, ['Draft', 'Revisi PM'])),
                DeleteAction::make()
                    ->modalHeading(fn(Model $record): string => 'Hapus Laporan Mingguan ke-' . $record->week_number)
                    ->modalDescription('Apakah Anda yakin ingin menghapus laporan ini? Tindakan ini tidak dapat dibatalkan.')
                    ->modalSubmitActionLabel('Hapus')
                    ->visible(fn(Model $record) => auth()->user()->hasAnyRole(['super_admin', 'admin_lapangan']) && in_array($record->status, ['Draft', 'Revisi PM'])),
                Action::make('submit_to_pm')
                    ->label('Serahkan ke PM')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->modalHeading('Serahkan Laporan?')
                    ->modalDescription('Laporan yang diserahkan akan dikunci dan tidak bisa diedit kecuali PM meminta revisi.')
                    ->action(fn(Model $record) => $record->update(['status' => 'Pending PM']))
                    // TOMBOL MUNCUL JIKA STATUS MASIH DRAFT/REVISI
                    ->visible(fn(Model $record) => auth()->user()->hasAnyRole(['super_admin', 'admin_lapangan']) && in_array($record->status, ['Draft', 'Revisi PM'])),
                // -------------------------------------------------------------
                // AKSES PROJECT MANAGER
                // -------------------------------------------------------------
                Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn(Model $record) => $record->update([
                        'status' => 'Approved',
                        'pm_notes' => null // Hapus catatan revisi sebelumnya jika disetujui
                    ]))
                    ->visible(fn(Model $record) => auth()->user()->hasAnyRole(['super_admin', 'project_manager']) && $record->status === 'Pending PM'),
                Action::make('reject')
                    ->label('Revisi')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        Textarea::make('pm_notes')
                            ->label('Catatan Revisi untuk Admin Lapangan')
                            ->required(),
                    ])
                    ->action(fn(Model $record, array $data) => $record->update([
                        'status' => 'Revisi PM',
                        'pm_notes' => $data['pm_notes']
                    ]))
                    ->visible(fn(Model $record) => auth()->user()->hasAnyRole(['super_admin', 'project_manager']) && $record->status === 'Pending PM'),

                // -------------------------------------------------------------
                // TOMBOL PREVIEW DAN UNDUH PDF
                // -------------------------------------------------------------
                Action::make('preview_pdf')
                    ->label('Lihat Laporan')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->url(fn(Model $record) => route('weekly-report.pdf', $record))
                    ->openUrlInNewTab()
                    // PM bisa melihat draft laporan yang diserahkan sebelum memutuskan setuju/tolak
                    ->visible(fn(Model $record) => $record->status !== 'Approved'),

                Action::make('download_pdf')
                    ->label('Unduh PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(fn(Model $record) => route('weekly-report.pdf', $record))
                    ->openUrlInNewTab()
                    // Semua orang bisa mengunduh PDF HANYA jika status sudah Approved
                    ->visible(fn(Model $record) => $record->status === 'Approved'),
                // Action::make('cetak_pdf')
                //     ->label('Unduh PDF')
                //     ->icon('heroicon-o-document-text')
                //     ->color('success')
                //     // Tombol ini akan bisa dilihat oleh PM, Admin, dan Super Admin
                //     ->url(fn(WeeklyReport $record) => route('weekly-report.pdf', $record))
                //     ->openUrlInNewTab(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn() => auth()->user()->hasAnyRole(['super_admin', 'admin_lapangan'])),
                ]),
            ]);
    }

    public function isReadOnly(): bool
    {
        return false; // Memaksa tabel tetap interaktif (muncul tombol) meskipun di halaman View
    }

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        // Tab hanya akan muncul untuk ketiga role ini
        return auth()->user()->hasAnyRole(['super_admin', 'admin_lapangan', 'project_manager']);
    }
}
