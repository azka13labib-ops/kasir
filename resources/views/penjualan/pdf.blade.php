<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
            padding: 0;
            margin: 0;
        }
        .header {
            margin-bottom: 20px;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 22px;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            font-weight: 900;
            letter-spacing: -0.5px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            font-weight: bold;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        .meta-label {
            font-weight: bold;
            text-transform: uppercase;
            width: 120px;
            font-size: 10px;
            color: #555;
        }
        .meta-value {
            font-weight: bold;
        }
        .summary-box {
            background-color: #f3f4f6;
            border: 2px solid #000;
            padding: 12px;
            margin-bottom: 25px;
        }
        .summary-box table {
            width: 100%;
        }
        .summary-box td {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .summary-value {
            font-size: 16px;
            font-weight: 900;
            text-align: right;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            border: 2px solid #000;
            margin-bottom: 30px;
        }
        .data-table th {
            background-color: #000;
            color: #fff;
            text-transform: uppercase;
            font-size: 10px;
            font-weight: bold;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #000;
        }
        .data-table td {
            padding: 8px 10px;
            border: 1px solid #ddd;
            vertical-align: top;
        }
        .data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            background-color: #e5e7eb;
            padding: 2px 6px;
            border: 1px solid #000;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .item-list {
            margin: 0;
            padding-left: 15px;
            font-size: 11px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Transaksi Penjualan</h1>
        <p>Aplikasi Kasir (POS) • Laporan Sistem Real-time</p>
    </div>

    <table class="meta-table">
        <tr>
            <td class="meta-label">Periode Laporan</td>
            <td class="meta-value">: 
                @if($startDate && $endDate)
                    {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
                @else
                    Semua Riwayat Penjualan
                @endif
            </td>
        </tr>
        <tr>
            <td class="meta-label">Tanggal Cetak</td>
            <td class="meta-value">: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="meta-label">Dicetak Oleh</td>
            <td class="meta-value">: {{ Auth::user()->displayName }} (Kasir)</td>
        </tr>
    </table>

    @php
        $totalTransactions = $penjualan->count();
        $totalRevenue = 0;
        $totalQty = 0;

        foreach($penjualan as $item) {
            $totalRevenue += $item->details->sum('total_harga');
            $totalQty += $item->details->sum('jumlah');
        }
    @endphp

    <div class="summary-box">
        <table>
            <tr>
                <td>Total Transaksi: <span style="font-size: 14px; font-weight: 900;">{{ $totalTransactions }}</span></td>
                <td>Total Item Terjual: <span style="font-size: 14px; font-weight: 900;">{{ $totalQty }} pcs</span></td>
                <td class="text-right">Total Pendapatan: <span class="summary-value" style="color: #0d9488;">Rp {{ number_format($totalRevenue, 2, ',', '.') }}</span></td>
            </tr> 
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 12%;">ID Transaksi</th>
                <th style="width: 18%;">Tanggal</th>
                <th style="width: 15%;">Kasir</th>
                <th>Detail Barang</th>
                <th style="width: 20%;" class="text-right">Total Belanja</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penjualan as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center" style="font-weight: bold;">{{ $item->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pesan)->translatedFormat('d F Y') }}</td>
                    <td><span class="badge">{{ $item->kasir->displayName }}</span></td>
                    <td>
                        <ul class="item-list">
                            @foreach($item->details as $detail)
                                <li>{{ $detail->barang->nama }} ({{ $detail->jumlah }}x Rp {{ number_format($detail->barang->harga, 0, ',', '.') }})</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="text-right" style="font-weight: bold;">
                        Rp {{ number_format($item->details->sum('total_harga'), 2, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 30px; color: #999; font-weight: bold; text-transform: uppercase;">
                        Data kosong
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat otomatis oleh sistem Aplikasi Kasir pada {{ date('Y-m-d H:i:s') }}.
    </div>

</body>
</html>
