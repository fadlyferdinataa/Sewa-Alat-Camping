@extends('layouts.public')
@section('title', 'Katalog Alat Camping')
@section('meta_desc', 'Katalog lengkap alat camping yang tersedia untuk disewa — tenda, sleeping bag, kompor, carrier, dan perlengkapan lainnya.')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #1b4332, #2d6a4f);
        padding: 56px 0 40px; color: #fff; text-align: center;
    }
    .page-header h1 { font-size: 2.2rem; font-weight: 800; }
    .page-header p  { color: rgba(255,255,255,.75); font-size: 1rem; }

    .filter-bar {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0,0,0,.08);
        padding: 20px 24px;
        margin: -28px auto 36px;
        position: relative; z-index: 10;
        max-width: 900px;
    }

    .alat-card {
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,.07);
        transition: transform .2s, box-shadow .2s;
        background: #fff; height: 100%;
        display: flex; flex-direction: column;
    }
    .alat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,.14); }
    .alat-card .img-wrap {
        height: 200px; overflow: hidden;
        background: linear-gradient(135deg, #d8f3dc, #b7e4c7);
        display: flex; align-items: center; justify-content: center;
        font-size: 5rem; flex-shrink: 0;
    }
    .alat-card .img-wrap img { width: 100%; height: 100%; object-fit: cover; }
    .alat-card .body { padding: 18px; flex: 1; display: flex; flex-direction: column; }
    .alat-card .kategori-badge {
        font-size: .72rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .5px; color: #2d6a4f;
        background: #d8f3dc; border-radius: 50px;
        padding: 3px 12px; display: inline-block; margin-bottom: 10px;
    }
    .alat-card h6 { font-weight: 700; color: #1e293b; font-size: 1rem; margin-bottom: 6px; }
    .alat-card .deskripsi { font-size: .82rem; color: #64748b; margin-bottom: 12px; flex: 1; }
    .alat-card .harga-row {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 12px;
    }
    .alat-card .harga { font-size: 1.15rem; font-weight: 800; color: #2d6a4f; }
    .alat-card .harga span { font-size: .75rem; font-weight: 400; color: #94a3b8; }
    .badge-stok-ok  { background: #d1fae5; color: #065f46; }
    .badge-stok-low { background: #fef3c7; color: #92400e; }
    .badge-kondisi-baik { background: #d1fae5; color: #065f46; font-size: .72rem; }
    .badge-kondisi-rusak { background: #fef3c7; color: #92400e; font-size: .72rem; }

    .btn-whatsapp {
        display: block; width: 100%;
        background: #25d366; color: #fff;
        border-radius: 10px; padding: 10px;
        font-weight: 600; font-size: .88rem; text-decoration: none;
        text-align: center; transition: background .2s;
        border: none; cursor: pointer;
    }
    .btn-whatsapp:hover { background: #1da851; color: #fff; }

    .empty-state { text-align: center; padding: 80px 0; color: #94a3b8; }
    .empty-state .icon { font-size: 4rem; margin-bottom: 16px; }

    .kategori-filter-btn {
        padding: 7px 18px; border-radius: 50px;
        font-size: .85rem; font-weight: 600; cursor: pointer;
        border: 2px solid #e2e8f0; background: #fff;
        color: #374151; text-decoration: none;
        transition: all .15s; white-space: nowrap;
    }
    .kategori-filter-btn:hover,
    .kategori-filter-btn.active {
        background: #2d6a4f; border-color: #2d6a4f; color: #fff;
    }
</style>
@endpush

@section('content')
{{-- Header --}}
<div class="page-header">
    <h1>🎒 Katalog Alat Camping</h1>
    <p>Semua alat camping yang tersedia untuk disewa</p>
</div>

<div class="container">
    {{-- Filter Bar --}}
    <div class="filter-bar">
        <form method="GET" action="{{ route('katalog') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-7">
                    <label class="form-label fw-semibold mb-1" style="font-size:.85rem">
                        <i class="bi bi-search me-1 text-success"></i>Cari Alat
                    </label>
                    <input type="text" name="search" class="form-control"
                           placeholder="cth: tenda, sleeping bag..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-1" style="font-size:.85rem">
                        <i class="bi bi-tags me-1 text-success"></i>Kategori
                    </label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-fill fw-semibold">Cari</button>
                    <a href="{{ route('katalog') }}" class="btn btn-light">Reset</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Kategori quick filter --}}
    <div class="d-flex gap-2 flex-wrap mb-4">
        <a href="{{ route('katalog') }}"
           class="kategori-filter-btn {{ !request('kategori') ? 'active' : '' }}">
            Semua
        </a>
        @foreach($kategoris as $k)
        <a href="{{ route('katalog', ['kategori' => $k->id]) }}"
           class="kategori-filter-btn {{ request('kategori') == $k->id ? 'active' : '' }}">
            {{ $k->nama }}
        </a>
        @endforeach
    </div>

    {{-- Info hasil --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="text-muted" style="font-size:.88rem">
            Menampilkan <strong>{{ $alats->total() }}</strong> alat
            @if(request('search')) dengan kata kunci <strong>"{{ request('search') }}"</strong> @endif
        </div>
        <div class="text-muted small">
            Halaman {{ $alats->currentPage() }} dari {{ $alats->lastPage() }}
        </div>
    </div>

    {{-- Grid Alat --}}
    @if($alats->count())
    <div class="row g-4 mb-5">
        @foreach($alats as $alat)
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="alat-card">
                <div class="img-wrap">
                    @if($alat->foto)
                        <img src="{{ Storage::url($alat->foto) }}" alt="{{ $alat->nama }}">
                    @else
                        {{ ['🏕️','🎒','🔦','🍳','💤','🪜','⛺','🌄'][$loop->index % 8] }}
                    @endif
                </div>
                <div class="body">
                    <div class="kategori-badge">{{ $alat->kategoriAlat->nama }}</div>
                    <h6>{{ $alat->nama }}</h6>
                    @if($alat->deskripsi)
                    <div class="deskripsi">{{ Str::limit($alat->deskripsi, 80) }}</div>
                    @else
                    <div class="deskripsi">&nbsp;</div>
                    @endif

                    <div class="harga-row">
                        <div class="harga">
                            Rp {{ number_format($alat->harga_per_hari,0,',','.') }}
                            <span>/hari</span>
                        </div>
                        <div>
                            <span class="badge badge-stok-ok px-2 py-1 rounded-pill" style="font-size:.72rem">
                                <i class="bi bi-box-seam me-1"></i>{{ $alat->stok }} unit
                            </span>
                        </div>
                    </div>

                    <div class="mb-2">
                        @if($alat->kondisi === 'baik')
                            <span class="badge badge-kondisi-baik px-2 py-1 rounded-pill">
                                <i class="bi bi-check-circle me-1"></i>Kondisi Baik
                            </span>
                        @else
                            <span class="badge badge-kondisi-rusak px-2 py-1 rounded-pill">
                                ⚠️ {{ ucfirst($alat->kondisi) }}
                            </span>
                        @endif
                    </div>

                    <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20menyewa%20{{ urlencode($alat->nama) }}"
                       target="_blank" class="btn-whatsapp">
                        <i class="bi bi-whatsapp me-1"></i>Pesan via WhatsApp
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mb-5">
        {{ $alats->links() }}
    </div>

    @else
    <div class="empty-state">
        <div class="icon">🔍</div>
        <h4 class="fw-bold">Alat tidak ditemukan</h4>
        <p class="text-muted">Coba ubah kata kunci atau kategori pencarian Anda.</p>
        <a href="{{ route('katalog') }}" class="btn btn-success mt-3">Reset Filter</a>
    </div>
    @endif
</div>
@endsection
