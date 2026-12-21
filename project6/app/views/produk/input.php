<h2>Input Produk</h2>

<form action="<?= URL ?>/produk/simpan" method="post" enctype="multipart/form-data">
    <input type="hidden" name="token" value="<?= htmlspecialchars($data['token']) ?>">
    <table class="table table-hover">
        <tr>
            <td>Kategori</td>
            <td>
                <select class="form-select" name="produk_id_kat" required>
                    <?php foreach ($data['listkategori']  as $kat): ?>
                        <option value="<?php echo $kat['kat_id']; ?>">
                            <?php echo $kat['kat_nama']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Kode Produk</td>
            <td><input class="form-control" type="text" name="produk_kode" maxlength="50" required></td>
        </tr>
        <tr>
            <td>Nama Produk</td>
            <td><input class="form-control" type="text" name="produk_nama" maxlength="256" required></td>
        </tr>
        <tr>
            <td>Harga Produk</td>
            <td><input class="form-control" type="number" name="produk_hrg" required></td>
        </tr>
        
        <tr><td>Gambar Produk</td><td><input class="form-control" type="file" name="produk_gambar" accept="image/jpeg,image/png,image/webp" onchange="const f=this.files[0];const p=document.getElementById('preview');if(f){p.src=URL.createObjectURL(f);p.hidden=false;}else{p.hidden=true;}"><small class="text-muted">JPG, PNG, WEBP. Maksimal 2 MB. Opsional.</small><br><img id="preview" hidden alt="Preview gambar" style="max-width:150px;max-height:150px" class="mt-2"></td></tr>
<tr>
            <td></td>
            <td><input class="btn btn-primary mb-3" type="submit" name="btn_simpan" value="SIMPAN"></td>
        </tr>
    </table>
</form>