<?php

namespace App\Models\Peminjam;

use CodeIgniter\Model;

class Tools_model extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getUserData($userId)
    {
        $builder = $this->db->table('users u');
        $builder->select('u.*, r.nama_role')
                ->join('roles r', 'u.id_role = r.id_role')
                ->where('u.id_user', $userId);
        return $builder->get()->getRowArray();
    }

    public function searchTools($keyword = null, $kategori = null, $sort = 'nama_asc', $limit = 12)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori, 
                         (SELECT COUNT(*) FROM detail_peminjaman dp 
                          JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman 
                          WHERE dp.id_alat = a.id_alat AND p.status IN ("disetujui", "dipinjam")) as dipinjam,
                         a.stok as stok_total,
                         a.stok_rusak_ringan,
                         a.stok_rusak_berat,
                         a.stok_hilang')
                ->join('kategori k', 'a.id_kategori = k.id_kategori', 'left')
                ->where('a.stok >', 0);

        // Filter keyword
        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('a.nama_alat', $keyword)
                    ->orLike('a.deskripsi', $keyword)
                    ->orLike('k.nama_kategori', $keyword)
                    ->groupEnd();
        }

        // Filter kategori
        if (!empty($kategori) && $kategori != 'all') {
            $builder->where('a.id_kategori', $kategori);
        }

        // Sorting
        switch ($sort) {
            case 'nama_desc':
                $builder->orderBy('a.nama_alat', 'DESC');
                break;
            case 'kategori':
                $builder->orderBy('k.nama_kategori', 'ASC');
                break;
            case 'stok_desc':
                $builder->orderBy('a.stok', 'DESC');
                break;
            case 'stok_asc':
                $builder->orderBy('a.stok', 'ASC');
                break;
            default:
                $builder->orderBy('a.nama_alat', 'ASC');
                break;
        }

        // Limit
        if ($limit > 0) {
            $builder->limit($limit);
        }

        return $builder->get()->getResultArray();
    }

    public function countTools($keyword = null, $kategori = null)
    {
        $builder = $this->db->table('alat a');
        $builder->join('kategori k', 'a.id_kategori = k.id_kategori', 'left')
                ->where('a.stok >', 0);

        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('a.nama_alat', $keyword)
                    ->orLike('a.deskripsi', $keyword)
                    ->orLike('k.nama_kategori', $keyword)
                    ->groupEnd();
        }

        if (!empty($kategori) && $kategori != 'all') {
            $builder->where('a.id_kategori', $kategori);
        }

        return $builder->countAllResults();
    }

    public function getAllCategories()
    {
        $builder = $this->db->table('kategori');
        $builder->select('*')
                ->orderBy('nama_kategori', 'ASC');
        return $builder->get()->getResultArray();
    }

    public function getToolDetail($id)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori, 
                         (SELECT COUNT(*) FROM detail_peminjaman dp 
                          JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman 
                          WHERE dp.id_alat = a.id_alat AND p.status IN ("disetujui", "dipinjam")) as dipinjam,
                         a.stok as stok_total,
                         a.stok_rusak_ringan,
                         a.stok_rusak_berat,
                         a.stok_hilang')
                ->join('kategori k', 'a.id_kategori = k.id_kategori', 'left')
                ->where('a.id_alat', $id)
                ->where('a.stok >', 0);
        
        return $builder->get()->getRowArray();
    }

    public function getPopularTools($limit = 6)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('a.id_alat, a.nama_alat, a.foto_alat, k.nama_kategori, a.stok, a.stok as stok_total,
                         a.stok_rusak_ringan, a.stok_rusak_berat, a.stok_hilang,
                         COUNT(dp.id_alat) as total_pinjam,
                         (SELECT COUNT(*) FROM detail_peminjaman dp2 
                          JOIN peminjaman p2 ON dp2.id_peminjaman = p2.id_peminjaman 
                          WHERE dp2.id_alat = a.id_alat AND p2.status IN ("disetujui", "dipinjam")) as dipinjam')
                ->join('alat a', 'dp.id_alat = a.id_alat')
                ->join('kategori k', 'a.id_kategori = k.id_kategori')
                ->join('peminjaman p', 'dp.id_peminjaman = p.id_peminjaman')
                ->where('p.status', 'selesai')
                ->groupBy('dp.id_alat')
                ->orderBy('total_pinjam', 'DESC')
                ->limit($limit);
        
        return $builder->get()->getResultArray();
    }
}