<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            background: #faf9fe;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #7c3aed;
            padding-bottom: 10px;
            background: linear-gradient(135deg, #f3e8ff 0%, #ede9fe 100%);
            border-radius: 12px;
            padding: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #5b21b6;
            letter-spacing: 1px;
        }
        .header h3 {
            margin: 8px 0;
            font-size: 16px;
            color: #7c3aed;
        }
        .header p {
            color: #6b6b7a;
            font-size: 11px;
            margin-top: 5px;
        }
        .info {
            margin-bottom: 20px;
            padding: 15px;
            background: linear-gradient(135deg, #ffffff, #faf5ff);
            border-radius: 12px;
            border-left: 4px solid #7c3aed;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 6px 8px;
            font-size: 11px;
            color: #4b4b5c;
        }
        .info td:first-child {
            font-weight: 600;
            color: #5b21b6;
            width: 140px;
        }
        .stats {
            margin-bottom: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .stat-box {
            flex: 1;
            min-width: 130px;
            padding: 14px 8px;
            background: linear-gradient(135deg, #ffffff, #faf5ff);
            text-align: center;
            border-radius: 14px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
            border: 1px solid #e9e6f2;
            transition: all 0.2s ease;
        }
        .stat-box:hover {
            transform: translateY(-2px);
            border-color: #c4b5fd;
        }
        .stat-box h3 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #7c3aed;
        }
        .stat-box p {
            margin: 8px 0 0;
            font-size: 10px;
            font-weight: 500;
            color: #6b6b7a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }
        th {
            background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
            color: white;
            padding: 12px 10px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        td {
            padding: 10px 8px;
            border-bottom: 1px solid #e9e6f2;
            font-size: 10px;
            color: #2d2d3a;
            background-color: #ffffff;
        }
        tr:hover td {
            background-color: #faf5ff;
        }
        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 10px;
            color: #8b8b9e;
            border-top: 1px solid #e9e6f2;
            padding-top: 16px;
        }
        .badge {
            padding: 4px 10px;
            border-radius: 30px;
            font-size: 9px;
            font-weight: 700;
            display: inline-block;
            text-align: center;
            min-width: 75px;
        }
        .badge-success { background: #10b98120; color: #047857; border: 1px solid #10b98140; }
        .badge-warning { background: #f59e0b20; color: #b45309; border: 1px solid #f59e0b40; }
        .badge-danger { background: #ef444420; color: #b91c1c; border: 1px solid #ef444440; }
        .badge-dark { background: #6b728020; color: #374151; border: 1px solid #6b728040; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .currency {
            text-align: right;
            font-weight: 500;
            color: #2d2d3a;
        }
        .summary {
            margin-top: 25px;
            padding: 18px 22px;
            background: linear-gradient(135deg, #ffffff, #faf5ff);
            border: 1px solid #e9e6f2;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }
        .summary table {
            width: auto;
            margin-left: auto;
            background: transparent;
            box-shadow: none;
        }
        .summary td {
            padding: 8px 16px;
            border: none;
            font-size: 12px;
            background: transparent;
        }
        .summary td:first-child {
            font-weight: 600;
            color: #5b21b6;
        }
        .summary strong {
            color: #7c3aed;
            font-size: 13px;
        }
        .badge-custom {
            background: #ede9fe;
            color: #5b21b6;
            font-weight: 600;
        }
        .info strong {
            color: #5b21b6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>✨ SISTEM PEMINJAMAN ALAT ✨</h1>
        <h3>Laporan Inventaris Alat</h3>
        <p>Status: <?= date('d/m/Y H:i:s') ?> | Ungu Premium Edition</p>
    </div>
    
    <div class="info">
        <table>
            <tr>
                <td><strong>📅 Tanggal Cetak</strong></td>
                <td>: <?= date('d/m/Y H:i:s') ?></td>
            </tr>
            <tr>
                <td><strong>👤 User</strong></td>
                <td>: <?= $user['name'] ?> (<?= $user['role'] ?>)</td>
            </tr>
            <tr>
                <td><strong>🏷️ Filter Kategori</strong></td>
                <td>: <?= $nama_kategori ?></td>
            </tr>
            <tr>
                <td><strong>🔧 Filter Kondisi</strong></td>
                <td>: <?= $kondisi_text ?></td>
            </tr>
        </table>
    </div>
    
    <div class="stats">
        <div class="stat-box">
            <h3><?= $stats['total_alat'] ?></h3>
            <p>Total Jenis Alat</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_stok'] ?></h3>
            <p>Total Stok</p>
        </div>
        <div class="stat-box">
            <h3><?= number_format($stats['total_nilai'], 0, ',', '.') ?></h3>
            <p>Total Nilai Inventaris (Rp)</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_baik'] ?></h3>
            <p>Kondisi Baik</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_rusak_ringan'] ?></h3>
            <p>Rusak Ringan</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_rusak_berat'] ?></h3>
            <p>Rusak Berat</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_hilang'] ?></h3>
            <p>Hilang</p>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Alat</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Rusak Ringan</th>
                <th>Rusak Berat</th>
                <th>Hilang</th>
                <th>Total</th>
                <th>Kondisi</th>
                <th>Harga (Rp)</th>
                <th>Total Nilai (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
            <tr>
                <td colspan="12" class="text-center" style="padding: 35px; color: #8b8b9e;">🚀 Tidak ada data alat</td>
            </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($laporan as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>A<?= str_pad($row['id_alat'], 4, '0', STR_PAD_LEFT) ?></td>
                    <td><?= $row['nama_alat'] ?></td>
                    <td><?= $row['nama_kategori'] ?? '-' ?></td>
                    <td class="text-center"><?= $row['stok'] ?></td>
                    <td class="text-center"><?= $row['stok_rusak_ringan'] ?? 0 ?></td>
                    <td class="text-center"><?= $row['stok_rusak_berat'] ?? 0 ?></td>
                    <td class="text-center"><?= $row['stok_hilang'] ?? 0 ?></td>
                    <td class="text-center"><strong><?= $row['stok_total'] ?></strong></td>
                    <td>
                        <?php
                        $badgeClass = '';
                        switch($row['kondisi']) {
                            case 'Baik':
                                $badgeClass = 'badge-success';
                                break;
                            case 'Rusak Ringan':
                                $badgeClass = 'badge-warning';
                                break;
                            case 'Rusak Berat':
                                $badgeClass = 'badge-danger';
                                break;
                            case 'Hilang':
                                $badgeClass = 'badge-dark';
                                break;
                            default:
                                $badgeClass = 'badge-custom';
                        }
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $row['kondisi'] ?></span>
                    </td>
                    <td class="currency"><?= number_format($row['harga_beli'], 0, ',', '.') ?></td>
                    <td class="currency"><strong><?= number_format($row['total_nilai'], 0, ',', '.') ?></strong></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="summary">
        <table>
            <tr>
                <td><strong>💰 Total Keseluruhan Nilai Inventaris:</strong></td>
                <td class="currency"><strong>Rp <?= number_format($stats['total_nilai'], 0, ',', '.') ?></strong></td>
            </tr>
            <tr>
                <td><strong>📦 Total Stok Keseluruhan:</strong></td>
                <td class="text-right"><strong><?= $stats['total_stok'] ?> unit</strong></td>
            </tr>
        </table>
    </div>
    
    <div class="footer">
        <p>📄 Dokumen ini dicetak secara otomatis dari sistem pada <?= date('d/m/Y H:i:s') ?></p>
        <p>💜 &copy; <?= date('Y') ?> Sistem Peminjaman Alat - Ungu Edition | Semua Hak Dilindungi</p>
    </div>
</body>
</html>