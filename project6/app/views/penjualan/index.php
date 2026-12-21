<h2>Penjualan</h2>
<a href="<?= URL ?>/penjualan/input" class="btn btn-primary mb-3">Input Penjualan</a>
<div class="table-responsive"><table class="table table-bordered">
<tr><th>NO</th><th>TANGGAL</th><th>PRODUK</th><th>HARGA</th><th>JUMLAH</th><th>TOTAL</th><th>AKSI</th></tr>
<?php foreach ($data['rows'] as $i=>$row): ?>
<tr><td><?= $i+1 ?></td><td><?= htmlspecialchars($row['penjualan_tanggal']) ?></td><td><?= htmlspecialchars($row['produk_nama']) ?></td><td>Rp<?= number_format($row['penjualan_harga'],0,',','.') ?></td><td><?= (int)$row['penjualan_jumlah'] ?></td><td>Rp<?= number_format($row['penjualan_total'],0,',','.') ?></td><td><a class="btn btn-warning btn-sm" href="<?= URL ?>/penjualan/edit/<?= (int)$row['penjualan_id'] ?>">Edit</a> <form class="d-inline" method="post" action="<?= URL ?>/penjualan/hapus" onsubmit="return confirm('Hapus transaksi ini?')"><input type="hidden" name="token" value="<?= htmlspecialchars($data['token']) ?>"><input type="hidden" name="penjualan_id" value="<?= (int)$row['penjualan_id'] ?>"><button class="btn btn-danger btn-sm">Hapus</button></form></td></tr>
<?php endforeach; ?>
<?php if (!$data['rows']): ?><tr><td colspan="7" class="text-center">Belum ada data penjualan.</td></tr><?php endif; ?>
</table></div>
