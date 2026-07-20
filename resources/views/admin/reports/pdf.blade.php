<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Pembayaran - Learning Studio</title>
    <style>
        @page {
            margin: 25pt 30pt;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #000000;
            background: #ffffff;
            font-size: 10pt;
            line-height: 1.4;
        }

        .header-table {
            width: 100%;
            border-bottom: 2px solid #000000;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .brand-title {
            font-size: 18pt;
            font-weight: 900;
            letter-spacing: -0.5px;
            text-transform: uppercase;
            color: #000000;
        }

        .brand-subtitle {
            font-size: 9pt;
            color: #444444;
            margin-top: 2px;
        }

        .doc-title-box {
            text-align: right;
        }

        .doc-title {
            font-size: 13pt;
            font-weight: 800;
            text-transform: uppercase;
            color: #000000;
        }

        .doc-meta {
            font-size: 8.5pt;
            color: #555555;
            margin-top: 3px;
        }

        .meta-grid {
            width: 100%;
            margin-bottom: 15px;
            border: 1px solid #000000;
            border-collapse: collapse;
        }

        .meta-grid td {
            padding: 6px 10px;
            font-size: 8.5pt;
            border: 1px solid #cccccc;
        }

        .meta-label {
            font-weight: bold;
            background-color: #f0f0f0;
            width: 18%;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .data-table th {
            background-color: #000000;
            color: #ffffff;
            font-size: 8.5pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 7px 8px;
            text-align: left;
            border: 1px solid #000000;
        }

        .data-table td {
            padding: 6px 8px;
            font-size: 8.5pt;
            border: 1px solid #dddddd;
            color: #111111;
        }

        .data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 7.5pt;
            font-weight: bold;
            border-radius: 2px;
            text-transform: uppercase;
        }

        .badge-approved {
            border: 1px solid #000000;
            background-color: #ffffff;
            color: #000000;
        }

        .badge-pending {
            border: 1px solid #666666;
            background-color: #f0f0f0;
            color: #333333;
        }

        .badge-rejected {
            border: 1px dashed #000000;
            background-color: #ffffff;
            color: #000000;
        }

        .summary-box {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .summary-box td {
            padding: 6px 10px;
            font-size: 9pt;
        }

        .summary-total {
            background-color: #f0f0f0;
            border: 1.5px solid #000000;
            font-weight: bold;
            font-size: 10pt;
        }

        .signature-table {
            width: 100%;
            margin-top: 35px;
        }

        .signature-space {
            height: 50px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 7.5pt;
            color: #777777;
            text-align: center;
            border-top: 1px solid #dddddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    {{-- KOP HEADER --}}
    <table class="header-table">
        <tr>
            <td style="width: 60%;">
                <div class="brand-title">LEARNING STUDIO</div>
                <div class="brand-subtitle">Platform E-Learning & Sertifikasi Pemrograman Online</div>
            </td>
            <td class="doc-title-box" style="width: 40%;">
                <div class="doc-title">REKAPITULASI LAPORAN</div>
                <div class="doc-meta">Tanggal Cetak: {{ date('d/m/Y H:i') }} WIB</div>
                <div class="doc-meta">Dokumen Resmi Admin Web</div>
            </td>
        </tr>
    </table>

    {{-- METADATA FILTER --}}
    <table class="meta-grid">
        <tr>
            <td class="meta-label">Periode Bulan</td>
            <td>
                @if($filterMonth === 'all')
                    Semua Bulan
                @else
                    {{ date('F', mktime(0, 0, 0, (int)$filterMonth, 1)) }}
                @endif
            </td>
            <td class="meta-label">Tahun</td>
            <td>{{ $filterYear }}</td>
        </tr>
        <tr>
            <td class="meta-label">Filter Paket</td>
            <td>{{ $filterPackage }}</td>
            <td class="meta-label">Status Transaksi</td>
            <td>{{ strtoupper($filterStatus) }}</td>
        </tr>
    </table>

    {{-- TABEL DATA --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 12%;">ID TRX</th>
                <th style="width: 23%;">Nama User</th>
                <th style="width: 25%;">Paket Kursus</th>
                <th style="width: 12%;">Metode</th>
                <th style="width: 13%;" class="text-right">Nominal</th>
                <th style="width: 10%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $index => $payment)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-bold">#TRX-{{ $payment->id }}</td>
                    <td>{{ $payment->user->name ?? 'User Unknown' }}</td>
                    <td>{{ $payment->package->name ?? '-' }}</td>
                    <td class="text-center" style="font-size: 8pt;">{{ strtoupper($payment->payment_method ?? 'Manual') }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if($payment->status === 'approved')
                            <span class="badge badge-approved">Approved</span>
                        @elseif($payment->status === 'rejected')
                            <span class="badge badge-rejected">Rejected</span>
                        @else
                            <span class="badge badge-pending">Pending</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 15px; color: #666666;">
                        Tidak ada transaksi pembayaran yang memenuhi kriteria filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- REKAP RINGKASAN --}}
    <table class="summary-box">
        <tr>
            <td style="width: 55%;"></td>
            <td style="width: 45%; padding: 0;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 4px 8px; font-size: 8.5pt;">Total Data Rekap:</td>
                        <td class="text-right font-bold" style="padding: 4px 8px; font-size: 8.5pt;">{{ number_format($totalCount) }} Transaksi</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 8px; font-size: 8.5pt;">Transaksi Disetujui:</td>
                        <td class="text-right font-bold" style="padding: 4px 8px; font-size: 8.5pt;">{{ number_format($approvedCount) }} Transaksi</td>
                    </tr>
                    <tr class="summary-total">
                        <td style="padding: 6px 8px;">TOTAL REKAP OMSET:</td>
                        <td class="text-right" style="padding: 6px 8px;">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- TANDA TANGAN --}}
    <table class="signature-table">
        <tr>
            <td style="width: 60%;"></td>
            <td style="width: 40%; text-align: center;">
                <div>Mengetahui,</div>
                <div style="font-weight: bold; margin-top: 2px;">Administrator Learning Studio</div>
                <div class="signature-space"></div>
                <div style="font-weight: bold; text-decoration: underline;">( Tim Admin Hakim )</div>
                <div style="font-size: 8pt; color: #555555;">Sistem Informasi E-Learning</div>
            </td>
        </tr>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Halaman 1 / 1 &bull; Dokumen rekapitulasi resmi dicetak secara otomatis oleh sistem Learning Studio.
    </div>

</body>
</html>
