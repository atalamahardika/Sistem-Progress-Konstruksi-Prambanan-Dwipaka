<?php

namespace App\Filament\Resources\WeeklyReports\Pages;

use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\WeeklyReports\WeeklyReportResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWeeklyReport extends EditRecord
{
    protected static string $resource = WeeklyReportResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         // DeleteAction::make(),
    //     ];
    // }

    public function getBreadcrumbs(): array
    {
        return [];
    }

    public function getTitle(): string
    {
        return 'Ubah Laporan Mingguan ke-' . $this->record->week_number;
    }

    protected function getFormActions(): array
    {
        return [];
    }

    protected function getRedirectUrl(): string
{
    // Mengambil project_id dari record yang baru saja dibuat/diupdate
    $projectId = $this->record->project_id;

    // Arahkan ke halaman View dari ProjectResource
    return ProjectResource::getUrl('view', [
        'record' => $projectId,
    ]);
}
}
