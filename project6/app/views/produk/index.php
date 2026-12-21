<h2>Produk</h2>

<a href="<?php echo URL; ?>/produk/input" class="btn btn-primary mb-3">Input Produk</a>

<?php if (!empty($data['pesan'])): ?><div class="alert alert-info"><?= htmlspecialchars($data['pesan']) ?></div><?php endif; ?>
<table class="table table-bordered">
      <tr>
            <th>NO</th>
            <th>KATEGORI</th>
            <th>KODE</th>
            <th>NAMA</th>
            <th>HARGA</th>
            <th>GAMBAR</th>
            <th>AKSI</th>
      </tr>

      <?php foreach ($data['rows'] as $row) { ?>
            <tr>
                  <td><?php echo $row['produk_id']; ?></td>
                  <td><?php echo $row['ktgr']; ?></td>
                  <td><?php echo $row['produk_kode']; ?></td>
                  <td><?php echo $row['produk_nama']; ?></td>
                  <td><?php echo $row['produk_hrg']; ?></td>
<td><?php if (!empty($row['produk_gambar'])): ?><img src="<?= URL ?>/uploads/produk/<?= rawurlencode($row['produk_gambar']) ?>" alt="Foto produk" style="width:80px;height:80px;object-fit:contain" class="img-thumbnail"><?php else: ?><span class="text-muted">Belum ada gambar</span><?php endif; ?></td>
                  <td><a href="<?= URL ?>/produk/edit/<?= (int)$row['produk_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                  <form class="d-inline" method="post" action="<?= URL ?>/produk/hapus" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                  <input type="hidden" name="token" value="<?= htmlspecialchars($data['token']) ?>">
                  <input type="hidden" name="produk_id" value="<?= (int)$row['produk_id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button></form></td>
            </tr>
      <?php } ?>

</table>