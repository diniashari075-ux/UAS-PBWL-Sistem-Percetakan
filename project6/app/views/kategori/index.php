<h2>Kategori</h2>

<a href="<?php echo URL; ?>/kategori/input" class="btn btn-primary mb-3">Input Kategori</a>

<?php if (!empty($data['pesan'])): ?><div class="alert alert-info"><?= htmlspecialchars($data['pesan']) ?></div><?php endif; ?>
<table class="table table-bordered">
      <tr>
            <th>NO</th>
            <th>NAMA</th>
            <th>KETERANGAN</th>
            <th>AKSI</th>
      </tr>

      <?php foreach ($data['rows'] as $row) { ?>
            <tr>
                  <td><?php echo $row['kat_id']; ?></td>
                  <td><?php echo $row['kat_nama']; ?></td>
                  <td><?php echo $row['kat_keterangan']; ?></td>
                  <td><a href="<?= URL ?>/kategori/edit/<?= (int)$row['kat_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                  <form class="d-inline" method="post" action="<?= URL ?>/kategori/hapus" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                  <input type="hidden" name="token" value="<?= htmlspecialchars($data['token']) ?>">
                  <input type="hidden" name="kat_id" value="<?= (int)$row['kat_id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button></form></td>
            </tr>
      <?php } ?>

</table>