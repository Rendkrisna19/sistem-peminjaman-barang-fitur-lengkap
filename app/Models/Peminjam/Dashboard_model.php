<?php

namespace App\Models\Peminjam;

use CodeIgniter\Model;

class Dashboard_model extends Model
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

    public function getDashboardStats($userId)
    {
        $stats = [];
        
        // Total alat tersedia
        $builder = $this->db->table('alat');
        $builder->where('stok >', 0);
        $stats['total_alat'] = $builder->countAllResults();

        // Total pinjaman aktif (status disetujui atau dipinjam)
        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId)
                ->whereIn('status', ['disetujui', 'dipinjam']);
        $stats['pinjaman_aktif'] = $builder->countAllResults();

        // Menunggu persetujuan
        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId)
                ->where('status', 'menunggu');
        $stats['menunggu'] = $builder->countAllResults();

        // Telat kembali
        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId)
                ->where('status', 'dipinjam')
                ->where('tanggal_kembali <', date('Y-m-d'));
        $stats['telat'] = $builder->countAllResults();

        return $stats;
    }

    public function getPinjamanAktif($userId, $limit = 5)
    {
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, a.nama_alat, a.foto_alat, k.nama_kategori, dp.jumlah')
                ->join('detail_peminjaman dp', 'p.id_peminjaman = dp.id_peminjaman')
                ->join('alat a', 'dp.id_alat = a.id_alat')
                ->join('kategori k', 'a.id_kategori = k.id_kategori', 'left')
                ->where('p.id_user', $userId)
                ->whereIn('p.status', ['disetujui', 'dipinjam'])
                ->orderBy('p.tanggal_pinjam', 'DESC')
                ->limit($limit);
        return $builder->get()->getResultArray();
    }

    public function getAlatPopuler($limit = 5)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('a.id_alat, a.nama_alat, a.foto_alat, k.nama_kategori, SUM(dp.jumlah) as jumlah_pinjam')
                ->join('alat a', 'dp.id_alat = a.id_alat')
                ->join('kategori k', 'a.id_kategori = k.id_kategori', 'left')
                ->groupBy('dp.id_alat')
                ->orderBy('jumlah_pinjam', 'DESC')
                ->limit($limit);
        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan notifikasi untuk user tertentu
     */
    public function getNotifications($userId, $limit = 10, $offset = 0)
    {
        $builder = $this->db->table('notifikasi');
        $builder->where('id_user', $userId)
                ->orderBy('created_at', 'DESC')
                ->limit($limit, $offset);
        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan jumlah notifikasi yang belum dibaca
     */
    public function getUnreadNotificationCount($userId)
    {
        $builder = $this->db->table('notifikasi');
        $builder->where('id_user', $userId)
                ->where('is_dibaca', 0);
        return $builder->countAllResults();
    }

    /**
     * Menandai notifikasi telah dibaca
     */
    public function markNotificationAsRead($notificationId, $userId)
    {
        return $this->db->table('notifikasi')
                ->where('id_notifikasi', $notificationId)
                ->where('id_user', $userId)
                ->update(['is_dibaca' => 1]);
    }

    /**
     * Menandai semua notifikasi telah dibaca
     */
    public function markAllNotificationsAsRead($userId)
    {
        return $this->db->table('notifikasi')
                ->where('id_user', $userId)
                ->where('is_dibaca', 0)
                ->update(['is_dibaca' => 1]);
    }

    /**
     * Mendapatkan notifikasi terbaru (untuk real-time)
     */
    public function getLatestNotifications($userId, $lastId = 0, $limit = 5)
    {
        $builder = $this->db->table('notifikasi');
        $builder->where('id_user', $userId);
        
        if ($lastId > 0) {
            $builder->where('id_notifikasi >', $lastId);
        }
        
        $builder->orderBy('created_at', 'DESC')
                ->limit($limit);
        
        return $builder->get()->getResultArray();
    }

    /**
     * Menambahkan notifikasi baru (bisa dipanggil dari controller lain)
     */
    public function addNotification($userId, $judul, $isi, $tipe = 'info', $idReferensi = null)
    {
        $data = [
            'id_user' => $userId,
            'judul' => $judul,
            'isi' => $isi,
            'tipe' => $tipe,
            'id_referensi' => $idReferensi,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->db->table('notifikasi')->insert($data);
    }
}