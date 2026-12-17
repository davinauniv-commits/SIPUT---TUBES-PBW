<?php

namespace App\Controllers;

class ProfilMahasiswa extends BaseController
{
    public function index()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'mahasiswa'
        ) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();
        $idPengguna = session()->get('id_pengguna');

        $profil = $db->table('pengguna p')
            ->select('
                p.id_pengguna,
                p.nama,
                p.username,
                p.email,
                p.role,
                m.nim,
                m.prodi,
                m.no_hp
            ')
            ->join('mahasiswa m', 'm.id_pengguna = p.id_pengguna', 'left')
            ->where('p.id_pengguna', $idPengguna)
            ->get()
            ->getRowArray();

        if (!$profil) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Data profil tidak ditemukan.');
        }

        return view('mahasiswa/profil/index', [
            'profil' => $profil
        ]);
    }

    public function gantiPassword()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'mahasiswa'
        ) {
            return redirect()->to(base_url('login'));
        }

        $idPengguna = session()->get('id_pengguna');

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasi = $this->request->getPost('konfirmasi_password');

        $db = \Config\Database::connect();

        $pengguna = $db->table('pengguna')
            ->where('id_pengguna', $idPengguna)
            ->get()
            ->getRowArray();

        if (!$pengguna) {
            return redirect()->to(base_url('mahasiswa/profil'))
                ->with('error', 'Data akun tidak ditemukan.');
        }

        // Periksa password lama
        if (!password_verify($passwordLama, $pengguna['password'])) {
            return redirect()->to(base_url('mahasiswa/profil'))
                ->with('error', 'Password lama yang kamu masukkan salah.');
        }

        // Validasi password baru
        if (strlen($passwordBaru) < 8) {
            return redirect()->to(base_url('mahasiswa/profil'))
                ->with('error', 'Password baru minimal 8 karakter.');
        }

        if ($passwordBaru !== $konfirmasi) {
            return redirect()->to(base_url('mahasiswa/profil'))
                ->with('error', 'Konfirmasi password baru tidak sesuai.');
        }

        if ($passwordLama === $passwordBaru) {
            return redirect()->to(base_url('mahasiswa/profil'))
                ->with('error', 'Password baru tidak boleh sama dengan password lama.');
        }

        // Hash password baru
        $passwordHash = password_hash($passwordBaru, PASSWORD_DEFAULT);

        // Simpan langsung ke database
        $db->table('pengguna')
            ->where('id_pengguna', $idPengguna)
            ->update([
                'password' => $passwordHash
            ]);

        return redirect()->to(base_url('mahasiswa/profil'))
            ->with('success', 'Password berhasil diperbarui.');
    }
}
