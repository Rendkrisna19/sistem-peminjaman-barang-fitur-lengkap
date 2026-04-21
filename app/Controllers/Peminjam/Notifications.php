<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\Peminjam\Dashboard_model;

class Notifications extends BaseController
{
    protected $dashboardModel;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->dashboardModel = new Dashboard_model();
        $this->session = session();
        $this->db = \Config\Database::connect();

        // Cek session peminjam
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'));
        }
    }

    public function index()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $userId = $this->session->get('peminjam_id_user');
        
        // Ambil parameter filter
        $type = $this->request->getGet('type') ?? 'all';
        $search = $this->request->getGet('search') ?? '';
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 10;
        
        // Ambil notifikasi dengan pagination
        $notifications = $this->getNotificationsWithFilters($userId, $type, $search, $page, $perPage);
        $totalNotifications = $this->getTotalNotifications($userId, $type, $search);
        
        // Ambil statistik notifikasi
        $stats = $this->getNotificationStats($userId);
        
        $data = [
            'title' => 'Semua Notifikasi',
            'user' => $this->dashboardModel->getUserData($userId),
            'notifications' => $notifications,
            'stats' => $stats,
            'current_type' => $type,
            'search' => $search,
            'pager' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $totalNotifications,
                'total_pages' => ceil($totalNotifications / $perPage)
            ],
            'breadcrumb' => 'Notifikasi'
        ];

        return view('Peminjam/notifications_view', $data);
    }

    /**
     * Mendapatkan notifikasi dengan filter
     */
    private function getNotificationsWithFilters($userId, $type, $search, $page, $perPage)
    {
        $builder = $this->db->table('notifikasi');
        $builder->where('id_user', $userId);
        
        // Filter berdasarkan tipe
        if ($type !== 'all') {
            $builder->where('tipe', $type);
        }
        
        // Filter berdasarkan pencarian
        if (!empty($search)) {
            $builder->groupStart()
                    ->like('judul', $search)
                    ->orLike('isi', $search)
                    ->groupEnd();
        }
        
        // Urutkan dan pagination
        $offset = ($page - 1) * $perPage;
        $builder->orderBy('created_at', 'DESC')
                ->limit($perPage, $offset);
        
        $notifications = $builder->get()->getResultArray();
        
        // Format tambahan untuk tampilan
        foreach ($notifications as &$notif) {
            $notif['time_ago'] = $this->timeAgo($notif['created_at']);
            $notif['formatted_date'] = date('d M Y H:i', strtotime($notif['created_at']));
        }
        
        return $notifications;
    }

    /**
     * Mendapatkan total notifikasi untuk pagination
     */
    private function getTotalNotifications($userId, $type, $search)
    {
        $builder = $this->db->table('notifikasi');
        $builder->where('id_user', $userId);
        
        if ($type !== 'all') {
            $builder->where('tipe', $type);
        }
        
        if (!empty($search)) {
            $builder->groupStart()
                    ->like('judul', $search)
                    ->orLike('isi', $search)
                    ->groupEnd();
        }
        
        return $builder->countAllResults();
    }

    /**
     * Mendapatkan statistik notifikasi
     */
    private function getNotificationStats($userId)
    {
        $builder = $this->db->table('notifikasi');
        $builder->where('id_user', $userId);
        
        $total = $builder->countAllResults(false);
        
        $unread = $builder->where('is_dibaca', 0)->countAllResults(false);
        
        // Hitung per tipe
        $builder = $this->db->table('notifikasi');
        $builder->select('tipe, COUNT(*) as jumlah')
                ->where('id_user', $userId)
                ->groupBy('tipe');
        $byType = $builder->get()->getResultArray();
        
        $stats = [
            'total' => $total,
            'unread' => $unread,
            'read' => $total - $unread,
            'by_type' => []
        ];
        
        foreach ($byType as $item) {
            $stats['by_type'][$item['tipe']] = $item['jumlah'];
        }
        
        return $stats;
    }

    /**
     * Format waktu relatif (time ago)
     */
    private function timeAgo($datetime)
    {
        $time = strtotime($datetime);
        $now = time();
        $diff = $now - $time;
        
        if ($diff < 60) {
            return $diff . ' detik yang lalu';
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins . ' menit yang lalu';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' jam yang lalu';
        } elseif ($diff < 2592000) {
            $days = floor($diff / 86400);
            return $days . ' hari yang lalu';
        } else {
            return date('d M Y', $time);
        }
    }

    /**
     * Menandai notifikasi telah dibaca
     */
    public function markRead($id = null)
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        
        if ($id) {
            $this->dashboardModel->markNotificationAsRead($id, $userId);
        } else {
            $this->dashboardModel->markAllNotificationsAsRead($userId);
        }
        
        $unreadCount = $this->dashboardModel->getUnreadNotificationCount($userId);
        
        return $this->response->setJSON([
            'status' => 'success',
            'unread_count' => $unreadCount
        ]);
    }

    /**
     * Menghapus notifikasi
     */
    public function delete($id)
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        
        $builder = $this->db->table('notifikasi');
        $builder->where('id_notifikasi', $id)
                ->where('id_user', $userId)
                ->delete();
        
        $unreadCount = $this->dashboardModel->getUnreadNotificationCount($userId);
        
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Notifikasi berhasil dihapus',
            'unread_count' => $unreadCount
        ]);
    }

    /**
     * Menghapus semua notifikasi
     */
    public function deleteAll()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        
        $builder = $this->db->table('notifikasi');
        $builder->where('id_user', $userId)->delete();
        
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Semua notifikasi berhasil dihapus'
        ]);
    }

    /**
     * Mendapatkan detail notifikasi
     */
    public function detail($id)
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        
        $builder = $this->db->table('notifikasi');
        $notification = $builder->where('id_notifikasi', $id)
                                ->where('id_user', $userId)
                                ->get()
                                ->getRowArray();
        
        if (!$notification) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Notifikasi tidak ditemukan'
            ]);
        }
        
        // Tandai sebagai dibaca
        if (!$notification['is_dibaca']) {
            $this->dashboardModel->markNotificationAsRead($id, $userId);
            $notification['is_dibaca'] = 1;
        }
        
        return $this->response->setJSON([
            'status' => 'success',
            'notification' => $notification
        ]);
    }
}