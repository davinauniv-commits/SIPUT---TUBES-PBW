<?php

namespace App\Controllers;

class AdminProfil extends BaseController
{
    public function index()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();

        $admin = $db->table('pengguna')
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->where('role', 'admin')
            ->get()
            ->getRowArray();

        if (!$admin) {
            return redirect()->to(base_url('login'));
        }

        return view('admin/profil/index', [
            'admin' => $admin
        ]);
    }

    public function gantiPassword()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'admin'
        ) {
            return redirect()->to(base_url('login'));
        }

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasi = $this->request->getPost('konfirmasi_password');

        $db = \Config\Database::connect();

        $admin = $db->table('pengguna')
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->where('role', 'admin')
            ->get()
            ->getRowArray();

        if (!$admin) {
            return redirect()->to(base_url('admin/profil'))
                ->with('error', 'Data admin tidak ditemukan.');
        }

        if (!password_verify($passwordLama, $admin['password'])) {
            return redirect()->to(base_url('admin/profil'))
                ->with('error', 'Password lama yang dimasukkan salah.');
        }

        if (strlen($passwordBaru) < 8) {
            return redirect()->to(base_url('admin/profil'))
                ->with('error', 'Password baru minimal 8 karakter.');
        }

        if ($passwordBaru !== $konfirmasi) {
            return redirect()->to(base_url('admin/profil'))
                ->with('error', 'Konfirmasi password baru tidak cocok.');
        }

        if (password_verify($passwordBaru, $admin['password'])) {
            return redirect()->to(base_url('admin/profil'))
                ->with('error', 'Password baru tidak boleh sama dengan password lama.');
        }

        $db->table('pengguna')
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->update([
                'password' => password_hash($passwordBaru, PASSWORD_DEFAULT)
            ]);

        return redirect()->to(base_url('admin/profil'))
            ->with('success', 'Password berhasil diperbarui.');
    }
}
