<?php

namespace App\Observers;

use Illuminate\Support\Facades\Storage;
use App\Models\Project;

class ProjectObserver
{
    // Array field logo yang perlu diawasi
    protected array $logoFields = [
        'project_owner_logo',
        'construction_management_logo',
        'main_contractor_logo'
    ];
    /**
     * Handle the Project "created" event.
     */
    public function created(Project $project): void
    {
        //
    }

    /**
     * Handle the Project "updated" event.
     */
    public function updated(Project $project): void
    {
        foreach ($this->logoFields as $field) {
            // Jika field logo berubah (diunggah baru)
            if ($project->isDirty($field)) {
                $oldLogo = $project->getOriginal($field);

                // Hapus file lama jika ada
                if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }
            }
        }
    }

    /**
     * Handle the Project "deleted" event.
     */
    public function deleted(Project $project): void
    {
        // Hapus semua foto logo saat data project dihapus
        foreach ($this->logoFields as $field) {
            if ($project->$field && Storage::disk('public')->exists($project->$field)) {
                Storage::disk('public')->delete($project->$field);
            }
        }
    }

    /**
     * Handle the Project "restored" event.
     */
    public function restored(Project $project): void
    {
        //
    }

    /**
     * Handle the Project "force deleted" event.
     */
    public function forceDeleted(Project $project): void
    {
        //
    }
}
