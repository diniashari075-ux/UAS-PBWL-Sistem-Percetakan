<?php

namespace App\Controllers;

use App\Core\Controller;

class Matakuliah extends Controller
{
	public object $model;

	public function __construct()
	{
		$this->model = new \App\Models\Matakuliah();
	}

	public function index()
	{
		$data['rows'] = $this->model->tampil();
		$this->dashboard('matakuliah/index', $data);
	}

	public function input()
	{
		$this->dashboard('matakuliah/input');
	}

	public function simpan()
	{
		try {
			$this->model->simpan();
		} catch (\PDOException $e) {
			if ((int)($e->errorInfo[1] ?? 0) !== 1062) { throw $e; }
			$this->dashboard('matakuliah/input', ['error' => 'Kode matakuliah sudah terdaftar. Silakan gunakan kode yang berbeda.', 'row' => $_POST]);
			return;
		}
		header('location:' . URL . '/matakuliah');
		exit;
	}

	public function edit($id)
	{
		$data['row'] = $this->model->edit($id);
		if (!$data['row']) { header('Location: ' . URL . '/matakuliah'); exit; }
		$this->dashboard('matakuliah/edit', $data);
	}

	public function update()
	{
		try {
			$this->model->update();
		} catch (\PDOException $e) {
			if ((int)($e->errorInfo[1] ?? 0) !== 1062) { throw $e; }
			$this->dashboard('matakuliah/edit', ['error' => 'Kode matakuliah sudah terdaftar. Silakan gunakan kode yang berbeda.', 'row' => $_POST]);
			return;
		}
		header('location:' . URL . '/matakuliah');
		exit;
	}

	public function delete($id)
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); return; }
		$this->model->delete($id);
		header('location:' . URL . '/matakuliah');
		exit;
	}
}
