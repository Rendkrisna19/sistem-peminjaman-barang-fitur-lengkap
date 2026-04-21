<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title><?= $title ?> - Laporan Peminjam</title>
    <style>
        /* Styling untuk PDF - Formal */
        @page {
            margin: 15mm;
            size: A4;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 10pt;
            color: #000;
            margin: 0;
            padding: 0;
            line-height: 1.3;
        }
        
        /* Header Formal */
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
        }
        
        .header h1 {
            color: #2c3e50;
            margin: 0 0 5px 0;
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .header h2 {
            color: #34495e;
            margin: 0;
            font-size: 12pt;
            font-weight: normal;
        }
        
        .header h3 {
            color: #7f8c8d;
            margin: 3px 0 0 0;
            font-size: 10pt;
            font-weight: normal;
            font-style: italic;
        }
        
        /* Info Laporan Formal */
        .report-info {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 8px 12px;
            margin-bottom: 12px;
            border-radius: 3px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        
        .info-item {
            font-size: 9pt;
            margin: 2px 0;
        }
        
        /* Stats Cards Formal */
        .stats-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        
        .stat-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 8px 5px;
            width: 23%;
            text-align: center;
            margin-bottom: 8px;
        }
        
        .stat-number {
            font-size: 14pt;
            font-weight: bold;
            display: block;
            color: #2c3e50;
        }
        
        .stat-label {
            font-size: 8pt;
            color: #7f8c8d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Tabel Formal */
        .table-container {
            width: 100%;
            margin-top: 15px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            table-layout: fixed;
        }
        
        thead {
            background: #2c3e50;
            color: white;
        }
        
        th {
            padding: 6px 4px;
            text-align: left;
            font-weight: bold;
            font-size: 8.5pt;
            border: 1px solid #1a252f;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 5px 4px;
            border: 1px solid #dee2e6;
            font-size: 8pt;
            vertical-align: top;
            word-wrap: break-word;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        /* Status badges formal */
        .status-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7.5pt;
            font-weight: bold;
            display: inline-block;
            text-transform: uppercase;
        }
        
        .status-aktif {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-nonaktif {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .kelas-badge {
            background: #e3f2fd;
            color: #0d47a1;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7.5pt;
            font-weight: bold;
            display: inline-block;
            border: 1px solid #bbdefb;
        }
        
        .denda-badge {
            background: #fff3cd;
            color: #856404;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7pt;
            font-weight: bold;
            display: inline-block;
            border: 1px solid #ffeaa7;
        }
        
        /* Footer Formal */
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 8pt;
            color: #7f8c8d;
            border-top: 1px solid #dee2e6;
            padding: 5px 0;
            background: white;
        }
        
        .page-number {
            font-weight: bold;
        }
        
        .page-number:after {
            content: counter(page);
        }
        
        /* Summary Table Formal */
        .summary-table {
            width: 50%;
            border: 1px solid #2c3e50;
            margin-top: 15px;
        }
        
        .summary-table th {
            background: #2c3e50;
            color: white;
            text-align: center;
            font-size: 9pt;
            padding: 8px;
        }
        
        .summary-table td {
            padding: 5px 8px;
            border: 1px solid #dee2e6;
        }
        
        /* Utility classes */
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-left {
            text-align: left;
        }
        
        .text-bold {
            font-weight: bold;
        }
        
        .text-muted {
            color: #6c757d;
        }
        
        .mb-5 {
            margin-bottom: 5px;
        }
        
        .mb-10 {
            margin-bottom: 10px;
        }
        
        .mt-10 {
            margin-top: 10px;
        }
        
        .mt-15 {
            margin-top: 15px;
        }
        
        /* Column widths untuk optimal layout */
        .col-no { width: 25mm; }
        .col-nisn { width: 25mm; }
        .col-nama { width: 40mm; }
        .col-username { width: 25mm; }
        .col-kelas { width: 20mm; }
        .col-hp { width: 25mm; }
        .col-alamat { width: 45mm; }
        .col-status { width: 20mm; }
        .col-total-pinjam { width: 20mm; }
        .col-aktif { width: 20mm; }
        .col-denda { width: 25mm; }
        .col-bergabung { width: 25mm; }
        
    </style>
</head>
<body>    
    <!-- Header Formal -->
    <div class="header">
        <h1>LAPORAN DATA PEMINJAM</h1>
        <h2>Sistem Peminjaman Alat Praktik</h2>
        <h3>SMK - Tahun Ajaran <?= date('Y') ?>/<?= date('Y')+1 ?></h3>
    </div>
    
    <!-- Report Info -->
    <div class="report-info">
        <div class="info-item">
            <strong>Tanggal Cetak:</strong> <?= $tanggal_cetak ?>
        </div>
        <div class="info-item">
            <strong>Kriteria Filter:</strong> <?= $filter_type ?>
        </div>
        <div class="info-item">
            <strong>Jumlah Data:</strong> <?= number_format($total_peminjam) ?> record
        </div>
        <div class="info-item">
            <strong>Halaman:</strong> <span class="page-number"></span>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-container">
        <div class="stat-card">
            <span class="stat-number"><?= $stats['total'] ?? 0 ?></span>
            <span class="stat-label">Total Peminjam</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?= $stats['aktif'] ?? 0 ?></span>
            <span class="stat-label">Status Aktif</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?= $stats['lengkap'] ?? 0 ?></span>
            <span class="stat-label">Data Lengkap</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?= count($stats['kelas'] ?? []) ?></span>
            <span class="stat-label">Kelas Terdaftar</span>
        </div>
    </div>
    
    <!-- Tabel Data -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th class="col-no text-center">No</th>
                    <th class="col-nisn">NISN</th>
                    <th class="col-nama">Nama Lengkap</th>
                    <th class="col-username">Username</th>
                    <th class="col-kelas text-center">Kelas</th>
                    <th class="col-hp">No. HP</th>
                    <th class="col-alamat">Alamat</th>
                    <th class="col-status text-center">Status</th>
                    <th class="col-total-pinjam text-center">Total Pinjam</th>
                    <th class="col-aktif text-center">Aktif</th>
                    <th class="col-denda text-right">Total Denda</th>
                    <th class="col-bergabung">Bergabung</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($peminjam)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($peminjam as $p): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= $p['nisn'] ?? '<span class="text-muted">-</span>' ?></td>
                        <td class="text-bold"><?= $p['nama'] ?></td>
                        <td><?= $p['username'] ?></td>
                        <td class="text-center">
                            <?php if ($p['kelas']): ?>
                                <span class="kelas-badge"><?= $p['kelas'] ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $p['no_hp'] ?? '<span class="text-muted">-</span>' ?></td>
                        <td><?= $p['alamat'] ?? '<span class="text-muted">-</span>' ?></td>
                        <td class="text-center">
                            <span class="status-badge <?= $p['status'] == 'aktif' ? 'status-aktif' : 'status-nonaktif' ?>">
                                <?= strtoupper($p['status']) ?>
                            </span>
                        </td>
                        <td class="text-center"><?= $p['total_peminjaman'] ?? 0 ?></td>
                        <td class="text-center"><?= $p['peminjaman_aktif'] ?? 0 ?></td>
                        <td class="text-right">
                            <?php if (isset($p['total_denda']) && $p['total_denda'] > 0): ?>
                                <span class="denda-badge">Rp <?= number_format($p['total_denda'], 0, ',', '.') ?></span>
                            <?php else: ?>
                                <span class="text-muted">Rp 0</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="text-center text-muted">Tidak ada data peminjam yang ditemukan</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Summary Section -->
    <div class="mt-15">
        <table class="summary-table">
            <thead>
                <tr>
                    <th colspan="2">RINGKASAN DATA</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td width="60%"><strong>Total Peminjam</strong></td>
                    <td class="text-right"><?= $stats['total'] ?? 0 ?></td>
                </tr>
                <tr>
                    <td><strong>Peminjam Aktif</strong></td>
                    <td class="text-right"><?= $stats['aktif'] ?? 0 ?></td>
                </tr>
                <tr>
                    <td><strong>Data Lengkap</strong></td>
                    <td class="text-right"><?= $stats['lengkap'] ?? 0 ?></td>
                </tr>
                <tr>
                    <td><strong>Jumlah Kelas</strong></td>
                    <td class="text-right"><?= count($stats['kelas'] ?? []) ?></td>
                </tr>
                <?php if (!empty($stats['kelas'])): ?>
                    <tr>
                        <td colspan="2" class="text-center text-bold" style="background: #f8f9fa;">Distribusi per Kelas</td>
                    </tr>
                    <?php foreach ($stats['kelas'] as $kelas): ?>
                    <tr>
                        <td class="text-muted">Kelas <?= $kelas['kelas'] ?></td>
                        <td class="text-right"><?= $kelas['jumlah'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Footer Formal -->
    <div class="footer">
        <div>
            <strong>Sistem Peminjaman Alat Praktik SMK</strong> | 
            Dicetak pada: <?= $tanggal_cetak ?> | Halaman <span class="page-number"></span>
        </div>
        <div class="text-muted" style="font-size: 7pt; margin-top: 2px;">
            Dokumen ini bersifat rahasia dan hanya untuk keperluan internal sekolah
        </div>
    </div>
</body>
</html>