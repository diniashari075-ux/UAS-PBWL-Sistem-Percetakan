<?php
namespace App\Models;
use App\Core\Model;
class Dosen extends Model
{
    public function tampil() {
        $stmt = $this->db->query("SELECT * FROM tb_dosen ORDER BY dosen_id");
        return $this->selects($stmt);
    }
    private function values() {
        return ['dosen_nip' => trim($_POST['dosen_nip'] ?? ''), 'dosen_nama' => trim($_POST['dosen_nama'] ?? ''), 'dosen_golongan' => trim($_POST['dosen_golongan'] ?? '')];
    }
    public function simpan() {
        $stmt = $this->db->prepare("INSERT INTO tb_dosen SET dosen_nip=:dosen_nip, dosen_nama=:dosen_nama, dosen_golongan=:dosen_golongan");
        $stmt->execute($this->values());
    }
    public function edit($id) {
        $stmt = $this->db->prepare("SELECT * FROM tb_dosen WHERE dosen_id=:id");
        $stmt->execute(['id'=>$id]);
        return $this->select($stmt);
    }
    public function update() {
        $stmt = $this->db->prepare("UPDATE tb_dosen SET dosen_nip=:dosen_nip, dosen_nama=:dosen_nama, dosen_golongan=:dosen_golongan WHERE dosen_id=:id");
        $stmt->execute($this->values() + ['id'=>$_POST['dosen_id']]);
    }
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tb_dosen WHERE dosen_id=:id");
        $stmt->execute(['id'=>$id]);
    }
}
