<?php
namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use Dompdf\Dompdf;
use Dompdf\Options;

class Reports extends BaseController
{
    protected $reportsModel;
    protected $session;

    public function __construct()
    {
        $this->reportsModel = new \App\Models\Petugas\Reports_model();
        $this->session = \Config\Services::session();
        
        // Cek login
        if (!$this->session->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        // Cek role petugas
        if ($this->session->get('role') != 'petugas') {
            return redirect()->to('/');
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
        $data = [
            'title' => 'Laporan Peminjaman & Alat',
            'page' => 'reports',
            'current_year' => date('Y'),
            'current_month' => date('m'),
            'years' => $this->reportsModel->getAvailableYears(),
            'kategori' => $this->reportsModel->getCategories(),
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ]
        ];
        
        return view('petugas/reports_view', $data);
    }

    /**
     * Get laporan peminjaman berdasarkan filter
     */
    public function getLoansReport()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $request = $this->request->getJSON();
        
        $start_date = $request->start_date ?? null;
        $end_date = $request->end_date ?? null;
        $status = $request->status ?? 'all';
        $group_by = $request->group_by ?? 'daily';
        
        $report = $this->reportsModel->getLoansReport($start_date, $end_date, $status, $group_by);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $report
        ]);
    }

    /**
     * Get laporan alat berdasarkan filter
     */
    public function getToolsReport()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $request = $this->request->getJSON();
        
        $kategori = $request->kategori ?? 'all';
        $kondisi = $request->kondisi ?? 'all';
        $sort_by = $request->sort_by ?? 'nama_alat';
        $sort_order = $request->sort_order ?? 'ASC';
        
        $report = $this->reportsModel->getToolsReport($kategori, $kondisi, $sort_by, $sort_order);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $report
        ]);
    }

    /**
     * Get statistik dashboard laporan
     */
    public function getDashboardStats()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $stats = $this->reportsModel->getDashboardStats();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get statistik peminjaman per bulan
     */
    public function getMonthlyStats()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $year = $this->request->getGet('year') ?? date('Y');
        $stats = $this->reportsModel->getMonthlyStats($year);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get top borrowers
     */
    public function getTopBorrowers()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $limit = $this->request->getGet('limit') ?? 10;
        $data = $this->reportsModel->getTopBorrowers($limit);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get most borrowed tools
     */
    public function getMostBorrowedTools()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $limit = $this->request->getGet('limit') ?? 10;
        $data = $this->reportsModel->getMostBorrowedTools($limit);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get category stats
     */
    public function getCategoryStats()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $data = $this->reportsModel->getCategoryStats();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Export PDF Laporan Peminjaman
     */
    public function exportPDFPeminjaman()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $month = $this->request->getGet('month') ?? date('m');
        $year = $this->request->getGet('year') ?? date('Y');
        $status = $this->request->getGet('status') ?? '';
        
        // Hitung tanggal mulai dan akhir berdasarkan bulan dan tahun
        $tgl_mulai = $year . '-' . $month . '-01';
        $tgl_akhir = date('Y-m-t', strtotime($tgl_mulai));
        
        // Nama bulan dalam Bahasa Indonesia
        $namaBulan = $this->reportsModel->getBulanIndonesia($month);
        
        // Ambil data peminjaman
        $laporan = $this->reportsModel->getLoansForExport($tgl_mulai, $tgl_akhir, $status);
        
        // Hitung statistik
        $stats = [
            'total_peminjaman' => count($laporan),
            'total_dipinjam' => count(array_filter($laporan, function($item) {
                return $item->status == 'dipinjam';
            })),
            'total_selesai' => count(array_filter($laporan, function($item) {
                return $item->status == 'selesai';
            })),
            'total_menunggu' => count(array_filter($laporan, function($item) {
                return $item->status == 'menunggu';
            })),
            'total_ditolak' => count(array_filter($laporan, function($item) {
                return $item->status == 'ditolak';
            }))
        ];
        
        $data = [
            'title' => 'Laporan Peminjaman ' . $namaBulan . ' ' . $year,
            'laporan' => $laporan,
            'bulan' => $namaBulan,
            'tahun' => $year,
            'status' => $status ?: 'Semua Status',
            'stats' => $stats,
            'user' => [
                'name' => session()->get('petugas_name'),
                'role' => 'Petugas'
            ]
        ];
        
        // Load view untuk PDF
        $html = view('petugas/laporan_peminjaman_pdf', $data);
        
        // Konfigurasi DomPDF
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        // Output PDF
        $filename = 'Laporan_Peminjaman_' . $namaBulan . '_' . $year . '.pdf';
        $dompdf->stream($filename, array('Attachment' => 0));
        exit;
    }

    /**
     * Export PDF Laporan Alat
     */
    public function exportPDFAlat()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $id_kategori = $this->request->getGet('kategori') ?? '';
        $kondisi = $this->request->getGet('kondisi') ?? '';
        
        $result = $this->reportsModel->getToolsForExport($id_kategori, $kondisi);
        $laporan = $result['tools'];
        $total_nilai = $result['total_nilai'];
        
        // Hitung statistik
        $total_stok = 0;
        $total_baik = 0;
        $total_rusak_ringan = 0;
        $total_rusak_berat = 0;
        $total_hilang = 0;
        
        foreach ($laporan as $row) {
            $total_stok += $row->stok ?? 0;
            $total_baik += $row->stok ?? 0;
            $total_rusak_ringan += $row->stok_rusak_ringan ?? 0;
            $total_rusak_berat += $row->stok_rusak_berat ?? 0;
            $total_hilang += $row->stok_hilang ?? 0;
        }
        
        // Ambil nama kategori jika ada filter
        $nama_kategori = 'Semua Kategori';
        if (!empty($id_kategori)) {
            $kategori = $this->reportsModel->getCategories();
            foreach ($kategori as $kat) {
                if ($kat->id_kategori == $id_kategori) {
                    $nama_kategori = $kat->nama_kategori;
                    break;
                }
            }
        }
        
        $kondisi_text = !empty($kondisi) ? $kondisi : 'Semua Kondisi';
        
        $data = [
            'title' => 'Laporan Inventaris Alat',
            'laporan' => $laporan,
            'nama_kategori' => $nama_kategori,
            'kondisi_text' => $kondisi_text,
            'stats' => [
                'total_alat' => count($laporan),
                'total_stok' => $total_stok,
                'total_nilai' => $total_nilai,
                'total_baik' => $total_baik,
                'total_rusak_ringan' => $total_rusak_ringan,
                'total_rusak_berat' => $total_rusak_berat,
                'total_hilang' => $total_hilang
            ],
            'user' => [
                'name' => session()->get('petugas_name'),
                'role' => 'Petugas'
            ]
        ];
        
        // Load view untuk PDF
        $html = view('petugas/laporan_alat_pdf', $data);
        
        // Konfigurasi DomPDF
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        // Output PDF
        $filename = 'Laporan_Alat_' . date('Ymd_His') . '.pdf';
        $dompdf->stream($filename, array('Attachment' => 0));
        exit;
    }

    /**
     * Export Excel Laporan Peminjaman
     */
    public function exportExcelPeminjaman()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $month = $this->request->getGet('month') ?? date('m');
        $year = $this->request->getGet('year') ?? date('Y');
        $status = $this->request->getGet('status') ?? '';
        
        $tgl_mulai = $year . '-' . $month . '-01';
        $tgl_akhir = date('Y-m-t', strtotime($tgl_mulai));
        $namaBulan = $this->reportsModel->getBulanIndonesia($month);
        
        $laporan = $this->reportsModel->getLoansForExport($tgl_mulai, $tgl_akhir, $status);
        
        // Load PhpSpreadsheet
        require_once ROOTPATH . 'vendor/autoload.php';
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set title
        $sheet->setTitle('Laporan Peminjaman');
        
        // Header title
        $sheet->setCellValue('A1', 'LAPORAN PEMINJAMAN ALAT');
        $sheet->setCellValue('A2', 'Periode: ' . $namaBulan . ' ' . $year);
        $sheet->setCellValue('A3', 'Status: ' . ($status ?: 'Semua'));
        $sheet->setCellValue('A4', 'Tanggal Cetak: ' . date('d/m/Y H:i:s'));
        
        // Merge header cells
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
        $sheet->mergeCells('A3:H3');
        $sheet->mergeCells('A4:H4');
        
        // Style header
        $headerStyle = [
            'font' => ['bold' => true, 'size' => 14],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ];
        $sheet->getStyle('A1:A4')->applyFromArray($headerStyle);
        
        // Column headers
        $headers = ['No', 'ID Peminjaman', 'Peminjam', 'Kelas', 'Tanggal Pinjam', 'Tanggal Kembali', 'Jumlah Alat', 'Status'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '6', $header);
            $col++;
        }
        
        // Style column headers
        $headerColumnStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5']
            ],
            'font' => ['color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ];
        $sheet->getStyle('A6:H6')->applyFromArray($headerColumnStyle);
        
        // Data rows
        $row = 7;
        $no = 1;
        foreach ($laporan as $item) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, $item->id_peminjaman);
            $sheet->setCellValue('C' . $row, $item->nama_peminjam);
            $sheet->setCellValue('D' . $row, $item->kelas ?? '-');
            $sheet->setCellValue('E' . $row, $item->tanggal_pinjam_formatted);
            $sheet->setCellValue('F' . $row, $item->tanggal_kembali_formatted);
            $sheet->setCellValue('G' . $row, ($item->total_alat ?? 0) . ' unit');
            $sheet->setCellValue('H' . $row, $item->status_text);
            $row++;
            $no++;
        }
        
        // Auto size columns
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Add borders
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC']
                ]
            ]
        ];
        $sheet->getStyle('A6:H' . ($row - 1))->applyFromArray($styleArray);
        
        // Create writer and output
        $writer = new Xlsx($spreadsheet);
        $filename = 'Laporan_Peminjaman_' . $namaBulan . '_' . $year . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    /**
     * Export Excel Laporan Alat
     */
    public function exportExcelAlat()
    {
        if (!session()->get('petugas_logged_in')) {
        // Belum login
        return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
    } elseif (session()->get('petugas_role_id') != 2) {
        // Sudah login tapi role-nya bukan petugas
        return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
    }
        $id_kategori = $this->request->getGet('kategori') ?? '';
        $kondisi = $this->request->getGet('kondisi') ?? '';
        
        $result = $this->reportsModel->getToolsForExport($id_kategori, $kondisi);
        $laporan = $result['tools'];
        
        // Ambil nama kategori
        $nama_kategori = 'Semua Kategori';
        if (!empty($id_kategori)) {
            $kategori = $this->reportsModel->getCategories();
            foreach ($kategori as $kat) {
                if ($kat->id_kategori == $id_kategori) {
                    $nama_kategori = $kat->nama_kategori;
                    break;
                }
            }
        }
        
        require_once ROOTPATH . 'vendor/autoload.php';
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setTitle('Laporan Alat');
        
        // Header
        $sheet->setCellValue('A1', 'LAPORAN INVENTARIS ALAT');
        $sheet->setCellValue('A2', 'Kategori: ' . $nama_kategori);
        $sheet->setCellValue('A3', 'Kondisi: ' . ($kondisi ?: 'Semua'));
        $sheet->setCellValue('A4', 'Tanggal Cetak: ' . date('d/m/Y H:i:s'));
        
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');
        $sheet->mergeCells('A3:G3');
        $sheet->mergeCells('A4:G4');
        
        $headerStyle = [
            'font' => ['bold' => true, 'size' => 14],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ];
        $sheet->getStyle('A1:A4')->applyFromArray($headerStyle);
        
        // Column headers
        $headers = ['No', 'Kode Alat', 'Nama Alat', 'Kategori', 'Stok', 'Kondisi', 'Harga (Rp)'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '6', $header);
            $col++;
        }
        
        $headerColumnStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F46E5']
            ],
            'font' => ['color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ];
        $sheet->getStyle('A6:G6')->applyFromArray($headerColumnStyle);
        
        $row = 7;
        $no = 1;
        foreach ($laporan as $item) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, 'A' . str_pad($item->id_alat, 4, '0', STR_PAD_LEFT));
            $sheet->setCellValue('C' . $row, $item->nama_alat);
            $sheet->setCellValue('D' . $row, $item->nama_kategori ?? '-');
            $sheet->setCellValue('E' . $row, $item->stok ?? 0);
            $sheet->setCellValue('F' . $row, $item->kondisi);
            $sheet->setCellValue('G' . $row, number_format($item->harga_beli ?? 0, 0, ',', '.'));
            $row++;
            $no++;
        }
        
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC']
                ]
            ]
        ];
        $sheet->getStyle('A6:G' . ($row - 1))->applyFromArray($styleArray);
        
        $writer = new Xlsx($spreadsheet);
        $filename = 'Laporan_Alat_' . date('Ymd_His') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    
}