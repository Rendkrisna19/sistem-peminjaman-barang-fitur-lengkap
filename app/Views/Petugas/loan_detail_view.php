<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Sistem Peminjaman Alat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f3e8ff',
                            100: '#e9d5ff',
                            200: '#d8b4fe',
                            300: '#c084fc',
                            400: '#a855f7',
                            500: '#9333ea',
                            600: '#7e22ce',
                            700: '#6b21a8',
                            800: '#5b21b6',
                            900: '#4c1d95',
                        },
                        background: '#f4f2f8'
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: theme('colors.background'); }
        
        /* Sidebar transition */
        #sidebar { transition: width 0.3s ease, transform 0.3s ease; }
        .sidebar-expanded { width: 280px; }
        .sidebar-collapsed { width: 80px; }
        
        /* Hide text on collapsed sidebar */
        .sidebar-collapsed .nav-text, .sidebar-collapsed .user-info, .sidebar-collapsed .logout-text { display: none; }
        .sidebar-collapsed .nav-link { justify-content: center; padding: 0.75rem; }
        .sidebar-collapsed .nav-link i { margin-right: 0; font-size: 1.25rem; }
        
        /* Tooltip behavior for collapsed sidebar */
        .sidebar-collapsed .nav-link[data-tooltip]:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 100%;
            background: #1f2937;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-left: 12px;
            white-space: nowrap;
            z-index: 1050;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Main content transition */
        #mainContent { transition: margin-left 0.3s ease; }
        .content-expanded { margin-left: 280px; }
        .content-collapsed { margin-left: 80px; }
        
        @media (max-width: 1024px) {
            .content-expanded, .content-collapsed { margin-left: 0; }
            #sidebar { transform: translateX(-100%); }
            #sidebar.mobile-open { transform: translateX(0); }
        }

        /* Loading Spinner */
        .loader-spinner { border: 4px solid #e5e7eb; border-top: 4px solid #7e22ce; border-radius: 50%; width: 48px; height: 48px; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body class="text-gray-700 antialiased overflow-x-hidden">

    <div id="loadingOverlay" class="fixed inset-0 bg-white/80 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="flex flex-col items-center gap-3 bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
            <div class="loader-spinner"></div>
            <p class="text-primary-700 font-bold text-sm animate-pulse">Memproses permintaan...</p>
        </div>
    </div>

    <div class="lg:hidden fixed top-0 w-full bg-white shadow-sm z-40 flex items-center justify-between p-4 border-b border-gray-100">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded bg-primary-100 text-primary-700 flex items-center justify-center font-bold">
                <?= isset($user['name']) ? strtoupper(substr($user['name'], 0, 1)) : 'P' ?>
            </div>
            <span class="font-semibold text-gray-800">Panel Petugas</span>
        </div>
        <button id="mobileMenuBtn" class="text-gray-600 hover:text-primary-600 focus:outline-none w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center border border-gray-200 transition-colors">
            <i class="fas fa-bars text-lg"></i>
        </button>
    </div>

    <div id="sidebarOverlay" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40 hidden lg:hidden backdrop-blur-sm transition-opacity"></div>

    <aside id="sidebar" class="sidebar-expanded fixed top-0 left-0 h-screen bg-white shadow-[4px_0_24px_rgba(0,0,0,0.02)] border-r border-primary-50 z-50 flex flex-col pt-16 lg:pt-0">
        <button id="toggleSidebarBtn" class="hidden lg:flex absolute -right-4 top-8 w-8 h-8 bg-primary-600 text-white rounded-full items-center justify-center shadow-lg hover:bg-primary-700 hover:scale-110 transition-transform">
            <i class="fas fa-chevron-left text-sm"></i>
        </button>

        <div class="px-6 pb-6 border-b border-gray-100 flex items-center gap-4 mt-4 lg:mt-6">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white font-bold text-xl shadow-md shrink-0">
                <?= isset($user['name']) ? strtoupper(substr($user['name'], 0, 1)) : 'P' ?>
            </div>
            <div class="user-info flex-1 overflow-hidden">
                <h3 class="text-gray-800 font-semibold truncate"><?= $user['name'] ?? 'Petugas' ?></h3>
                <p class="text-primary-500 text-xs font-medium truncate">Petugas Peminjaman</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-2">
            <a href="<?= base_url('petugas/home') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Dashboard">
                <i class="fas fa-home w-6 text-lg mr-3 group-hover:-translate-y-1 transition-transform text-center"></i>
                <span class="nav-text font-medium">Dashboard</span>
            </a>
            <a href="<?= base_url('petugas/tools') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Alat Tersedia">
                <i class="fas fa-tools w-6 text-lg mr-3 group-hover:-translate-y-1 transition-transform text-center"></i>
                <span class="nav-text font-medium">Alat Tersedia</span>
            </a>
            <a href="<?= base_url('petugas/loans') ?>" class="nav-link flex items-center px-4 py-3 bg-primary-50 text-primary-700 rounded-xl font-semibold border-l-4 border-primary-600 shadow-sm group relative" data-tooltip="Peminjaman">
                <i class="fas fa-hand-holding w-6 text-lg mr-3 text-center"></i>
                <span class="nav-text">Konfirmasi Peminjaman</span>
            </a>
            <a href="<?= base_url('petugas/returns') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Pengembalian">
                <i class="fas fa-undo-alt w-6 text-lg mr-3 group-hover:-translate-y-1 transition-transform text-center"></i>
                <span class="nav-text font-medium">Pengembalian</span>
            </a>
            <a href="<?= base_url('petugas/reports') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Laporan">
                <i class="fas fa-chart-bar w-6 text-lg mr-3 group-hover:-translate-y-1 transition-transform text-center"></i>
                <span class="nav-text font-medium">Laporan</span>
            </a>
        </nav>

        <div class="p-5 border-t border-gray-100">
            <a href="<?= base_url('logout') ?>" id="btnLogout" class="flex items-center justify-center px-4 py-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-colors shadow-sm w-full" data-tooltip="Keluar">
                <i class="fas fa-sign-out-alt text-lg"></i>
                <span class="logout-text ml-2 font-semibold">Keluar</span>
            </a>
        </div>
    </aside>

    <main id="mainContent" class="content-expanded min-h-screen p-4 pt-24 lg:pt-8 lg:p-8">
        
        <div class="bg-white rounded-2xl p-6 mb-6 shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4" data-aos="fade-down">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center shadow-inner">
                        <i class="fas fa-info-circle"></i>
                    </span>
                    Detail Peminjaman
                </h1>
                <p class="text-gray-500 text-sm mt-1 ml-13">Informasi lengkap peminjaman alat <strong>#<?= str_pad($loan->id_peminjaman ?? 0, 4, '0', STR_PAD_LEFT) ?></strong></p>
            </div>
            <div class="flex items-center w-full md:w-auto">
                <a href="<?= base_url('petugas/loans') ?>" class="w-full md:w-auto flex justify-center items-center gap-2 bg-white border-2 border-gray-200 text-gray-700 hover:bg-gray-50 hover:border-gray-300 px-5 py-2.5 rounded-xl font-medium transition-colors shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl shadow-sm mb-6 flex justify-between items-center alert-box" data-aos="zoom-in">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5"><i class="fas fa-check-circle text-xl text-green-600"></i></div>
                    <div>
                        <strong class="block text-green-800 font-semibold mb-0.5">Berhasil!</strong>
                        <span class="text-sm font-medium"><?= session()->getFlashdata('success') ?></span>
                    </div>
                </div>
                <button class="text-green-600 hover:text-green-800 close-alert bg-green-100 hover:bg-green-200 rounded-lg p-2 transition-colors"><i class="fas fa-times"></i></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl shadow-sm mb-6 flex justify-between items-center alert-box" data-aos="zoom-in">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5"><i class="fas fa-exclamation-circle text-xl text-red-600"></i></div>
                    <div>
                        <strong class="block text-red-800 font-semibold mb-0.5">Perhatian!</strong>
                        <span class="text-sm font-medium"><?= session()->getFlashdata('error') ?></span>
                    </div>
                </div>
                <button class="text-red-600 hover:text-red-800 close-alert bg-red-100 hover:bg-red-200 rounded-lg p-2 transition-colors"><i class="fas fa-times"></i></button>
            </div>
        <?php endif; ?>

        <?php if ($loan): ?>

            <?php 
            $is_overdue = false;
            $daysLate = 0;
            $fine = 0;
            
            if (($loan->status ?? '') == 'dipinjam' && isset($loan->tanggal_kembali)) {
                $return_date = new DateTime($loan->tanggal_kembali);
                $today = new DateTime();
                if ($today > $return_date) {
                    $is_overdue = true;
                    $diff = $today->diff($return_date);
                    $daysLate = $diff->days;
                    $fine = $daysLate * 5000;
                }
            }
            ?>
            
            <?php if ($is_overdue): ?>
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6 mb-6 flex flex-col sm:flex-row items-center sm:items-start gap-5 shadow-sm animate-pulse" data-aos="fade-up">
                <div class="w-14 h-14 bg-red-500 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg shadow-red-200 shrink-0">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="text-center sm:text-left">
                    <h4 class="text-red-600 font-bold text-lg mb-1">Peminjaman Terlambat!</h4>
                    <p class="text-red-800/80 text-sm">Tanggal pengembalian telah lewat <strong><?= $daysLate ?> hari</strong>. Harap segera hubungi peminjam untuk proses pengembalian dan pengenaan denda.</p>
                </div>
            </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up">
                        
                        <?php 
                        $badgeColor = 'bg-gray-100 text-gray-700'; $iconStat = 'fa-circle';
                        switch($loan->status ?? '') {
                            case 'menunggu': $badgeColor = 'bg-orange-100 text-orange-700 border border-orange-200'; $iconStat = 'fa-clock'; break;
                            case 'disetujui': $badgeColor = 'bg-blue-100 text-blue-700 border border-blue-200'; $iconStat = 'fa-check-circle'; break;
                            case 'dipinjam': $badgeColor = 'bg-green-100 text-green-700 border border-green-200'; $iconStat = 'fa-hand-holding'; break;
                            case 'selesai': $badgeColor = 'bg-gray-100 text-gray-700 border border-gray-200'; $iconStat = 'fa-check-double'; break;
                            case 'ditolak': $badgeColor = 'bg-red-100 text-red-700 border border-red-200'; $iconStat = 'fa-times-circle'; break;
                        }
                        ?>

                        <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-file-invoice text-primary-500"></i> Informasi Pengajuan
                            </h3>
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 <?= $badgeColor ?>">
                                <i class="fas <?= $iconStat ?>"></i> <?= ucfirst($loan->status ?? 'Unknown') ?>
                            </span>
                        </div>
                        
                        <div class="p-6">
                            <div class="bg-primary-50/50 rounded-xl p-5 border border-primary-100/50 mb-6">
                                <h4 class="text-primary-800 font-semibold text-sm mb-4 flex items-center gap-2">
                                    <i class="fas fa-user-circle"></i> Data Peminjam
                                </h4>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1 font-medium">Nama Lengkap</p>
                                        <p class="font-bold text-gray-800"><?= htmlspecialchars($loan->nama_peminjam ?? '-') ?></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1 font-medium">NISN / NIP</p>
                                        <p class="font-medium text-gray-800"><?= htmlspecialchars($loan->nisn ?? '-') ?></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1 font-medium">Username/Email</p>
                                        <p class="font-medium text-gray-800 truncate" title="<?= htmlspecialchars($loan->username ?? '-') ?>"><?= htmlspecialchars($loan->username ?? '-') ?></p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-4">
                                    <div class="flex items-start gap-4 pb-4 border-b border-gray-100">
                                        <div class="w-10 h-10 rounded-lg bg-green-50 text-green-500 flex items-center justify-center shrink-0">
                                            <i class="fas fa-calendar-alt"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-0.5">Tanggal Pinjam</p>
                                            <p class="font-bold text-gray-800"><?= isset($loan->tanggal_pinjam) ? date('d M Y, H:i', strtotime($loan->tanggal_pinjam)) : '-' ?></p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-4">
                                        <div class="w-10 h-10 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-0.5">Jatuh Tempo</p>
                                            <div class="flex items-center gap-2">
                                                <p class="font-bold text-gray-800"><?= isset($loan->tanggal_kembali) ? date('d M Y', strtotime($loan->tanggal_kembali)) : '-' ?></p>
                                                <?php if ($is_overdue): ?>
                                                    <span class="bg-red-100 text-red-600 text-[10px] font-bold px-2 py-0.5 rounded-full">TELAT</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 flex flex-col justify-center">
                                        <p class="text-xs text-gray-500 font-medium mb-1">Total Alat</p>
                                        <p class="text-2xl font-bold text-primary-600"><?= $loan->total_items ?? 0 ?> <span class="text-sm font-medium text-gray-500">Item</span></p>
                                    </div>
                                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 flex flex-col justify-center">
                                        <p class="text-xs text-gray-500 font-medium mb-1">Durasi</p>
                                        <?php 
                                            $durasiText = '-';
                                            if (isset($loan->tanggal_pinjam) && isset($loan->tanggal_kembali)) {
                                                $start = new DateTime($loan->tanggal_pinjam);
                                                $end = new DateTime($loan->tanggal_kembali);
                                                $durasiText = $start->diff($end)->days . ' Hari';
                                            }
                                        ?>
                                        <p class="text-xl font-bold text-gray-800"><?= $durasiText ?></p>
                                    </div>
                                    <?php if ($is_overdue): ?>
                                    <div class="col-span-2 bg-red-50 rounded-xl p-3 border border-red-100 flex justify-between items-center">
                                        <span class="text-xs font-bold text-red-600 uppercase">Estimasi Denda</span>
                                        <span class="font-bold text-red-700">Rp <?= number_format($fine, 0, ',', '.') ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if (!empty($loan->keterangan)): ?>
                            <div class="mt-6 bg-yellow-50/50 rounded-xl p-4 border border-yellow-100/50 border-l-4 border-l-yellow-400">
                                <h4 class="text-yellow-800 font-semibold text-sm mb-2 flex items-center gap-2">
                                    <i class="fas fa-sticky-note"></i> Catatan Peminjaman
                                </h4>
                                <p class="text-sm text-gray-700 leading-relaxed italic"><?= nl2br(htmlspecialchars($loan->keterangan)) ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                        <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-boxes text-primary-500"></i> Rincian Alat Dipinjam
                            </h3>
                        </div>
                        <div class="p-0 overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-gray-50 text-gray-600 font-medium border-b border-gray-200">
                                    <tr>
                                        <th class="px-6 py-3">No</th>
                                        <th class="px-6 py-3">Nama Alat</th>
                                        <th class="px-6 py-3">Kategori</th>
                                        <th class="px-6 py-3">Kondisi</th>
                                        <th class="px-6 py-3 text-center">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php if (!empty($loan->details)): ?>
                                        <?php $no = 1; $total_qty = 0; foreach ($loan->details as $detail): ?>
                                        <?php $total_qty += $detail->jumlah ?? 0; ?>
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 font-medium text-gray-500"><?= $no++ ?></td>
                                            <td class="px-6 py-4 font-bold text-gray-800"><?= htmlspecialchars($detail->nama_alat ?? '-') ?></td>
                                            <td class="px-6 py-4">
                                                <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded text-xs font-medium"><?= htmlspecialchars($detail->nama_kategori ?? '-') ?></span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <?php
                                                    $k_class = 'bg-green-50 text-green-600'; $k_text = 'Baik';
                                                    switch($detail->kondisi ?? 'baik') {
                                                        case 'rusak_ringan': $k_class = 'bg-yellow-50 text-yellow-600'; $k_text = 'Rusak Ringan'; break;
                                                        case 'rusak_berat': $k_class = 'bg-red-50 text-red-600'; $k_text = 'Rusak Berat'; break;
                                                        case 'hilang': $k_class = 'bg-gray-100 text-gray-600'; $k_text = 'Hilang'; break;
                                                    }
                                                ?>
                                                <span class="<?= $k_class ?> px-2 py-1 rounded-full text-xs font-bold"><?= $k_text ?></span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-primary-50 text-primary-700 font-bold"><?= $detail->jumlah ?? 0 ?></span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                                <i class="fas fa-box-open text-2xl mb-2 text-gray-300"></i>
                                                <p>Tidak ada rincian alat ditemukan.</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <?php if (!empty($loan->details)): ?>
                                <tfoot class="bg-gray-50 border-t border-gray-200">
                                    <tr>
                                        <td colspan="4" class="px-6 py-3 text-right font-bold text-gray-700">Total Keseluruhan:</td>
                                        <td class="px-6 py-3 text-center font-bold text-primary-600 text-lg"><?= $total_qty ?? 0 ?></td>
                                    </tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                        <div class="bg-primary-600 px-6 py-4 border-b border-primary-700">
                            <h3 class="font-bold text-white flex items-center gap-2">
                                <i class="fas fa-bolt"></i> Panel Aksi
                            </h3>
                        </div>
                        <div class="p-6">
                            <?php if (($loan->status ?? '') == 'menunggu'): ?>
                                <p class="text-sm text-gray-600 mb-4 font-medium text-center">Tentukan keputusan untuk pengajuan ini:</p>
                                <div class="space-y-3">
                                    <a href="<?= base_url('petugas/loans/approve/' . $loan->id_peminjaman) ?>" class="btn-approve block w-full bg-green-500 hover:bg-green-600 text-white text-center py-3 rounded-xl font-semibold shadow-sm transition-all hover:-translate-y-1">
                                        <i class="fas fa-check-circle mr-2"></i> Setujui Peminjaman
                                    </a>
                                    <a href="<?= base_url('petugas/loans/reject/' . $loan->id_peminjaman) ?>" class="btn-reject block w-full bg-red-50 hover:bg-red-100 text-red-600 text-center py-3 rounded-xl font-semibold transition-colors">
                                        <i class="fas fa-times-circle mr-2"></i> Tolak Pengajuan
                                    </a>
                                </div>
                            
                            <?php elseif (($loan->status ?? '') == 'disetujui'): ?>
                                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-4 text-center">
                                    <i class="fas fa-check-circle text-blue-500 text-2xl mb-2"></i>
                                    <p class="text-xs text-blue-800 font-medium">Pengajuan telah disetujui. Serahkan alat secara fisik ke peminjam, lalu klik tombol di bawah.</p>
                                </div>
                                <div class="space-y-3">
                                    <a href="<?= base_url('petugas/loans/process/' . $loan->id_peminjaman) ?>" class="btn-process block w-full bg-primary-600 hover:bg-primary-700 text-white text-center py-3 rounded-xl font-semibold shadow-sm transition-all hover:-translate-y-1">
                                        <i class="fas fa-hand-holding mr-2"></i> Proses Serah Terima
                                    </a>
                                    <a href="<?= base_url('petugas/loans/cancel/' . $loan->id_peminjaman) ?>" class="btn-cancel block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-center py-3 rounded-xl font-semibold transition-colors">
                                        <i class="fas fa-ban mr-2"></i> Batalkan Transaksi
                                    </a>
                                </div>

                            <?php elseif (($loan->status ?? '') == 'dipinjam'): ?>
                                <div class="bg-green-50 border border-green-100 rounded-xl p-4 mb-4 text-center">
                                    <i class="fas fa-box-open text-green-500 text-2xl mb-2"></i>
                                    <p class="text-xs text-green-800 font-medium">Alat sedang dibawa peminjam. Lakukan proses pengembalian jika barang sudah dikembalikan fisik.</p>
                                </div>
                                <a href="<?= base_url('petugas/returns/create?loan_id=' . $loan->id_peminjaman) ?>" class="block w-full bg-orange-500 hover:bg-orange-600 text-white text-center py-3 rounded-xl font-semibold shadow-sm transition-all hover:-translate-y-1">
                                    <i class="fas fa-undo-alt mr-2"></i> Proses Pengembalian
                                </a>

                            <?php elseif (($loan->status ?? '') == 'selesai'): ?>
                                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-4 text-center">
                                    <i class="fas fa-check-double text-gray-400 text-2xl mb-2"></i>
                                    <p class="text-xs text-gray-600 font-medium">Transaksi telah selesai dengan baik.</p>
                                </div>
                                <a href="<?= base_url('petugas/returns/print/' . $loan->id_peminjaman) ?>" target="_blank" class="block w-full bg-white border-2 border-gray-200 hover:border-primary-500 hover:text-primary-600 text-gray-700 text-center py-3 rounded-xl font-semibold transition-colors">
                                    <i class="fas fa-print mr-2"></i> Cetak Bukti Selesai
                                </a>
                            
                            <?php elseif (($loan->status ?? '') == 'ditolak'): ?>
                                <div class="bg-red-50 border border-red-100 rounded-xl p-4 text-center">
                                    <i class="fas fa-times-circle text-red-400 text-3xl mb-2"></i>
                                    <p class="text-sm font-bold text-red-700 mb-1">Pengajuan Ditolak</p>
                                    <p class="text-xs text-red-600">Tidak ada aksi lanjutan yang bisa dilakukan.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                        <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-history text-primary-500"></i> Riwayat Transaksi
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="relative pl-6 border-l-2 border-gray-200 space-y-6">
                                
                                <?php if (!empty($loan->created_at)): ?>
                                <div class="relative">
                                    <div class="absolute -left-[33px] top-1 w-4 h-4 bg-gray-300 rounded-full ring-4 ring-white"></div>
                                    <div class="text-xs font-semibold text-gray-500 mb-1"><?= date('d M Y, H:i', strtotime($loan->created_at)) ?></div>
                                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                                        <p class="font-bold text-gray-800 text-sm">Pengajuan Dibuat</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Siswa mengajukan permohonan</p>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if (!empty($loan->tanggal_pinjam)): ?>
                                <div class="relative">
                                    <div class="absolute -left-[33px] top-1 w-4 h-4 bg-blue-400 rounded-full ring-4 ring-white"></div>
                                    <div class="text-xs font-semibold text-gray-500 mb-1"><?= date('d M Y, H:i', strtotime($loan->tanggal_pinjam)) ?></div>
                                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-100">
                                        <p class="font-bold text-blue-800 text-sm">Disetujui & Dipinjamkan</p>
                                        <p class="text-xs text-blue-600 mt-0.5">Alat telah diberikan ke peminjam</p>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if (!empty($loan->tanggal_kembali) && ($loan->status ?? '') == 'selesai'): ?>
                                <div class="relative">
                                    <div class="absolute -left-[33px] top-1 w-4 h-4 bg-green-500 rounded-full ring-4 ring-white"></div>
                                    <div class="text-xs font-semibold text-gray-500 mb-1"><?= date('d M Y, H:i', strtotime($loan->tanggal_kembali)) ?></div>
                                    <div class="bg-green-50 p-3 rounded-lg border border-green-100">
                                        <p class="font-bold text-green-800 text-sm">Transaksi Selesai</p>
                                        <p class="text-xs text-green-600 mt-0.5">Alat dikembalikan dengan aman</p>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if (($loan->status ?? '') == 'ditolak'): ?>
                                <div class="relative">
                                    <div class="absolute -left-[33px] top-1 w-4 h-4 bg-red-500 rounded-full ring-4 ring-white"></div>
                                    <div class="text-xs font-semibold text-gray-500 mb-1"><?= date('d M Y, H:i', strtotime($loan->updated_at ?? $loan->created_at)) ?></div>
                                    <div class="bg-red-50 p-3 rounded-lg border border-red-100">
                                        <p class="font-bold text-red-800 text-sm">Ditolak</p>
                                        <p class="text-xs text-red-600 mt-0.5">Pengajuan dibatalkan</p>
                                    </div>
                                </div>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center" data-aos="fade-up">
                <div class="w-24 h-24 bg-red-50 rounded-full flex items-center justify-center text-red-500 text-4xl mx-auto mb-6">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Data Tidak Ditemukan</h3>
                <p class="text-gray-500 mb-8 max-w-md mx-auto">Peminjaman yang Anda cari mungkin telah dihapus atau ID yang dimasukkan tidak valid.</p>
                <a href="<?= base_url('petugas/loans') ?>" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-xl font-medium transition-colors">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Peminjaman
                </a>
            </div>
        <?php endif; ?>
        
        <footer class="border-t border-gray-200 pt-6 pb-2 mt-8 text-center flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-gray-500 font-medium">Sistem Peminjaman Alat &copy; <?= date('Y') ?></p>
            <div class="flex items-center gap-4 text-xs font-medium text-gray-500">
                <span class="flex items-center gap-1.5"><i class="fas fa-hashtag text-primary-400"></i> ID: <?= str_pad($loan->id_peminjaman ?? 0, 4, '0', STR_PAD_LEFT) ?></span>
                <span class="flex items-center gap-1.5"><i class="fas fa-sync text-primary-500"></i> <span id="currentTime"><?= date('H:i:s') ?></span></span>
            </div>
        </footer>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({ duration: 600, once: true, offset: 50 });

            // --- Sidebar Toggle Logic ---
            const sidebar = $('#sidebar');
            const mainContent = $('#mainContent');
            const toggleBtn = $('#toggleSidebarBtn');
            const toggleIcon = toggleBtn.find('i');
            const mobileBtn = $('#mobileMenuBtn');
            const overlay = $('#sidebarOverlay');
            
            let isCollapsed = localStorage.getItem('sidebarState') === 'collapsed';
            if (isCollapsed && window.innerWidth >= 1024) applyCollapsed();

            function applyCollapsed() {
                sidebar.removeClass('sidebar-expanded').addClass('sidebar-collapsed');
                mainContent.removeClass('content-expanded').addClass('content-collapsed');
                toggleIcon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
            }

            function applyExpanded() {
                sidebar.removeClass('sidebar-collapsed').addClass('sidebar-expanded');
                mainContent.removeClass('content-collapsed').addClass('content-expanded');
                toggleIcon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
            }

            toggleBtn.click(function() {
                if (sidebar.hasClass('sidebar-expanded')) {
                    applyCollapsed();
                    localStorage.setItem('sidebarState', 'collapsed');
                } else {
                    applyExpanded();
                    localStorage.setItem('sidebarState', 'expanded');
                }
            });

            mobileBtn.click(function() {
                sidebar.addClass('mobile-open');
                overlay.removeClass('hidden');
                setTimeout(() => overlay.removeClass('opacity-0'), 10);
            });

            overlay.click(function() {
                sidebar.removeClass('mobile-open');
                overlay.addClass('opacity-0');
                setTimeout(() => overlay.addClass('hidden'), 300);
            });

            // Auto Close Alerts
            $('.close-alert').click(function() { $(this).parent('.alert-box').slideUp(300); });
            setTimeout(() => { $('.alert-box').slideUp(500); }, 4000);

            // Live Time
            setInterval(() => {
                $('#currentTime').text(new Date().toLocaleTimeString('id-ID', { hour12: false }));
            }, 1000);

            // Hide Loading Overlay automatically on page load finish
            $('#loadingOverlay').addClass('hidden').removeClass('flex');

            // SweetAlert Confirmations
            function fireAlert(title, text, icon, confirmText, confirmColor, href) {
                Swal.fire({
                    title: title,
                    text: text,
                    icon: icon,
                    showCancelButton: true,
                    confirmButtonColor: confirmColor,
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: confirmText,
                    cancelButtonText: 'Batal',
                    customClass: { popup: 'rounded-2xl font-sans' }
                }).then(result => {
                    if (result.isConfirmed) {
                        $('#loadingOverlay').removeClass('hidden').addClass('flex');
                        window.location.href = href;
                    }
                });
            }

            $('.btn-approve').click(function(e) {
                e.preventDefault();
                fireAlert('Setujui Peminjaman?', 'Siswa akan mendapat notifikasi untuk mengambil alat.', 'question', '<i class="fas fa-check mr-1"></i> Ya, Setujui', '#10b981', $(this).attr('href'));
            });

            $('.btn-reject').click(function(e) {
                e.preventDefault();
                fireAlert('Tolak Pengajuan?', 'Peminjaman ini akan dibatalkan secara permanen.', 'warning', '<i class="fas fa-times mr-1"></i> Ya, Tolak', '#ef4444', $(this).attr('href'));
            });

            $('.btn-process').click(function(e) {
                e.preventDefault();
                fireAlert('Proses Peminjaman?', 'Pastikan fisik alat telah diserahkan ke peminjam.', 'info', '<i class="fas fa-hand-holding mr-1"></i> Serahkan', '#7e22ce', $(this).attr('href'));
            });

            $('.btn-cancel').click(function(e) {
                e.preventDefault();
                fireAlert('Batalkan Transaksi?', 'Data persetujuan akan dicabut.', 'warning', '<i class="fas fa-ban mr-1"></i> Batalkan', '#f59e0b', $(this).attr('href'));
            });

            // Logout
            $('#btnLogout').click(function(e) {
                e.preventDefault();
                fireAlert('Akhiri Sesi?', 'Anda akan keluar dari panel.', 'warning', 'Ya, Keluar', '#ef4444', $(this).attr('href'));
            });
        });
    </script>
</body>
</html>