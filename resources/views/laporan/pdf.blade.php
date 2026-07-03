<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Laporan Dokumen ArsiPSR</title>
    <style>
        @page {
            margin: 1.5cm 1cm 1.5cm 1cm;
        }
        body {
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 10px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* ── Header ──────────────────────────────────── */
        .header {
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 3px solid #3b6d11;
        }
        .header {
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 3px solid #3b6d11;
            text-align: center;
        }
        .header h3 {
            margin: 0;
            font-size: 16px;
            color: #3b6d11;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .header h4 {
            margin: 3px 0 0 0;
            font-size: 12px;
            color: #444;
            font-weight: normal;
        }
        .header .report-title {
            margin: 6px 0 0 0;
            font-size: 11px;
            font-weight: bold;
            color: #333;
            letter-spacing: 0.5px;
        }
        .header .report-period {
            margin-top: 4px;
            font-size: 10px;
            color: #555;
            font-weight: normal;
        }

        /* ── Summary Cards ────────────────────────────── */
        .summary-table {
            width: 100%;
            border: none;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .summary-table td {
            border: none;
            vertical-align: top;
        }
        .summary-card {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 8px 10px;
            text-align: center;
        }
        .summary-card .card-label {
            font-size: 9px;
            color: #666;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .summary-card .card-value {
            font-size: 16px;
            font-weight: bold;
            color: #3b6d11;
            display: block;
            margin-top: 4px;
        }
        .summary-card .card-value-sm {
            font-size: 12px;
            font-weight: bold;
            color: #3b6d11;
            display: block;
            margin-top: 4px;
        }

        /* ── Data Table ───────────────────────────────── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th,
        .data-table td {
            border: 1px solid #ccc;
            padding: 5px 6px;
            text-align: left;
            font-size: 9px;
        }
        .data-table th {
            background-color: #3b6d11;
            color: #ffffff;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .data-table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }
        .text-center {
            text-align: center;
        }

        /* ── Footer ───────────────────────────────────── */
        .footer {
            position: fixed;
            bottom: -10px;
            left: 0;
            right: 0;
            font-size: 8px;
            color: #888;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
        .footer-table {
            width: 100%;
            border: none;
            padding: 0;
            margin: 0;
            border-collapse: collapse;
        }
        .footer-table td {
            border: none;
            padding: 0;
            vertical-align: top;
            font-size: 8px;
            color: #888;
        }
    </style>
</head>
<body>
    {{-- ── Header ──────────────────────────────────── --}}
    <div class="header">
        <h3>PTPN IV REGIONAL IV</h3>
        <h4>Bidang PSR Bagian Tanaman</h4>
        <div class="report-title">LAPORAN DOKUMEN ARSIP — ArsiPSR</div>
        <div class="report-period">Periode: {{ $rentangWaktu }}</div>
    </div>

    {{-- ── Summary Cards ──────────────────────────── --}}
    <table class="summary-table">
        <tr>
            <td style="width: 33.3%; padding: 0 4px 0 0">
                <div class="summary-card">
                    <span class="card-label">Total Dokumen</span>
                    <strong class="card-value">{{ number_format($stats['total']) }}</strong>
                </div>
            </td>
            <td style="width: 33.3%; padding: 0 2px">
                <div class="summary-card">
                    <span class="card-label">Kategori Mendominasi</span>
                    <strong class="card-value-sm">{{ $stats['top_category'] }}</strong>
                </div>
            </td>
            <td style="width: 33.3%; padding: 0 0 0 4px">
                <div class="summary-card">
                    <span class="card-label">Bank Paling Aktif</span>
                    <strong class="card-value-sm">
                        @if($stats['top_bank'] !== '-')
                            {{ $stats['top_bank'] }}
                        @else
                            -
                        @endif
                    </strong>
                </div>
            </td>
        </tr>
    </table>

    {{-- ── Data Table ─────────────────────────────── --}}
    <table class="data-table">
        <thead>
            <tr>
                <th width="4%" class="text-center">No</th>
                <th width="15%">Nomor Dokumen</th>
                <th width="22%">Nama Dokumen</th>
                <th width="12%">Nama Bank</th>
                <th width="12%">Kategori</th>
                <th width="10%">Tanggal</th>
                <th width="10%">Uploader</th>
                <th width="15%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dokumen as $index => $doc)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $doc->nomor_dokumen }}</td>
                    <td>{{ $doc->nama_dokumen }}</td>
                    <td>{{ $doc->bank->nama ?? '-' }}</td>
                    <td>{{ $doc->category->nama ?? '-' }}</td>
                    <td>{{ $doc->tanggal_dokumen?->format('d/m/Y') }}</td>
                    <td>{{ $doc->uploader->nama_lengkap ?? '-' }}</td>
                    <td>
                        {{ \Illuminate\Support\Str::limit($doc->deskripsi, 40) ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Tidak ada data dokumen pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ── Footer ─────────────────────────────────── --}}
    <div class="footer">
        <table class="footer-table">
            <tr>
                <td style="width: 33%; text-align: left">
                    Dicetak Pada:<br/>{{ date('d/m/Y H:i') }}
                </td>
                <td style="width: 34%; text-align: center">
                    {{-- Page number rendered via DomPDF script below --}}
                </td>
                <td style="width: 33%; text-align: right">
                    Pencetak: {{ ucwords(strtolower($pencetak->nama_lengkap ?? '-')) }}<br/>NIK: {{ $pencetak->nik ?? '-' }}
                </td>
            </tr>
        </table>
    </div>

    {{-- ── DomPDF Page Numbering Script ───────────── --}}
    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_script(function ($pageNumber, $pageCount, $pdf, $fontMetrics) {
                $font = $fontMetrics->get_font("helvetica", "normal");
                $size = 8;
                $color = array(0.4, 0.4, 0.4);

                // "Halaman X dari Y" — centered in footer
                $text = "Halaman {$pageNumber} dari {$pageCount}";
                $width = $fontMetrics->get_text_width($text, $font, $size);
                $x = ($pdf->get_width() - $width) / 2;
                $y = $pdf->get_height() - 19; // Adjusted to align with the 2nd line of footer text
                $pdf->text($x, $y, $text, $font, $size, $color);
            });
        }
    </script>
</body>
</html>
