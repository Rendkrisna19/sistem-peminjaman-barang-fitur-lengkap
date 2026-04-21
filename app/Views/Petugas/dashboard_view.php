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
        
        /* Custom timeline line */
        .timeline-line::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 24px;
            bottom: 0;
            width: 2px;
            background-color: #e5e7eb;
            z-index: 0;
        }
        .timeline-item:last-child .timeline-line::before { display: none; }
    </style>
</head>
<body class="text-gray-700 antialiased overflow-x-hidden">

    <div id="loadingOverlay" class="fixed inset-0 bg-white/80 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="flex flex-col items-center gap-3 bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
            <div class="loader-spinner"></div>
            <p class="text-primary-700 font-bold text-sm animate-pulse">Memproses...</p>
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
        
        <!-- <button id="toggleSidebarBtn" class="hidden lg:flex absolute -right-4 top-8 w-8 h-8 bg-primary-600 text-white rounded-full items-center justify-center shadow-lg hover:bg-primary-700 hover:scale-110 transition-transform">
            <i class="fas fa-chevron-left text-sm"></i>
        </button> -->

        <div class="px-6 pb-6 border-b border-gray-100 flex items-center gap-4 mt-4 lg:mt-6">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-md shrink-0 overflow-hidden bg-gradient-to-br from-primary-400 to-primary-600 border-2 border-primary-50" id="userAvatarContainer">
                <?php 
                // Mengambil Session untuk Petugas
                $namaPetugas = session()->get('petugas_name') ?? ($user['name'] ?? 'Petugas');
                $fotoProfil = session()->get('petugas_foto') ?? ($user['foto_profil'] ?? null);
                
                // Cek ekstensi file
                $fotoPath = !empty($fotoProfil) ? FCPATH . $fotoProfil : null;
                
                if (!empty($fotoProfil) && file_exists($fotoPath)): 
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
            <a href="<?= base_url('petugas/home') ?>" class="nav-link flex items-center px-4 py-3 bg-primary-50 text-primary-700 rounded-xl font-semibold border-l-4 border-primary-600 shadow-sm group relative" data-tooltip="Dashboard">
                <i class="fas fa-home w-6 text-lg mr-3 text-center"></i>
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
                        <i class="fas fa-chalkboard-user"></i>
                    </span>
                    Dashboard Petugas
                </h1>
                <p class="text-gray-500 text-sm mt-1 ml-13">Selamat datang kembali, <strong><?= $user['name'] ?? 'Petugas' ?></strong>! <?= date('l, d F Y') ?></p>
            </div>
            <div class="flex items-center w-full md:w-auto">
                <button id="refreshBtn" class="w-full md:w-auto flex justify-center items-center gap-2 bg-white border-2 border-gray-200 text-gray-700 hover:bg-gray-50 hover:border-gray-300 px-5 py-2.5 rounded-xl font-medium transition-colors shadow-sm">
                    <i class="fas fa-sync-alt"></i> Segarkan Data
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="0">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-primary-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center text-xl shrink-0"><i class="fas fa-boxes"></i></div>
                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full"><i class="fas fa-arrow-up mr-1"></i>8%</span>
                </div>
                <div class="text-3xl font-bold text-gray-800 mb-1"><?= $stats['total_alat'] ?? 0 ?></div>
                <div class="text-sm font-medium text-gray-500">Total Alat Tersedia</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-orange-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center text-xl shrink-0"><i class="fas fa-hourglass-half"></i></div>
                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full"><i class="fas fa-arrow-up mr-1"></i>15%</span>
                </div>
                <div class="text-3xl font-bold text-gray-800 mb-1"><?= $stats['pending_loans'] ?? 0 ?></div>
                <div class="text-sm font-medium text-gray-500">Menunggu Persetujuan</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-xl shrink-0"><i class="fas fa-people-carry"></i></div>
                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full"><i class="fas fa-arrow-up mr-1"></i>12%</span>
                </div>
                <div class="text-3xl font-bold text-gray-800 mb-1"><?= $stats['active_loans'] ?? 0 ?></div>
                <div class="text-sm font-medium text-gray-500">Peminjaman Aktif</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-red-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-500 flex items-center justify-center text-xl shrink-0"><i class="fas fa-exclamation-circle"></i></div>
                    <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded-full"><i class="fas fa-arrow-down mr-1"></i>5%</span>
                </div>
                <div class="text-3xl font-bold text-red-600 mb-1"><?= $stats['low_stock'] ?? 0 ?></div>
                <div class="text-sm font-medium text-gray-500">Alat Stok Rendah</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col" data-aos="fade-right">
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center text-sm"><i class="fas fa-bell"></i></div> 
                        Permintaan Menunggu
                    </h3>
                    <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold"><?= count($pending_requests) ?> Baru</span>
                </div>
                <div class="p-6 flex-1 bg-gray-50/30">
                    <?php if (!empty($pending_requests)): ?>
                        <div class="space-y-4">
                        <?php foreach ($pending_requests as $request): ?>
                            <div class="bg-white rounded-xl p-5 border border-gray-200 hover:border-orange-300 hover:shadow-md transition-all group">
                                <div class="flex justify-between items-start mb-3">
                                    <h6 class="font-bold text-gray-800 text-base"><?= htmlspecialchars($request->nama_alat) ?></h6>
                                    <span class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-600 px-2.5 py-1 rounded-full text-xs font-bold border border-orange-100">
                                        <i class="fas fa-circle text-[8px]"></i> Menunggu
                                    </span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2 gap-x-4 mb-4">
                                    <div class="flex items-center gap-2 text-sm text-gray-600 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">
                                        <i class="fas fa-user-circle text-primary-500 shrink-0"></i> 
                                        <span class="truncate"><?= htmlspecialchars($request->peminjam) ?></span>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm text-gray-600 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">
                                        <i class="fas fa-calendar-check text-green-500 shrink-0"></i> 
                                        <span><?= date('d/m/Y', strtotime($request->tanggal_kembali)) ?></span>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <a href="<?= base_url('petugas/home/approve/' . $request->id_peminjaman) ?>" class="flex-1 bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-3 rounded-lg flex items-center justify-center gap-2 text-sm transition-colors shadow-sm btn-approve-action">
                                        <i class="fas fa-check-circle"></i> Setujui
                                    </a>
                                    <a href="<?= base_url('petugas/loans/detail/' . $request->id_peminjaman) ?>" class="flex-1 bg-white border border-primary-200 hover:border-primary-500 text-primary-600 hover:bg-primary-50 font-medium py-2 px-3 rounded-lg flex items-center justify-center gap-2 text-sm transition-colors">
                                        <i class="fas fa-file-alt"></i> Detail
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center h-full py-10 text-center">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4 text-gray-300 text-4xl">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <h4 class="text-gray-800 font-bold mb-1">Antrean Kosong</h4>
                            <p class="text-gray-500 text-sm">Semua permintaan peminjaman sudah diproses.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col" data-aos="fade-left">
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-green-50 text-green-500 flex items-center justify-center text-sm"><i class="fas fa-sync"></i></div> 
                        Peminjaman Aktif
                    </h3>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold"><?= count($active_loans) ?> Berjalan</span>
                </div>
                <div class="p-6 flex-1 bg-gray-50/30">
                    <?php if (!empty($active_loans)): ?>
                        <div class="space-y-4">
                        <?php foreach ($active_loans as $loan): ?>
                            <div class="bg-white rounded-xl p-5 border border-green-200 shadow-sm hover:shadow-md transition-all border-l-4 border-l-green-500">
                                <div class="flex justify-between items-start mb-3">
                                    <h6 class="font-bold text-gray-800 text-base"><?= htmlspecialchars($loan->nama_alat) ?></h6>
                                    <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-600 px-2.5 py-1 rounded-full text-xs font-bold">
                                        <i class="fas fa-circle text-[8px]"></i> <?= ucfirst($loan->status) ?>
                                    </span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2 gap-x-4 mb-4">
                                    <div class="flex items-center gap-2 text-sm text-gray-600">
                                        <i class="fas fa-user-circle text-primary-400"></i> <?= htmlspecialchars($loan->peminjam) ?>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm text-gray-600">
                                        <i class="fas fa-clock text-orange-400"></i> 
                                        Deadline: <span class="font-bold text-gray-800"><?= date('d/m/Y', strtotime($loan->tanggal_kembali)) ?></span>
                                    </div>
                                </div>
                                <a href="<?= base_url('petugas/home/return/' . $loan->id_peminjaman) ?>" class="w-full bg-orange-100 hover:bg-orange-500 text-orange-700 hover:text-white font-medium py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 text-sm transition-colors btn-return-action">
                                    <i class="fas fa-box-open"></i> Proses Pengembalian Alat
                                </a>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center h-full py-10 text-center">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4 text-gray-300 text-4xl">
                                <i class="fas fa-box"></i>
                            </div>
                            <h4 class="text-gray-800 font-bold mb-1">Tidak Ada Peminjaman</h4>
                            <p class="text-gray-500 text-sm">Tidak ada alat yang sedang dipinjam saat ini.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up">
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center text-sm"><i class="fas fa-calendar-day"></i></div>
                    <h3 class="font-bold text-gray-800 text-lg">Pengembalian Mendatang</h3>
                </div>
                <div class="p-6">
                    <?php if (!empty($upcoming_returns)): ?>
                        <div class="space-y-4">
                        <?php foreach ($upcoming_returns as $return): ?>
                            <div class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 bg-gray-50/50 hover:bg-gray-50 transition-colors">
                                <div class="w-14 h-14 rounded-xl bg-primary-100 text-primary-700 flex flex-col items-center justify-center shrink-0 shadow-sm border border-primary-200">
                                    <span class="text-lg font-bold leading-none"><?= date('d', strtotime($return->tanggal_kembali)) ?></span>
                                    <span class="text-[10px] uppercase font-bold tracking-wider mt-0.5"><?= date('M', strtotime($return->tanggal_kembali)) ?></span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h6 class="font-bold text-gray-800 text-sm truncate mb-1"><?= htmlspecialchars($return->nama_alat) ?></h6>
                                    <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-500">
                                        <span class="flex items-center gap-1"><i class="fas fa-user text-primary-400"></i> <?= htmlspecialchars($return->peminjam) ?></span>
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-stopwatch text-orange-400"></i> 
                                            <?php 
                                                $start = new DateTime($return->tanggal_pinjam);
                                                $end = new DateTime($return->tanggal_kembali);
                                                echo $start->diff($end)->days . ' hari peminjaman';
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <i class="far fa-calendar-check text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-500 text-sm">Belum ada jadwal pengembalian terdekat.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center text-sm"><i class="fas fa-exclamation-triangle"></i></div>
                    <h3 class="font-bold text-gray-800 text-lg">Peringatan Stok Rendah (≤ 3)</h3>
                </div>
                <div class="p-6">
                    <?php if (!empty($low_stock_items)): ?>
                        <div class="space-y-4">
                        <?php foreach ($low_stock_items as $item): ?>
                            <div class="flex items-center justify-between p-4 rounded-xl border border-red-200 bg-red-50/30">
                                <div class="flex-1 min-w-0 pr-4">
                                    <h6 class="font-bold text-gray-800 text-sm truncate mb-1.5"><?= htmlspecialchars($item->nama_alat) ?></h6>
                                    <div class="flex gap-2">
                                        <span class="bg-white border border-gray-200 text-gray-600 px-2 py-0.5 rounded text-[10px] font-bold uppercase"><i class="fas fa-tags mr-1 text-primary-400"></i><?= htmlspecialchars($item->nama_kategori) ?></span>
                                        <span class="bg-white border border-gray-200 text-gray-600 px-2 py-0.5 rounded text-[10px] font-bold uppercase"><i class="fas fa-heartbeat mr-1 text-red-400"></i><?= htmlspecialchars($item->kondisi) ?></span>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 flex flex-col items-center">
                                    <span class="text-xs text-red-500 font-semibold mb-0.5 uppercase tracking-wider">Sisa Stok</span>
                                    <span class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center font-bold text-lg border border-red-200 shadow-sm"><?= $item->stok ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <i class="fas fa-check-double text-4xl text-green-400 mb-3"></i>
                            <h4 class="text-gray-800 font-bold mb-1">Kondisi Aman</h4>
                            <p class="text-gray-500 text-sm">Semua stok alat tersedia memadai di gudang.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <footer class="border-t border-gray-200 pt-6 pb-2 text-center">
            <p class="text-sm text-gray-500 font-medium">Sistem Peminjaman Alat &copy; <?= date('Y') ?> <span class="text-primary-600 ml-1">Panel Petugas</span></p>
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

            // Alerts Auto Close
            $('.close-alert').click(function() { $(this).parent('.alert-box').slideUp(300); });
            setTimeout(() => { $('.alert-box').slideUp(500); }, 4000);

            // Refresh Btn
            $('#refreshBtn').click(function() {
                $(this).find('i').addClass('fa-spin');
                setTimeout(() => location.reload(), 400);
            });

            // --- SweetAlert Confirmations ---
            // Approve Action
            $('.btn-approve-action').click(function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                Swal.fire({
                    title: 'Setujui Peminjaman?',
                    text: 'Pengajuan akan disetujui dan menunggu peminjam mengambil alat.',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: 'Setujui',
                    cancelButtonText: 'Batal',
                    customClass: { popup: 'rounded-2xl font-sans' }
                }).then(result => {
                    if (result.isConfirmed) {
                        $('#loadingOverlay').removeClass('hidden').addClass('flex');
                        window.location.href = href;
                    }
                });
            });

            // Return Action
            $('.btn-return-action').click(function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                Swal.fire({
                    title: 'Proses Pengembalian?',
                    text: 'Pastikan fisik alat telah Anda terima untuk dikembalikan ke stok.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#f59e0b',
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: 'Proses',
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
</html>ini juga ya sama kan dengan file sebelunmnya jadkan tailwind dan baguskan pastikan fugnsinya aman