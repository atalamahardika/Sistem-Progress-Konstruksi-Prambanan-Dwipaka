<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $guarded = [];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
    public function buildings()
    {
        return $this->hasMany(Building::class);
    }
    public function dailyReports()
    {
        return $this->hasMany(DailyReport::class);
    }
    public function weeklyReports()
    {
        return $this->hasMany(WeeklyReport::class);
    }

    // Memudahkan ambil semua foto proyek melalui relasi bangunan
    public function projectPhotos()
    {
        return $this->hasManyThrough(ProjectPhoto::class, Building::class);
    }
}
