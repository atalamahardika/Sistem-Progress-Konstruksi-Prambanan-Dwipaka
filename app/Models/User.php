<?php

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasName
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, LogsActivity;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function projects() { return $this->belongsToMany(Project::class); }
    public function dailyReports() { return $this->hasMany(DailyReport::class); }

    public function canAccessPanel(\Filament\Panel $panel): bool
    {
        return true; 
    }

    public function getFilamentName(): string
    {
        // Mengambil nama role pertama yang dimiliki user, lalu merapikan teksnya
        $roleName = $this->roles->first() 
            ? Str::title(str_replace('_', ' ', $this->roles->first()->name)) 
            : 'No Role';
            
        // Menampilkan output: "Nama User | Role"
        return "{$this->name} | {$roleName}";
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email']) // Menentukan kolom apa saja yang pantau
            ->logOnlyDirty();             // Hanya rekam log jika ada data yang benar-benar berubah
    }
}
