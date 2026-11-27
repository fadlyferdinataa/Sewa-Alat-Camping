@extends('layouts.app')
@section('title', 'Buat Transaksi')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('transaksi.index') }}" class="text-success">Transaksi</a></li>
    <li class="breadcrumb-item active">Buat</li>
@endsection

@section('content')
<form action="{{ route('transaksi.store') }}" method="POST" id="formTransaksi">
@csrf
<div class="row g-3">
    {{-- Header Transaksi --}}
    <div class="col-lg-8">
        <div class="card animate-in">
            <div class="card-header"><i class="bi bi-receipt me-2 text-success"></i>Data Transaksi</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode Transaksi</label>
                        <input type="text" class="form-control bg-light" value="{{ $kode }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                        <select name="pelanggan_id" class="form-select @error('pelanggan_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($pelanggans as $p)
                                <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }} ({{ $p->no_hp }})
                                </option>
                            @endforeach
                        </select>
                        @error('pelanggan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Sewa <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_sewa" id="tanggalSewa"
                               class="form-control @error('tanggal_sewa') is-invalid @enderror"
                               value="{{ old('tanggal_sewa', date('Y-m-d')) }}" required onchange="hitungTotal()">
                        @error('tanggal_sewa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Kembali <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_kembali" id="tanggalKembali"
                               class="form-control @error('tanggal_kembali') is-invalid @enderror"
                               value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+1 day'))) }}" required onchange="hitungTotal()">
                        @error('tanggal_kembali')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2"
                                  placeholder="Catatan tambahan...">{{ old('catatan') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="col-lg-4">
        <div class="card animate-in" style="animation-delay:.1s">
            <div class="card-header"><i class="bi bi-calculator me-2 text-primary"></i>Ringkasan Biaya</div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="text-muted small">Durasi Sewa</div>
                    <div class="fw-bold fs-5" id="infoHari">1 hari</div>
                </div>
                <hr>
                <div class="mb-3">
                    <div class="text-muted small">Total Harga</div>
                    <div class="fw-bold text-success" style="font-size:1.6rem" id="infoTotal">Rp 0</div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2" id="btnSubmit">
                    <i class="bi bi-check-circle me-1"></i>Buat Transaksi
                </button>
            </div>
        </div>
    </div>

    {{-- Detail Item --}}
    <div class="col-12">
        <div class="card animate-in" style="animation-delay:.2s">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-list-ul me-2 text-success"></i>Item Alat Camping</span>
                <button type="button" class="btn btn-success btn-sm" onclick="tambahBaris()">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Alat
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0" id="tabelItem">
                        <thead>
                            <tr>
                                <th>Alat</th>
                                <th width="100">Stok</th>
                                <th width="120">Jumlah</th>
                                <th width="150">Harga/Hari</th>
                                <th width="160">Subtotal</th>
                                <th width="50"></th>
                            </tr>
                        </thead>
                        <tbody id="bodyItem"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
const alats = @json($alats);
let rowCount = 0;

function tambahBaris() {
    const tbody = document.getElementById('bodyItem');
    const i = rowCount++;
    const opts = alats.map(a =>
        `<option value="${a.id}" data-harga="${a.harga_per_hari}" data-stok="${a.stok}">${a.nama} (Stok: ${a.stok})</option>`
    ).join('');

    const tr = document.createElement('tr');
    tr.id = `row_${i}`;
    tr.innerHTML = `
        <td>
            <select name="alat_id[]" class="form-select form-select-sm" required onchange="patchBaris(${i})">
                <option value="">-- Pilih Alat --</option>${opts}
            </select>
        </td>
        <td><span id="stok_${i}" class="fw-bold text-muted">-</span></td>
        <td>
            <input type="number" name="jumlah[]" id="jml_${i}" class="form-control form-control-sm"
                   value="1" min="1" required onchange="hitungBaris(${i})">
        </td>
        <td><span id="harga_${i}" class="fw-semibold text-muted">-</span></td>
        <td><span id="sub_${i}" class="fw-bold text-success">Rp 0</span></td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(${i})">
                <i class="bi bi-x"></i>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    hitungTotal();
}

function patchBaris(i) {
    const sel   = document.querySelector(`#row_${i} select[name="alat_id[]"]`);
    const opt   = sel.options[sel.selectedIndex];
    const harga = parseFloat(opt.dataset.harga) || 0;
    const stok  = opt.dataset.stok ?? '-';
    document.getElementById(`harga_${i}`).textContent = 'Rp ' + formatNum(harga);
    document.getElementById(`stok_${i}`).textContent  = stok;
    document.getElementById(`jml_${i}`).max = stok;
    hitungBaris(i);
}

function hitungBaris(i) {
    const sel     = document.querySelector(`#row_${i} select[name="alat_id[]"]`);
    const opt     = sel?.options[sel.selectedIndex];
    const harga   = parseFloat(opt?.dataset.harga) || 0;
    const jumlah  = parseInt(document.getElementById(`jml_${i}`)?.value) || 0;
    const hari    = getDurasi();
    const sub     = harga * jumlah * hari;
    document.getElementById(`sub_${i}`).textContent = 'Rp ' + formatNum(sub);
    hitungTotal();
}

function hapusBaris(i) {
    document.getElementById(`row_${i}`)?.remove();
    hitungTotal();
}

function getDurasi() {
    const s = new Date(document.getElementById('tanggalSewa').value);
    const k = new Date(document.getElementById('tanggalKembali').value);
    const d = Math.round((k - s) / 86400000);
    return d > 0 ? d : 1;
}

function hitungTotal() {
    const hari = getDurasi();
    document.getElementById('infoHari').textContent = hari + ' hari';

    let total = 0;
    document.querySelectorAll('#bodyItem tr').forEach(tr => {
        const i    = tr.id.replace('row_','');
        const sel  = tr.querySelector('select[name="alat_id[]"]');
        const opt  = sel?.options[sel.selectedIndex];
        const harga  = parseFloat(opt?.dataset.harga) || 0;
        const jumlah = parseInt(tr.querySelector('input[name="jumlah[]"]')?.value) || 0;
        const sub    = harga * jumlah * hari;
        const el = document.getElementById(`sub_${i}`);
        if(el) el.textContent = 'Rp ' + formatNum(sub);
        total += sub;
    });

    document.getElementById('infoTotal').textContent = 'Rp ' + formatNum(total);
}

function formatNum(n) {
    return Intl.NumberFormat('id').format(n);
}

// Tambah 1 baris default
tambahBaris();
</script>
@endpush
