<?php

class Koneksi
{

    public object $db;

    public function __construct()
    {
        $this->db = new PDO("mysql:host=localhost;dbname=dbakademik", "root", "");
    }

    public function getKoneksi()
    {
        return $this->db;
    }
}
