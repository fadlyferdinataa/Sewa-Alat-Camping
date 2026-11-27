@extends('layouts.app')
@section('title', 'Edit Alat')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('alat.index') }}" class="text-success">Alat</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card animate-in">
            <div class="card-header"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Alat Camping</div>
            <div class="card-body">
                <form action="{{ route('alat.update',$alat) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori_alat_id" class="form-select @error('kategori_alat_id') is-invalid @enderror" required>
                                @foreach($kategoris as $k)
                                    <option value="{{ $k->id }}"
                                        {{ old('kategori_alat_id',$alat->kategori_alat_id) == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_alat_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Alat <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama',$alat->nama) }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi',$alat->deskripsi) }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Harga per Hari (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="harga_per_hari" class="form-control @error('harga_per_hari') is-invalid @enderror"
                                   value="{{ old('harga_per_hari',$alat->harga_per_hari) }}" min="0" step="1000" required>
                            @error('harga_per_hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
                                   value="{{ old('stok',$alat->stok) }}" min="0" required>
                            @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
                            <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                                <option value="baik" {{ old('kondisi',$alat->kondisi)=='baik' ? 'selected' : '' }}>Baik</option>
                                <option value="rusak ringan" {{ old('kondisi',$alat->kondisi)=='rusak ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                <option value="rusak berat" {{ old('kondisi',$alat->kondisi)=='rusak berat' ? 'selected' : '' }}>Rusak Berat</option>
                            </select>
                            @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Foto Alat</label>
                            @if($alat->foto)
                            <div class="mb-2">
                                <img src="{{ Storage::url($alat->foto) }}" class="rounded" height="100"
                                     style="object-fit:contain" alt="Foto saat ini">
                                <div class="text-muted small mt-1">Foto saat ini (kosongkan jika tidak ingin mengubah)</div>
                            </div>
                            @endif
                            <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/*" onchange="previewFoto(this)">
                            @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <img id="preview" src="#" class="mt-2 rounded d-none" style="max-height:160px;object-fit:contain">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning px-4"><i class="bi bi-check-lg me-1"></i>Update</button>
                        <a href="{{ route('alat.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewFoto(input) {
    const img = document.getElementById('preview');
    if (input.files && input.files[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        img.classList.remove('d-none');
    }
}
</script>
@endpush
