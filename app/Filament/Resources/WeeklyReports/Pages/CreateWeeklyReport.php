<?php

namespace App\Filament\Resources\WeeklyReports\Pages;

use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\WeeklyReports\WeeklyReportResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWeeklyReport extends CreateRecord
{
    protected static string $resource = WeeklyReportResource::class;

    public function getBreadcrumbs(): array
    {
        return []; // Mengembalikan array kosong untuk menghilangkan breadcrumb
    }

    public function getTitle(): string
    {
        return 'Buat Laporan Mingguan Baru';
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
