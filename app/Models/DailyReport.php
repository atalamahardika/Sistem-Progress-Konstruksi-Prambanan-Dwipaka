<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'weather' => 'array',
            'workforce' => 'array',
            'activities' => 'array',
            'materials_in' => 'array',
            'equipments_used' => 'array',
            'problem_solution' => 'array', // Photos dihapus, ganti ini
        ];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}