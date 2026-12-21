<?php

namespace App\Controllers;

use App\Core\Controller;

class Dosen extends Controller
{
	public object $model;

	public function __construct()
	{
		$this->model = new \App\Models\Dosen();
	}

	public function index()
	{
		$data['rows'] = $this->model->tampil();
		$this->dashboard('dosen/index', $data);
	}

	public function input()
	{
		$this->dashboard('dosen/input');
	}

	public function simpan()
	{
		try {
			$this->model->simpan();
		} catch (\PDOException $e) {
			if ((int)($e->errorInfo[1] ?? 0) !== 1062) { throw $e; }
			$this->dashboard('dosen/input', ['error' => 'NIP sudah terdaftar. Silakan gunakan NIP yang berbeda.', 'row' => $_POST]);
			return;
		}
		header('location:' . URL . '/dosen');
		exit;
	}

	public function edit($id)
	{
		$data['row'] = $this->model->edit($id);
		if (!$data['row']) { header('Location: ' . URL . '/dosen'); exit; }
		$this->dashboard('dosen/edit', $data);
	}

	public function update()
	{
		try {
			$this->model->update();
		} catch (\PDOException $e) {
			if ((int)($e->errorInfo[1] ?? 0) !== 1062) { throw $e; }
			$this->dashboard('dosen/edit', ['error' => 'NIP sudah terdaftar. Silakan gunakan NIP yang berbeda.', 'row' => $_POST]);
			return;
		}
		header('location:' . URL . '/dosen');
		exit;
	}

	public function delete($id)
	{
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); return; }
		$this->model->delete($id);
		header('location:' . URL . '/dosen');
		exit;
	}
}
