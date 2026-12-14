<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Tentang extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Tentang Perpustakaan'
        ];

        return view('tentang/index', $data);
    }
}
