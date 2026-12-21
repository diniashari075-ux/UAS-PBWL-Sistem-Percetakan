<div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
	<div>
		<h2 class="fw-bold mb-1">Matakuliah</h2>
		<p class="text-secondary mb-0">Daftar data matakuliah.</p>
	</div>
	<a href="<?php echo URL; ?>/matakuliah/input" class="btn btn-primary align-self-start">
		<i class="bi bi-person-plus me-1"></i> Input Matakuliah
	</a>
</div>

<div class="card border-0 shadow-sm">
	<div class="table-responsive">
		<table class="table table-hover align-middle mb-0 responsive-table">
			<thead class="table-light">
				<tr>
					<th>NO</th>
					<th>KODE</th>
					<th>NAMA</th>
					<th>SKS</th>
					<th>SEMESTER</th>
					<th>AKSI</th>
				</tr>
			</thead>
			<tbody>
                <?php if (empty($data['rows'])) { ?><tr><td colspan="6" class="text-center text-secondary py-4">Belum ada data matakuliah.</td></tr><?php } ?>
				<?php $no = 0; foreach ($data['rows'] as $row) { ?>
					<tr>
						<td data-label="No"><?php echo ++$no; ?></td>
						<td data-label="Kode"><?php echo htmlspecialchars((string)($row['matkul_kode'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
						<td data-label="Nama"><?php echo htmlspecialchars((string)($row['matkul_nama'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
						<td data-label="SKS"><?php echo htmlspecialchars((string)($row['matkul_sks'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
						<td data-label="Semester"><?php echo htmlspecialchars((string)($row['matkul_semester'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
						<td data-label="Aksi">
							<div class="table-actions">
								<a href="<?php echo URL; ?>/matakuliah/edit/<?php echo $row['matkul_id']; ?>" class="btn btn-warning btn-sm">
									<i class="bi bi-pencil-square"></i> Edit
								</a>
								<form method="post" action="<?php echo URL; ?>/matakuliah/delete/<?php echo (int)$row['matkul_id']; ?>" onsubmit="return confirm('Yakin ingin menghapus data?')">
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
