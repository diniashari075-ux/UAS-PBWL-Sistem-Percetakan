<div class="mb-4">
	<h2 class="fw-bold mb-1">Edit Dosen</h2>
	<p class="text-secondary mb-0">Perbarui data dosen.</p>
</div>

<?php if (!empty($data['error'])) { ?>
<div class="alert alert-warning" role="alert"><?php echo htmlspecialchars($data['error'], ENT_QUOTES, 'UTF-8'); ?></div>
<?php } ?>

<div class="row">
	<div class="col-12 col-lg-7">
		<div class="card border-0 shadow-sm">
			<div class="card-body p-3 p-sm-4">
				<form action="<?php echo URL; ?>/dosen/update" method="post">
					<input type="hidden" name="dosen_id" value="<?php echo (int)$data['row']['dosen_id']; ?>">
                    <div class="mb-3">
                        <label for="dosen_nip" class="form-label">NIP</label>
                        <input type="text" class="form-control" id="dosen_nip" name="dosen_nip" maxlength="25" required value="<?php echo htmlspecialchars((string)($data['row']['dosen_nip'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="dosen_nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="dosen_nama" name="dosen_nama" maxlength="100" required value="<?php echo htmlspecialchars((string)($data['row']['dosen_nama'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="dosen_golongan" class="form-label">Golongan</label>
                        <input type="text" class="form-control" id="dosen_golongan" name="dosen_golongan" maxlength="100" value="<?php echo htmlspecialchars((string)($data['row']['dosen_golongan'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
					<div class="form-actions">
						<button type="submit" class="btn btn-primary">
							<i class="bi bi-floppy me-1"></i> Update
						</button>
						<a href="<?php echo URL; ?>/dosen" class="btn btn-secondary">
							<i class="bi bi-x-circle me-1"></i> Batal
						</a>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
