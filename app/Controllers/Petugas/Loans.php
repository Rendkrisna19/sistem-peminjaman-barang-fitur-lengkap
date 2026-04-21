<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\Petugas\Loans_model;

class Loans extends BaseController
{
    protected $model;
    
    public function __construct()
    {
        $this->model = new Loans_model();
        
        // --- SCRIPT SAKTI: Matikan Strict Mode MySQL ---
        $db = \Config\Database::connect();
        $db->query("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
        
        // PERBAIKAN: Redirect di dalam construct CI4 harus menggunakan header()
        if (!session()->get('petugas_logged_in') || session()->get('petugas_role_id') != 2) {
            header('Location: ' . base_url('login'));
            exit;
        }
    }
    
    public function index()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        // Get filter parameters
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');
        $date_from = $this->request->getGet('date_from');
        $date_to = $this->request->getGet('date_to');
        
        $data = [
            'title' => 'Peminjaman - Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'loans' => $this->model->getAllLoans($status, $search, $date_from, $date_to),
            'stats' => $this->model->getLoanStats(),
            'statuses' => [
                'all' => 'Semua Status',
                'menunggu' => 'Menunggu',
                'disetujui' => 'Disetujui',
                'dipinjam' => 'Dipinjam',
                'selesai' => 'Selesai'
            ],
            'selected_status' => $status ?? 'all',
            'search' => $search,
            'date_from' => $date_from,
            'date_to' => $date_to
        ];
        
        return view('petugas/loans_view', $data);
    }
    
    /**
     * Fungsi untuk menyetujui peminjaman (dari menunggu ke disetujui)
     * Digunakan oleh route: loans/approve/(:num)
     */
    public function approve($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        try {
            // Cek apakah peminjaman ada
            $loan = $this->model->getLoanDetail($id);
            
            if (!$loan) {
                return redirect()->back()->with('error', 'Peminjaman tidak ditemukan');
            }
            
            // Validasi status harus 'menunggu'
            if ($loan->status != 'menunggu') {
                return redirect()->back()->with('error', 'Peminjaman tidak dalam status menunggu konfirmasi');
            }
            
            // Update status menjadi 'disetujui'
            $result = $this->model->updateLoanStatus($id, 'disetujui');
            
            if ($result) {
                // Log aktivitas ke tabel log_aktivitas
                $this->logActivity(
                    session()->get('petugas_id'),
                    'MENYETUJUI_PEMINJAMAN',
                    'Menyetujui peminjaman ID: ' . $id,
                    $id
                );
                
                return redirect()->to('petugas/loans')->with('success', 'Peminjaman berhasil disetujui');
            } else {
                return redirect()->back()->with('error', 'Gagal menyetujui peminjaman');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Fungsi untuk memproses peminjaman (dari disetujui ke dipinjam)
     */
    public function process($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        try {
            // Cek apakah peminjaman ada
            $loan = $this->model->getLoanDetail($id);
            
            if (!$loan) {
                return redirect()->back()->with('error', 'Peminjaman tidak ditemukan');
            }
            
            // Validasi status harus 'menunggu' atau 'disetujui'
            if (!in_array($loan->status, ['menunggu', 'disetujui'])) {
                return redirect()->back()->with('error', 'Peminjaman tidak dapat diproses. Status saat ini: ' . $loan->status);
            }
            
            // Update status menjadi 'dipinjam'
            $result = $this->model->updateLoanStatus($id, 'dipinjam');
            
            if ($result) {
                // Log aktivitas
                $this->logActivity(
                    session()->get('petugas_id'),
                    'PROCESS_LOAN',
                    'Memproses peminjaman ID: ' . $id,
                    $id
                );
                
                return redirect()->back()->with('success', 'Peminjaman berhasil diproses. Alat sudah bisa diambil.');
            } else {
                return redirect()->back()->with('error', 'Gagal memproses peminjaman');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Fungsi untuk membatalkan peminjaman
     */
    public function cancel($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        try {
            // Cek apakah peminjaman ada
            $loan = $this->model->getLoanDetail($id);
            
            if (!$loan) {
                return redirect()->back()->with('error', 'Peminjaman tidak ditemukan');
            }
            
            // Validasi status harus 'menunggu' atau 'disetujui'
            if (!in_array($loan->status, ['menunggu', 'disetujui'])) {
                return redirect()->back()->with('error', 'Peminjaman tidak dapat dibatalkan. Status saat ini: ' . $loan->status);
            }
            
            // Update status menjadi 'dibatalkan'
            $result = $this->model->updateLoanStatus($id, 'dibatalkan');
            
            if ($result) {
                // Log aktivitas
                $this->logActivity(
                    session()->get('petugas_id'),
                    'CANCEL_LOAN',
                    'Membatalkan peminjaman ID: ' . $id,
                    $id
                );
                
                return redirect()->back()->with('success', 'Peminjaman berhasil dibatalkan');
            } else {
                return redirect()->back()->with('error', 'Gagal membatalkan peminjaman');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Fungsi untuk menolak peminjaman
     */
    public function reject($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        try {
            // Cek apakah peminjaman ada
            $loan = $this->model->getLoanDetail($id);
            
            if (!$loan) {
                return redirect()->back()->with('error', 'Peminjaman tidak ditemukan');
            }
            
            // Validasi status harus 'menunggu'
            if ($loan->status != 'menunggu') {
                return redirect()->back()->with('error', 'Peminjaman tidak dalam status menunggu');
            }
            
            // Update status menjadi 'ditolak'
            $result = $this->model->updateLoanStatus($id, 'ditolak');
            
            if ($result) {
                // Log aktivitas
                $this->logActivity(
                    session()->get('petugas_id'),
                    'REJECT_LOAN',
                    'Menolak peminjaman ID: ' . $id,
                    $id
                );
                
                return redirect()->back()->with('success', 'Peminjaman berhasil ditolak');
            } else {
                return redirect()->back()->with('error', 'Gagal menolak peminjaman');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Fungsi untuk melihat detail peminjaman
     */
    public function detail($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $loan = $this->model->getLoanDetail($id);
        
        if (!$loan) {
            return redirect()->to('petugas/loans')->with('error', 'Peminjaman tidak ditemukan');
        }
        
        $data = [
            'title' => 'Detail Peminjaman - Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'loan' => $loan
        ];
        
        return view('petugas/loan_detail_view', $data);
    }
    
    /**
     * Fungsi untuk edit peminjaman
     */
    public function edit($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $loan = $this->model->getLoanDetail($id);
        
        if (!$loan) {
            return redirect()->to('petugas/loans')->with('error', 'Peminjaman tidak ditemukan');
        }
        
        $data = [
            'title' => 'Edit Peminjaman - Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'loan' => $loan
        ];
        
        return view('petugas/loan_edit_view', $data);
    }
    
    /**
     * Fungsi untuk update peminjaman
     */
    public function update($id)
    {
        if (!session()->get('petugas_logged_in')) {
        // Belum login
        return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
    } elseif (session()->get('petugas_role_id') != 2) {
        // Sudah login tapi role-nya bukan petugas
        return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
    }
        $validation = \Config\Services::validation();
        
        $rules = [
            'tanggal_pinjam' => 'required|valid_date',
            'tanggal_kembali' => 'required|valid_date'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Format tanggal tidak valid.');
        }
        
        try {
            // Cek apakah peminjaman ada
            $loan = $this->model->getLoanDetail($id);
            
            if (!$loan) {
                return redirect()->back()->with('error', 'Peminjaman tidak ditemukan');
            }
            
            // Validasi status
            if (!in_array($loan->status, ['menunggu', 'disetujui'])) {
                return redirect()->back()->with('error', 'Peminjaman tidak dapat diubah. Status saat ini: ' . $loan->status);
            }
            
            $data = [
                'tanggal_pinjam' => $this->request->getPost('tanggal_pinjam'),
                'tanggal_kembali' => $this->request->getPost('tanggal_kembali'),
                'keterangan' => $this->request->getPost('keterangan'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Get alat details
            $alat_ids = $this->request->getPost('id_alat');
            $alat_jumlah = $this->request->getPost('jumlah');
            
            $alat_details = [];
            if (is_array($alat_ids)) {
                foreach ($alat_ids as $key => $id_alat) {
                    $alat_details[] = [
                        'id_alat' => $id_alat,
                        'jumlah' => $alat_jumlah[$key] ?? 1
                    ];
                }
            }
            
            // Update loan
            $result = $this->model->updateLoan($id, $data, $alat_details);
            
            if ($result) {
                // Log aktivitas
                $this->logActivity(
                    session()->get('petugas_id'),
                    'UPDATE_LOAN',
                    'Mengubah data peminjaman ID: ' . $id,
                    $id
                );
                
                return redirect()->to('petugas/loans')->with('success', 'Peminjaman berhasil diperbarui');
            } else {
                return redirect()->back()->with('error', 'Gagal memperbarui peminjaman');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Fungsi untuk mencetak bukti peminjaman
     */
    public function print($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $loan = $this->model->getLoanDetail($id);
        
        if (!$loan) {
            return redirect()->to('petugas/loans')->with('error', 'Peminjaman tidak ditemukan');
        }
        
        $data = [
            'title' => 'Bukti Peminjaman',
            'loan' => $loan,
            'print_date' => date('d/m/Y H:i:s')
        ];
        
        return view('petugas/loan_print_view', $data);
    }
    
    /**
     * Helper function: Log aktivitas ke tabel log_aktivitas
     */
    private function logActivity($user_id, $action, $description, $loan_id = null)
    {
        $db = \Config\Database::connect();
        
        // Cek apakah tabel log_aktivitas ada
        if ($db->tableExists('log_aktivitas')) {
            // Gunakan tabel log_aktivitas (format Indonesia)
            $data = [
                'id_user' => $user_id,
                'aktivitas' => $action . ': ' . $description, // Gabungkan action dan description
                'waktu' => date('Y-m-d H:i:s')
            ];
            
            try {
                return $db->table('log_aktivitas')->insert($data);
            } catch (\Exception $e) {
                // Jika gagal, log ke error log
                log_message('error', 'Gagal insert log aktivitas: ' . $e->getMessage());
                return false;
            }
        } else {
            // Tabel tidak ada, buat tabel terlebih dahulu
            $this->createLogTable();
            
            // Coba insert lagi
            try {
                $data = [
                    'id_user' => $user_id,
                    'aktivitas' => $action . ': ' . $description,
                    'waktu' => date('Y-m-d H:i:s')
                ];
                return $db->table('log_aktivitas')->insert($data);
            } catch (\Exception $e) {
                // Jika masih gagal, simpan ke file
                $log_message = "[" . date('Y-m-d H:i:s') . "] User: {$user_id}, Action: {$action}, Description: {$description}" . PHP_EOL;
                file_put_contents(WRITEPATH . 'logs/activity_log.txt', $log_message, FILE_APPEND);
                return true;
            }
        }
    }
    
    /**
     * Buat tabel log_aktivitas jika belum ada
     */
    private function createLogTable()
    {
        $db = \Config\Database::connect();
        
        $sql = "CREATE TABLE IF NOT EXISTS `log_aktivitas` (
            `id_log` int(11) NOT NULL AUTO_INCREMENT,
            `id_user` int(11) DEFAULT NULL,
            `aktivitas` text DEFAULT NULL,
            `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id_log`),
            KEY `id_user` (`id_user`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
        
        try {
            $db->query($sql);
            return true;
        } catch (\Exception $e) {
            log_message('error', 'Gagal membuat tabel log_aktivitas: ' . $e->getMessage());
            return false;
        }
    }
}