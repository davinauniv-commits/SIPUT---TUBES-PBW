<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id_buku';

    public function getKatalog($keyword = null, $kategori = null)
    {
        $builder = $this->db->table('buku b');

        $builder->select('b.*, k.nama_kategori');

        $builder->join(
            'kategori_buku k',
            'k.id_kategori = b.id_kategori',
            'left'
        );

        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('b.judul', $keyword)
                ->orLike('b.pengarang', $keyword)
                ->orLike('k.nama_kategori', $keyword)
                ->groupEnd();
        }

        if (!empty($kategori)) {
            $builder->where('b.id_kategori', $kategori);
        }

        $builder->orderBy('b.judul', 'ASC');

        return $builder->get()->getResultArray();
    }

    public function getKategori()
    {
        return $this->db->table('kategori_buku')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();
    }
}
