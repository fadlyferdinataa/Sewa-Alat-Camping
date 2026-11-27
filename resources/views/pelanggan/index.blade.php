@extends('layouts.app')
@section('title', 'Pelanggan')
@section('breadcrumb')<li class="breadcrumb-item active">Pelanggan</li>@endsection

@section('content')
<div class="card animate-in">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="bi bi-people me-2 text-success"></i>Daftar Pelanggan</span>
        <div class="d-flex gap-2">
            <form class="d-flex" method="GET" action="{{ route('pelanggan.index') }}">
                <input type="text" name="search" class="form-control form-control-sm me-2"
                       placeholder="Cari nama / HP / email..." value="{{ request('search') }}" style="min-width:200px">
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Tambah
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>No. KTP</th>
                        <th>Transaksi</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggans as $p)
                    <tr>
                        <td class="text-muted">{{ $pelanggans->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $p->nama }}</td>
                        <td>{{ $p->no_hp }}</td>
                        <td class="text-muted">{{ $p->email ?? '-' }}</td>
                        <td class="text-muted small">{{ $p->no_ktp ?? '-' }}</td>
                        <td><span class="badge bg-success">{{ $p->transaksis_count }}</span></td>
                        <td>
                            <a href="{{ route('pelanggan.edit',$p) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('pelanggan.destroy',$p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus pelanggan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada pelanggan
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pelanggans->hasPages())
    <div class="card-footer">{{ $pelanggans->links() }}</div>
    @endif
</div>
@endsection
