@extends('layouts.dashboard')
@section('title', 'Edit Transaksi')
@section('content')
<div class="mb-4"><h2 class="fw-bold mb-1">Edit Transaksi</h2><p class="text-secondary mb-0">Perbarui data pesanan cetak.</p></div>
<div class="row"><div class="col-12 col-xl-8"><div class="card border-0 shadow-sm"><div class="card-body p-4"><form action="{{ route('transaksi.update', $transaksi) }}" method="post">@csrf @method('PUT')

<div class="mb-3"><label class="form-label" for="trans_id_pelanggan">Pelanggan</label><select id="trans_id_pelanggan" name="trans_id_pelanggan" class="form-select @error('trans_id_pelanggan') is-invalid @enderror" required><option value="">-- Pilih Pelanggan --</option>@foreach ($pelanggan as $p)<option value="{{ $p->pel_id }}" @selected((string) old('trans_id_pelanggan', $transaksi->trans_id_pelanggan ?? '') === (string) $p->pel_id)>{{ $p->pel_nama }}</option>@endforeach</select>@error('trans_id_pelanggan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="trans_id_layanan">Layanan</label><select id="trans_id_layanan" name="trans_id_layanan" class="form-select @error('trans_id_layanan') is-invalid @enderror" required><option value="" data-harga="0">-- Pilih Layanan --</option>@foreach ($layanan as $l)<option value="{{ $l->lay_id }}" data-harga="{{ $l->lay_harga }}" @selected((string) old('trans_id_layanan', $transaksi->trans_id_layanan ?? '') === (string) $l->lay_id)>{{ $l->lay_jenis }} — Rp {{ number_format($l->lay_harga, 0, ',', '.') }}/lembar</option>@endforeach</select>@error('trans_id_layanan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label" for="trans_tgl_masuk">Tanggal Masuk</label><input type="date" id="trans_tgl_masuk" name="trans_tgl_masuk" value="{{ old('trans_tgl_masuk', isset($transaksi) ? $transaksi->trans_tgl_masuk->format('Y-m-d') : date('Y-m-d')) }}" class="form-control @error('trans_tgl_masuk') is-invalid @enderror" required>@error('trans_tgl_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="col-md-6 mb-3"><label class="form-label" for="trans_tgl_selesai">Tanggal Selesai</label><input type="date" id="trans_tgl_selesai" name="trans_tgl_selesai" value="{{ old('trans_tgl_selesai', isset($transaksi) ? $transaksi->trans_tgl_selesai->format('Y-m-d') : date('Y-m-d')) }}" class="form-control @error('trans_tgl_selesai') is-invalid @enderror" required>@error('trans_tgl_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror</div></div>
<div class="mb-3"><label class="form-label" for="trans_berat">Jumlah Cetak (lembar)</label><input type="number" min="1" id="trans_berat" name="trans_berat" value="{{ old('trans_berat', $transaksi->trans_berat ?? 1) }}" class="form-control @error('trans_berat') is-invalid @enderror" required><div class="form-text">Disimpan pada kolom trans_berat sesuai struktur database pada soal.</div>@error('trans_berat')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="alert alert-light border d-flex justify-content-between align-items-center"><span>Estimasi total</span><strong id="estimasi-total">Rp 0</strong></div>

<div class="d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-floppy me-1"></i> Update Transaksi</button><a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a></div>
</form></div></div></div></div>
@endsection
@push('scripts')
<script>
(function () {
 const service = document.getElementById('trans_id_layanan');
 const qty = document.getElementById('trans_berat');
 const total = document.getElementById('estimasi-total');
 function updateTotal() {
   const price = Number(service?.selectedOptions[0]?.dataset.harga || 0);
   const count = Number(qty?.value || 0);
   total.textContent = new Intl.NumberFormat('id-ID', {style:'currency',currency:'IDR',maximumFractionDigits:0}).format(price * count);
 }
 service?.addEventListener('change', updateTotal); qty?.addEventListener('input', updateTotal); updateTotal();
})();
</script>
@endpush
