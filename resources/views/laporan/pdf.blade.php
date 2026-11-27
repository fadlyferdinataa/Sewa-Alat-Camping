<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1e293b; }

    .header { background: #2d6a4f; color: #fff; padding: 14px 20px; margin-bottom: 16px; border-radius: 6px; }
    .header h1 { font-size: 18px; font-weight: bold; }
    .header .sub { font-size: 10px; opacity: .8; margin-top: 3px; }

    .info-box { display: flex; gap: 20px; margin-bottom: 14px; }
    .info-item { flex: 1; background: #f0fdf4; border-left: 4px solid #2d6a4f; padding: 8px 12px; border-radius: 4px; }
    .info-item .label { font-size: 9px; text-transform: uppercase; color: #64748b; }
    .info-item .value { font-size: 14px; font-weight: bold; color: #2d6a4f; }

    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    thead th {
        background: #2d6a4f; color: #fff;
        padding: 7px 8px; font-size: 10px;
        text-align: left; border: 1px solid #1b4332;
    }
    tbody td { padding: 6px 8px; border: 1px solid #e2e8f0; font-size: 10px; }
    tbody tr:nth-child(even) { background: #f8fafc; }
    tbody tr:last-child td { font-weight: bold; background: #f0fdf4; }

    .status-aktif     { color: #065f46; font-weight: bold; }
    .status-selesai   { color: #1e40af; font-weight: bold; }
    .status-dibatalkan{ color: #991b1b; font-weight: bold; }

    .footer { margin-top: 20px; text-align: right; font-size: 9px; color: #64748b; }
    .text-right { text-align: right; }
</style>
</head>
<body>

<div class="header">
    <h1>🏕️ Laporan Penyewaan Alat Camping</h1>
    <div class="sub">
        Periode: {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}
        &nbsp;|&nbsp; Dicetak: {{ now()->format('d M Y H:i') }}
    </div>
</div>

<div class="info-box">
    <div class="info-item">
        <div class="label">Total Transaksi</div>
        <div class="value">{{ $transaksis->count() }}</div>
    </div>
    <div class="info-item">
        <div class="label">Transaksi Selesai</div>
        <div class="value">{{ $transaksis->where('status','selesai')->count() }}</div>
    </div>
    <div class="info-item">
        <div class="label">Total Pendapatan</div>
        <div class="value">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th width="30">#</th>
            <th width="120">Kode Transaksi</th>
            <th>Pelanggan</th>
            <th width="80">Tgl Sewa</th>
            <th width="80">Tgl Kembali</th>
            <th width="60" style="text-align:center">Hari</th>
            <th width="110" class="text-right">Total Harga</th>
            <th width="80" style="text-align:center">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transaksis as $i => $t)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $t->kode_transaksi }}</td>
            <td>{{ $t->pelanggan->nama }}</td>
            <td>{{ $t->tanggal_sewa->format('d/m/Y') }}</td>
            <td>{{ $t->tanggal_kembali->format('d/m/Y') }}</td>
            <td style="text-align:center">{{ $t->durasi }}</td>
            <td class="text-right">Rp {{ number_format($t->total_harga,0,',','.') }}</td>
            <td style="text-align:center" class="status-{{ $t->status }}">{{ ucfirst($t->status) }}</td>
        </tr>
        @endforeach
        <tr>
            <td colspan="6" class="text-right"><strong>TOTAL PENDAPATAN</strong></td>
            <td class="text-right"><strong>Rp {{ number_format($totalPendapatan,0,',','.') }}</strong></td>
            <td></td>
        </tr>
    </tbody>
</table>

<div class="footer">
    Sewa Alat Camping &copy; {{ date('Y') }} &nbsp;|&nbsp; Laporan dibuat otomatis oleh sistem
</div>

</body>
</html>
