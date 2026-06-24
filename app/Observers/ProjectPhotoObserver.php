<?php

namespace App\Observers;

use Illuminate\Support\Facades\Storage;
use App\Models\ProjectPhoto;

class ProjectPhotoObserver
{
    /**
     * Handle the ProjectPhoto "created" event.
     */
    public function created(ProjectPhoto $projectPhoto): void
    {
        //
    }

    /**
     * Handle the ProjectPhoto "updated" event.
     */
    public function updated(ProjectPhoto $projectPhoto): void
    {
        // Mengecek apakah kolom photo_path berubah (foto baru diunggah)
        if ($projectPhoto->isDirty('photo_path')) {
            // Mengambil path foto lama yang tersimpan di database sebelum diganti
            $oldPhoto = $projectPhoto->getOriginal('photo_path');

            // Menghapus file lama dari storage jika memang ada
            if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }
    }

    /**
     * Handle the ProjectPhoto "deleted" event.
     */
    public function deleted(ProjectPhoto $projectPhoto): void
    {
        // Menghapus foto fisik saat data record foto dihapus dari database
        if ($projectPhoto->photo_path && Storage::disk('public')->exists($projectPhoto->photo_path)) {
            Storage::disk('public')->delete($projectPhoto->photo_path);
        }
    }

    /**
     * Handle the ProjectPhoto "restored" event.
     */
    public function restored(ProjectPhoto $projectPhoto): void
    {
        //
    }

    /**
     * Handle the ProjectPhoto "force deleted" event.
     */
    public function forceDeleted(ProjectPhoto $projectPhoto): void
    {
        //
    }
}
