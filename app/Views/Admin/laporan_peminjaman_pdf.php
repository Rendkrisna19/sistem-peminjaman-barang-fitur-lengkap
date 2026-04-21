<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        /* GLOBAL & RESET – optimal untuk cetak PDF dengan tema ungu */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.45;
            color: #2d2d3a;
            background: white;
            margin: 0;
            padding: 0.6in 0.5in;
        }

        /* Container utama untuk menjaga konsistensi margin */
        .report-container {
            max-width: 100%;
            margin: 0 auto;
        }

        /* HEADER area – nuansa ungu */
        .header {
            text-align: center;
            margin-bottom: 24px;
            border-bottom: 3px solid #7c3aed;
            padding-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 22pt;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #5b21b6;
        }
        .header h3 {
            margin: 6px 0 4px 0;
            font-size: 14pt;
            font-weight: 500;
            color: #7c3aed;
        }
        .header p {
            font-size: 10pt;
            color: #6b6b7a;
            margin-top: 4px;
        }

        /* INFO PANEL – lebih terstruktur seperti kartu data ungu */
        .info-panel {
            background: #faf5ff;
            border-left: 5px solid #8b5cf6;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 24px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.03);
        }
        .info-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            row-gap: 12px;
        }
        .info-item {
            flex: 1;
            min-width: 180px;
        }
        .info-label {
            font-weight: 600;
            font-size: 10pt;
            color: #7c3aed;
            display: block;
            margin-bottom: 4px;
            letter-spacing: 0.3px;
        }
        .info-value {
            font-weight: 500;
            font-size: 11.5pt;
            color: #2d2d3a;
            background: white;
            display: inline-block;
            padding: 2px 12px;
            border-radius: 20px;
            border: 1px solid #e9e6f2;
        }
        .info-value.badge-status {
            background: #ede9fe;
            color: #5b21b6;
        }

        /* STATISTIK BOX – lebih modern, rapi dan responsif dengan warna ungu */
        .stats-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 28px;
        }
        .stat-card {
            flex: 1;
            min-width: 100px;
            background: #ffffff;
            border-radius: 16px;
            padding: 14px 8px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e9e6f2;
            transition: all 0.1s ease;
        }
        .stat-number {
            font-size: 26pt;
            font-weight: 800;
            color: #7c3aed;
            line-height: 1.2;
            margin-bottom: 6px;
        }
        .stat-label {
            font-size: 9pt;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #6b6b7a;
        }

        /* TABEL – primary area, lebih bersih dengan aksen ungu */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0 12px 0;
            font-size: 10pt;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .data-table thead tr {
            background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
            color: white;
            break-inside: avoid;
        }
        .data-table th {
            padding: 12px 10px;
            font-weight: 600;
            font-size: 10pt;
            letter-spacing: 0.3px;
            text-align: left;
            border-right: 1px solid #8b5cf6;
        }
        .data-table th:last-child {
            border-right: none;
        }
        .data-table td {
            padding: 10px 10px;
            border-bottom: 1px solid #e9e6f2;
            vertical-align: middle;
            background-color: #ffffff;
        }
        .data-table tbody tr:hover td {
            background-color: #faf5ff;
        }
        
        /* Badge status yang lebih elegan dengan nuansa ungu */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 9pt;
            font-weight: 600;
            text-align: center;
            min-width: 85px;
            letter-spacing: 0.2px;
        }
        .badge-warning { background: #fef3c7; color: #b45309; border-left: 3px solid #f59e0b; }
        .badge-info { background: #ede9fe; color: #6d28d9; border-left: 3px solid #8b5cf6; }
        .badge-primary { background: #e0e7ff; color: #4338ca; border-left: 3px solid #6366f1; }
        .badge-danger { background: #fee2e2; color: #b91c1c; border-left: 3px solid #ef4444; }
        .badge-success { background: #d1fae5; color: #047857; border-left: 3px solid #10b981; }
        
        /* empty state */
        .empty-row td {
            text-align: center;
            padding: 28px;
            font-style: italic;
            color: #8b8b9e;
            background: #faf5ff;
        }
        
        /* footer */
        .footer {
            margin-top: 28px;
            text-align: center;
            font-size: 8.5pt;
            color: #8b8b9e;
            border-top: 1px solid #e9e6f2;
            padding-top: 16px;
            page-break-inside: avoid;
        }
        
        /* helper text */
        .text-center {
            text-align: center;
        }
        .text-nowrap {
            white-space: nowrap;
        }
        
        /* penanda untuk cetak: menjaga spasi antar halaman */
        @media print {
            body {
                margin: 0;
                padding: 0.4in;
            }
            .stat-card {
                box-shadow: none;
                border: 1px solid #ddd6fe;
            }
            .data-table th {
                background: #7c3aed !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .badge {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .info-panel {
                background: #faf5ff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
        
        /* membuat tabel lebih rapi di layar kecil */
        @media (max-width: 700px) {
            .stats-grid {
                gap: 8px;
            }
            .stat-card {
                padding: 10px 4px;
            }
            .stat-number {
                font-size: 20pt;
            }
        }
        
        .subnote {
            font-size: 8.5pt;
            color: #7c3aed;
            margin-top: 8px;
            font-style: italic;
        }
    </style>
</head>
<body>
<div class="report-container">
    <!-- HEADER lebih clean & proporsional dengan tema ungu -->
    <div class="header">
        <h1>✨ SISTEM PEMINJAMAN ALAT ✨</h1>
        <h3>LAPORAN PEMINJAMAN PERIODE</h3>
        <p><?= strtoupper($bulan) ?> &nbsp;•&nbsp; <?= $tahun ?> | Ungu Premium Edition</p>
    </div>
    
    <!-- INFO PANEL – ringkas dan rapi dengan aksen ungu -->
    <div class="info-panel">
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">📅 TANGGAL CETAK</span>
                <span class="info-value"><?= date('d/m/Y H:i') ?> WIB</span>
            </div>
            <div class="info-item">
                <span class="info-label">👤 USER / PETUGAS</span>
                <span class="info-value"><?= htmlspecialchars($user['name']) ?> (<?= strtoupper($user['role']) ?>)</span>
            </div>
            <div class="info-item">
                <span class="info-label">🎯 FILTER STATUS</span>
                <span class="info-value badge-status"><?= $status ?: 'Semua Status' ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">📋 TOTAL DATA</span>
                <span class="info-value"><?= count($laporan) ?> peminjaman</span>
            </div>
        </div>
    </div>
    
    <!-- STATISTIK - Lebih mudah dipahami dengan warna ungu -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_peminjaman'], 0, ',', '.') ?></div>
            <div class="stat-label">Total Peminjaman</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_dipinjam'], 0, ',', '.') ?></div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_selesai'], 0, ',', '.') ?></div>
            <div class="stat-label">Selesai</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_menunggu'], 0, ',', '.') ?></div>
            <div class="stat-label">Menunggu</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= number_format($stats['total_ditolak'], 0, ',', '.') ?></div>
            <div class="stat-label">Ditolak</div>
        </div>
    </div>
    
    <!-- TABEL UTAMA : desain lebih rapi, kolom proporsional dengan tema ungu -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="11%">ID Peminjaman</th>
                <th width="18%">Peminjam</th>
                <th width="12%">Kelas</th>
                <th width="15%">Tgl Pinjam</th>
                <th width="15%">Tgl Kembali</th>
                <th width="10%">Jumlah Alat</th>
                <th width="14%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
            <tr class="empty-row">
                <td colspan="8">💜 Tidak ada data peminjaman untuk periode <?= $bulan ?> <?= $tahun ?> 💜</td>
            </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($laporan as $row): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><strong>#<?= htmlspecialchars($row['id_peminjaman']) ?></strong></td>
                    <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
                    <td><?= htmlspecialchars($row['kelas'] ?? '—') ?></td>
                    <td class="text-nowrap"><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></td>
                    <td class="text-nowrap">
                        <?= $row['tanggal_kembali'] ? date('d/m/Y', strtotime($row['tanggal_kembali'])) : '<span style="color:#a78bfa;">—</span>' ?>
                    </td>
                    <td class="text-center"><?= (int)($row['total_alat'] ?? 0) ?> unit</td>
                    <td>
                        <?php
                            $statusKey = $row['status'];
                            $badgeClass = '';
                            if ($statusKey == 'menunggu') $badgeClass = 'badge-warning';
                            elseif ($statusKey == 'disetujui') $badgeClass = 'badge-info';
                            elseif ($statusKey == 'dipinjam') $badgeClass = 'badge-primary';
                            elseif ($statusKey == 'ditolak') $badgeClass = 'badge-danger';
                            elseif ($statusKey == 'selesai') $badgeClass = 'badge-success';
                            else $badgeClass = 'badge-info';
                            
                            $statusTeks = $row['status_text'] ?? ucfirst($row['status']);
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $statusTeks ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <!-- Catatan kecil (opsional) untuk menambah informasi kelengkapan -->
    <div class="subnote">
        💜 Laporan mencakup seluruh peminjaman alat pada periode <?= $bulan ?> <?= $tahun ?> berdasarkan status terfilter.
    </div>
    
    <!-- FOOTER profesional dengan sentuhan ungu -->
    <div class="footer">
        <p>📄 Dokumen resmi dicetak dari Sistem Peminjaman Alat • <?= date('d/m/Y H:i:s') ?></p>
        <p>💜 © <?= date('Y') ?> Sistem Informasi Peminjaman - Ungu Edition | Data akurat dan terverifikasi</p>
    </div>
</div>
</body>
</html>