<?php

namespace App\Controllers;

use App\Core\Controller;

class Penjualan extends Controller
{
    public function index()
    {
        $this->dashboard('penjualan/index');
    }
}