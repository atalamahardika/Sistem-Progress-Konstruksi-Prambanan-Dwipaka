<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyReportDetail extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'selected_photo_ids' => 'array',
        ];
    }

    public function weeklyReport()
    {
        return $this->belongsTo(WeeklyReport::class);
    }
    public function building()
    {
        return $this->belongsTo(Building::class);
    }
}
