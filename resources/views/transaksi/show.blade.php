@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('transaksi.index') }}" class="text-success">Transaksi</a></li>
    <li class="breadcrumb-item active">{{ $transaksi->kode_transaksi }}</li>
@endsection

@section('content')
<div class="row g-3">
    {{-- Info Transaksi --}}
    <div class="col-lg-4">
        <div class="card animate-in h-100">
            <div class="card-header"><i class="bi bi-info-circle me-2 text-success"></i>Informasi Transaksi</div>
            <div class="card-body">
                <dl class="mb-0">
                    <dt class="text-muted small">Kode Transaksi</dt>
                    <dd class="fw-bold fs-5 text-success">{{ $transaksi->kode_transaksi }}</dd>

                    <dt class="text-muted small">Status</dt>
                    <dd>
                        <span class="badge badge-{{ $transaksi->status }} px-3 py-2 rounded-pill fs-6">
                            {{ ucfirst($transaksi->status) }}
                        </span>
                    </dd>

                    <dt class="text-muted small">Pelanggan</dt>
                    <dd class="fw-semibold">{{ $transaksi->pelanggan->nama }}</dd>

                    <dt class="text-muted small">No. HP</dt>
                    <dd>{{ $transaksi->pelanggan->no_hp }}</dd>

                    <dt class="text-muted small">Tanggal Sewa</dt>
                    <dd>{{ $transaksi->tanggal_sewa->format('d M Y') }}</dd>

                    <dt class="text-muted small">Tanggal Kembali</dt>
                    <dd>{{ $transaksi->tanggal_kembali->format('d M Y') }}</dd>

                    <dt class="text-muted small">Durasi</dt>
                    <dd>{{ $transaksi->durasi }} hari</dd>

                    <dt class="text-muted small">Petugas</dt>
                    <dd>{{ $transaksi->user->name }}</dd>

                    @if($transaksi->catatan)
                    <dt class="text-muted small">Catatan</dt>
                    <dd>{{ $transaksi->catatan }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    {{-- Detail Item --}}
    <div class="col-lg-8">
        <div class="card animate-in" style="animation-delay:.1s">
            <div class="card-header"><i class="bi bi-list-ul me-2 text-success"></i>Item Sewa</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>#</th><th>Alat</th><th>Jumlah</th>
                                <th>Harga/Hari</th><th>Hari</th><th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->detailTransaksis as $i => $d)
                            <tr>
                                <td class="text-muted">{{ $i+1 }}</td>
                                <td class="fw-semibold">{{ $d->alat->nama }}</td>
                                <td>{{ $d->jumlah }}</td>
                                <td>Rp {{ number_format($d->harga_per_hari,0,',','.') }}</td>
                                <td>{{ $d->jumlah_hari }}</td>
                                <td class="fw-bold text-success">Rp {{ number_format($d->subtotal,0,',','.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="5" class="text-end fw-bold">TOTAL HARGA</td>
                                <td class="fw-bold text-success fs-5">
                                    Rp {{ number_format($transaksi->total_harga,0,',','.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Aksi Ubah Status --}}
        @if($transaksi->status === 'aktif')
        <div class="card animate-in mt-3" style="animation-delay:.2s">
            <div class="card-header"><i class="bi bi-arrow-left-right me-2 text-warning"></i>Ubah Status Transaksi</div>
            <div class="card-body d-flex gap-2 flex-wrap">
                <form action="{{ route('transaksi.status',$transaksi) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="selesai">
                    <button type="submit" class="btn btn-success" onclick="return confirm('Tandai transaksi sebagai selesai?')">
                        <i class="bi bi-check-circle me-1"></i>Selesai
                    </button>
                </form>
                <form action="{{ route('transaksi.status',$transaksi) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="dibatalkan">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Batalkan transaksi ini?')">
                        <i class="bi bi-x-circle me-1"></i>Batalkan
                    </button>
                </form>
            </div>
        </div>
        @endif

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('transaksi.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
            <form action="{{ route('transaksi.destroy',$transaksi) }}" method="POST"
                  onsubmit="return confirm('Hapus transaksi ini? Stok alat akan dikembalikan.')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
