<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.45;
            color: #1e2a3e;
            background: white;
            margin: 0;
            padding: 0.6in 0.5in;
        }

        .report-container {
            max-width: 100%;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 24px;
            border-bottom: 3px solid #1e466e;
            padding-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 22pt;
            font-weight: 700;
            color: #0b2b44;
        }
        .header h3 {
            margin: 6px 0 4px 0;
            font-size: 14pt;
            font-weight: 500;
            color: #2c5a7a;
        }

        .info-panel {
            background: #f8fafc;
            border-left: 5px solid #dc2626;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 24px;
        }
        .info-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .info-item {
            flex: 1;
            min-width: 180px;
        }
        .info-label {
            font-weight: 600;
            font-size: 10pt;
            color: #2c5f8a;
            display: block;
            margin-bottom: 4px;
        }
        .info-value {
            font-weight: 500;
            font-size: 11.5pt;
            color: #0f2b3f;
            background: white;
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
        }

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
            border: 1px solid #e2edf2;
        }
        .stat-number {
            font-size: 26pt;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 6px;
        }
        .stat-label {
            font-size: 9pt;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #5b7a9a;
        }
        .stat-card.total .stat-number { color: #4f46e5; }
        .stat-card.lunas .stat-number { color: #10b981; }
        .stat-card.sebagian .stat-number { color: #f59e0b; }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0 12px 0;
            font-size: 10pt;
            border-radius: 14px;
            overflow: hidden;
        }
        .data-table thead tr {
            background: #1e466e;
            color: white;
        }
        .data-table th {
            padding: 12px 10px;
            font-weight: 600;
            font-size: 10pt;
            text-align: left;
        }
        .data-table td {
            padding: 10px 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 9pt;
            font-weight: 600;
            text-align: center;
            min-width: 100px;
        }
        .badge-lunas { background: #d1fae5; color: #065f46; }
        .badge-sebagian { background: #fed7aa; color: #9b3412; }
        .badge-belum { background: #fee2e2; color: #991b1b; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .footer {
            margin-top: 28px;
            text-align: center;
            font-size: 8.5pt;
            color: #6c86a3;
            border-top: 1px solid #cbdde9;
            padding-top: 16px;
        }
    </style>
</head>
<body>
<div class="report-container">
    <div class="header">
        <h1>SISTEM PEMINJAMAN ALAT</h1>
        <h3>LAPORAN PEMBAYARAN DENDA</h3>
        <p><?= strtoupper($bulan) ?> • <?= $tahun ?></p>
    </div>
    
    <div class="info-panel">
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">📅 TANGGAL CETAK</span>
                <span class="info-value"><?= date('d/m/Y H:i') ?> WIB</span>
            </div>
            <div class="info-item">
                <span class="info-label">👤 PETUGAS</span>
                <span class="info-value"><?= htmlspecialchars($user['name']) ?> (<?= strtoupper($user['role']) ?>)</span>
            </div>
            <div class="info-item">
                <span class="info-label">🎯 FILTER STATUS</span>
                <span class="info-value"><?= $status ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">📋 TOTAL TRANSAKSI</span>
                <span class="info-value"><?= $ringkasan['total_transaksi'] ?> pembayaran</span>
            </div>
        </div>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card total">
            <div class="stat-number"><?= number_format($ringkasan['total_transaksi']) ?></div>
            <div class="stat-label">Total Transaksi</div>
        </div>
        <div class="stat-card total">
            <div class="stat-number">Rp <?= number_format($ringkasan['total_terbayar'], 0, ',', '.') ?></div>
            <div class="stat-label">Total Terbayar</div>
        </div>
        <div class="stat-card lunas">
            <div class="stat-number"><?= number_format($ringkasan['total_lunas']) ?></div>
            <div class="stat-label">Lunas</div>
        </div>
        <div class="stat-card sebagian">
            <div class="stat-number"><?= number_format($ringkasan['total_sebagian']) ?></div>
            <div class="stat-label">Sebagian</div>
        </div>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="12%">Tgl Pembayaran</th>
                <th width="8%">ID Transaksi</th>
                <th width="15%">Peminjam</th>
                <th width="8%">Kelas</th>
                <th width="8%">ID Pinjaman</th>
                <th width="12%">Total Denda</th>
                <th width="12%">Dibayar</th>
                <th width="10%">Sisa</th>
                <th width="11%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
            <tr>
                <td colspan="10" class="text-center">Tidak ada data pembayaran denda</td>
            </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($laporan as $row): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $row->tanggal_pembayaran_formatted ?></td>
                    <td><strong>#<?= htmlspecialchars($row->id_pembayaran) ?></strong></td>
                    <td><?= htmlspecialchars($row->nama_peminjam) ?></td>
                    <td><?= htmlspecialchars($row->kelas ?? '—') ?></td>
                    <td><?= $row->id_peminjaman ?></td>
                    <td class="text-right"><?= $row->total_denda_formatted ?></td>
                    <td class="text-right"><?= $row->jumlah_dibayar_formatted ?></td>
                    <td class="text-right"><?= $row->sisa_denda_formatted ?></td>
                    <td>
                        <?php
                            $badgeClass = '';
                            if ($row->status == 'lunas') $badgeClass = 'badge-lunas';
                            elseif ($row->status == 'sebagian') $badgeClass = 'badge-sebagian';
                            else $badgeClass = 'badge-belum';
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= $row->status_text ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dokumen resmi dicetak dari Sistem Peminjaman Alat • <?= date('d/m/Y H:i:s') ?></p>
        <p>© <?= date('Y') ?> Sistem Informasi Peminjaman - Data akurat dan terverifikasi</p>
    </div>
</div>
</body>
</html>