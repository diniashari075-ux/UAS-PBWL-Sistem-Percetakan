<?php
namespace App\Models;
use App\Core\Model;
class Matakuliah extends Model
{
    public function tampil() {
        $stmt = $this->db->query("SELECT * FROM tb_matakuliah ORDER BY matkul_id");
        return $this->selects($stmt);
    }
    private function values() {
        return ['matkul_kode' => trim($_POST['matkul_kode'] ?? ''), 'matkul_nama' => trim($_POST['matkul_nama'] ?? ''), 'matkul_sks' => trim($_POST['matkul_sks'] ?? ''), 'matkul_semester' => trim($_POST['matkul_semester'] ?? '')];
    }
    public function simpan() {
        $stmt = $this->db->prepare("INSERT INTO tb_matakuliah SET matkul_kode=:matkul_kode, matkul_nama=:matkul_nama, matkul_sks=:matkul_sks, matkul_semester=:matkul_semester");
        $stmt->execute($this->values());
    }
    public function edit($id) {
        $stmt = $this->db->prepare("SELECT * FROM tb_matakuliah WHERE matkul_id=:id");
        $stmt->execute(['id'=>$id]);
        return $this->select($stmt);
    }
    public function update() {
        $stmt = $this->db->prepare("UPDATE tb_matakuliah SET matkul_kode=:matkul_kode, matkul_nama=:matkul_nama, matkul_sks=:matkul_sks, matkul_semester=:matkul_semester WHERE matkul_id=:id");
        $stmt->execute($this->values() + ['id'=>$_POST['matkul_id']]);
    }
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tb_matakuliah WHERE matkul_id=:id");
        $stmt->execute(['id'=>$id]);
    }
}
