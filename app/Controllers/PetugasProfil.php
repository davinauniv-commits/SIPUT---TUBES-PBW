<?php

namespace App\Controllers;

class PetugasProfil extends BaseController
{
    public function index()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'petugas'
        ) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();

        $profil = $db->table('pengguna')
            ->select('id_pengguna, nama, username, email, role')
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->where('role', 'petugas')
            ->get()
            ->getRowArray();

        if (!$profil) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Data profil tidak ditemukan.');
        }

        return view('petugas/profil/index', [
            'profil' => $profil
        ]);
    }

    public function gantiPassword()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'petugas'
        ) {
            return redirect()->to(base_url('login'));
        }

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasi = $this->request->getPost('konfirmasi_password');

        $db = \Config\Database::connect();

        $pengguna = $db->table('pengguna')
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->where('role', 'petugas')
            ->get()
            ->getRowArray();

        if (!$pengguna) {
            return redirect()->to(base_url('petugas/profil'))
                ->with('error', 'Data akun tidak ditemukan.');
        }

        if (!password_verify($passwordLama, $pengguna['password'])) {
            return redirect()->to(base_url('petugas/profil'))
                ->with('error', 'Password lama yang kamu masukkan salah.');
        }

        if (strlen($passwordBaru) < 8) {
            return redirect()->to(base_url('petugas/profil'))
                ->with('error', 'Password baru minimal 8 karakter.');
        }

        if ($passwordBaru !== $konfirmasi) {
            return redirect()->to(base_url('petugas/profil'))
                ->with('error', 'Konfirmasi password baru tidak sesuai.');
        }

        if ($passwordLama === $passwordBaru) {
            return redirect()->to(base_url('petugas/profil'))
                ->with('error', 'Password baru tidak boleh sama dengan password lama.');
        }

        $db->table('pengguna')
            ->where('id_pengguna', session()->get('id_pengguna'))
            ->where('role', 'petugas')
            ->update([
                'password' => password_hash($passwordBaru, PASSWORD_DEFAULT)
            ]);

        return redirect()->to(base_url('petugas/profil'))
            ->with('success', 'Password berhasil diperbarui.');
    }
}
