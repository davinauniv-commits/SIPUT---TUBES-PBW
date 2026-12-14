<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Katalog extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Katalog Buku',
            'buku' => [],
            'kategori' => [],
            'keyword' => '',
            'kategori_terpilih' => ''
        ];

        return view('katalog/index', $data);
    }
}
