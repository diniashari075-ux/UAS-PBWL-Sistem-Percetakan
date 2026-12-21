<?php

// Update November 2024

namespace App\Controllers;

use App\Core\Controller;

class Produk extends Controller
{
     public object $model;

     public function __construct()
     {
          $this->model = new \App\Models\Produk();
     }

     public function index()
     {
          $data['rows'] = $this->model->tampil();
        $data['token'] = $_SESSION['produk_token'] ??= bin2hex(random_bytes(32));
        $data['pesan'] = $_SESSION['produk_pesan'] ?? '';
        unset($_SESSION['produk_pesan']);
          $this->dashboard('produk/index', $data);
     }

     public function input()
     {
          $data['token'] = $_SESSION['produk_token'] ??= bin2hex(random_bytes(32));
          $data['listkategori'] = $this->model->listkategori();
          $this->dashboard('produk/input', $data);
     }

     public function simpan()
     {
          $this->simpanGambar(false);
          header('Location: '.URL.'/produk'); exit;
     }

     public function edit($id)
     {
          $data['row'] = $this->model->edit($id);
          if (!$data['row']) { header('Location: '.URL.'/produk'); exit; }
          $data['token'] = $_SESSION['produk_token'] ??= bin2hex(random_bytes(32));
          $data['listkategori'] = $this->model->listkategori();
          $this->dashboard('produk/edit', $data);
     }

     public function update()
     {
          $this->simpanGambar(true);
          header('Location: '.URL.'/produk'); exit;
     }
    private function uploadGambar() {
        $f = $_FILES['produk_gambar'] ?? null;
        if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024 || !is_uploaded_file($f['tmp_name'])) {
            throw new \RuntimeException('Upload gagal. Ukuran gambar maksimal 2 MB.');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $types = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
        if (!isset($types[$mime]) || !getimagesize($f['tmp_name'])) throw new \RuntimeException('Gunakan gambar JPG, PNG atau WEBP.');
        $name = bin2hex(random_bytes(16)).'.'.$types[$mime];
        if (!move_uploaded_file($f['tmp_name'], ROOT.'uploads/produk/'.$name)) throw new \RuntimeException('Gagal menyimpan gambar. Periksa folder uploads/produk.');
        return $name;
    }
    private function bersihkanGambar($name) {
        if (is_string($name) && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $name)) {
            $path = ROOT.'uploads/produk/'.$name;
            if (is_file($path)) @unlink($path);
        }
    }
    private function simpanGambar($edit) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['produk_token']) || !hash_equals($_SESSION['produk_token'], (string)($_POST['token'] ?? ''))) { http_response_code(403); exit('Permintaan tidak valid.'); }
        $gambar = null;
        try {
            $lama = $edit ? $this->model->edit((int)($_POST['produk_id'] ?? 0)) : null;
            if ($edit && !$lama) throw new \RuntimeException('Produk tidak ditemukan.');
            $gambar = $this->uploadGambar();
            if ($edit) {
                $this->model->update($gambar);
                if ($gambar) $this->bersihkanGambar($lama['produk_gambar'] ?? null);
            } else $this->model->simpan($gambar);
            $_SESSION['produk_pesan'] = 'Data berhasil disimpan.';
        } catch (\PDOException $e) {
            $this->bersihkanGambar($gambar);
            $_SESSION['produk_pesan'] = 'Data gagal disimpan. Periksa data dan pastikan update_gambar_produk.sql sudah dijalankan.';
        } catch (\RuntimeException $e) {
            $this->bersihkanGambar($gambar);
            $_SESSION['produk_pesan'] = $e->getMessage();
        }
    }
    public function hapus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['produk_token']) || !hash_equals($_SESSION['produk_token'], (string)($_POST['token'] ?? ''))) { http_response_code(403); exit('Permintaan tidak valid.'); }
        $id = (int)($_POST['produk_id'] ?? 0);
        try {
            $lama = $this->model->edit($id);
            $this->model->hapus($id);
            $this->bersihkanGambar($lama['produk_gambar'] ?? null);
            $_SESSION['produk_pesan'] = 'Data berhasil dihapus.';
        } catch (\PDOException $e) {
            if ((int)($e->errorInfo[1] ?? 0) !== 1451) throw $e;
            $_SESSION['produk_pesan'] = 'Data tidak dapat dihapus karena masih digunakan pada Penjualan.';
        }
        header('Location: '.URL.'/produk'); exit;
    }
}
