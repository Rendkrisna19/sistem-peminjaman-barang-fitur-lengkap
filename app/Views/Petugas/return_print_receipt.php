<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pengembalian Alat - #<?= str_pad($return->id_pengembalian, 4, '0', STR_PAD_LEFT) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', 'Lucida Console', monospace;
            background: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .receipt-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .receipt {
            width: 80mm;
            max-width: 80mm;
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }
        
        .receipt::before,
        .receipt::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            height: 4px;
            background: repeating-linear-gradient(90deg, #ccc, #ccc 10px, #fff 10px, #fff 20px);
            pointer-events: none;
        }
        
        .receipt::before { top: 0; }
        .receipt::after { bottom: 0; }
        
        .receipt-content {
            padding: 12px 10px;
        }
        
        .receipt-header {
            text-align: center;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        
        .receipt-header h2 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        
        .receipt-header h3 {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .receipt-header p {
            font-size: 9px;
            color: #666;
            margin: 2px 0;
        }
        
        .receipt-divider {
            border-top: 1px dashed #ccc;
            margin: 10px 0;
        }
        
        .receipt-title {
            text-align: center;
            margin: 12px 0;
        }
        
        .receipt-title h1 {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 2px;
            background: #f0f0f0;
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            font-size: 11px;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
        }
        
        .info-value {
            font-weight: normal;
            text-align: right;
        }
        
        .items-table {
            width: 100%;
            margin: 12px 0;
            font-size: 10px;
            border-collapse: collapse;
        }
        
        .items-table th,
        .items-table td {
            border-bottom: 1px dotted #ddd;
            padding: 6px 2px;
            text-align: left;
            vertical-align: top;
        }
        
        .items-table th {
            font-weight: bold;
            border-bottom: 1px solid #ccc;
            font-size: 10px;
        }
        
        .items-table td:last-child,
        .items-table th:last-child {
            text-align: right;
        }
        
        .items-table td:first-child,
        .items-table th:first-child {
            text-align: left;
        }
        
        .kondisi-text {
            font-size: 9px;
            color: #666;
            display: inline-block;
            margin-left: 4px;
        }
        
        .kondisi-baik { color: #10b981; }
        .kondisi-rusak-ringan { color: #f59e0b; }
        .kondisi-rusak-berat { color: #ef4444; }
        .kondisi-hilang { color: #6b7280; }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 6px 0;
            font-size: 11px;
        }
        
        .summary-total {
            font-weight: bold;
            font-size: 13px;
            border-top: 1px dashed #ccc;
            padding-top: 8px;
            margin-top: 8px;
        }
        
        .summary-total .info-value {
            font-weight: bold;
            font-size: 14px;
        }
        
        .penalty-section {
            background: #fff3e0;
            padding: 8px;
            margin: 10px 0;
            border-radius: 4px;
        }
        
        .penalty-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 6px;
            color: #d97706;
        }
        
        .payment-history-item {
            font-size: 9px;
            border-top: 1px dotted #f0c8a0;
            padding-top: 5px;
            margin-top: 5px;
        }
        
        .receipt-footer {
            text-align: center;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px dashed #ccc;
            font-size: 9px;
            color: #888;
        }
        
        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 10px;
        }
        
        .signature-line {
            text-align: center;
            width: 45%;
        }
        
        .signature-line .line {
            border-top: 1px solid #000;
            margin: 25px 0 5px 0;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .receipt {
                box-shadow: none;
                margin: 0;
                page-break-after: avoid;
                break-inside: avoid;
            }
            .no-print {
                display: none;
            }
            @page {
                size: 80mm auto;
                margin: 0;
            }
        }
        
        .print-btn-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .print-btn {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Segoe UI', system-ui;
        }
        
        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.5);
        }
        
        .watermark {
            position: absolute;
            bottom: 30px;
            right: 10px;
            opacity: 0.1;
            font-size: 8px;
            transform: rotate(-15deg);
            pointer-events: none;
        }
        
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
        }
        
        .status-selesai {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-terlambat {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .status-lunas {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-belum-lunas {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .status-sebagian {
            background: #fef3c7;
            color: #d97706;
        }
        
        .qr-code {
            text-align: center;
            margin: 10px 0;
            font-size: 8px;
            color: #666;
        }
        
        .qr-code i {
            font-size: 24px;
            margin-bottom: 4px;
            display: inline-block;
        }
        
        @media (max-width: 480px) {
            .receipt {
                width: 100%;
                max-width: 100%;
            }
            .print-btn-container {
                bottom: 10px;
                right: 10px;
            }
            .print-btn {
                padding: 10px 20px;
                font-size: 12px;
            }
        }
        
        .progress-bar-mini {
            height: 4px;
            background: #e5e7eb;
            border-radius: 4px;
            margin: 6px 0;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: #10b981;
            border-radius: 4px;
            transition: width 0.3s;
        }
    </style>
</head>
<body>
    <?php
    // ========== HITUNG DATA PEMBAYARAN ==========
    $db = \Config\Database::connect();
    
    $totalDenda = $return->total_denda ?? 0;
    $totalDibayar = 0;
    $sisaDenda = $totalDenda;
    $paymentHistory = [];
    
    if ($totalDenda > 0 && isset($return->id_pengembalian)) {
        $paymentResult = $db->table('pembayaran_denda')
            ->select('COALESCE(SUM(jumlah_dibayar), 0) as total')
            ->where('id_pengembalian', $return->id_pengembalian)
            ->get()
            ->getRow();
        $totalDibayar = (float)($paymentResult->total ?? 0);
        $sisaDenda = max(0, $totalDenda - $totalDibayar);
        
        // Ambil riwayat pembayaran
        $paymentHistory = $db->table('pembayaran_denda')
            ->select('*')
            ->where('id_pengembalian', $return->id_pengembalian)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();
    }
    
    // Tentukan status pembayaran
    if ($sisaDenda <= 0) {
        $paymentStatus = 'lunas';
        $paymentStatusText = 'LUNAS';
        $paymentStatusClass = 'status-lunas';
        $paymentStatusIcon = '✓';
    } elseif ($totalDibayar > 0) {
        $paymentStatus = 'sebagian';
        $paymentStatusText = 'SEBAGIAN';
        $paymentStatusClass = 'status-sebagian';
        $paymentStatusIcon = '◐';
    } else {
        $paymentStatus = 'belum';
        $paymentStatusText = 'BELUM LUNAS';
        $paymentStatusClass = 'status-belum-lunas';
        $paymentStatusIcon = '✗';
    }
    
    $percentPaid = $totalDenda > 0 ? round(($totalDibayar / $totalDenda) * 100) : 100;
    
    // Hitung keterlambatan
    $isLate = false;
    $lateDays = 0;
    $dueDate = new DateTime($return->jadwal_kembali);
    $returnDate = new DateTime($return->tanggal_dikembalikan);
    if ($returnDate > $dueDate) {
        $isLate = true;
        $interval = $returnDate->diff($dueDate);
        $lateDays = $interval->days;
    }
    
    // Hitung denda kerusakan
    $totalDamageFine = 0;
    if (!empty($return->detail_pengembalian)) {
        foreach ($return->detail_pengembalian as $detail) {
            $totalDamageFine += $detail->denda_kerusakan ?? 0;
        }
    }
    
    $dendaTelat = max(0, ($totalDenda - $totalDamageFine));
    ?>
    
    <div class="receipt-container">
        <div class="receipt" id="receipt">
            <div class="receipt-content">
                <!-- Header -->
                <div class="receipt-header">
                    <h2>SISTEM PEMINJAMAN ALAT</h2>
                    <h3>STRUK PENGEMBALIAN</h3>
                    <p><?= $institution_name ?? 'UPT PERPUSTAKAAN' ?></p>
                    <p><?= $institution_address ?? 'Jl. Pendidikan No. 123, Kota' ?></p>
                    <p>Telp: <?= $institution_phone ?? '(021) 12345678' ?></p>
                </div>
                
                <div class="receipt-divider"></div>
                
                <!-- Title -->
                <div class="receipt-title">
                    <h1>BUKTI KEMBALI</h1>
                </div>
                
                <!-- Transaction Info -->
                <div class="info-row">
                    <span class="info-label">No. Pengembalian:</span>
                    <span class="info-value">#<?= str_pad($return->id_pengembalian, 4, '0', STR_PAD_LEFT) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">No. Peminjaman:</span>
                    <span class="info-value">#<?= str_pad($return->id_peminjaman, 4, '0', STR_PAD_LEFT) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Kembali:</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($return->tanggal_dikembalikan)) ?></span>
                </div>
                
                <div class="receipt-divider"></div>
                
                <!-- Borrower Info -->
                <div class="info-row">
                    <span class="info-label">Nama Peminjam:</span>
                    <span class="info-value"><?= $return->nama_peminjam ?></span>
                </div>
                <?php if (!empty($return->nisn)): ?>
                <div class="info-row">
                    <span class="info-label">NISN/NIM:</span>
                    <span class="info-value"><?= $return->nisn ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($return->kelas)): ?>
                <div class="info-row">
                    <span class="info-label">Kelas/Prodi:</span>
                    <span class="info-value"><?= $return->kelas ?></span>
                </div>
                <?php endif; ?>
                
                <div class="receipt-divider"></div>
                
                <!-- Loan Period -->
                <div class="info-row">
                    <span class="info-label">Tanggal Pinjam:</span>
                    <span class="info-value"><?= date('d/m/Y', strtotime($return->tanggal_pinjam)) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jatuh Tempo:</span>
                    <span class="info-value"><?= date('d/m/Y', strtotime($return->jadwal_kembali)) ?></span>
                </div>
                
                <!-- Late Status -->
                <?php if ($isLate): ?>
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span class="info-value">
                        <span class="status-badge status-terlambat">TERLAMBAT <?= $lateDays ?> HARI</span>
                    </span>
                </div>
                <?php else: ?>
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span class="info-value">
                        <span class="status-badge status-selesai">TEPAT WAKTU</span>
                    </span>
                </div>
                <?php endif; ?>
                
                <div class="receipt-divider"></div>
                
                <!-- Items Table -->
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Alat</th>
                            <th>Jml</th>
                            <th>Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalItems = 0;
                        $totalBaik = 0;
                        $totalRusakRingan = 0;
                        $totalRusakBerat = 0;
                        $totalHilang = 0;
                        
                        if (!empty($return->detail_pengembalian)):
                            foreach ($return->detail_pengembalian as $detail):
                                $totalItems += $detail->jumlah;
                                $totalBaik += $detail->kondisi_baik ?? 0;
                                $totalRusakRingan += $detail->kondisi_rusak_ringan ?? 0;
                                $totalRusakBerat += $detail->kondisi_rusak_berat ?? 0;
                                $totalHilang += $detail->kondisi_hilang ?? 0;
                                
                                $kondisiText = '';
                                $kondisiClass = '';
                                if (($detail->kondisi_baik ?? 0) > 0) {
                                    $kondisiText = 'Baik';
                                    $kondisiClass = 'kondisi-baik';
                                } elseif (($detail->kondisi_rusak_ringan ?? 0) > 0) {
                                    $kondisiText = 'Rusak Ringan';
                                    $kondisiClass = 'kondisi-rusak-ringan';
                                } elseif (($detail->kondisi_rusak_berat ?? 0) > 0) {
                                    $kondisiText = 'Rusak Berat';
                                    $kondisiClass = 'kondisi-rusak-berat';
                                } elseif (($detail->kondisi_hilang ?? 0) > 0) {
                                    $kondisiText = 'Hilang';
                                    $kondisiClass = 'kondisi-hilang';
                                } else {
                                    $kondisiText = '-';
                                }
                        ?>
                        <tr>
                            <td><?= $detail->nama_alat ?></td>
                            <td style="text-align: center;"><?= $detail->jumlah ?>x</td>
                            <td style="text-align: right;">
                                <span class="kondisi-text <?= $kondisiClass ?>">
                                    <?= $kondisiText ?>
                                    <?php if (($detail->kondisi_rusak_ringan ?? 0) > 0): ?>
                                        (<?= $detail->kondisi_rusak_ringan ?>)
                                    <?php elseif (($detail->kondisi_rusak_berat ?? 0) > 0): ?>
                                        (<?= $detail->kondisi_rusak_berat ?>)
                                    <?php elseif (($detail->kondisi_hilang ?? 0) > 0): ?>
                                        (<?= $detail->kondisi_hilang ?>)
                                    <?php endif; ?>
                                </span>
                            </td>
                        </tr>
                        <?php 
                            endforeach;
                        else:
                        ?>
                        <tr>
                            <td colspan="3" style="text-align: center;">- Detail alat tidak tersedia -</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <!-- Summary Items -->
                <div class="info-row">
                    <span class="info-label">Total Item Dikembalikan:</span>
                    <span class="info-value"><?= $totalItems ?> item</span>
                </div>
                
                <?php if ($totalRusakRingan > 0 || $totalRusakBerat > 0 || $totalHilang > 0): ?>
                <div class="info-row">
                    <span class="info-label">Rincian Kondisi:</span>
                    <span class="info-value">
                        <?php 
                        $kondisiParts = [];
                        if ($totalBaik > 0) $kondisiParts[] = "Baik: {$totalBaik}";
                        if ($totalRusakRingan > 0) $kondisiParts[] = "Rusak Ringan: {$totalRusakRingan}";
                        if ($totalRusakBerat > 0) $kondisiParts[] = "Rusak Berat: {$totalRusakBerat}";
                        if ($totalHilang > 0) $kondisiParts[] = "Hilang: {$totalHilang}";
                        echo implode(' | ', $kondisiParts);
                        ?>
                    </span>
                </div>
                <?php endif; ?>
                
                <div class="receipt-divider"></div>
                
                <!-- Penalty Section dengan Status Pembayaran yang Benar -->
                <?php if ($totalDenda > 0): ?>
                <div class="penalty-section">
                    <div class="penalty-title">
                        <span>📋 RINCIAN DENDA</span>
                    </div>
                    
                    <?php if ($isLate && $dendaTelat > 0): ?>
                    <div class="info-row">
                        <span class="info-label">Denda Keterlambatan</span>
                        <span class="info-value">Rp <?= number_format($dendaTelat, 0, ',', '.') ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">(<?= $lateDays ?> hari x Rp 5.000)</span>
                        <span class="info-value"></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($totalDamageFine > 0): ?>
                    <div class="info-row">
                        <span class="info-label">Denda Kerusakan/Hilang</span>
                        <span class="info-value">Rp <?= number_format($totalDamageFine, 0, ',', '.') ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="summary-row summary-total">
                        <span class="info-label">TOTAL DENDA</span>
                        <span class="info-value">Rp <?= number_format($totalDenda, 0, ',', '.') ?></span>
                    </div>
                    
                    <!-- Informasi Pembayaran -->
                    <?php if ($totalDibayar > 0): ?>
                    <div class="info-row">
                        <span class="info-label">Sudah Dibayar:</span>
                        <span class="info-value" style="color: #10b981;">Rp <?= number_format($totalDibayar, 0, ',', '.') ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Sisa Denda -->
                    <?php if ($sisaDenda > 0): ?>
                    <div class="info-row">
                        <span class="info-label">Sisa Denda:</span>
                        <span class="info-value" style="color: #dc2626; font-weight: bold;">Rp <?= number_format($sisaDenda, 0, ',', '.') ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Progress Bar Pembayaran -->
                    <?php if ($totalDenda > 0 && $totalDibayar > 0 && $sisaDenda > 0): ?>
                    <div class="progress-bar-mini">
                        <div class="progress-fill" style="width: <?= $percentPaid ?>%;"></div>
                    </div>
                    <div class="info-row">
                        <span class="info-label"></span>
                        <span class="info-value" style="font-size: 8px;"><?= $percentPaid ?>% lunas</span>
                    </div>
                    <?php endif; ?>
                    
                    <!-- STATUS PEMBAYARAN (DIPERBAIKI) -->
                    <div class="info-row" style="margin-top: 8px; padding-top: 6px; border-top: 1px dotted #f0c8a0;">
                        <span class="info-label">Status Pembayaran:</span>
                        <span class="info-value">
                            <span class="status-badge <?= $paymentStatusClass ?>">
                                <?= $paymentStatusIcon ?> <?= $paymentStatusText ?>
                            </span>
                        </span>
                    </div>
                    
                    <!-- Riwayat Pembayaran Ringkas -->
                    <?php if (!empty($paymentHistory)): ?>
                    <div class="payment-history-item">
                        <div class="info-label" style="margin-bottom: 4px;">Riwayat Pembayaran:</div>
                        <?php foreach (array_slice($paymentHistory, 0, 3) as $history): ?>
                        <div class="info-row" style="margin-bottom: 2px;">
                            <span style="font-size: 8px;"><?= date('d/m/Y H:i', strtotime($history->created_at)) ?></span>
                            <span style="font-size: 8px; color: #10b981;">+Rp <?= number_format($history->jumlah_dibayar, 0, ',', '.') ?></span>
                            <span style="font-size: 8px;"><?= ucfirst($history->metode_pembayaran) ?></span>
                        </div>
                        <?php endforeach; ?>
                        <?php if (count($paymentHistory) > 3): ?>
                        <div class="info-row">
                            <span></span>
                            <span style="font-size: 8px; color: #666;">+ <?= count($paymentHistory) - 3 ?> pembayaran lainnya</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <div class="info-row" style="background: #d1fae5; padding: 8px; border-radius: 4px; margin: 10px 0;">
                    <span class="info-label" style="color: #065f46;">✓</span>
                    <span class="info-value" style="color: #065f46;">TIDAK ADA DENDA</span>
                </div>
                <?php endif; ?>
                
                <div class="receipt-divider"></div>
                
                <!-- Petugas Info -->
                <div class="info-row">
                    <span class="info-label">Dikonfirmasi oleh:</span>
                    <span class="info-value"><?= $petugas_name ?? $user['name'] ?? 'Petugas' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Konfirmasi:</span>
                    <span class="info-value"><?= date('d/m/Y H:i:s') ?></span>
                </div>
                
                <div class="receipt-divider"></div>
                
                <!-- QR Code / Barcode -->
                <div class="qr-code">
                    <i>■ ■ ■ ■ ■ ■ ■ ■ ■ ■</i><br>
                    #<?= str_pad($return->id_pengembalian, 4, '0', STR_PAD_LEFT) ?>
                </div>
                
                <!-- Footer -->
                <div class="receipt-footer">
                    <p>Terima kasih telah mengembalikan alat tepat waktu</p>
                    <p>Barang yang sudah dikembalikan menjadi tanggung jawab petugas</p>
                    <p>Simpan struk ini sebagai bukti pengembalian</p>
                    <?php if ($paymentStatus != 'lunas' && $totalDenda > 0): ?>
                    <p style="color: #dc2626; margin-top: 4px;">*Sisa denda harap segera dilunasi*</p>
                    <?php endif; ?>
                    <p style="margin-top: 5px;">*Struk ini dicetak oleh sistem*</p>
                </div>
                
                <!-- Signature Lines -->
                <div class="signature">
                    <div class="signature-line">
                        <div class="line"></div>
                        <p>Peminjam</p>
                        <p style="font-size: 9px;">(<?= $return->nama_peminjam ?>)</p>
                    </div>
                    <div class="signature-line">
                        <div class="line"></div>
                        <p>Petugas</p>
                        <p style="font-size: 9px;">(<?= $petugas_name ?? $user['name'] ?? 'Petugas' ?>)</p>
                    </div>
                </div>
                
                <div class="watermark">
                    SISTEM PEMINJAMAN ALAT
                </div>
            </div>
        </div>
    </div>
    
    <div class="print-btn-container no-print">
        <button class="print-btn" onclick="window.print()">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                <path d="M6 9V3h12v6" />
                <rect x="6" y="18" width="12" height="4" rx="1" />
            </svg>
            Cetak Struk
        </button>
    </div>
    
    <script>
        window.onbeforeprint = function() {
            const btn = document.querySelector('.print-btn-container');
            if (btn) btn.style.display = 'none';
        };
        
        window.onafterprint = function() {
            const btn = document.querySelector('.print-btn-container');
            if (btn) btn.style.display = 'block';
        };
    </script>
</body>
</html>