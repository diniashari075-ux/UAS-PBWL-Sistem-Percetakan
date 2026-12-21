<?php $r=$data['row']; $edit=!empty($r['penjualan_id']); ?>
<h2><?= $edit?'Edit':'Input' ?> Penjualan</h2>
<?php if ($data['error']): ?><div class="alert alert-warning"><?= htmlspecialchars($data['error']) ?></div><?php endif; ?>
<?php if (!$data['produk']): ?><div class="alert alert-info">Tambahkan produk terlebih dahulu.</div><?php endif; ?>
<form method="post" action="<?= URL ?>/penjualan/<?= $edit?'update':'simpan' ?>">
<input type="hidden" name="token" value="<?= htmlspecialchars($data['token']) ?>">
<?php if ($edit): ?><input type="hidden" name="penjualan_id" value="<?= (int)$r['penjualan_id'] ?>"><?php endif; ?>
<table class="table table-hover">
<tr><td>Tanggal</td><td><input class="form-control" type="date" name="penjualan_tanggal" value="<?= htmlspecialchars($r['penjualan_tanggal'] ?? date('Y-m-d')) ?>" required></td></tr>
<tr><td>Produk</td><td><select class="form-select" name="penjualan_id_produk" id="produk" required><option value="">Pilih produk</option><?php foreach ($data['produk'] as $p): $selected=($r['penjualan_id_produk'] ?? '')==$p['produk_id']; ?><option value="<?= (int)$p['produk_id'] ?>" data-harga="<?= (int)($edit && $selected && isset($r['penjualan_harga']) ? $r['penjualan_harga'] : $p['produk_hrg']) ?>" <?= $selected?'selected':'' ?>><?= htmlspecialchars($p['produk_nama']) ?></option><?php endforeach; ?></select></td></tr>
<tr><td>Harga</td><td><input class="form-control" id="harga" readonly></td></tr>
<tr><td>Jumlah</td><td><input class="form-control" type="number" min="1" max="2147483647" name="penjualan_jumlah" id="jumlah" value="<?= htmlspecialchars((string)($r['penjualan_jumlah'] ?? 1)) ?>" required></td></tr>
<tr><td>Total</td><td><input class="form-control" id="total" readonly></td></tr>
<tr><td></td><td><button class="btn btn-primary" <?= !$data['produk']?'disabled':'' ?>>SIMPAN</button> <a href="<?= URL ?>/penjualan" class="btn btn-secondary">Batal</a></td></tr>
</table></form>
<script>
const p=document.getElementById('produk'), j=document.getElementById('jumlah');
function hitung(){const h=Number(p.selectedOptions[0]?.dataset.harga||0); const fmt=n=>'Rp'+n.toLocaleString('id-ID'); document.getElementById('harga').value=fmt(h);document.getElementById('total').value=fmt(h*Number(j.value||0));}p.addEventListener('change',hitung);j.addEventListener('input',hitung);hitung();
</script>
