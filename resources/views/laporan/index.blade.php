@extends('layouts.app')
@section('title', 'Laporan Penyewaan')
@section('breadcrumb')<li class="breadcrumb-item active">Laporan</li>@endsection

@section('content')
{{-- Filter --}}
<div class="card animate-in mb-3">
    <div class="card-header"><i class="bi bi-funnel me-2 text-success"></i>Filter Laporan</div>
    <div class="card-body">
        <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="{{ $dari }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="{{ $sampai }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="aktif"      {{ $status=='aktif'       ? 'selected':'' }}>Aktif</option>
                    <option value="selesai"    {{ $status=='selesai'     ? 'selected':'' }}>Selesai</option>
                    <option value="dibatalkan" {{ $status=='dibatalkan'  ? 'selected':'' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-search me-1"></i>Tampilkan
                </button>
                <a href="{{ route('laporan.pdf', request()->query()) }}" target="_blank"
                   class="btn btn-danger flex-fill">
                    <i class="bi bi-file-pdf me-1"></i>PDF
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Ringkasan --}}
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card animate-in text-center py-3" style="background:linear-gradient(135deg,#2d6a4f,#52b788)">
            <div class="card-body text-white py-2">
                <div class="fw-semibold small mb-1" style="opacity:.8">TOTAL TRANSAKSI</div>
                <div class="fw-bold" style="font-size:2rem">{{ $jumlahTransaksi }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card animate-in text-center py-3" style="background:linear-gradient(135deg,#1565c0,#42a5f5);animation-delay:.08s">
            <div class="card-body text-white py-2">
                <div class="fw-semibold small mb-1" style="opacity:.8">TOTAL PENDAPATAN</div>
                <div class="fw-bold" style="font-size:1.6rem">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card animate-in text-center py-3" style="background:linear-gradient(135deg,#f57f17,#ffca28);animation-delay:.16s">
            <div class="card-body text-white py-2">
                <div class="fw-semibold small mb-1" style="opacity:.8">RATA-RATA/TRANSAKSI</div>
                <div class="fw-bold" style="font-size:1.6rem">
                    Rp {{ $jumlahTransaksi > 0 ? number_format($totalPendapatan/$jumlahTransaksi,0,',','.') : 0 }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Rekap Bulanan --}}
    @if($rekapBulanan->count())
    <div class="col-lg-4">
        <div class="card animate-in" style="animation-delay:.24s">
            <div class="card-header"><i class="bi bi-calendar3 me-2 text-success"></i>Rekap Per Bulan</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Bulan</th><th>Jumlah</th><th>Total</th></tr></thead>
                    <tbody>
                        @foreach($rekapBulanan as $r)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($r->bulan)->translatedFormat('M Y') }}</td>
                            <td><span class="badge bg-success">{{ $r->jumlah }}</span></td>
                            <td class="fw-semibold">Rp {{ number_format($r->total,0,',','.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- Tabel Detail --}}
    <div class="col-lg-{{ $rekapBulanan->count() ? '8' : '12' }}">
        <div class="card animate-in" style="animation-delay:.32s">
            <div class="card-header"><i class="bi bi-table me-2 text-primary"></i>Detail Transaksi</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th><th>Kode</th><th>Pelanggan</th>
                                <th>Tgl Sewa</th><th>Tgl Kembali</th>
                                <th>Total</th><th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksis as $i => $t)
                            <tr>
                                <td class="text-muted">{{ $i+1 }}</td>
                                <td>
                                    <a href="{{ route('transaksi.show',$t) }}" class="fw-semibold text-success">
                                        {{ $t->kode_transaksi }}
                                    </a>
                                </td>
                                <td>{{ $t->pelanggan->nama }}</td>
                                <td>{{ $t->tanggal_sewa->format('d/m/Y') }}</td>
                                <td>{{ $t->tanggal_kembali->format('d/m/Y') }}</td>
                                <td class="fw-semibold">Rp {{ number_format($t->total_harga,0,',','.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $t->status }} px-2 py-1 rounded-pill">
                                        {{ ucfirst($t->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada data pada periode ini
                            </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
