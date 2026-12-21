<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
	<div>
		<h2 class="fw-bold mb-1">Dosen</h2>
		<p class="text-secondary mb-0">Daftar data dosen.</p>
	</div>
	<a href="<?php echo URL; ?>/dosen/input" class="btn btn-primary align-self-start">
		<i class="bi bi-person-plus me-1"></i> Input Dosen
	</a>
</div>

<div class="card border-0 shadow-sm">
	<div class="table-responsive">
		<table class="table table-hover align-middle mb-0 responsive-table">
			<thead class="table-light">
				<tr>
					<th>NO</th>
					<th>NIP</th>
					<th>NAMA</th>
					<th>GOLONGAN</th>
					<th>AKSI</th>
				</tr>
			</thead>
			<tbody>
                <?php if (empty($data['rows'])) { ?><tr><td colspan="5" class="text-center text-secondary py-4">Belum ada data dosen.</td></tr><?php } ?>
				<?php $no = 0; foreach ($data['rows'] as $row) { ?>
					<tr>
						<td data-label="No"><?php echo ++$no; ?></td>
						<td data-label="NIP"><?php echo htmlspecialchars((string)($row['dosen_nip'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
						<td data-label="Nama"><?php echo htmlspecialchars((string)($row['dosen_nama'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
						<td data-label="Golongan"><?php echo htmlspecialchars((string)($row['dosen_golongan'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
						<td data-label="Aksi">
							<div class="table-actions">
								<a href="<?php echo URL; ?>/dosen/edit/<?php echo $row['dosen_id']; ?>" class="btn btn-warning btn-sm">
									<i class="bi bi-pencil-square"></i> Edit
								</a>
								<form method="post" action="<?php echo URL; ?>/dosen/delete/<?php echo (int)$row['dosen_id']; ?>" onsubmit="return confirm('Yakin ingin menghapus data?')">
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Delete</button>
                                </form>
							</div>
						</td>
					</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
</div>
