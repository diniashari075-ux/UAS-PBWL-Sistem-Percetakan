<?php

// Update November 2024

namespace App\Models;

use App\Core\Model;

class Produk extends Model
{
      public function tampil()
      {
            $sql = "SELECT p.*, k.kat_nama AS ktgr FROM tb_produk p
            LEFT JOIN tb_kategori k
            ON p.produk_id_kat=k.kat_id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $this->selects($stmt);
      }

      public function listKategori()
      {
            $query = "SELECT * FROM tb_kategori";
            $stmt = $this->db->prepare($query);
            $stmt->execute();

            return $this->selects($stmt);
      }

      public function simpan($gambar = null)
      {
            $produk_id_kat = $_POST['produk_id_kat'];
            $produk_kode = $_POST['produk_kode'];
            $produk_nama = $_POST['produk_nama'];
            $produk_hrg = $_POST['produk_hrg'];

            $sql = "INSERT INTO tb_produk SET produk_id_kat=:produk_id_kat, produk_kode=:produk_kode, produk_nama=:produk_nama, produk_hrg=:produk_hrg, produk_gambar=:gambar";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":produk_id_kat", $produk_id_kat);
            $stmt->bindParam(":produk_kode", $produk_kode);
            $stmt->bindParam(":produk_nama", $produk_nama);
            $stmt->bindParam(":produk_hrg", $produk_hrg);
            $stmt->bindValue(":gambar", $gambar);
            $stmt->execute();
      }

      public function edit($id) {
            $stmt=$this->db->prepare('SELECT * FROM tb_produk WHERE produk_id=?');
            $stmt->execute([$id]); return $this->select($stmt);
      }
      public function update($gambar = null) {
            $stmt=$this->db->prepare('UPDATE tb_produk SET produk_id_kat=?, produk_kode=?, produk_nama=?, produk_hrg=?, produk_gambar=COALESCE(?, produk_gambar) WHERE produk_id=?');
            $stmt->execute([$_POST['produk_id_kat'],$_POST['produk_kode'],$_POST['produk_nama'],$_POST['produk_hrg'],$gambar,$_POST['produk_id']]);
      }
    public function hapus($id) {
        $stmt = $this->db->prepare('DELETE FROM tb_produk WHERE produk_id=?');
        $stmt->execute([$id]);
    }
}
