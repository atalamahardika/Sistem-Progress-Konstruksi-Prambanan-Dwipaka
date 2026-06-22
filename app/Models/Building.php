<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    protected $guarded = [];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    public function photos()
    {
        return $this->hasMany(ProjectPhoto::class);
    }
}
