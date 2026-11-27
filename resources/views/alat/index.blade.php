@extends('layouts.app')
@section('title', 'Alat Camping')
@section('breadcrumb')<li class="breadcrumb-item active">Alat Camping</li>@endsection

@section('content')
<div class="card animate-in">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="bi bi-backpack3 me-2 text-success"></i>Daftar Alat Camping</span>
        <a href="{{ route('alat.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Alat
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th width="70">Foto</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Harga/Hari</th>
                        <th>Stok</th>
                        <th>Kondisi</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alats as $a)
                    <tr>
                        <td class="text-muted">{{ $alats->firstItem() + $loop->index }}</td>
                        <td>
                            @if($a->foto)
                                <img src="{{ Storage::url($a->foto) }}" class="rounded" width="48" height="48"
                                     style="object-fit:cover">
                            @else
                                <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                     style="width:48px;height:48px">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $a->nama }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $a->kategoriAlat->nama }}</span></td>
                        <td>Rp {{ number_format($a->harga_per_hari,0,',','.') }}</td>
                        <td>
                            <span class="fw-bold {{ $a->stok == 0 ? 'text-danger' : 'text-success' }}">{{ $a->stok }}</span>
                        </td>
                        <td>
                            @php
                                $kondisiClass = ['baik'=>'badge-baik','rusak ringan'=>'badge-rusak-ringan','rusak berat'=>'badge-rusak-berat'];
                            @endphp
                            <span class="badge {{ $kondisiClass[$a->kondisi] ?? 'bg-secondary' }} px-2 py-1 rounded-pill">
                                {{ ucfirst($a->kondisi) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('alat.edit',$a) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('alat.destroy',$a) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus alat ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada alat terdaftar
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($alats->hasPages())
    <div class="card-footer">{{ $alats->links() }}</div>
    @endif
</div>
@endsection
