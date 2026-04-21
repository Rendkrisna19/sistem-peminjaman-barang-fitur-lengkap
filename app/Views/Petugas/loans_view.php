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

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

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

        /* Custom Scrollbar for DataTables */
        .dataTables_wrapper { width: 100%; overflow-x: auto; }
        table.dataTable { border-collapse: collapse; width: 100%; margin-top: 1rem !important; margin-bottom: 1rem !important; }
        table.dataTable thead th { border-bottom: 2px solid #e5e7eb; background-color: #f9fafb; font-weight: 600; color: #4b5563; padding: 12px 16px; text-align: left; }
        table.dataTable tbody td { border-bottom: 1px solid #f3f4f6; padding: 16px 16px; color: #374151; vertical-align: middle; }
        table.dataTable tbody tr:hover { background-color: #f9fafb; }
        
        /* DataTables Controls Pagination & Filter */
        .dataTables_wrapper .dataTables_paginate { padding-top: 0.5rem; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { padding: 0.3rem 0.8rem; margin: 0 0.25rem; border-radius: 0.5rem; border: 1px solid #e5e7eb; background: white; cursor: pointer; font-size: 0.875rem; transition: all 0.2s; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #7e22ce; color: white !important; border-color: #7e22ce; font-weight: 600; box-shadow: 0 2px 4px rgba(126, 34, 206, 0.2); }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) { background: #f3f4f6; color: #7e22ce !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled { opacity: 0.5; cursor: not-allowed; }
        
        .dataTables_length select { border: 1px solid #d1d5db; border-radius: 0.5rem; padding: 0.25rem 1.5rem 0.25rem 0.5rem; outline: none; margin: 0 0.5rem; }
        .dataTables_filter input { border: 1px solid #d1d5db; border-radius: 0.5rem; padding: 0.35rem 0.75rem; outline: none; margin-left: 0.5rem; transition: all 0.2s; }
        .dataTables_filter input:focus { border-color: #7e22ce; box-shadow: 0 0 0 3px #f3e8ff; }
        .dataTables_info { font-size: 0.875rem; color: #6b7280; padding-top: 0.5rem; }

        /* Custom Status Tabs Animation */
        .status-tab { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .status-tab.active { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(126, 34, 206, 0.2); border-color: #7e22ce; background-color: #7e22ce; color: white; }
        
        /* Loading Overlay Spinner */
        .loader-spinner { border: 3px solid #e5e7eb; border-top: 3px solid #7e22ce; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body class="text-gray-700 antialiased overflow-x-hidden">

    <div id="loadingOverlay" class="fixed inset-0 bg-white/90 z-[9999] hidden items-center justify-center backdrop-blur-sm">
        <div class="flex flex-col items-center gap-3">
            <div class="loader-spinner"></div>
            <p class="text-primary-700 font-medium text-sm animate-pulse">Memuat data...</p>
        </div>
    </div>

    <div class="lg:hidden fixed top-0 w-full bg-white shadow-sm z-40 flex items-center justify-between p-4">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded bg-primary-100 text-primary-700 flex items-center justify-center font-bold">
                <?= isset($user['name']) ? strtoupper(substr($user['name'], 0, 1)) : 'P' ?>
            </div>
            <span class="font-semibold text-gray-800">Panel Petugas</span>
        </div>
        <button id="mobileMenuBtn" class="text-gray-600 hover:text-primary-600 focus:outline-none w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center border border-gray-200">
            <i class="fas fa-bars text-lg"></i>
        </button>
    </div>

    <div id="sidebarOverlay" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40 hidden lg:hidden backdrop-blur-sm transition-opacity"></div>

    <aside id="sidebar" class="sidebar-expanded fixed top-0 left-0 h-screen bg-white shadow-[4px_0_24px_rgba(0,0,0,0.02)] border-r border-primary-50 z-50 flex flex-col pt-16 lg:pt-0">
        
        <!-- <button id="toggleSidebarBtn" class="hidden lg:flex absolute -right-4 top-8 w-8 h-8 bg-primary-600 text-white rounded-full items-center justify-center shadow-lg hover:bg-primary-700 hover:scale-110 transition-transform z-10">
            <i class="fas fa-chevron-left text-sm"></i>
        </button> -->

        <div class="px-6 pb-6 border-b border-gray-100 flex items-center gap-4 mt-4 lg:mt-6">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-md shrink-0 overflow-hidden bg-gradient-to-br from-primary-400 to-primary-600 border-2 border-primary-50" id="userAvatarContainer">
                <?php 
                // 1. Ambil nama dan foto
                $namaPetugas = session()->get('petugas_name') ?? ($user['name'] ?? 'Petugas');
                
                // Cek dari session dulu, kalau kosong cek dari array $user
                $fotoProfil = session()->get('petugas_foto') ?? ($user['foto_profil'] ?? '');
                
                // 2. Bersihkan string (menghapus '/' di depan jika ada agar path lebih aman)
                $fotoProfil = ltrim($fotoProfil, '/'); 
                
                // 3. Cek apakah string foto tidak kosong dan file-nya beneran ada di server
                if ($fotoProfil !== '' && file_exists(FCPATH . $fotoProfil)): 
                ?>
                    <img src="<?= base_url($fotoProfil) ?>" alt="Foto Profil" id="userAvatarImg" class="w-full h-full object-cover">
                <?php else: ?>
                    <span id="userAvatarText" class="drop-shadow-sm"><?= strtoupper(substr($namaPetugas, 0, 1)) ?></span>
                <?php endif; ?>
            </div>
            
            <div class="user-info flex-1 overflow-hidden">
                <h3 class="text-gray-800 font-semibold truncate" title="<?= $namaPetugas ?>"><?= $namaPetugas ?></h3>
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
            <a href="<?= base_url('petugas/loans') ?>" class="nav-link flex items-center px-4 py-3 bg-primary-50 text-primary-700 rounded-xl font-semibold border-l-4 border-primary-600 shadow-sm group relative" data-tooltip="Peminjaman">
                <i class="fas fa-hand-holding w-6 text-lg mr-3 text-center"></i>
                <span class="nav-text">Peminjaman</span>
            </a>
            <a href="<?= base_url('petugas/returns') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Pengembalian">
                <i class="fas fa-undo-alt w-6 text-lg mr-3 group-hover:-translate-y-1 transition-transform text-center"></i>
                <span class="nav-text font-medium">Pengembalian</span>
            </a>
            <a href="<?= base_url('petugas/reports') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Laporan">
                <i class="fas fa-chart-bar w-6 text-lg mr-3 group-hover:-translate-y-1 transition-transform text-center"></i>
                <span class="nav-text font-medium">Laporan</span>
            </a>
            
            <a href="<?= base_url('logout') ?>" id="btnLogout" class="nav-link flex items-center px-4 py-3 bg-red-50/80 text-red-600 border border-red-100 rounded-xl hover:bg-red-600 hover:text-white transition-colors group relative" data-tooltip="Keluar">
                <i class="fas fa-sign-out-alt w-6 text-lg mr-3 group-hover:-translate-y-1 transition-transform text-center"></i>
                <span class="nav-text font-medium">Keluar</span>
            </a>
        </nav>
    </aside>

    <main id="mainContent" class="content-expanded min-h-screen p-4 pt-24 lg:pt-8 lg:p-8">
        
        <div class="bg-white rounded-2xl p-6 mb-6 shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4" data-aos="fade-down">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center shadow-inner">
                        <i class="fas fa-clipboard-check"></i>
                    </span>
                    Konfirmasi Peminjaman
                </h1>
                <p class="text-gray-500 text-sm mt-1 ml-13">Kelola status pengajuan, persetujuan, dan jadwal pinjam alat.</p>
            </div>
            <div class="flex items-center w-full md:w-auto">
                <a href="<?= base_url('petugas/tools') ?>" class="w-full md:w-auto flex justify-center items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-5 py-2.5 rounded-xl font-medium transition-colors shadow-sm shadow-primary-200">
                    <i class="fas fa-tools"></i> Lihat Stok Alat
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl shadow-sm mb-6 flex justify-between items-center alert-box" data-aos="zoom-in">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600"><i class="fas fa-check"></i></div>
                    <p class="font-medium text-sm"><?= session()->getFlashdata('success') ?></p>
                </div>
                <button class="text-green-600 hover:text-green-800 close-alert bg-green-100/50 hover:bg-green-200 rounded-lg p-1.5 transition-colors"><i class="fas fa-times"></i></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl shadow-sm mb-6 flex justify-between items-center alert-box" data-aos="zoom-in">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600"><i class="fas fa-exclamation"></i></div>
                    <p class="font-medium text-sm"><?= session()->getFlashdata('error') ?></p>
                </div>
                <button class="text-red-600 hover:text-red-800 close-alert bg-red-100/50 hover:bg-red-200 rounded-lg p-1.5 transition-colors"><i class="fas fa-times"></i></button>
            </div>
        <?php endif; ?>

        <?php 
        $menunggu_count = 0; $disetujui_count = 0; $dipinjam_count = 0; 
        $selesai_count = 0; $ditolak_count = 0; $terlambat_count = 0;
        $today = new DateTime();
        
        if (!empty($loans)) {
            foreach ($loans as $loan) {
                if (isset($loan->status)) {
                    if ($loan->status == 'menunggu') $menunggu_count++;
                    elseif ($loan->status == 'disetujui') $disetujui_count++;
                    elseif ($loan->status == 'dipinjam') {
                        $dipinjam_count++;
                        if (isset($loan->tanggal_kembali)) {
                            $return_date = new DateTime($loan->tanggal_kembali);
                            if ($today > $return_date) $terlambat_count++;
                        }
                    }
                    elseif ($loan->status == 'selesai') $selesai_count++;
                    elseif ($loan->status == 'ditolak') $ditolak_count++;
                }
            }
        }
        ?>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-orange-100 relative overflow-hidden group" data-aos="fade-up" data-aos-delay="0">
                <div class="absolute -right-4 -top-4 w-16 h-16 bg-orange-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <div class="text-3xl font-bold text-orange-500 mb-1"><?= $menunggu_count ?></div>
                        <div class="text-sm font-medium text-gray-500">Menunggu</div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center text-lg"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-blue-100 relative overflow-hidden group" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute -right-4 -top-4 w-16 h-16 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <div class="text-3xl font-bold text-blue-500 mb-1"><?= $disetujui_count ?></div>
                        <div class="text-sm font-medium text-gray-500">Disetujui / Siap</div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center text-lg"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-green-100 relative overflow-hidden group" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute -right-4 -top-4 w-16 h-16 bg-green-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <div class="text-3xl font-bold text-green-500 mb-1"><?= $dipinjam_count ?></div>
                        <div class="text-sm font-medium text-gray-500">Sedang Dipinjam</div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-green-500 flex items-center justify-center text-lg"><i class="fas fa-hand-holding"></i></div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-red-100 relative overflow-hidden group" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute -right-4 -top-4 w-16 h-16 bg-red-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <div class="text-3xl font-bold text-red-500 mb-1"><?= $terlambat_count ?></div>
                        <div class="text-sm font-medium text-gray-500">Overdue (Telat)</div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-red-50 text-red-500 flex items-center justify-center text-lg"><i class="fas fa-exclamation-triangle"></i></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6" data-aos="fade-up">
            <div class="bg-gray-50/50 px-5 py-3 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm flex items-center gap-2">
                    <i class="fas fa-filter text-primary-500"></i> Filter Rentang Waktu
                </h3>
            </div>
            <div class="p-5">
                <form method="GET" action="<?= base_url('petugas/loans') ?>" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Tanggal Dari</label>
                        <input type="date" name="date_from" id="dateFrom" value="<?= $date_from ?? '' ?>" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary-200 focus:border-primary-500 transition-colors">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Tanggal Sampai</label>
                        <input type="date" name="date_to" id="dateTo" value="<?= $date_to ?? '' ?>" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary-200 focus:border-primary-500 transition-colors">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Status Spesifik</label>
                        <select name="status" id="statusFilter" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary-200 focus:border-primary-500 transition-colors bg-white">
                            <option value="">Semua Status</option>
                            <option value="menunggu" <?= ($selected_status ?? '') == 'menunggu' ? 'selected' : '' ?>>Menunggu Konfirmasi</option>
                            <option value="disetujui" <?= ($selected_status ?? '') == 'disetujui' ? 'selected' : '' ?>>Disetujui (Siap Ambil)</option>
                            <option value="dipinjam" <?= ($selected_status ?? '') == 'dipinjam' ? 'selected' : '' ?>>Sedang Dipinjam</option>
                            <option value="selesai" <?= ($selected_status ?? '') == 'selesai' ? 'selected' : '' ?>>Selesai Dikembalikan</option>
                            <option value="ditolak" <?= ($selected_status ?? '') == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>
                    <div class="md:col-span-2 flex gap-2">
                        <button type="button" id="applyFilter" class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-3 rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2 text-sm">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <a href="<?= base_url('petugas/loans') ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-600 font-medium py-2.5 px-3 rounded-xl transition-colors flex items-center justify-center text-sm" title="Reset Filter">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8" data-aos="fade-up">
            
            <div class="flex flex-wrap gap-2 p-4 border-b border-gray-100 bg-gray-50/30">
                <button class="status-tab active border border-gray-200 bg-white text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2" data-status="all">
                    <i class="fas fa-layer-group text-gray-400"></i> Semua
                    <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded-md text-xs"><?= count($loans ?? []) ?></span>
                </button>
                <button class="status-tab border border-gray-200 bg-white text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 hover:border-orange-300 hover:bg-orange-50" data-status="menunggu">
                    <i class="fas fa-clock text-orange-400"></i> Menunggu
                    <span class="bg-orange-100 text-orange-600 px-2 py-0.5 rounded-md text-xs"><?= $menunggu_count ?></span>
                </button>
                <button class="status-tab border border-gray-200 bg-white text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 hover:border-blue-300 hover:bg-blue-50" data-status="disetujui">
                    <i class="fas fa-check-circle text-blue-400"></i> Disetujui
                    <span class="bg-blue-100 text-blue-600 px-2 py-0.5 rounded-md text-xs"><?= $disetujui_count ?></span>
                </button>
                <button class="status-tab border border-gray-200 bg-white text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 hover:border-green-300 hover:bg-green-50" data-status="dipinjam">
                    <i class="fas fa-hand-holding text-green-400"></i> Dipinjam
                    <span class="bg-green-100 text-green-600 px-2 py-0.5 rounded-md text-xs"><?= $dipinjam_count ?></span>
                </button>
                <button class="status-tab border border-gray-200 bg-white text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 hover:border-gray-300 hover:bg-gray-100" data-status="selesai">
                    <i class="fas fa-check-double text-gray-500"></i> Selesai
                    <span class="bg-gray-200 text-gray-600 px-2 py-0.5 rounded-md text-xs"><?= $selesai_count ?></span>
                </button>
            </div>

            <div class="p-5">
                <table id="loansTable" class="w-full text-sm text-left">
                    <thead>
                        <tr>
                            <th>ID Req</th>
                            <th>Info Peminjam</th>
                            <th>Item Alat</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Durasi</th>
                            <th>Status Saat Ini</th>
                            <th class="text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($loans ?? [] as $loan): 
                            $date1 = isset($loan->tanggal_pinjam) ? new DateTime($loan->tanggal_pinjam) : null;
                            $date2 = isset($loan->tanggal_kembali) ? new DateTime($loan->tanggal_kembali) : null;
                            $durasi = ($date1 && $date2) ? $date1->diff($date2)->days : '-';
                            
                            $is_overdue = false;
                            if (isset($loan->status) && $loan->status == 'dipinjam' && isset($loan->tanggal_kembali)) {
                                $return_date = new DateTime($loan->tanggal_kembali);
                                $is_overdue = $today > $return_date;
                            }
                            
                            $status = $is_overdue ? 'terlambat' : ($loan->status ?? 'unknown');
                            
                            // Style Badge Status
                            $badgeColor = 'bg-gray-100 text-gray-600 border-gray-200';
                            $iconStatus = 'fa-circle';
                            $statusLabel = 'Unknown';
                            
                            switch($loan->status ?? '') {
                                case 'menunggu': $badgeColor = 'bg-orange-50 text-orange-600 border-orange-200'; $iconStatus = 'fa-clock'; $statusLabel = 'Menunggu'; break;
                                case 'disetujui': $badgeColor = 'bg-blue-50 text-blue-600 border-blue-200'; $iconStatus = 'fa-check'; $statusLabel = 'Disetujui'; break;
                                case 'dipinjam': 
                                    if($is_overdue) { $badgeColor = 'bg-red-50 text-red-600 border-red-200'; $iconStatus = 'fa-exclamation-triangle'; $statusLabel = 'Terlambat'; }
                                    else { $badgeColor = 'bg-green-50 text-green-600 border-green-200'; $iconStatus = 'fa-hand-holding'; $statusLabel = 'Dipinjam'; }
                                    break;
                                case 'selesai': $badgeColor = 'bg-gray-100 text-gray-600 border-gray-200'; $iconStatus = 'fa-check-double'; $statusLabel = 'Selesai'; break;
                                case 'ditolak': $badgeColor = 'bg-red-50 text-red-600 border-red-200'; $iconStatus = 'fa-times'; $statusLabel = 'Ditolak'; break;
                            }
                        ?>
                        <tr data-status="<?= $loan->status ?? 'unknown' ?>">
                            <td class="font-semibold text-primary-600">#<?= str_pad($loan->id_peminjaman ?? 0, 4, '0', STR_PAD_LEFT) ?></td>
                            <td>
                                <div class="font-semibold text-gray-800"><?= htmlspecialchars($loan->nama_peminjam ?? '-') ?></div>
                                <div class="text-xs text-gray-500 mt-0.5"><i class="fas fa-envelope mr-1"></i><?= htmlspecialchars($loan->email ?? '-') ?></div>
                            </td>
                            <td class="font-medium text-gray-700"><?= htmlspecialchars($loan->nama_alat ?? '-') ?></td>
                            <td class="text-gray-600"><?= isset($loan->tanggal_pinjam) ? date('d M Y', strtotime($loan->tanggal_pinjam)) : '-' ?></td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <span class="<?= $is_overdue ? 'text-red-600 font-semibold' : 'text-gray-600' ?>">
                                        <?= isset($loan->tanggal_kembali) ? date('d M Y', strtotime($loan->tanggal_kembali)) : '-' ?>
                                    </span>
                                    <?php if ($is_overdue): ?>
                                        <span class="bg-red-100 text-red-700 text-[10px] font-bold px-1.5 py-0.5 rounded uppercase">Overdue</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><span class="bg-gray-100 px-2 py-1 rounded text-xs font-medium"><?= $durasi ?> hari</span></td>
                            <td>
                                <span class="inline-flex items-center gap-1.5 border px-2.5 py-1 rounded-full text-xs font-semibold <?= $badgeColor ?>">
                                    <i class="fas <?= $iconStatus ?> text-[10px]"></i> <?= $statusLabel ?>
                                </span>
                                <?php if (!empty($loan->keterangan) && ($loan->status ?? '') == 'ditolak'): ?>
                                    <div class="text-[10px] text-red-500 mt-1 flex items-center gap-1 truncate max-w-[120px]" title="<?= htmlspecialchars($loan->keterangan) ?>">
                                        <i class="fas fa-info-circle"></i> <?= htmlspecialchars($loan->keterangan) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="<?= base_url('petugas/loans/detail/' . ($loan->id_peminjaman ?? 0)) ?>" class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-colors" title="Lihat Rincian">
                                        <i class="fas fa-eye text-sm"></i>
                                    </a>
                                    
                                    <?php if (($loan->status ?? '') == 'menunggu'): ?>
                                        <a href="<?= base_url('petugas/loans/approve/' . $loan->id_peminjaman) ?>" class="btn-action-approve w-8 h-8 flex items-center justify-center rounded-lg bg-green-50 text-green-600 hover:bg-green-600 hover:text-white transition-colors" title="Setujui">
                                            <i class="fas fa-check text-sm"></i>
                                        </a>
                                        <a href="<?= base_url('petugas/loans/reject/' . $loan->id_peminjaman) ?>" class="btn-action-reject w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-colors" title="Tolak">
                                            <i class="fas fa-times text-sm"></i>
                                        </a>
                                        
                                    <?php elseif (($loan->status ?? '') == 'disetujui'): ?>
                                        <a href="<?= base_url('petugas/loans/process/' . $loan->id_peminjaman) ?>" class="btn-action-process px-3 h-8 flex items-center justify-center rounded-lg bg-primary-50 text-primary-600 hover:bg-primary-600 hover:text-white font-medium text-xs transition-colors gap-1.5" title="Serahkan Alat">
                                            <i class="fas fa-box-open"></i> Berikan
                                        </a>
                                        
                                    <?php elseif (($loan->status ?? '') == 'selesai'): ?>
                                        <a href="<?= base_url('petugas/returns/print/' . $loan->id_peminjaman) ?>" target="_blank" class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-600 hover:text-white transition-colors" title="Cetak Bukti">
                                            <i class="fas fa-print text-sm"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer class="border-t border-gray-200 pt-6 pb-2 mt-8 text-center flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-gray-500 font-medium">Sistem Peminjaman Alat &copy; <?= date('Y') ?></p>
            <div class="flex items-center gap-4 text-xs font-medium text-gray-500">
                <span class="flex items-center gap-1.5"><i class="fas fa-clock text-orange-400"></i> <?= $menunggu_count ?> Antrean</span>
                <span class="flex items-center gap-1.5"><i class="fas fa-hand-holding text-green-500"></i> <?= $dipinjam_count ?> Dipinjam</span>
                <span class="flex items-center gap-1.5"><i class="fas fa-sync text-primary-500"></i> <span id="currentTime"><?= date('H:i:s') ?></span></span>
            </div>
        </footer>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({ duration: 600, once: true, offset: 50 });

            // Initialize DataTables
            let dataTable = null;
            if ($('#loansTable tbody tr').length) {
                dataTable = $('#loansTable').DataTable({
                    responsive: true,
                    language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
                    order: [[3, 'desc']], // Urutkan berdasarkan tanggal pinjam terbaru
                    pageLength: 10,
                    dom: '<"flex flex-col md:flex-row justify-between items-center mb-4"lf>rt<"flex flex-col md:flex-row justify-between items-center mt-4"ip>',
                    columnDefs: [{ orderable: false, targets: [7] }] // Disable sorting pada kolom Aksi
                });
            }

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

            // Desktop Toggle
            toggleBtn.click(function() {
                if (sidebar.hasClass('sidebar-expanded')) {
                    applyCollapsed();
                    localStorage.setItem('sidebarState', 'collapsed');
                } else {
                    applyExpanded();
                    localStorage.setItem('sidebarState', 'expanded');
                }
            });

            // Mobile Toggle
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

            // --- Tab Filter Logic ---
            $('.status-tab').click(function() {
                const status = $(this).data('status');
                
                // Ubah styling tab aktif
                $('.status-tab').removeClass('active border-primary-600 bg-primary-600 text-white').addClass('bg-white text-gray-700 border-gray-200');
                $('.status-tab .status-tab-count').removeClass('bg-white/20 text-white').addClass('bg-gray-100 text-gray-600');
                
                $(this).addClass('active border-primary-600 bg-primary-600 text-white').removeClass('bg-white text-gray-700 border-gray-200');
                $(this).find('.status-tab-count').removeClass('bg-gray-100 text-gray-600').addClass('bg-white/20 text-white');
                
                // Filter DataTable 
                if(dataTable) {
                    if (status === 'all') {
                        dataTable.column(6).search('').draw(); // Kolom 6 adalah Status Saat Ini
                    } else {
                        // Regex search agar spesifik menemukan text status (misal: "Menunggu" tidak ter-mix jika ada text lain)
                        dataTable.column(6).search(status, true, false).draw();
                    }
                }
            });

            // --- Form Filter Logic ---
            $('#applyFilter').click(function() {
                $('#loadingOverlay').removeClass('hidden').addClass('flex');
                
                const dateFrom = $('#dateFrom').val();
                const dateTo = $('#dateTo').val();
                const status = $('#statusFilter').val();
                
                let url = '<?= base_url("petugas/loans") ?>?';
                
                if (dateFrom) url += `date_from=${dateFrom}&`;
                if (dateTo) url += `date_to=${dateTo}&`;
                if (status) url += `status=${status}&`;
                
                url = url.replace(/[&?]$/, '');
                window.location.href = url;
            });

            // Alerts Auto Close
            $('.close-alert').click(function() { $(this).parent('.alert-box').slideUp(300); });
            setTimeout(() => { $('.alert-box').slideUp(500); }, 5000);

            // Refresh Page
            $('#refreshBtn').click(function() {
                $(this).find('i').addClass('fa-spin');
                setTimeout(() => location.reload(), 400);
            });

            // Live Clock
            setInterval(() => {
                const timeString = new Date().toLocaleTimeString('id-ID', { hour12: false });
                $('#currentTime').text(timeString);
            }, 1000);

            // --- SweetAlert Confirmations ---
            // Setuju Pinjam
            $('.btn-action-approve').click(function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                Swal.fire({
                    title: 'Setujui Peminjaman?',
                    text: 'Pengajuan akan disetujui dan menunggu peminjam mengambil alat.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: '<i class="fas fa-check mr-1"></i> Ya, Setujui',
                    cancelButtonText: 'Batal',
                    customClass: { popup: 'rounded-2xl font-sans' }
                }).then(result => {
                    if (result.isConfirmed) {
                        $('#loadingOverlay').removeClass('hidden').addClass('flex');
                        window.location.href = href;
                    }
                });
            });

            // Tolak Pinjam
            $('.btn-action-reject').click(function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                Swal.fire({
                    title: 'Tolak Peminjaman?',
                    text: 'Peminjaman ini akan dibatalkan. Tindakan ini tidak bisa diurungkan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: '<i class="fas fa-times mr-1"></i> Ya, Tolak',
                    cancelButtonText: 'Batal',
                    customClass: { popup: 'rounded-2xl font-sans' }
                }).then(result => {
                    if (result.isConfirmed) {
                        $('#loadingOverlay').removeClass('hidden').addClass('flex');
                        window.location.href = href;
                    }
                });
            });

            // Proses Pemberian Alat (Ubah status ke "Dipinjam")
            $('.btn-action-process').click(function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                Swal.fire({
                    title: 'Serahkan Alat?',
                    text: 'Pastikan fisik alat telah diambil oleh peminjam.',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#7e22ce',
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: '<i class="fas fa-box-open mr-1"></i> Ya, Serahkan',
                    cancelButtonText: 'Belum',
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
                }).then(result => {l
                    if (result.isConfirmed) window.location.href = href;
                });
            });
        });
    </script>
</body>
</html>