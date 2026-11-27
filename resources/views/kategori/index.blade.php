@extends('layouts.app')
@section('title', 'Kategori Alat')
@section('breadcrumb')<li class="breadcrumb-item active">Kategori</li>@endsection

@section('content')
<div class="card animate-in">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-tags me-2 text-success"></i>Daftar Kategori Alat</span>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Alat</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $k)
                    <tr>
                        <td class="text-muted">{{ $kategoris->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $k->nama }}</td>
                        <td class="text-muted" style="max-width:300px">{{ $k->deskripsi ?? '-' }}</td>
                        <td><span class="badge bg-success">{{ $k->alats_count }} alat</span></td>
                        <td>
                            <a href="{{ route('kategori.edit',$k) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('kategori.destroy',$k) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada kategori
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($kategoris->hasPages())
    <div class="card-footer">{{ $kategoris->links() }}</div>
    @endif
</div>
@endsection
