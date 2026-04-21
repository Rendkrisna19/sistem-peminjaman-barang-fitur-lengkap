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
            padding: 18px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #5b21b6;
            letter-spacing: 1px;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 16px;
            color: #7c3aed;
        }
        .header p {
            color: #6b6b7a;
            font-size: 11px;
            margin-top: 4px;
        }
        .info {
            margin-bottom: 20px;
            padding: 12px 16px;
            background: linear-gradient(135deg, #ffffff, #faf5ff);
            border-radius: 12px;
            border-left: 4px solid #7c3aed;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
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
            margin-bottom: 20px;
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
            border: 1px solid #e9e6f2;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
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
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 9px;
            font-weight: 700;
            display: inline-block;
            min-width: 65px;
            text-align: center;
        }
        .badge-success { background: #10b98120; color: #047857; border: 1px solid #10b98140; }
        .badge-danger { background: #ef444420; color: #b91c1c; border: 1px solid #ef444440; }
        .badge-info { background: #3b82f620; color: #1d4ed8; border: 1px solid #3b82f640; }
        .badge-warning { background: #f59e0b20; color: #b45309; border: 1px solid #f59e0b40; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .summary {
            margin-top: 25px;
            padding: 16px 22px;
            background: linear-gradient(135deg, #ffffff, #faf5ff);
            border: 1px solid #e9e6f2;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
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
            font-size: 11px;
            background: transparent;
        }
        .summary td:first-child {
            font-weight: 600;
            color: #5b21b6;
        }
        .summary strong {
            color: #7c3aed;
            font-size: 12px;
        }
        .badge-custom {
            background: #ede9fe;
            color: #5b21b6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>💜 SISTEM PEMINJAMAN ALAT 💜</h1>
        <h3>Laporan Data User</h3>
        <p>Status: <?= date('d/m/Y H:i:s') ?> | Ungu Premium Edition</p>
    </div>
    
    <div class="info">
        <table>
            <tr>
                <td width="150"><strong>📅 Tanggal Cetak</strong></td>
                <td>: <?= date('d/m/Y H:i:s') ?></td>
            </tr>
            <tr>
                <td><strong>👤 User</strong></td>
                <td>: <?= $user['name'] ?> (<?= $user['role'] ?>)</td>
            </tr>
            <tr>
                <td><strong>🎯 Filter Role</strong></td>
                <td>: <?= $nama_role ?></td>
            </tr>
            <tr>
                <td><strong>⚡ Filter Status</strong></td>
                <td>: <?= $status_text ?></td>
            </tr>
        </table>
    </div>
    
    <div class="stats">
        <div class="stat-box">
            <h3><?= $stats['total_user'] ?></h3>
            <p>Total User</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['user_aktif'] ?></h3>
            <p>User Aktif</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['user_nonaktif'] ?></h3>
            <p>User Nonaktif</p>
        </div>
        <div class="stat-box">
            <h3><?= number_format($stats['total_peminjaman'], 0, ',', '.') ?></h3>
            <p>Total Peminjaman</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['total_peminjaman_aktif'] ?></h3>
            <p>Peminjaman Aktif</p>
        </div>
    </div>
    
    <div class="stats">
        <div class="stat-box">
            <h3><?= $stats['admin_count'] ?></h3>
            <p>Admin</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['petugas_count'] ?></h3>
            <p>Petugas</p>
        </div>
        <div class="stat-box">
            <h3><?= $stats['peminjam_count'] ?></h3>
            <p>Peminjam</p>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Kelas</th>
                <th>No. Telepon</th>
                <th>Total Pinjam</th>
                <th>Pinjam Aktif</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
            <tr>
                <td colspan="10" class="text-center" style="padding: 35px; color: #8b8b9e;">✨ Tidak ada data user ✨</td>
            </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($laporan as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['username'] ?? '-' ?></td>
                    <td><?= $row['email'] ?? '-' ?></td>
                    <td><?= $row['nama_role'] ?? '-' ?></td>
                    <td><?= $row['kelas'] ?? '-' ?></td>
                    <td><?= $row['no_telepon'] ?? '-' ?></td>
                    <td class="text-center"><?= $row['total_peminjaman'] ?? 0 ?></td>
                    <td class="text-center"><?= $row['peminjaman_aktif'] ?? 0 ?></td>
                    <td>
                        <?php
                        $badgeClass = $row['status'] == 'aktif' ? 'badge-success' : 'badge-danger';
                        $statusText = $row['status'] == 'aktif' ? 'Aktif' : 'Nonaktif';
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="summary">
        <table>
            <tr>
                <td><strong>📊 Total Keseluruhan User:</strong></td>
                <td class="text-right"><strong><?= $stats['total_user'] ?> orang</strong></td>
            </tr>
            <tr>
                <td><strong>📚 Total Keseluruhan Peminjaman:</strong></td>
                <td class="text-right"><strong><?= number_format($stats['total_peminjaman'], 0, ',', '.') ?> kali</strong></td>
            </tr>
            <tr>
                <td><strong>🔄 Peminjaman Aktif:</strong></td>
                <td class="text-right"><strong><?= $stats['total_peminjaman_aktif'] ?> peminjaman</strong></td>
            </tr>
        </table>
    </div>
    
    <div class="footer">
        <p>📄 Dokumen ini dicetak secara otomatis dari sistem pada <?= date('d/m/Y H:i:s') ?></p>
        <p>💜 &copy; <?= date('Y') ?> Sistem Peminjaman Alat - Ungu Edition | Semua Hak Dilindungi</p>
    </div>
</body>
</html>