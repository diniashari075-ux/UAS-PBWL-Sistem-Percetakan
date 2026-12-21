<?php
namespace App\Controllers;
use App\Core\Controller;
class Penjualan extends Controller {
    private object $model;
    public function __construct() { $this->model = new \App\Models\Penjualan(); }
    public function index() { $this->dashboard('penjualan/index', ['rows'=>$this->model->tampil(), 'token'=>$this->token()]); }
    private function token() { return $_SESSION['penjualan_token'] ??= bin2hex(random_bytes(32)); }
    private function form($row=[], $error='') { $this->dashboard('penjualan/form', ['row'=>$row,'produk'=>$this->model->produk(),'error'=>$error,'token'=>$this->token()]); }
    public function input() { $this->form(); }
    public function edit($id) { $row=$this->model->edit((int)$id); if (!$row) { $this->redirect(); } $this->form($row); }
    private function redirect() { header('Location: '.URL.'/penjualan'); exit; }
    private function check() { if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($this->token(), (string)($_POST['token'] ?? ''))) { http_response_code(403); exit('Permintaan tidak valid.'); } }
    public function simpan() { $this->save(0); }
    public function update() { $this->save((int)($_POST['penjualan_id'] ?? 0)); }
    private function save($id) { $this->check(); try { $this->model->simpan($id); } catch (\InvalidArgumentException $e) { $this->form($_POST, $e->getMessage()); return; } $this->redirect(); }
    public function hapus() { $this->check(); $this->model->hapus((int)($_POST['penjualan_id'] ?? 0)); $this->redirect(); }
}
