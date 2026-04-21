<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pengembalian Alat - #<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?></title>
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
        
        /* Container untuk multiple receipt per halaman saat print */
        .receipt-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        /* Style Struk */
        .receipt {
            width: 80mm;
            max-width: 80mm;
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }
        
        /* Perforated edges */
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
        
        .receipt::before {
            top: 0;
        }
        
        .receipt::after {
            bottom: 0;
        }
        
        .receipt-content {
            padding: 12px 10px;
        }
        
        /* Header */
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
        
        /* Title */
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
        
        /* Info Row */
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
        
        /* Table */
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
        
        /* Kondisi badge dalam struk */
        .kondisi-text {
            font-size: 9px;
            display: inline-block;
            margin-left: 4px;
        }
        
        .kondisi-baik { color: #10b981; }
        .kondisi-rusak-ringan { color: #f59e0b; }
        .kondisi-rusak-berat { color: #ef4444; }
        .kondisi-hilang { color: #6b7280; }
        
        /* Summary */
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
        
        /* Penalty section */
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
        
        /* Footer */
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
        
        /* Print styles */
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
        
        /* Print button */
        .print-btn-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .print-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Segoe UI', system-ui;
        }
        
        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }
        
        /* Watermark untuk struk */
        .watermark {
            position: absolute;
            bottom: 30px;
            right: 10px;
            opacity: 0.1;
            font-size: 8px;
            transform: rotate(-15deg);
            pointer-events: none;
        }
        
        /* Status Badge */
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
        
        /* QR Code placeholder */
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
        
        /* Responsive */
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
    </style>
</head>
<body>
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
                    <span class="info-value">#<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">No. Peminjaman:</span>
                    <span class="info-value">#<?= str_pad($return['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Kembali:</span>
                    <span class="info-value"><?= date('d/m/Y H:i', strtotime($return['tanggal_dikembalikan'])) ?></span>
                </div>
                
                <div class="receipt-divider"></div>
                
                <!-- Borrower Info -->
                <div class="info-row">
                    <span class="info-label">Nama Peminjam:</span>
                    <span class="info-value"><?= $return['nama_peminjam'] ?></span>
                </div>
                <?php if (!empty($return['nisn'])): ?>
                <div class="info-row">
                    <span class="info-label">NISN/NIM:</span>
                    <span class="info-value"><?= $return['nisn'] ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($return['kelas'])): ?>
                <div class="info-row">
                    <span class="info-label">Kelas/Prodi:</span>
                    <span class="info-value"><?= $return['kelas'] ?></span>
                </div>
                <?php endif; ?>
                
                <div class="receipt-divider"></div>
                
                <!-- Loan Period -->
                <div class="info-row">
                    <span class="info-label">Tanggal Pinjam:</span>
                    <span class="info-value"><?= date('d/m/Y', strtotime($return['tanggal_pinjam'])) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jatuh Tempo:</span>
                    <span class="info-value"><?= date('d/m/Y', strtotime($return['tanggal_kembali'])) ?></span>
                </div>
                
                <!-- Late Status -->
                <?php 
                $isLate = false;
                $lateDays = 0;
                $dueDate = new DateTime($return['tanggal_kembali']);
                $returnDate = new DateTime($return['tanggal_dikembalikan']);
                if ($returnDate > $dueDate) {
                    $isLate = true;
                    $interval = $returnDate->diff($dueDate);
                    $lateDays = $interval->days;
                }
                ?>
                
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
                        $damagePenalty = 0;
                        
                        if (!empty($return['detail_pengembalian'])):
                            foreach ($return['detail_pengembalian'] as $detail):
                                $totalItems += $detail['jumlah'];
                                $totalBaik += $detail['kondisi_baik'] ?? 0;
                                $totalRusakRingan += $detail['kondisi_rusak_ringan'] ?? 0;
                                $totalRusakBerat += $detail['kondisi_rusak_berat'] ?? 0;
                                $totalHilang += $detail['kondisi_hilang'] ?? 0;
                                $damagePenalty += $detail['denda_kerusakan'] ?? 0;
                                
                                // Tentukan kondisi dominan untuk ditampilkan
                                $kondisiText = '';
                                $kondisiClass = '';
                                $jumlahKondisi = 0;
                                
                                if (($detail['kondisi_baik'] ?? 0) > 0) {
                                    $kondisiText = 'Baik';
                                    $kondisiClass = 'kondisi-baik';
                                    $jumlahKondisi = $detail['kondisi_baik'];
                                } elseif (($detail['kondisi_rusak_ringan'] ?? 0) > 0) {
                                    $kondisiText = 'Rusak Ringan';
                                    $kondisiClass = 'kondisi-rusak-ringan';
                                    $jumlahKondisi = $detail['kondisi_rusak_ringan'];
                                } elseif (($detail['kondisi_rusak_berat'] ?? 0) > 0) {
                                    $kondisiText = 'Rusak Berat';
                                    $kondisiClass = 'kondisi-rusak-berat';
                                    $jumlahKondisi = $detail['kondisi_rusak_berat'];
                                } elseif (($detail['kondisi_hilang'] ?? 0) > 0) {
                                    $kondisiText = 'Hilang';
                                    $kondisiClass = 'kondisi-hilang';
                                    $jumlahKondisi = $detail['kondisi_hilang'];
                                } else {
                                    $kondisiText = '-';
                                }
                                
                                // Jika ada lebih dari satu kondisi, tampilkan ringkasan
                                $hasMultipleConditions = ($detail['kondisi_baik'] ?? 0) > 0 && 
                                                         (($detail['kondisi_rusak_ringan'] ?? 0) > 0 || 
                                                          ($detail['kondisi_rusak_berat'] ?? 0) > 0 || 
                                                          ($detail['kondisi_hilang'] ?? 0) > 0);
                        ?>
                         <tr>
                            <td><?= $detail['nama_alat'] ?></td>
                            <td style="text-align: center;"><?= $detail['jumlah'] ?>x</td>
                            <td style="text-align: right;">
                                <?php if ($hasMultipleConditions): ?>
                                    <span class="kondisi-text">
                                        <?php 
                                        $conds = [];
                                        if (($detail['kondisi_baik'] ?? 0) > 0) $conds[] = "Baik:{$detail['kondisi_baik']}";
                                        if (($detail['kondisi_rusak_ringan'] ?? 0) > 0) $conds[] = "RR:{$detail['kondisi_rusak_ringan']}";
                                        if (($detail['kondisi_rusak_berat'] ?? 0) > 0) $conds[] = "RB:{$detail['kondisi_rusak_berat']}";
                                        if (($detail['kondisi_hilang'] ?? 0) > 0) $conds[] = "Hilang:{$detail['kondisi_hilang']}";
                                        echo implode(' ', $conds);
                                        ?>
                                    </span>
                                <?php else: ?>
                                    <span class="kondisi-text <?= $kondisiClass ?>">
                                        <?= $kondisiText ?>
                                        <?php if ($jumlahKondisi > 1 && $kondisiText != '-'): ?>
                                            (<?= $jumlahKondisi ?>)
                                        <?php endif; ?>
                                    </span>
                                <?php endif; ?>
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
                        if ($totalRusakRingan > 0) $kondisiParts[] = "RR: {$totalRusakRingan}";
                        if ($totalRusakBerat > 0) $kondisiParts[] = "RB: {$totalRusakBerat}";
                        if ($totalHilang > 0) $kondisiParts[] = "Hilang: {$totalHilang}";
                        echo implode(' | ', $kondisiParts);
                        ?>
                    </span>
                </div>
                <?php endif; ?>
                
                <div class="receipt-divider"></div>
                
                <!-- Penalty Section -->
<?php if (($return['total_denda'] ?? 0) > 0): ?>
<div class="penalty-section">
    <div class="penalty-title">
        <span>📋 RINCIAN DENDA</span>
    </div>
    <?php if ($isLate && ($return['denda_telat'] ?? 0) > 0): ?>
    <div class="info-row">
        <span class="info-label">Denda Keterlambatan</span>
        <span class="info-value">Rp <?= number_format($return['denda_telat'], 0, ',', '.') ?></span>
    </div>
    <div class="info-row">
        <span class="info-label">(<?= $lateDays ?> hari x Rp 5.000)</span>
        <span class="info-value"></span>
    </div>
    <?php endif; ?>
    
    <?php if ($damagePenalty > 0): ?>
    <div class="info-row">
        <span class="info-label">Denda Kerusakan/Hilang</span>
        <span class="info-value">Rp <?= number_format($damagePenalty, 0, ',', '.') ?></span>
    </div>
    <?php 
    // Tampilkan rincian per alat jika ada denda kerusakan
    if (!empty($return['detail_pengembalian'])):
        foreach ($return['detail_pengembalian'] as $detail):
            if (($detail['denda_kerusakan'] ?? 0) > 0):
    ?>
    <div class="info-row" style="margin-left: 10px;">
        <span class="info-label" style="font-size: 9px;">- <?= $detail['nama_alat'] ?></span>
        <span class="info-value" style="font-size: 9px;">Rp <?= number_format($detail['denda_kerusakan'], 0, ',', '.') ?></span>
    </div>
    <?php 
            endif;
        endforeach;
    endif;
    endif; 
    ?>
    
    <div class="summary-row summary-total">
        <span class="info-label">TOTAL DENDA</span>
        <span class="info-value">Rp <?= number_format($return['total_denda'], 0, ',', '.') ?></span>
    </div>
    
    <div class="info-row" style="margin-top: 8px;">
        <span class="info-label">Status Pembayaran:</span>
        <span class="info-value">
            <?php 
            // Gunakan status_pembayaran dari database
            $status_pembayaran = $return['status_pembayaran'] ?? 'belum_dibayar';
            if ($status_pembayaran == 'lunas'): 
            ?>
                <span style="color: #10b981;">✓ LUNAS</span>
            <?php elseif ($status_pembayaran == 'sebagian'): ?>
                <span style="color: #f59e0b;">⚠ SEBAGIAN</span>
                <small style="display: block; font-size: 8px;">
                    Sisa: Rp <?= number_format(($return['total_denda'] - ($return['total_dibayar'] ?? 0)), 0, ',', '.') ?>
                </small>
            <?php else: ?>
                <span style="color: #ef4444;">✗ BELUM LUNAS</span>
            <?php endif; ?>
        </span>
    </div>
</div>
<?php else: ?>
<div class="info-row" style="background: #d1fae5; padding: 8px; border-radius: 4px; margin: 10px 0;">
    <span class="info-label" style="color: #065f46;">✓</span>
    <span class="info-value" style="color: #065f46;">TIDAK ADA DENDA</span>
</div>
<?php endif; ?>
                <div class="receipt-divider"></div>
                
                <!-- Admin Info -->
                <div class="info-row">
                    <span class="info-label">Dikelola oleh:</span>
                    <span class="info-value"><?= $admin_name ?? $user['name'] ?? 'Administrator' ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Input:</span>
                    <span class="info-value"><?= date('d/m/Y H:i:s') ?></span>
                </div>
                
                <div class="receipt-divider"></div>
                
                <!-- QR Code / Barcode Placeholder -->
                <div class="qr-code">
                    <i>■ ■ ■ ■ ■ ■ ■ ■ ■ ■</i><br>
                    #<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?>
                </div>
                
                <!-- Footer -->
                <div class="receipt-footer">
                    <p>Terima kasih telah mengembalikan alat tepat waktu</p>
                    <p>Barang yang sudah dikembalikan menjadi tanggung jawab petugas</p>
                    <p>Simpan struk ini sebagai bukti pengembalian</p>
                    <p style="margin-top: 5px;">*Struk ini dicetak oleh sistem*</p>
                </div>
                
                <!-- Signature Lines -->
                <div class="signature">
                    <div class="signature-line">
                        <div class="line"></div>
                        <p>Peminjam</p>
                        <p style="font-size: 9px;">(<?= $return['nama_peminjam'] ?>)</p>
                    </div>
                    <div class="signature-line">
                        <div class="line"></div>
                        <p>Administrator</p>
                        <p style="font-size: 9px;">(<?= $admin_name ?? $user['name'] ?? 'Administrator' ?>)</p>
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
        // Auto print after page loads (optional)
        // Uncomment if you want auto print
        // window.onload = function() {
        //     setTimeout(function() {
        //         window.print();
        //     }, 500);
        // };
        
        // Prevent print button from being printed
        window.onbeforeprint = function() {
            document.querySelector('.print-btn-container').style.display = 'none';
        };
        
        window.onafterprint = function() {
            document.querySelector('.print-btn-container').style.display = 'block';
        };
    </script>
</body>
</html>