@extends('layouts.app')
@section('title', 'Transaksi Sewa')
@section('breadcrumb')<li class="breadcrumb-item active">Transaksi</li>@endsection

@section('content')
<div class="card animate-in">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="bi bi-receipt me-2 text-success"></i>Daftar Transaksi Sewa</span>
        <div class="d-flex gap-2 flex-wrap">
            <form class="d-flex gap-2" method="GET" action="{{ route('transaksi.index') }}">
                <select name="status" class="form-select form-select-sm" style="width:130px" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="aktif"      {{ request('status')=='aktif'       ? 'selected':'' }}>Aktif</option>
                    <option value="selesai"    {{ request('status')=='selesai'     ? 'selected':'' }}>Selesai</option>
                    <option value="dibatalkan" {{ request('status')=='dibatalkan'  ? 'selected':'' }}>Dibatalkan</option>
                </select>
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Kode / Pelanggan..." value="{{ request('search') }}" style="width:180px">
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Buat Transaksi
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode</th><th>Pelanggan</th><th>Tgl Sewa</th><th>Tgl Kembali</th>
                        <th>Total</th><th>Status</th><th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $t)
                    <tr>
                        <td><a href="{{ route('transaksi.show',$t) }}" class="fw-semibold text-success">{{ $t->kode_transaksi }}</a></td>
                        <td>{{ $t->pelanggan->nama }}</td>
                        <td>{{ $t->tanggal_sewa->format('d/m/Y') }}</td>
                        <td>{{ $t->tanggal_kembali->format('d/m/Y') }}</td>
                        <td class="fw-semibold">Rp {{ number_format($t->total_harga,0,',','.') }}</td>
                        <td>
                            <span class="badge badge-{{ $t->status }} px-2 py-1 rounded-pill">{{ ucfirst($t->status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('transaksi.show',$t) }}" class="btn btn-info btn-sm text-white" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($t->status === 'aktif')
                            <form action="{{ route('transaksi.status',$t) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="selesai">
                                <button class="btn btn-success btn-sm" title="Tandai Selesai" onclick="return confirm('Tandai selesai?')">
                                    <i class="bi bi-check-all"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada transaksi
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transaksis->hasPages())
    <div class="card-footer">{{ $transaksis->links() }}</div>
    @endif
</div>
@endsection
