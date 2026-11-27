@extends('layouts.app')
@section('title', 'Dashboard')
@push('styles')
<style>
.stat-card { min-height: 110px; }
.chart-container { position: relative; height: 300px; }
</style>
@endpush

@section('content')
{{-- ── Stat Cards ── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card stat-card animate-in" style="background:linear-gradient(135deg,#2d6a4f,#52b788)">
            <div class="card-body text-white py-3">
                <div class="fw-semibold mb-1" style="font-size:.8rem;opacity:.8;letter-spacing:.5px">TRANSAKSI AKTIF</div>
                <div class="fw-bold" style="font-size:2rem">{{ $totalTransaksiAktif }}</div>
                <div style="font-size:.78rem;opacity:.8">Sedang berjalan</div>
                <i class="bi bi-receipt stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card animate-in" style="background:linear-gradient(135deg,#1565c0,#42a5f5);animation-delay:.08s">
            <div class="card-body text-white py-3">
                <div class="fw-semibold mb-1" style="font-size:.8rem;opacity:.8;letter-spacing:.5px">PENDAPATAN BULAN INI</div>
                <div class="fw-bold" style="font-size:1.5rem">Rp {{ number_format($totalPendapatanBulan,0,',','.') }}</div>
                <div style="font-size:.78rem;opacity:.8">Dari transaksi selesai</div>
                <i class="bi bi-cash-stack stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card animate-in" style="background:linear-gradient(135deg,#f57f17,#ffca28);animation-delay:.16s">
            <div class="card-body text-white py-3">
                <div class="fw-semibold mb-1" style="font-size:.8rem;opacity:.8;letter-spacing:.5px">TOTAL ALAT</div>
                <div class="fw-bold" style="font-size:2rem">{{ $totalAlat }}</div>
                <div style="font-size:.78rem;opacity:.8">Unit terdaftar</div>
                <i class="bi bi-backpack3 stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card animate-in" style="background:linear-gradient(135deg,#6a1b9a,#ab47bc);animation-delay:.24s">
            <div class="card-body text-white py-3">
                <div class="fw-semibold mb-1" style="font-size:.8rem;opacity:.8;letter-spacing:.5px">TOTAL PELANGGAN</div>
                <div class="fw-bold" style="font-size:2rem">{{ $totalPelanggan }}</div>
                <div style="font-size:.78rem;opacity:.8">Terdaftar</div>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Chart Pendapatan --}}
    <div class="col-lg-8">
        <div class="card animate-in" style="animation-delay:.32s">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-graph-up-arrow me-2 text-success"></i>Pendapatan 6 Bulan Terakhir</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="chartPendapatan"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Alat Populer --}}
    <div class="col-lg-4">
        <div class="card animate-in h-100" style="animation-delay:.4s">
            <div class="card-header"><i class="bi bi-trophy me-2 text-warning"></i>Alat Paling Sering Disewa</div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($alatPopuler as $i => $alat)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-pill text-white fw-bold"
                                  style="background:{{ ['#2d6a4f','#1565c0','#f57f17','#6a1b9a','#c62828'][$i] }};min-width:24px">
                                {{ $i+1 }}
                            </span>
                            <span class="fw-medium" style="font-size:.9rem">{{ $alat->nama }}</span>
                        </div>
                        <span class="badge bg-light text-dark border">{{ $alat->detail_transaksis_count }}x</span>
                    </li>
                    @empty
                    <li class="list-group-item text-center text-muted py-4">Belum ada data</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    {{-- Transaksi Terbaru --}}
    <div class="col-12">
        <div class="card animate-in" style="animation-delay:.48s">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Terbaru</span>
                <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th><th>Pelanggan</th><th>Tgl Sewa</th><th>Tgl Kembali</th><th>Total</th><th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksiTerbaru as $t)
                            <tr>
                                <td><a href="{{ route('transaksi.show',$t) }}" class="fw-semibold text-success">{{ $t->kode_transaksi }}</a></td>
                                <td>{{ $t->pelanggan->nama }}</td>
                                <td>{{ $t->tanggal_sewa->format('d M Y') }}</td>
                                <td>{{ $t->tanggal_kembali->format('d M Y') }}</td>
                                <td>Rp {{ number_format($t->total_harga,0,',','.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $t->status }} px-2 py-1 rounded-pill">
                                        {{ ucfirst($t->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const labels = @json($pendapatanBulanan->pluck('bulan'));
const data   = @json($pendapatanBulanan->pluck('total'));

new Chart(document.getElementById('chartPendapatan'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data,
            backgroundColor: 'rgba(45,106,79,.75)',
            borderColor: '#2d6a4f',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => 'Rp ' + Intl.NumberFormat('id').format(v) }
            }
        }
    }
});
</script>
@endpush
