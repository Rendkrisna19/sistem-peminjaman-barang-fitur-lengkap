<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Peminjaman_model;
use App\Models\User_model;
use App\Models\Alat_model;

class Loans extends BaseController
{
    protected $peminjamanModel;
    protected $userModel;
    protected $alatModel;
    
    public function __construct()
    {
        $this->peminjamanModel = new Peminjaman_model();
        $this->userModel = new User_model();
        $this->alatModel = new Alat_model();
        
        // Cek apakah user sudah login dan role admin
        if (!session()->get('admin_logged_in') || session()->get('admin_role_id') != 1) {
            return redirect()->to(base_url('admin/login'));
        }
    }
    
    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        $statusFilter = $this->request->getGet('status');
        
        try {
            $loans = $this->peminjamanModel->getPeminjamanWithDetails($statusFilter);
            
            // Debug untuk testing
            log_message('info', 'Total peminjaman ditemukan: ' . count($loans));
            
            if (empty($loans)) {
                log_message('warning', 'Tidak ada data peminjaman');
            } else {
                // Debug beberapa data
                log_message('info', 'Sample data: ' . print_r($loans[0] ?? [], true));
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Error fetching loans: ' . $e->getMessage());
            $loans = [];
        }
        
        $data = [
            'title' => 'Manajemen Peminjaman',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'loans' => $loans ?? [],
            'statusFilter' => $statusFilter
        ];
        
        return view('admin/loans_view', $data);
    }
    
    public function create()
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        try {
            // Ambil data peminjam (user dengan role peminjam)
            $users = $this->peminjamanModel->getPeminjamAktif(3);
            
            // Ambil data alat dengan kategori
            $tools = $this->peminjamanModel->getAlatWithKategori(true);
            
            // Ambil data kategori untuk filter
            $kategoriModel = new \App\Models\Kategori_model();
            $kategoris = $kategoriModel->findAll();
            
            log_message('info', 'Jumlah peminjam ditemukan: ' . count($users));
            log_message('info', 'Jumlah alat ditemukan: ' . count($tools));
            
        } catch (\Exception $e) {
            log_message('error', 'Create error: ' . $e->getMessage());
            return redirect()->to(base_url('admin/loans'))->with('error', 'Gagal memuat halaman tambah: ' . $e->getMessage());
        }
        
        $data = [
            'title' => 'Tambah Peminjaman Baru',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'users' => $users,
            'tools' => $tools,
            'kategoris' => $kategoris,
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/loans_create_view', $data);
    }
    
    public function store()
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        // Validasi input
        $rules = [
            'id_user' => 'required|numeric',
            'tanggal_pinjam' => 'required|valid_date',
            'tanggal_kembali' => 'required|valid_date',
            'alat_data' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            log_message('error', 'Validation errors: ' . print_r($this->validator->getErrors(), true));
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Parse data alat dari JSON
        $alatData = json_decode($this->request->getPost('alat_data'), true);
        
        if (empty($alatData) || !is_array($alatData)) {
            log_message('error', 'Invalid alat_data: ' . $this->request->getPost('alat_data'));
            return redirect()->back()->withInput()->with('error', 'Data alat tidak valid!');
        }
        
        // Validasi jumlah alat
        foreach ($alatData as $alat) {
            if (!isset($alat['id_alat']) || !isset($alat['jumlah']) || $alat['jumlah'] < 1) {
                return redirect()->back()->withInput()->with('error', 'Data alat tidak lengkap!');
            }
        }
        
        // Validasi stok tersedia (HANYA VALIDASI, bukan pengurangan)
        $validationErrors = $this->peminjamanModel->validateStockAvailability($alatData);
        if (!empty($validationErrors)) {
            return redirect()->back()->withInput()->with('errors', $validationErrors);
        }
        
        $db = \Config\Database::connect();
        $db->transBegin();
        
        try {
            // Insert data peminjaman
            $peminjamanData = [
                'id_user' => $this->request->getPost('id_user'),
                'tanggal_pinjam' => $this->request->getPost('tanggal_pinjam'),
                'tanggal_kembali' => $this->request->getPost('tanggal_kembali'),
                'keterangan' => $this->request->getPost('keterangan'),
                'status' => 'menunggu', // Status awal selalu menunggu
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $db->table('peminjaman')->insert($peminjamanData);
            $peminjamanId = $db->insertID();
            
            // Insert detail peminjaman
            // Biarkan trigger database yang mengurangi stok saat status berubah
            foreach ($alatData as $alat) {
                $detailData = [
                    'id_peminjaman' => $peminjamanId,
                    'id_alat' => $alat['id_alat'],
                    'jumlah' => $alat['jumlah']
                ];
                $db->table('detail_peminjaman')->insert($detailData);
            }
            
            $db->transCommit();
            
            // Log aktivitas
            $this->logActivity('Menambahkan peminjaman baru ID: ' . $peminjamanId);
            
            return redirect()->to(base_url('admin/loans'))->with('success', 
                'Peminjaman berhasil ditambahkan! Status: Menunggu Persetujuan');
                
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Store error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 
                'Gagal menyimpan peminjaman: ' . $e->getMessage());
        }
    }
    
    public function detail($id)
    { 
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        try {
            $loan = $this->peminjamanModel->getPeminjamanById($id);
            
            if (!$loan) {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Peminjaman tidak ditemukan!');
            }
            
            log_message('info', 'Detail peminjaman: ' . print_r($loan, true));
            
        } catch (\Exception $e) {
            log_message('error', 'Error getting detail: ' . $e->getMessage());
            return redirect()->to(base_url('admin/loans'))->with('error', 'Gagal mengambil detail peminjaman!');
        }
        
        $data = [
            'title' => 'Detail Peminjaman',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'loan' => $loan
        ];
        
        return view('admin/loans_detail_view', $data);
    }
    
    public function approve($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        $db = \Config\Database::connect();
        
        try {
            $loan = $db->table('peminjaman')
                ->where('id_peminjaman', $id)
                ->get()
                ->getRowArray();
            
            if (!$loan) {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Peminjaman tidak ditemukan!');
            }
            
            if ($loan['status'] != 'menunggu') {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Peminjaman ini tidak dapat disetujui!');
            }
            
            // Hanya update status, biarkan trigger database yang mengatur stok
            $db->table('peminjaman')
                ->where('id_peminjaman', $id)
                ->update(['status' => 'disetujui']);
            
            $this->logActivity('Menyetujui peminjaman ID: ' . $id);
            
            return redirect()->to(base_url('admin/loans'))->with('success', 'Peminjaman berhasil disetujui!');
            
        } catch (\Exception $e) {
            log_message('error', 'Approve error: ' . $e->getMessage());
            return redirect()->to(base_url('admin/loans'))->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }
    
    public function process($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        try {
            $loan = $this->peminjamanModel->find($id);
            
            if (!$loan) {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Peminjaman tidak ditemukan!');
            }
            
            if ($loan['status'] == 'disetujui') {
                // Hanya update status, biarkan trigger yang mengurangi stok
                $data = ['status' => 'dipinjam'];
                
                // Jika belum ada tanggal pinjam, tambahkan
                if (empty($loan['tanggal_pinjam'])) {
                    $data['tanggal_pinjam'] = date('Y-m-d');
                }
                
                if ($this->peminjamanModel->update($id, $data)) {
                    $this->logActivity('Memproses peminjaman ID: ' . $id);
                    return redirect()->to(base_url('admin/loans'))->with('success', 'Alat berhasil diberikan!');
                }
            }
            
            return redirect()->to(base_url('admin/loans'))->with('error', 'Gagal memproses!');
            
        } catch (\Exception $e) {
            log_message('error', 'Process error: ' . $e->getMessage());
            return redirect()->to(base_url('admin/loans'))->with('error', 'Gagal memproses peminjaman!');
        }
    }
    
    public function edit($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        try {
            // Ambil data peminjaman yang akan diedit
            $loan = $this->peminjamanModel->getPeminjamanForEdit($id);
            
            if (!$loan) {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Peminjaman tidak ditemukan!');
            }
            
            // Ambil data alat dengan kategori
            $tools = $this->peminjamanModel->getAlatWithKategori(false);
            
            // Ambil data peminjam
            $users = $this->peminjamanModel->getPeminjamAktif(3);
            
            // Ambil data kategori untuk filter
            $kategoriModel = new \App\Models\Kategori_model();
            $kategoris = $kategoriModel->findAll();
            
            log_message('info', 'Edit peminjaman ID: ' . $id);
            log_message('info', 'Jumlah detail alat: ' . count($loan['details']));
            
        } catch (\Exception $e) {
            log_message('error', 'Edit error: ' . $e->getMessage());
            return redirect()->to(base_url('admin/loans'))->with('error', 'Gagal memuat halaman edit: ' . $e->getMessage());
        }
        
        $data = [
            'title' => 'Edit Peminjaman',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'loan' => $loan,
            'tools' => $tools,
            'users' => $users,
            'kategoris' => $kategoris,
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/loans_edit_view', $data);
    }
    
    public function update($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        // Validasi input
        $rules = [
            'id_user' => 'required|numeric',
            'tanggal_pinjam' => 'required|valid_date',
            'tanggal_kembali' => 'required|valid_date',
            'status' => 'required|in_list[menunggu,disetujui,dipinjam,selesai]',
            'keterangan' => 'permit_empty|string',
            'alat_data' => 'required'
        ];
        
        if (!$this->validate($rules)) {
            log_message('error', 'Validation errors: ' . print_r($this->validator->getErrors(), true));
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Parse data alat
        $alatData = json_decode($this->request->getPost('alat_data'), true);
        
        if (empty($alatData) || !is_array($alatData)) {
            log_message('error', 'Invalid alat_data: ' . $this->request->getPost('alat_data'));
            return redirect()->back()->withInput()->with('error', 'Data alat tidak valid!');
        }
        
        // Validasi stok tersedia (HANYA VALIDASI, bukan pengurangan)
        $validationErrors = $this->peminjamanModel->validateStockAvailability($alatData);
        if (!empty($validationErrors)) {
            return redirect()->back()->withInput()->with('errors', $validationErrors);
        }
        
        // Ambil data peminjaman lama
        $oldLoan = $this->peminjamanModel->getPeminjamanForEdit($id);
        if (!$oldLoan) {
            return redirect()->to(base_url('admin/loans'))->with('error', 'Peminjaman tidak ditemukan!');
        }
        
        // Data peminjaman baru
        $peminjamanData = [
            'id_user' => $this->request->getPost('id_user'),
            'tanggal_pinjam' => $this->request->getPost('tanggal_pinjam'),
            'tanggal_kembali' => $this->request->getPost('tanggal_kembali'),
            'keterangan' => $this->request->getPost('keterangan'),
            'status' => $this->request->getPost('status'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        // Update peminjaman dengan detail alat
        // Biarkan trigger database yang menangani perubahan stok berdasarkan status
        if ($this->peminjamanModel->updatePeminjamanWithDetails($id, $peminjamanData, $alatData)) {
            // Log aktivitas
            $this->logActivity('Mengedit peminjaman ID: ' . $id);
            
            return redirect()->to(base_url('admin/loans'))->with('success', 
                'Peminjaman berhasil diperbarui!');
        } else {
            return redirect()->back()->withInput()->with('error', 
                'Gagal memperbarui peminjaman!');
        }
    }
    
    public function reject($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        try {
            $loan = $this->peminjamanModel->find($id);
            
            if (!$loan) {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Peminjaman tidak ditemukan!');
            }
            
            if ($loan['status'] != 'menunggu') {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Peminjaman ini tidak dapat ditolak!');
            }
            
            // Update status menjadi selesai (ditandai sebagai ditolak)
            // Biarkan trigger database yang menangani stok jika perlu
            if ($this->peminjamanModel->update($id, ['status' => 'selesai'])) {
                $this->logActivity('Menolak peminjaman ID: ' . $id);
                return redirect()->to(base_url('admin/loans'))->with('success', 'Peminjaman ditolak!');
            }
            
            return redirect()->to(base_url('admin/loans'))->with('error', 'Gagal menolak peminjaman!');
            
        } catch (\Exception $e) {
            log_message('error', 'Reject error: ' . $e->getMessage());
            return redirect()->to(base_url('admin/loans'))->with('error', 'Gagal menolak peminjaman!');
        }
    }
    
    public function return($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        try {
            $loan = $this->peminjamanModel->find($id);
            
            if (!$loan) {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Peminjaman tidak ditemukan!');
            }
            
            if ($loan['status'] != 'dipinjam') {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Hanya peminjaman yang sedang dipinjam yang bisa dikembalikan!');
            }
            
            $data = [
                'title' => 'Pengembalian Alat',
                'user' => [
                    'name' => session()->get('admin_name'),
                    'username' => session()->get('admin_username')
                ],
                'loan' => $loan
            ];
            
            return view('admin/loans_return_view', $data);
            
        } catch (\Exception $e) {
            log_message('error', 'Return error: ' . $e->getMessage());
            return redirect()->to(base_url('admin/loans'))->with('error', 'Gagal memuat halaman pengembalian!');
        }
    }
    
    public function processReturn($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        try {
            $loan = $this->peminjamanModel->find($id);
            
            if (!$loan) {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Peminjaman tidak ditemukan!');
            }
            
            if ($loan['status'] != 'dipinjam') {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Hanya peminjaman yang sedang dipinjam yang bisa dikembalikan!');
            }
            
            // Update status menjadi selesai dan tanggal kembali
            // Biarkan trigger database yang mengembalikan stok
            $data = [
                'status' => 'selesai',
                'tanggal_kembali' => date('Y-m-d')
            ];
            
            if ($this->peminjamanModel->update($id, $data)) {
                $this->logActivity('Memproses pengembalian peminjaman ID: ' . $id);
                return redirect()->to(base_url('admin/loans'))->with('success', 'Alat berhasil dikembalikan!');
            }
            
            return redirect()->to(base_url('admin/loans'))->with('error', 'Gagal memproses pengembalian!');
            
        } catch (\Exception $e) {
            log_message('error', 'Process return error: ' . $e->getMessage());
            return redirect()->to(base_url('admin/loans'))->with('error', 'Gagal memproses pengembalian!');
        }
    }
    
    public function delete($id)
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            // Cek status peminjaman
            $loan = $db->table('peminjaman')
                ->where('id_peminjaman', $id)
                ->get()
                ->getRowArray();
            
            if (!$loan) {
                return redirect()->to(base_url('admin/loans'))->with('error', 'Peminjaman tidak ditemukan!');
            }
            
            // Jika peminjaman sudah disetujui/dipinjam, tidak bisa dihapus
            if ($loan['status'] == 'disetujui' || $loan['status'] == 'dipinjam') {
                return redirect()->to(base_url('admin/loans'))->with('error', 
                    'Peminjaman yang sudah disetujui atau dipinjam tidak dapat dihapus!');
            }
            
            // Hapus detail peminjaman terlebih dahulu
            $db->table('detail_peminjaman')
                ->where('id_peminjaman', $id)
                ->delete();
            
            // Hapus peminjaman
            $db->table('peminjaman')
                ->where('id_peminjaman', $id)
                ->delete();
            
            $db->transComplete();
            
            if ($db->transStatus() === FALSE) {
                throw new \Exception('Gagal menghapus data peminjaman');
            }
            
            // Log aktivitas
            $this->logActivity('Menghapus peminjaman ID: ' . $id);
            
            return redirect()->to(base_url('admin/loans'))->with('success', 
                'Peminjaman berhasil dihapus!');
            
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->to(base_url('admin/loans'))->with('error', 
                'Gagal menghapus peminjaman: ' . $e->getMessage());
        }
    }
    
    private function logActivity($activity)
    {
        try {
            $logModel = new \App\Models\Log_model();
            $logModel->insert([
                'id_user' => session()->get('admin_id'),
                'aktivitas' => $activity,
                'waktu' => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Log error: ' . $e->getMessage());
        }
    }
}