@extends('layouts.public')
@section('title', 'Beranda — Sewa Alat Camping')
@section('meta_desc', 'Sewa alat camping berkualitas: tenda, sleeping bag, kompor, carrier, dan perlengkapan lainnya.')

@push('styles')
<style>
    /* ── Hero ── */
    .hero {
        min-height: 92vh;
        background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 50%, #40916c 100%);
        display: flex; align-items: center;
        position: relative; overflow: hidden;
    }
    .hero::before {
        content: '';
        position: absolute; inset: 0;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100'%3E%3Ccircle cx='50' cy='50' r='40' fill='none' stroke='rgba(255,255,255,0.04)' stroke-width='1'/%3E%3C/svg%3E") repeat;
    }
    .hero-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(82,183,136,.2); border: 1px solid rgba(82,183,136,.4);
        border-radius: 50px; padding: 6px 16px;
        font-size: .82rem; color: #b7e4c7; font-weight: 500;
        margin-bottom: 20px;
    }
    .hero h1 {
        font-size: clamp(2.2rem, 5vw, 3.5rem);
        font-weight: 800; color: #fff;
        line-height: 1.15; margin-bottom: 20px;
    }
    .hero h1 span { color: #74c69d; }
    .hero p {
        font-size: 1.1rem; color: rgba(255,255,255,.75);
        max-width: 520px; line-height: 1.7; margin-bottom: 32px;
    }
    .btn-hero-primary {
        background: #52b788; color: #fff;
        padding: 14px 32px; border-radius: 12px;
        font-weight: 700; font-size: 1rem; text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
        transition: background .2s, transform .15s, box-shadow .2s;
        box-shadow: 0 8px 24px rgba(82,183,136,.4);
    }
    .btn-hero-primary:hover {
        background: #40916c; color: #fff;
        transform: translateY(-2px); box-shadow: 0 12px 32px rgba(82,183,136,.5);
    }
    .btn-hero-secondary {
        background: transparent; color: #fff;
        padding: 14px 28px; border-radius: 12px;
        font-weight: 600; font-size: 1rem; text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
        border: 2px solid rgba(255,255,255,.3);
        transition: background .2s, border-color .2s;
    }
    .btn-hero-secondary:hover {
        background: rgba(255,255,255,.1); color: #fff;
        border-color: rgba(255,255,255,.6);
    }

    /* Stat pills */
    .stat-pill {
        background: rgba(255,255,255,.1); backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 16px; padding: 18px 24px;
        text-align: center; color: #fff;
    }
    .stat-pill .num { font-size: 2rem; font-weight: 800; color: #74c69d; }
    .stat-pill .lbl { font-size: .82rem; opacity: .75; margin-top: 4px; }

    /* Hero illustration */
    .hero-emoji-wrap {
        display: flex; justify-content: center; align-items: center;
        font-size: 10rem; filter: drop-shadow(0 20px 40px rgba(0,0,0,.3));
        animation: float 4s ease-in-out infinite;
    }
    @keyframes float {
        0%,100% { transform: translateY(0); }
        50%      { transform: translateY(-20px); }
    }

    /* ── Section ── */
    .section-title {
        text-align: center; margin-bottom: 48px;
    }
    .section-title .label {
        display: inline-block;
        background: #d8f3dc; color: #2d6a4f;
        font-size: .78rem; font-weight: 700;
        padding: 4px 14px; border-radius: 50px;
        letter-spacing: 1px; text-transform: uppercase;
        margin-bottom: 12px;
    }
    .section-title h2 { font-size: 2rem; font-weight: 800; color: #1e293b; }
    .section-title p  { color: #64748b; max-width: 500px; margin: 10px auto 0; }

    /* ── Fitur cards ── */
    .feature-card {
        padding: 28px 24px; border-radius: 16px;
        background: #fff; text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,.06);
        transition: transform .2s, box-shadow .2s;
        height: 100%;
    }
    .feature-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,.12); }
    .feature-icon {
        width: 64px; height: 64px; border-radius: 16px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.8rem; margin-bottom: 16px;
    }
    .feature-card h5 { font-weight: 700; color: #1e293b; margin-bottom: 8px; }
    .feature-card p  { color: #64748b; font-size: .88rem; line-height: 1.6; }

    /* ── Alat cards ── */
    .alat-card {
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,.07);
        transition: transform .2s, box-shadow .2s;
        background: #fff; height: 100%;
    }
    .alat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,.14); }
    .alat-card .img-wrap {
        height: 180px; overflow: hidden;
        background: linear-gradient(135deg, #d8f3dc, #b7e4c7);
        display: flex; align-items: center; justify-content: center;
        font-size: 4rem;
    }
    .alat-card .img-wrap img { width: 100%; height: 100%; object-fit: cover; }
    .alat-card .body { padding: 18px; }
    .alat-card .kategori {
        font-size: .72rem; font-weight: 600; text-transform: uppercase;
        letter-spacing: .5px; color: #2d6a4f;
        background: #d8f3dc; border-radius: 50px;
        padding: 2px 10px; display: inline-block; margin-bottom: 8px;
    }
    .alat-card h6 { font-weight: 700; color: #1e293b; margin-bottom: 6px; font-size: 1rem; }
    .alat-card .harga { font-size: 1.1rem; font-weight: 800; color: #2d6a4f; }
    .alat-card .stok  { font-size: .78rem; color: #64748b; }
    .btn-sewa {
        display: block; width: 100%;
        background: linear-gradient(135deg, #2d6a4f, #52b788);
        color: #fff; border: none; border-radius: 8px;
        padding: 9px; font-weight: 600; font-size: .88rem;
        text-decoration: none; text-align: center;
        margin-top: 12px; transition: opacity .2s;
    }
    .btn-sewa:hover { opacity: .9; color: #fff; }

    /* ── CTA ── */
    .cta-section {
        background: linear-gradient(135deg, #1b4332, #2d6a4f);
        border-radius: 24px; padding: 56px 40px;
        text-align: center; color: #fff;
        margin: 80px 0;
    }
    .cta-section h2 { font-size: 2rem; font-weight: 800; margin-bottom: 14px; }
    .cta-section p  { color: rgba(255,255,255,.75); margin-bottom: 28px; }
</style>
@endpush

@section('content')

{{-- ── HERO ── --}}
<section class="hero">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-badge">
                    <i class="bi bi-star-fill" style="color:#f9a825"></i>
                    Terpercaya & Berkualitas
                </div>
                <h1>Sewa Alat <span>Camping</span> Terlengkap</h1>
                <p>
                    Nikmati petualangan alam bebas tanpa pusing soal perlengkapan.
                    Kami menyediakan alat camping berkualitas dengan harga terjangkau,
                    tersedia kapan pun Anda butuhkan.
                </p>
                <div class="d-flex gap-3 flex-wrap mb-5">
                    <a href="{{ route('katalog') }}" class="btn-hero-primary">
                        <i class="bi bi-grid"></i> Lihat Katalog
                    </a>
                    <a href="{{ route('login') }}" class="btn-hero-secondary">
                        <i class="bi bi-box-arrow-in-right"></i> Login Admin
                    </a>
                </div>

                <div class="row g-3">
                    <div class="col-4">
                        <div class="stat-pill">
                            <div class="num">{{ $totalAlat }}+</div>
                            <div class="lbl">Jenis Alat</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-pill">
                            <div class="num">{{ $totalKategori }}</div>
                            <div class="lbl">Kategori</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-pill">
                            <div class="num">100%</div>
                            <div class="lbl">Terpercaya</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-flex justify-content-center">
                <div class="hero-emoji-wrap">🏕️</div>
            </div>
        </div>
    </div>
</section>

{{-- ── FITUR ── --}}
<section class="py-5" style="background:#f8fafc">
    <div class="container py-4">
        <div class="section-title">
            <div class="label">Keunggulan Kami</div>
            <h2>Kenapa Sewa di Sini?</h2>
            <p>Kami berkomitmen memberikan layanan terbaik untuk pengalaman camping Anda</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#d8f3dc">🎒</div>
                    <h5>Alat Lengkap</h5>
                    <p>Dari tenda, sleeping bag, kompor, hingga carrier — semua tersedia.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#dbeafe">💰</div>
                    <h5>Harga Terjangkau</h5>
                    <p>Harga sewa harian yang bersahabat untuk semua kalangan.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fef3c7">✨</div>
                    <h5>Alat Berkualitas</h5>
                    <p>Semua alat dalam kondisi baik, bersih, dan siap digunakan.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fce7f3">📞</div>
                    <h5>Layanan Cepat</h5>
                    <p>Proses peminjaman mudah dan pelayanan yang ramah.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── ALAT UNGGULAN ── --}}
<section class="py-5">
    <div class="container py-4">
        <div class="section-title">
            <div class="label">Pilihan Populer</div>
            <h2>Alat Camping Tersedia</h2>
            <p>Berikut beberapa alat camping yang bisa Anda sewa</p>
        </div>
        <div class="row g-4">
            @foreach($alatUnggulan as $alat)
            <div class="col-md-6 col-lg-4">
                <div class="alat-card">
                    <div class="img-wrap">
                        @if($alat->foto)
                            <img src="{{ Storage::url($alat->foto) }}" alt="{{ $alat->nama }}">
                        @else
                            {{ ['🏕️','🎒','🔦','🍳','💤','🪜'][$loop->index % 6] }}
                        @endif
                    </div>
                    <div class="body">
                        <div class="kategori">{{ $alat->kategoriAlat->nama }}</div>
                        <h6>{{ $alat->nama }}</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="harga">Rp {{ number_format($alat->harga_per_hari,0,',','.') }}<span style="font-size:.72rem;font-weight:400;color:#64748b">/hari</span></div>
                            <div class="stok"><i class="bi bi-box-seam me-1"></i>Stok: {{ $alat->stok }}</div>
                        </div>
                        <a href="{{ route('katalog') }}" class="btn-sewa">Lihat Katalog</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('katalog') }}" class="btn-hero-primary" style="display:inline-flex">
                <i class="bi bi-grid"></i> Lihat Semua Alat
            </a>
        </div>
    </div>
</section>

{{-- ── CTA ── --}}
<section class="container">
    <div class="cta-section">
        <h2>🏔️ Siap Untuk Petualangan?</h2>
        <p>Hubungi kami atau langsung datang untuk menyewa alat camping impian Anda</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('katalog') }}" class="btn-hero-primary">
                <i class="bi bi-grid"></i> Lihat Katalog
            </a>
            <a href="https://wa.me/6281234567890" class="btn-hero-secondary" target="_blank"
               style="border-color:rgba(255,255,255,.4)">
                <i class="bi bi-whatsapp"></i> Hubungi via WhatsApp
            </a>
        </div>
    </div>
</section>

@endsection
