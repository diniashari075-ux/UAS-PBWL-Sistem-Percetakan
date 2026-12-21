<?php
namespace App\Models;
use App\Core\Model;
class Penjualan extends Model {
    public function tampil() { return $this->selects($this->db->query('SELECT j.*, p.produk_nama FROM tb_penjualan j JOIN tb_produk p ON p.produk_id=j.penjualan_id_produk ORDER BY j.penjualan_id DESC')); }
    public function produk() { return $this->selects($this->db->query('SELECT * FROM tb_produk ORDER BY produk_nama')); }
    public function edit($id) { $s=$this->db->prepare('SELECT * FROM tb_penjualan WHERE penjualan_id=?'); $s->execute([$id]); return $this->select($s); }
    public function simpan($id) {
        $produk=filter_var($_POST['penjualan_id_produk'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        $jumlah=filter_var($_POST['penjualan_jumlah'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>2147483647]]);
        $tanggal=$_POST['penjualan_tanggal'] ?? '';
        $d=\DateTime::createFromFormat('!Y-m-d',$tanggal);
        if (!$produk || !$jumlah || !$d || $d->format('Y-m-d') !== $tanggal) throw new \InvalidArgumentException('Lengkapi produk, tanggal, dan jumlah dengan benar.');
        $s=$this->db->prepare('SELECT produk_hrg FROM tb_produk WHERE produk_id=?'); $s->execute([$produk]); $p=$s->fetch();
        if (!$p || $p['produk_hrg']===null || $p['produk_hrg']<0) throw new \InvalidArgumentException('Produk atau harga tidak valid.');
        $harga=$p['produk_hrg'];
        if ($id) { $old=$this->edit($id); if (!$old) throw new \InvalidArgumentException('Transaksi tidak ditemukan.'); if ($old['penjualan_id_produk']==$produk) $harga=$old['penjualan_harga']; }
        $args=[$produk,$tanggal,$harga,$jumlah];
        if ($id) { $s=$this->db->prepare('UPDATE tb_penjualan SET penjualan_id_produk=?,penjualan_tanggal=?,penjualan_harga=?,penjualan_jumlah=? WHERE penjualan_id=?'); $args[]=$id; }
        else { $s=$this->db->prepare('INSERT INTO tb_penjualan (penjualan_id_produk,penjualan_tanggal,penjualan_harga,penjualan_jumlah) VALUES (?,?,?,?)'); }
        $s->execute($args);
    }
    public function hapus($id) { $s=$this->db->prepare('DELETE FROM tb_penjualan WHERE penjualan_id=?'); $s->execute([$id]); }
}
