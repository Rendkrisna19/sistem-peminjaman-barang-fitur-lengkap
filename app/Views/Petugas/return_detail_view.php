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
            <a href="<?= base_url('petugas/tools') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Data Alat">
                <i class="fas fa-tools w-6 text-lg mr-3 group-hover:-translate-y-1 transition-transform text-center"></i>
                <span class="nav-text font-medium">Data Alat</span>
            </a>
            <a href="<?= base_url('petugas/loans') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Peminjaman">
                <i class="fas fa-hand-holding w-6 text-lg mr-3 group-hover:-translate-y-1 transition-transform text-center"></i>
                <span class="nav-text font-medium">Peminjaman</span>
            </a>
            <a href="<?= base_url('petugas/returns') ?>" class="nav-link flex items-center px-4 py-3 bg-primary-50 text-primary-700 rounded-xl font-semibold border-l-4 border-primary-600 shadow-sm group relative" data-tooltip="Pengembalian">
                <i class="fas fa-undo-alt w-6 text-lg mr-3 text-center"></i>
                <span class="nav-text">Pengembalian</span>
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
                    Detail Pengembalian
                </h1>
                <p class="text-gray-500 text-sm mt-1 ml-13">Rincian lengkap data pengembalian alat <strong>#<?= str_pad($return->id_pengembalian ?? 0, 4, '0', STR_PAD_LEFT) ?></strong></p>
            </div>
            <div class="flex items-center gap-2 w-full md:w-auto">
                <a href="<?= base_url('petugas/returns') ?>" class="flex-1 md:flex-none flex justify-center items-center gap-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2.5 rounded-xl font-medium transition-colors shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="<?= base_url('petugas/returns/print/' . ($return->id_pengembalian ?? 0)) ?>" target="_blank" class="flex-1 md:flex-none flex justify-center items-center gap-2 bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white px-4 py-2.5 rounded-xl font-medium transition-colors shadow-sm border border-blue-200 hover:border-blue-600">
                    <i class="fas fa-print"></i> Cetak
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl shadow-sm mb-6 flex justify-between items-start alert-box" data-aos="zoom-in">
                <div class="flex items-start gap-3 mt-0.5">
                    <i class="fas fa-check-circle text-xl text-green-600"></i>
                    <div>
                        <strong class="block font-semibold mb-0.5">Berhasil!</strong>
                        <p class="text-sm"><?= session()->getFlashdata('success') ?></p>
                    </div>
                </div>
                <button class="text-green-600 hover:text-green-800 close-alert bg-green-100 hover:bg-green-200 rounded-lg p-1.5 transition-colors shrink-0"><i class="fas fa-times"></i></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl shadow-sm mb-6 flex justify-between items-start alert-box" data-aos="zoom-in">
                <div class="flex items-start gap-3 mt-0.5">
                    <i class="fas fa-exclamation-circle text-xl text-red-600"></i>
                    <div>
                        <strong class="block font-semibold mb-0.5">Perhatian!</strong>
                        <p class="text-sm"><?= session()->getFlashdata('error') ?></p>
                    </div>
                </div>
                <button class="text-red-600 hover:text-red-800 close-alert bg-red-100 hover:bg-red-200 rounded-lg p-1.5 transition-colors shrink-0"><i class="fas fa-times"></i></button>
            </div>
        <?php endif; ?>

        <?php if ($return): ?>
            <div class="bg-gradient-to-r from-green-50 to-green-100/50 border border-green-200 rounded-2xl p-6 mb-6 flex items-center gap-5 shadow-sm" data-aos="fade-up">
                <div class="w-14 h-14 bg-green-500 rounded-full flex items-center justify-center text-white text-2xl shadow-md shadow-green-200 shrink-0">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <h4 class="text-green-800 font-bold text-lg mb-1">Pengembalian Telah Dikonfirmasi</h4>
                    <p class="text-green-700/80 text-sm">Transaksi pengembalian ini telah selesai dan tercatat pada sistem tanggal <strong><?= date('d F Y, H:i', strtotime($return->created_at ?? $return->tanggal_dikembalikan)) ?></strong>.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                
                <div class="lg:col-span-2 space-y-6">
                    
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up">
                        <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                            <i class="fas fa-undo-alt text-primary-500 text-lg"></i>
                            <h3 class="font-bold text-gray-800">Rincian Pengembalian & Peminjaman</h3>
                        </div>
                        
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2.5 border-b border-gray-100">
                                    <span class="text-sm text-gray-500 flex items-center gap-2"><i class="fas fa-hashtag text-primary-400 w-4"></i> ID Pengembalian</span>
                                    <span class="text-sm font-bold text-primary-600 bg-primary-50 px-2.5 py-1 rounded">#<?= str_pad($return->id_pengembalian, 4, '0', STR_PAD_LEFT) ?></span>
                                </div>
                                <div class="flex justify-between items-center py-2.5 border-b border-gray-100">
                                    <span class="text-sm text-gray-500 flex items-center gap-2"><i class="fas fa-calendar-check text-primary-400 w-4"></i> Tgl Dikembalikan</span>
                                    <span class="text-sm font-semibold text-gray-800"><?= date('d F Y', strtotime($return->tanggal_dikembalikan)) ?></span>
                                </div>
                                <div class="flex justify-between items-center py-2.5 border-b border-gray-100">
                                    <span class="text-sm text-gray-500 flex items-center gap-2"><i class="fas fa-clock text-primary-400 w-4"></i> Hari</span>
                                    <span class="text-sm font-semibold text-gray-800"><?= date('l', strtotime($return->tanggal_dikembalikan)) ?></span>
                                </div>
                                
                                <?php 
                                    $total_baik = 0; $total_rusak_ringan = 0; $total_rusak_berat = 0; $total_hilang = 0;
                                    if (!empty($return->detail_pengembalian)) {
                                        foreach ($return->detail_pengembalian as $detail) {
                                            $total_baik += $detail->kondisi_baik ?? 0;
                                            $total_rusak_ringan += $detail->kondisi_rusak_ringan ?? 0;
                                            $total_rusak_berat += $detail->kondisi_rusak_berat ?? 0;
                                            $total_hilang += $detail->kondisi_hilang ?? 0;
                                        }
                                    }
                                ?>
                                <div class="py-2.5">
                                    <span class="block text-sm text-gray-500 mb-2 flex items-center gap-2"><i class="fas fa-clipboard-check text-primary-400 w-4"></i> Ringkasan Kondisi</span>
                                    <div class="flex flex-wrap gap-2">
                                        <?php if ($total_baik > 0): ?><span class="bg-green-50 text-green-600 px-2.5 py-1 rounded-md text-xs font-bold border border-green-100"><i class="fas fa-check-circle mr-1"></i>Baik: <?= $total_baik ?></span><?php endif; ?>
                                        <?php if ($total_rusak_ringan > 0): ?><span class="bg-yellow-50 text-yellow-600 px-2.5 py-1 rounded-md text-xs font-bold border border-yellow-100"><i class="fas fa-exclamation-triangle mr-1"></i>R. Ringan: <?= $total_rusak_ringan ?></span><?php endif; ?>
                                        <?php if ($total_rusak_berat > 0): ?><span class="bg-red-50 text-red-600 px-2.5 py-1 rounded-md text-xs font-bold border border-red-100"><i class="fas fa-times-circle mr-1"></i>R. Berat: <?= $total_rusak_berat ?></span><?php endif; ?>
                                        <?php if ($total_hilang > 0): ?><span class="bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md text-xs font-bold border border-gray-200"><i class="fas fa-question-circle mr-1"></i>Hilang: <?= $total_hilang ?></span><?php endif; ?>
                                        <?php if ($total_baik == 0 && $total_rusak_ringan == 0 && $total_rusak_berat == 0 && $total_hilang == 0): ?>
                                            <span class="bg-gray-100 text-gray-500 px-2.5 py-1 rounded-md text-xs font-medium">Tidak ada data kondisi</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2.5 border-b border-gray-100">
                                    <span class="text-sm text-gray-500 flex items-center gap-2"><i class="fas fa-hashtag text-blue-400 w-4"></i> ID Peminjaman</span>
                                    <a href="<?= base_url('petugas/loans/detail/' . $return->id_peminjaman) ?>" class="text-sm font-bold text-blue-600 hover:text-blue-800 bg-blue-50 px-2.5 py-1 rounded transition-colors group">
                                        #<?= str_pad($return->id_peminjaman, 4, '0', STR_PAD_LEFT) ?>
                                        <i class="fas fa-external-link-alt ml-1 text-[10px] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform"></i>
                                    </a>
                                </div>
                                <div class="flex justify-between items-center py-2.5 border-b border-gray-100">
                                    <span class="text-sm text-gray-500 flex items-center gap-2"><i class="fas fa-calendar-alt text-blue-400 w-4"></i> Tgl Pinjam</span>
                                    <span class="text-sm font-semibold text-gray-800"><?= date('d F Y', strtotime($return->tanggal_pinjam)) ?></span>
                                </div>
                                <div class="flex justify-between items-center py-2.5 border-b border-gray-100">
                                    <span class="text-sm text-gray-500 flex items-center gap-2"><i class="fas fa-hourglass-end text-blue-400 w-4"></i> Jatuh Tempo</span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold <?= (strtotime($return->tanggal_dikembalikan) > strtotime($return->jadwal_kembali)) ? 'text-red-600' : 'text-gray-800' ?>">
                                            <?= date('d F Y', strtotime($return->jadwal_kembali)) ?>
                                        </span>
                                        <?php if (strtotime($return->tanggal_dikembalikan) > strtotime($return->jadwal_kembali)): ?>
                                            <span class="bg-red-100 text-red-600 text-[10px] px-1.5 py-0.5 rounded font-bold uppercase tracking-wider">Telat</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center py-2.5 border-b border-gray-100">
                                    <span class="text-sm text-gray-500 flex items-center gap-2"><i class="fas fa-boxes text-blue-400 w-4"></i> Total Item</span>
                                    <span class="text-sm font-bold text-gray-800"><?= $return->total_items ?? 0 ?> Unit</span>
                                </div>
                                <div class="flex justify-between items-center py-2.5">
                                    <span class="text-sm text-gray-500 flex items-center gap-2"><i class="fas fa-clock text-blue-400 w-4"></i> Durasi Pinjam</span>
                                    <span class="text-sm font-semibold text-gray-800">
                                        <?php 
                                            $start = new DateTime($return->tanggal_pinjam);
                                            $end = new DateTime($return->tanggal_dikembalikan);
                                            echo $start->diff($end)->days . ' Hari';
                                        ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($return->keterangan)): ?>
                        <div class="px-6 pb-6 pt-2">
                            <div class="bg-yellow-50/50 rounded-xl p-4 border border-yellow-100/50 border-l-4 border-l-yellow-400">
                                <h4 class="text-yellow-800 font-semibold text-sm mb-2 flex items-center gap-2">
                                    <i class="fas fa-sticky-note"></i> Catatan Pengembalian
                                </h4>
                                <p class="text-sm text-gray-700 leading-relaxed italic"><?= nl2br(htmlspecialchars($return->keterangan)) ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                        <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                            <i class="fas fa-user text-primary-500 text-lg"></i>
                            <h3 class="font-bold text-gray-800">Informasi Peminjam</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                                    <p class="text-xs text-gray-500 font-medium mb-1"><i class="fas fa-user-circle text-primary-400 mr-1"></i> Nama Peminjam</p>
                                    <p class="font-bold text-gray-800 truncate" title="<?= htmlspecialchars($return->nama_peminjam) ?>"><?= htmlspecialchars($return->nama_peminjam) ?></p>
                                </div>
                                <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                                    <p class="text-xs text-gray-500 font-medium mb-1"><i class="fas fa-id-badge text-primary-400 mr-1"></i> NISN/NIP</p>
                                    <p class="font-semibold text-gray-700"><?= $return->nisn ?? '-' ?></p>
                                </div>
                                <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                                    <p class="text-xs text-gray-500 font-medium mb-1"><i class="fas fa-graduation-cap text-primary-400 mr-1"></i> Kelas/Instansi</p>
                                    <p class="font-semibold text-gray-700"><?= $return->kelas ?? '-' ?></p>
                                </div>
                                <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                                    <p class="text-xs text-gray-500 font-medium mb-1"><i class="fas fa-at text-primary-400 mr-1"></i> Username</p>
                                    <p class="font-semibold text-gray-700 truncate" title="<?= htmlspecialchars($return->username ?? '-') ?>"><?= htmlspecialchars($return->username ?? '-') ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                        <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                            <i class="fas fa-money-bill-wave text-primary-500 text-lg"></i>
                            <h3 class="font-bold text-gray-800">Informasi Denda</h3>
                        </div>
                        
                        <div class="p-6">
                            <?php 
                            $total_denda = $return->total_denda ?? 0;
                            $denda_telat = $return->denda_telat ?? 0;
                            
                            $denda_kerusakan = 0;
                            if (!empty($return->detail_pengembalian)) {
                                foreach ($return->detail_pengembalian as $detail) {
                                    $denda_kerusakan += $detail->denda_kerusakan ?? 0;
                                }
                            }
                            $hasPenalty = $total_denda > 0;
                            ?>

                            <?php if ($hasPenalty): ?>
                                <div class="bg-red-50 rounded-xl p-4 border border-red-100 mb-5">
                                    <div class="flex justify-between items-center mb-2 pb-2 border-b border-red-200/50">
                                        <span class="text-sm font-medium text-gray-700 flex items-center gap-2"><i class="fas fa-exclamation-triangle text-red-400 w-4"></i> Telat</span>
                                        <span class="text-sm font-semibold text-red-600">Rp <?= number_format($denda_telat, 0, ',', '.') ?></span>
                                    </div>
                                    <div class="flex justify-between items-center mb-2 pb-2 border-b border-red-200/50">
                                        <span class="text-sm font-medium text-gray-700 flex items-center gap-2"><i class="fas fa-tools text-red-400 w-4"></i> Kerusakan</span>
                                        <span class="text-sm font-semibold text-red-600">Rp <?= number_format($denda_kerusakan, 0, ',', '.') ?></span>
                                    </div>
                                    <div class="flex justify-between items-center pt-1">
                                        <span class="text-sm font-bold text-red-800 flex items-center gap-2"><i class="fas fa-calculator text-red-500 w-4"></i> Total</span>
                                        <span class="text-lg font-black text-red-600">Rp <?= number_format($total_denda, 0, ',', '.') ?></span>
                                    </div>
                                </div>

                                <?php if (isset($return->status_denda)): ?>
                                    <div class="flex justify-between items-center mb-4">
                                        <span class="text-sm text-gray-600 font-medium">Status Pembayaran</span>
                                        <?php if ($return->status_denda == 'lunas'): ?>
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-md text-xs font-bold flex items-center gap-1.5 border border-green-200"><i class="fas fa-check-circle"></i> LUNAS</span>
                                        <?php else: ?>
                                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-md text-xs font-bold flex items-center gap-1.5 border border-orange-200"><i class="fas fa-clock"></i> BELUM LUNAS</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (isset($return->tanggal_pembayaran_denda) && !empty($return->tanggal_pembayaran_denda)): ?>
                                    <div class="flex justify-between items-center mb-4">
                                        <span class="text-sm text-gray-600 font-medium">Tanggal Bayar</span>
                                        <span class="text-sm font-semibold text-gray-800"><?= date('d M Y, H:i', strtotime($return->tanggal_pembayaran_denda)) ?></span>
                                    </div>
                                <?php endif; ?>

                            <?php else: ?>
                                <div class="bg-green-50 rounded-xl p-6 border border-green-100 text-center flex flex-col items-center">
                                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-500 text-3xl mb-3">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <h4 class="font-bold text-green-800 text-lg mb-1">Tidak Ada Denda</h4>
                                    <p class="text-xs text-green-600 font-medium">Pengembalian tepat waktu dan barang dalam kondisi baik seluruhnya.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                        <div class="bg-primary-600 px-6 py-4 border-b border-primary-700">
                            <h3 class="font-bold text-white flex items-center gap-2">
                                <i class="fas fa-bolt"></i> Panel Aksi
                            </h3>
                        </div>
                        <div class="p-6 space-y-3">
                            <a href="<?= base_url('petugas/returns/print/' . $return->id_pengembalian) ?>" target="_blank" class="w-full bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white border border-blue-200 hover:border-blue-600 font-semibold py-3 px-4 rounded-xl flex items-center justify-center gap-2 text-sm transition-colors">
                                <i class="fas fa-print"></i> Cetak Bukti Pengembalian
                            </a>
                            
                            <?php if (($return->total_denda ?? 0) > 0 && (!isset($return->status_denda) || $return->status_denda != 'lunas')): ?>
                            <a href="<?= base_url('petugas/returns/pay/' . $return->id_pengembalian) ?>" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 px-4 rounded-xl flex items-center justify-center gap-2 text-sm transition-all shadow-sm hover:-translate-y-0.5" id="btnPayFine">
                                <i class="fas fa-money-bill-wave"></i> Proses Pembayaran Denda
                            </a>
                            <?php endif; ?>

                            <a href="<?= base_url('petugas/loans/detail/' . $return->id_peminjaman) ?>" class="w-full bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 font-medium py-3 px-4 rounded-xl flex items-center justify-center gap-2 text-sm transition-colors mt-4">
                                <i class="fas fa-history"></i> Lihat Detail Peminjaman Asli
                            </a>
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
                <p class="text-gray-500 mb-8 max-w-md mx-auto">Pengembalian yang Anda cari mungkin telah dihapus atau ID yang dimasukkan tidak valid.</p>
                <a href="<?= base_url('petugas/returns') ?>" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-xl font-medium transition-colors shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pengembalian
                </a>
            </div>
        <?php endif; ?>
        
        <footer class="border-t border-gray-200 pt-6 pb-2 text-center flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-gray-500 font-medium">Sistem Peminjaman Alat &copy; <?= date('Y') ?> <span class="text-primary-600 ml-1">Panel Petugas</span></p>
            <div class="flex items-center gap-4 text-xs font-medium text-gray-500">
                <span class="flex items-center gap-1.5"><i class="fas fa-undo-alt text-primary-400"></i> ID PGB: #<?= str_pad($return->id_pengembalian ?? '0', 4, '0', STR_PAD_LEFT) ?></span>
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
            AOS.init({ duration: 600, once: true, offset: 30 });

            // --- Sidebar Toggle Logic ---
            const sidebar = $('#sidebar');
            const mainContent = $('#mainContent');
            const toggleBtn = $('#toggleSidebarBtn');
            const toggleIcon = toggleBtn.find('i');
            const mobileBtn = $('#mobileMenuBtn');
            const overlay = $('#sidebarOverlay');
            
            // Check saved state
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

            // Alerts Auto Close
            $('.close-alert').click(function() { $(this).parent('.alert-box').slideUp(300); });
            setTimeout(() => { $('.alert-box').slideUp(500); }, 4000);

            // Live Time
            setInterval(() => {
                $('#currentTime').text(new Date().toLocaleTimeString('id-ID', { hour12: false }));
            }, 1000);

            // Refresh Btn
            $('#refreshBtn').click(function() {
                $(this).find('i').addClass('fa-spin');
                setTimeout(() => location.reload(), 400);
            });

            // Payment Confirmation Button
            $('#btnPayFine').click(function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                Swal.fire({
                    title: 'Proses Pembayaran?',
                    text: 'Pastikan uang denda telah Anda terima sebelum menandai lunas.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#f59e0b',
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: 'Ya, Proses Bayar',
                    cancelButtonText: 'Batal',
                    customClass: { popup: 'rounded-2xl font-sans' }
                }).then(result => {
                    if (result.isConfirmed) {
                        $('#loadingOverlay').removeClass('hidden').addClass('flex');
                        window.location.href = href;
                    }
                });
            });

            // Logout
            $('#btnLogout').click(function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                Swal.fire({
                    title: 'Akhiri Sesi?',
                    text: 'Anda akan keluar dari panel petugas.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal',
                    customClass: { popup: 'rounded-2xl font-sans' }
                }).then(result => {
                    if (result.isConfirmed) window.location.href = href;
                });
            });
        });
    </script>
</body>
</html>