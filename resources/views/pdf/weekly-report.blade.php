<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dokumentasi Laporan Mingguan (M{{ $report->week_number }})</title>
    <style>
        /* Pengaturan Kertas dan Margin global */
        @page {
            margin: 120px 50px 80px 50px;
            /* Atas, Kanan, Bawah, Kiri */
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #000;
        }

        /* Header dan Footer statis untuk halaman isi */
        header {
            position: fixed;
            top: -90px;
            left: 0;
            right: 0;
            height: 70px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        footer {
            position: fixed;
            bottom: -50px;
            left: 0;
            right: 0;
            height: 30px;
            text-align: center;
            font-size: 10px;
            border-top: 1px solid #000;
            padding-top: 10px;
        }

        .page-break {
            page-break-after: always;
        }

        /* Halaman Cover */
        .cover-page {
            text-align: center;
            margin-top: 80px;
        }

        .cover-title {
            font-size: 24px;
            font-weight: bold;
            margin-top: 60px;
        }

        .cover-subtitle {
            font-size: 16px;
            margin-top: 10px;
        }

        .cover-project {
            font-size: 18px;
            font-weight: bold;
            margin-top: 40px;
        }

        .grid-table {
            width: 100%;
            table-layout: fixed;
            /* Memastikan kolom sama lebar */
            border-collapse: collapse;
            /* Menyatukan garis agar tidak dobel */
            margin-top: 20px;
            border: 1px solid #000;
            /* Garis luar tabel */
        }

        .grid-table td {
            width: 50%;
            padding: 10px;
            text-align: center;
            vertical-align: top;
            border: 1px solid #000;
            /* Garis di setiap sel */
        }

        /* Wrapper foto tetap sama */
        .img-wrapper {
            width: 3.4in;
            height: 3in;
            overflow: hidden;
            margin: 0 auto;
            border: none;
            /* Hilangkan border wrapper jika ingin menyatu dengan tabel */
        }

        .img-wrapper img {
            width: 3.4in;
            height: 3in;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .img-caption {
            font-weight: bold;
            margin-top: 8px;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>

<body>
    @if ($report->status !== 'Approved')
        <style>
            /* Mengatur kontainer watermark agar memenuhi dan melebihi ukuran kertas */
            .watermark-container {
                position: fixed;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                transform: rotate(-35deg);
                /* Memiringkan teks secara diagonal */
                z-index: 9999;
                /* Memaksa watermark berada di LAPISAN PALING ATAS menutupi foto/tabel */
                pointer-events: none;
                /* Agar tidak menghalangi jika kursor mouse digerakkan di atasnya */
            }

            /* Desain teks watermark */
            .watermark-text {
                font-family: Arial, sans-serif;
                font-size: 35px;
                font-weight: bold;
                color: rgba(255, 0, 0, 0.15);
                /* Warna merah dengan transparansi 15% (tidak menutupi tulisan asli) */
                line-height: 3;
                /* Jarak vertikal antar baris */
                text-align: center;
                white-space: nowrap;
            }
        </style>

        <div class="watermark-container">
            @for ($i = 0; $i < 40; $i++)
                <div class="watermark-text">
                    @for ($j = 0; $j < 10; $j++)
                        DRAFT &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    @endfor
                </div>
            @endfor
        </div>
    @endif

    <div class="cover-page">
        <h2>KEMENTERIAN PERTAHANAN REPUBLIK INDONESIA</h2>
        <br><br>
        <p>PT. PRAMBANAN DWIPAKA (General Contractor) | PT PRIMEGA SANIYYA LESTARI (Construction Management)</p>

        <div class="cover-title">
            DOKUMENTASI PEKERJAAN<br>
            MINGGU KE-{{ $report->week_number }}
        </div>

        <div class="cover-subtitle">
            ({{ strtoupper($report->start_date->translatedFormat('d F Y')) }} -
            {{ strtoupper($report->end_date->translatedFormat('d F Y')) }})
        </div>

        <div class="cover-project">
            PROYEK {{ strtoupper($report->project->name ?? 'PEMBANGUNAN YTP 886 TULUNGAGUNG') }}
        </div>
    </div>

    <div class="page-break"></div>

    <header>
        <table width="100%">
            <tr>
                <td width="33%"><strong>LOGO KEMHAN</strong><br>Republik Indonesia</td>
                <td width="33%" align="center"><strong>PT PRAMBANAN DWIPAKA</strong><br>General Contractor</td>
                <td width="33%" align="right"><strong>PT PRIMEGA SANIYYA</strong><br>Construction Management</td>
            </tr>
        </table>
    </header>

    <footer>
        Puskon Baloghan Kemhan - Dokumen Laporan Mingguan
    </footer>

    @foreach($report->details as $detail)
        <main>
            <h2 style="text-align: center; width: 100%; margin-bottom: 20px; text-transform: uppercase;">
                PEKERJAAN <br>{{ strtoupper($report->project->name ?? 'PEMBANGUNAN YTP 886 TULUNGAGUNG') }}
            </h2>
            <table class="grid-table" style="table-layout: fixed; width: 100%; border-collapse: collapse;">
                <tr>
                    <td colspan="2"
                        style="font-weight: bold; padding: 10px; border: 1px solid #000; background-color: #f2f2f2; text-align: center;">
                        PEKERJAAN {{ strtoupper($detail->building->name) }}
                    </td>
                </tr>

                @foreach($detail->photos->chunk(2) as $chunk)
                    <tr>
                        @foreach($chunk as $photo)
                            <td
                                style="border-left: 1px solid #000; border-right: 1px solid #000; border-top: 1px solid #000; padding: 10px; text-align: center;">
                                <div class="img-wrapper">
                                    <img src="{{ public_path('storage/' . $photo->photo_path) }}" alt="Foto">
                                </div>
                            </td>
                        @endforeach
                        {{-- Tambahkan sel kosong jika jumlah ganjil --}}
                        @if($chunk->count() < 2)
                            <td style="border-left: 1px solid #000; border-right: 1px solid #000; border-top: 1px solid #000;">
                                &nbsp;</td>
                        @endif
                    </tr>

                    <tr>
                        @foreach($chunk as $photo)
                            <td
                                style="border-left: 1px solid #000; border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 5px 10px 10px 10px; text-align: center; font-weight: bold; font-size: 14px;">
                                {{ $photo->caption }}
                            </td>
                        @endforeach
                        {{-- Tambahkan sel kosong jika jumlah ganjil --}}
                        @if($chunk->count() < 2)
                            <td style="border-left: 1px solid #000; border-right: 1px solid #000; border-bottom: 1px solid #000;">
                                &nbsp;</td>
                        @endif
                    </tr>
                @endforeach
            </table>
        </main>

        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

</body>

</html>