@extends('layouts.app')
@section('title', 'Akses Ditolak')

@section('content')
<div class="text-center py-5">
    <div style="font-size:6rem">🚫</div>
    <h2 class="fw-bold mt-3">403 — Akses Ditolak</h2>
    <p class="text-muted">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
    <p class="text-muted small">
        Role Anda: <span class="badge bg-warning text-dark">{{ auth()->user()->role ?? '-' }}</span>
        — Hanya <strong>Admin</strong> yang dapat mengakses fitur ini.
    </p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
    </a>
</div>
@endsection
