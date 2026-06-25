<?php

namespace App\Filament\Resources\WeeklyReports\Pages;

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
}
