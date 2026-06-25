<?php

namespace App\Http\Controllers;

use App\Models\ProjectPhoto;
use App\Models\WeeklyReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class WeeklyReportPdfController extends Controller
{
    public function download(WeeklyReport $record)
    {
        // 1. Muat relasi utama agar query tidak berat (Eager Loading)
        $record->load(['project', 'details.building']);

        // 2. Siapkan data foto untuk masing-masing bangunan
        // Karena selected_photo_ids bentuknya array JSON [1,2,3,4], kita tarik langsung dari DB
        foreach ($record->details as $detail) {
            $detail->photos = ProjectPhoto::whereIn('id', $detail->selected_photo_ids)->get();
        }

        // 3. Masukkan data ke dalam view Blade PDF
        $pdf = Pdf::loadView('pdf.weekly-report', [
            'report' => $record
        ]);

        // Atur ukuran kertas ke A4 Portrait
        $pdf->setPaper('A4', 'portrait');

        // Menggunakan stream() agar bisa di-preview di browser (tidak langsung terunduh)
        // Jika nanti ingin langsung terunduh, ganti 'stream' menjadi 'download'
        return $pdf->stream('DOKUMENTASI-M' . $record->week_number . '.pdf');
    }
}
