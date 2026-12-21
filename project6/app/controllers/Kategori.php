<?php

// Update November 2024

namespace App\Controllers;

use App\Core\Controller;

class Kategori extends Controller
{
	public object $model;

	public function __construct()
	{
		$this->model = new \App\Models\Kategori();
	}

	public function index()
	{
		$data['rows'] = $this->model->tampil();
        $data['token'] = $_SESSION['kategori_token'] ??= bin2hex(random_bytes(32));
        $data['pesan'] = $_SESSION['kategori_pesan'] ?? '';
        unset($_SESSION['kategori_pesan']);
		$this->dashboard('kategori/index', $data);
	}

	public function input()
	{
		$this->dashboard('kategori/input');
	}

	public function simpan()
	{
		$this->model->simpan();
		header('Location: '.URL.'/kategori'); exit;
	}

	public function edit($id)
	{
		$data['row'] = $this->model->edit($id);
		$this->dashboard('kategori/edit', $data);
	}

	public function update()
	{
		$this->model->update();
		header('Location: '.URL.'/kategori'); exit;
	}
    public function hapus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['kategori_token']) || !hash_equals($_SESSION['kategori_token'], (string)($_POST['token'] ?? ''))) { http_response_code(403); exit('Permintaan tidak valid.'); }
        $id = (int)($_POST['kat_id'] ?? 0);
        try {
            $this->model->hapus($id);
            $_SESSION['kategori_pesan'] = 'Data berhasil dihapus.';
        } catch (\PDOException $e) {
            if ((int)($e->errorInfo[1] ?? 0) !== 1451) throw $e;
            $_SESSION['kategori_pesan'] = 'Data tidak dapat dihapus karena masih digunakan pada Produk.';
        }
        header('Location: '.URL.'/kategori'); exit;
    }
}
