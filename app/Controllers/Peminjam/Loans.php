<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;

class Loans extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
        
        // Cek login peminjam
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'));
        }
    }

    public function create()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $cart = $this->session->get('cart') ?? [];
        
        if (empty($cart)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Keranjang kosong'
            ]);
        }
        
        // Validasi data dari form
        $validation = \Config\Services::validation();
        $validation->setRules([
            'tanggal_pinjam' => 'required|valid_date',
            'tanggal_kembali' => 'required|valid_date'
        ]);
        
        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $validation->getErrors()
            ]);
        }
        
        // AMBIL ID USER DARI SESSION - DENGAN MULTI-CHECK
        // Cek semua kemungkinan session key untuk ID user
        $id_user = $this->session->get('id_user') ?? 
                   $this->session->get('peminjam_id_user') ?? 
                   $this->session->get('peminjam_id') ?? 
                   null;
        
        if (!$id_user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesi pengguna tidak valid. Silakan login kembali.'
            ]);
        }
        
        // Simpan ke database
        $db = \Config\Database::connect();
        $db->transBegin();
        
        try {
            // Insert peminjaman
            $peminjamanData = [
                'id_user' => $id_user,
                'tanggal_pinjam' => $this->request->getPost('tanggal_pinjam'),
                'tanggal_kembali' => $this->request->getPost('tanggal_kembali'),
                'keterangan' => $this->request->getPost('keterangan'),
                'status' => 'menunggu',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $db->table('peminjaman')->insert($peminjamanData);
            $peminjamanId = $db->insertID();
            
            // Insert detail peminjaman
            foreach ($cart as $toolId => $quantity) {
                $detailData = [
                    'id_peminjaman' => $peminjamanId,
                    'id_alat' => $toolId,
                    'jumlah' => $quantity
                ];
                $db->table('detail_peminjaman')->insert($detailData);
            }
            
            // Clear cart
            $this->session->remove('cart');
            
            $db->transCommit();
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Peminjaman berhasil diajukan',
                'data' => ['id_peminjaman' => $peminjamanId]
            ]);
            
        } catch (\Exception $e) {
            $db->transRollback();
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mengajukan peminjaman: ' . $e->getMessage()
            ]);
        }
    }
}
