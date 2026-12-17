<?php

namespace App\Controllers;

class Login extends BaseController
{
    // Menampilkan halaman login
    public function index()
    {
        return view('login/index', [
            'title' => 'Login'
        ]);
    }

    // Memproses login
    public function proses()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $role     = $this->request->getPost('role');

        // Validasi input
        if (empty($username) || empty($password) || empty($role)) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Username, password, dan peran wajib diisi.');
        }

        // Koneksi database
        $db = \Config\Database::connect();

        // Mengambil data pengguna berdasarkan username
        $pengguna = $db->table('pengguna')
            ->where('username', $username)
            ->get()
            ->getRowArray();

        // Memeriksa username dan password
        if (
            !$pengguna ||
            !password_verify($password, $pengguna['password'])
        ) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Username atau password salah.');
        }

        // Memeriksa kesesuaian peran
        if ($pengguna['role'] !== $role) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Kategori akun tidak sesuai.');
        }

        // Menyimpan session pengguna
        session()->set([
            'logged_in'   => true,
            'id_pengguna' => $pengguna['id_pengguna'],
            'nama'        => $pengguna['nama'],
            'username'    => $pengguna['username'],
            'role'        => $pengguna['role']
        ]);

       // Mengarahkan pengguna sesuai peran akun
            if ($pengguna['role'] === 'admin') {
                return redirect()->to(base_url('dashboard/admin'));
            }

            if ($pengguna['role'] === 'petugas') {
                return redirect()->to(base_url('dashboard/petugas'));
            }

            if ($pengguna['role'] === 'mahasiswa') {
                return redirect()->to(base_url('dashboard/mahasiswa'));
            }

// Dashboard mahasiswa belum tersedia
return redirect()->to(base_url('login'))
    ->with('error', 'Login berhasil, tetapi dashboard mahasiswa belum tersedia.');


        // Dashboard mahasiswa dan petugas belum tersedia
        return redirect()->to(base_url('login'))
            ->with('error', 'Login berhasil, tetapi dashboard untuk kategori ini belum tersedia.');
    }

    // Logout
    public function logout()
    {
        session()->destroy();

        return redirect()->to(base_url('login'));
    }
}
