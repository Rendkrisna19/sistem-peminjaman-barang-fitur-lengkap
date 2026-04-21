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
    
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    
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

        /* Custom Status Tabs Animation */
        .status-tab { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .status-tab.active { background-color: #7e22ce; color: white; border-color: #7e22ce; box-shadow: 0 4px 12px rgba(126, 34, 206, 0.2); transform: translateY(-2px); }

        /* Advanced Filter Panel Animation */
        #filterPanel { display: none; }
        #filterPanel.show { display: block; animation: slideDown 0.3s ease; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        /* Status Section Toggles */
        .status-section { display: none; }
        .status-section.active { display: block; animation: fadeIn 0.4s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Custom Input focus */
        .custom-input:focus { outline: none; border-color: #7e22ce; box-shadow: 0 0 0 3px #f3e8ff; }

        /* Progress Bar */
        .progress-bar-fill { transition: width 0.5s ease; }

        /* Pagination custom */
        .pagination button { padding: 0.5rem 1rem; border: 1px solid #e5e7eb; background: white; border-radius: 0.5rem; transition: all 0.2s; font-size: 0.875rem; color: #4b5563; }
        .pagination button:hover:not(:disabled) { background: #f3e8ff; border-color: #7e22ce; color: #7e22ce; }
        .pagination button.active { background: #7e22ce; color: white; border-color: #7e22ce; box-shadow: 0 2px 4px rgba(126,34,206,0.2); }
        .pagination button:disabled { opacity: 0.5; cursor: not-allowed; }
    </style>
</head>
<body class="text-gray-700 antialiased overflow-x-hidden">

    <div id="loadingOverlay" class="fixed inset-0 bg-white/80 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="flex flex-col items-center gap-3 bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
            <div class="loader-spinner"></div>
            <p class="text-primary-700 font-bold text-sm animate-pulse">Memuat data...</p>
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
                        <i class="fas fa-undo-alt"></i>
                    </span>
                    Pengembalian Alat
                </h1>
                <p class="text-gray-500 text-sm mt-1 ml-13">Konfirmasi barang masuk dan pantau riwayat pengembalian.</p>
            </div>
            <div class="flex items-center w-full md:w-auto">
                <button id="refreshBtn" class="w-full md:w-auto flex justify-center items-center gap-2 border-2 border-gray-200 text-gray-700 px-5 py-2.5 rounded-xl hover:bg-gray-50 hover:border-gray-300 font-medium transition-colors shadow-sm">
                    <i class="fas fa-sync-alt"></i> Segarkan Data
                </button>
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

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-xl shadow-sm mb-6 flex justify-between items-start alert-box" data-aos="zoom-in">
                <div class="flex items-start gap-3 mt-1">
                    <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 shrink-0"><i class="fas fa-exclamation-triangle"></i></div>
                    <ul class="list-disc list-inside text-sm font-medium space-y-1">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <button class="text-yellow-600 hover:text-yellow-800 close-alert bg-yellow-100/50 hover:bg-yellow-200 rounded-lg p-1.5 transition-colors shrink-0"><i class="fas fa-times"></i></button>
            </div>
        <?php endif; ?>

        <?php
        // Data processing mapped directly from PHP logic
        $returns_model = new \App\Models\Petugas\Returns_model();
        $pending_loans = $returns_model->getPendingReturns();
        $pending_count = count($pending_loans);
        $accurate_stats = $returns_model->getReturnStats();
        $total_fines = $returns_model->getTotalFines();
        ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="0">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-orange-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center text-xl shrink-0"><i class="fas fa-clock"></i></div>
                </div>
                <div class="text-3xl font-bold text-gray-800 mb-1"><?= $pending_count ?></div>
                <div class="text-sm font-medium text-gray-500">Menunggu Konfirmasi</div>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 text-green-500 flex items-center justify-center text-xl shrink-0"><i class="fas fa-check-circle"></i></div>
                </div>
                <div class="text-3xl font-bold text-gray-800 mb-1"><?= $accurate_stats['tepat_waktu'] ?? 0 ?></div>
                <div class="text-sm font-medium text-gray-500">Tepat Waktu</div>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-red-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-500 flex items-center justify-center text-xl shrink-0"><i class="fas fa-exclamation-triangle"></i></div>
                </div>
                <div class="text-3xl font-bold text-gray-800 mb-1"><?= $accurate_stats['terlambat'] ?? 0 ?></div>
                <div class="text-sm font-medium text-gray-500">Terlambat Kembali</div>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-primary-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-500 flex items-center justify-center text-xl shrink-0"><i class="fas fa-money-bill-wave"></i></div>
                </div>
                <div class="text-2xl font-bold text-gray-800 mb-1 truncate" title="Rp <?= number_format($total_fines, 0, ',', '.') ?>">Rp <?= number_format($total_fines, 0, ',', '.') ?></div>
                <div class="text-sm font-medium text-gray-500">Total Nilai Denda</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-2 mb-6 flex gap-2 overflow-x-auto" data-aos="fade-up">
            <button class="status-tab active px-5 py-2.5 rounded-xl text-sm font-medium text-gray-600 flex items-center gap-2 border border-transparent whitespace-nowrap" data-status="menunggu">
                <i class="fas fa-clock"></i> Pengajuan Pengembalian
                <span class="bg-white/20 text-white px-2 py-0.5 rounded-md text-xs status-tab-count"><?= $pending_count ?></span>
            </button>
            <button class="status-tab px-5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 flex items-center gap-2 border border-transparent whitespace-nowrap" data-status="selesai">
                <i class="fas fa-history"></i> Riwayat Pengembalian
                <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded-md text-xs status-tab-count"><?= count($completed_returns ?? []) ?></span>
            </button>
        </div>

        <div class="status-section active" id="section-menunggu">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up">
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center text-sm"><i class="fas fa-clock"></i></div> 
                        Menunggu Proses Petugas
                    </h3>
                </div>
                
                <div class="p-6 bg-gray-50/30">
                    <?php if (!empty($pending_loans)): ?>
                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                        <?php foreach ($pending_loans as $loan): 
                            $isLate = ($loan->hari_terlambat ?? 0) > 0;
                            $tanggal_pinjam = date('d/m/Y', strtotime($loan->tanggal_pinjam));
                            $tanggal_jatuh_tempo = date('d/m/Y', strtotime($loan->tanggal_kembali));
                        ?>
                            <div class="bg-white rounded-2xl p-5 border border-gray-200 hover:border-primary-300 hover:shadow-md transition-all group flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-start mb-4 border-b border-gray-100 pb-3">
                                        <div>
                                            <h6 class="font-bold text-gray-800 text-base mb-1"><i class="fas fa-user-circle text-primary-500 mr-1.5"></i><?= htmlspecialchars($loan->nama_peminjam) ?></h6>
                                            <p class="text-xs font-medium text-gray-500"><i class="fas fa-id-card mr-1"></i> NISN: <?= $loan->nisn ?? '-' ?> <span class="mx-1">•</span> <i class="fas fa-hashtag mr-1"></i> ID: <?= str_pad($loan->id_peminjaman, 4, '0', STR_PAD_LEFT) ?></p>
                                        </div>
                                        <span class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-600 px-2.5 py-1 rounded-full text-xs font-bold border border-orange-100 whitespace-nowrap">
                                            <i class="fas fa-circle text-[8px] animate-pulse"></i> Menunggu
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 mb-4 text-sm">
                                        <div class="bg-gray-50 p-2.5 rounded-lg border border-gray-100">
                                            <p class="text-xs text-gray-500 mb-0.5 font-medium">Tgl Pinjam</p>
                                            <p class="font-semibold text-gray-700"><?= $tanggal_pinjam ?></p>
                                        </div>
                                        <div class="bg-gray-50 p-2.5 rounded-lg border border-gray-100 relative overflow-hidden">
                                            <?php if($isLate): ?> <div class="absolute top-0 right-0 w-2 h-full bg-red-500"></div> <?php endif; ?>
                                            <p class="text-xs text-gray-500 mb-0.5 font-medium">Jatuh Tempo</p>
                                            <div class="flex items-center gap-2">
                                                <p class="font-semibold <?= $isLate ? 'text-red-600' : 'text-gray-700' ?>"><?= $tanggal_jatuh_tempo ?></p>
                                                <?php if ($isLate): ?><span class="bg-red-100 text-red-600 text-[9px] px-1.5 py-0.5 rounded font-bold">Telat <?= $loan->hari_terlambat ?> hr</span><?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <?php if (!empty($loan->alat_details)): ?>
                                    <div class="mb-4">
                                        <p class="text-xs font-semibold text-gray-500 mb-2"><i class="fas fa-tools mr-1 text-primary-400"></i> Alat yang Dikembalikan:</p>
                                        <div class="flex flex-wrap gap-2">
                                            <?php foreach ($loan->alat_details as $alat): ?>
                                                <span class="bg-blue-50 border border-blue-100 text-blue-700 px-2 py-1 rounded-md text-xs font-medium">
                                                    <?= htmlspecialchars($alat->nama_alat) ?> <strong class="bg-blue-200 text-blue-800 px-1.5 rounded ml-1"><?= $alat->jumlah ?>x</strong>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <?php if ($isLate): ?>
                                    <div class="bg-red-50 text-red-700 p-2.5 rounded-lg text-xs font-bold flex justify-between items-center mb-4 border border-red-100">
                                        <span><i class="fas fa-money-bill-wave mr-1.5"></i> Estimasi Denda Keterlambatan:</span>
                                        <span class="text-sm">Rp <?= number_format($loan->denda_telat ?? 0, 0, ',', '.') ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <div class="flex gap-2 pt-2 border-t border-gray-100">
                                    <a href="<?= base_url('petugas/returns/confirm/' . $loan->id_peminjaman) ?>" class="flex-1 bg-green-500 hover:bg-green-600 text-white font-medium py-2.5 px-3 rounded-lg flex items-center justify-center gap-2 text-sm transition-colors shadow-sm confirm-return-btn">
                                        <i class="fas fa-check-circle"></i> Konfirmasi Barang
                                    </a>
                                    <a href="<?= base_url('petugas/returns/detail/' . $loan->id_peminjaman) ?>" class="bg-white border-2 border-primary-100 hover:border-primary-500 text-primary-600 hover:bg-primary-50 font-medium py-2 px-4 rounded-lg flex items-center justify-center transition-colors">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center py-16 text-center">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4 text-gray-300 text-4xl">
                                <i class="fas fa-check"></i>
                            </div>
                            <h4 class="text-gray-800 font-bold mb-1 text-lg">Tidak Ada Antrean</h4>
                            <p class="text-gray-500 text-sm">Belum ada peminjam yang mengajukan pengembalian alat.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="status-section" id="section-selesai">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6" data-aos="fade-up">
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex justify-between items-center flex-wrap gap-4">
                    <h3 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center text-sm"><i class="fas fa-history"></i></div> 
                        Riwayat Pengembalian
                    </h3>
                    <div class="flex items-center gap-2">
                        <button id="toggleFilterBtn" class="bg-primary-50 hover:bg-primary-100 text-primary-700 px-4 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 border border-primary-100">
                            <i class="fas fa-filter"></i> Filter Lanjutan
                        </button>
                    </div>
                </div>

                <div id="filterPanel" class="bg-gray-50 border-b border-gray-200 p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-2"><i class="fas fa-search text-primary-400 mr-1"></i> Cari Spesifik</label>
                            <input type="text" id="searchInput" class="custom-input w-full border border-gray-300 rounded-xl px-4 py-2 text-sm bg-white" placeholder="Nama, NISN, ID Transaksi...">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-2"><i class="fas fa-calendar-alt text-primary-400 mr-1"></i> Rentang Tanggal</label>
                            <input type="text" id="dateRange" class="custom-input w-full border border-gray-300 rounded-xl px-4 py-2 text-sm bg-white" placeholder="Pilih tanggal">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-2"><i class="fas fa-tag text-primary-400 mr-1"></i> Status Denda</label>
                            <select id="penaltyStatusFilter" class="custom-input w-full border border-gray-300 rounded-xl px-4 py-2 text-sm bg-white">
                                <option value="all">Semua Transaksi</option>
                                <option value="without-penalty">Tepat Waktu (Tanpa Denda)</option>
                                <option value="with-penalty">Terkena Denda</option>
                                <option value="paid">Denda Lunas</option>
                                <option value="unpaid">Denda Belum Lunas</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-2">Denda Min (Rp)</label>
                            <input type="number" id="minFineFilter" class="custom-input w-full border border-gray-300 rounded-xl px-4 py-2 text-sm bg-white" placeholder="Contoh: 5000" step="1000">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-2">Denda Max (Rp)</label>
                            <input type="number" id="maxFineFilter" class="custom-input w-full border border-gray-300 rounded-xl px-4 py-2 text-sm bg-white" placeholder="Contoh: 50000" step="1000">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-2"><i class="fas fa-toolbox text-primary-400 mr-1"></i> Nama Alat</label>
                            <input type="text" id="toolNameFilter" class="custom-input w-full border border-gray-300 rounded-xl px-4 py-2 text-sm bg-white" placeholder="Filter berdasar alat">
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <button id="resetFiltersBtn" class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 px-5 py-2 rounded-lg text-sm font-medium transition-colors">
                            <i class="fas fa-undo mr-1"></i> Reset
                        </button>
                        <button id="applyFiltersBtn" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                            <i class="fas fa-check mr-1"></i> Terapkan Filter
                        </button>
                    </div>
                </div>

                <div class="p-4 bg-white border-b border-gray-100 overflow-x-auto whitespace-nowrap">
                    <div class="flex gap-2">
                        <button type="button" class="filter-btn active px-4 py-1.5 rounded-full text-xs font-bold border border-gray-200 bg-primary-600 text-white" data-filter="all">Semua</button>
                        <button type="button" class="filter-btn px-4 py-1.5 rounded-full text-xs font-bold border border-gray-200 text-gray-600 hover:bg-gray-50" data-filter="without-penalty">Tepat Waktu</button>
                        <button type="button" class="filter-btn px-4 py-1.5 rounded-full text-xs font-bold border border-gray-200 text-gray-600 hover:bg-gray-50" data-filter="with-penalty">Ada Denda</button>
                        <button type="button" class="filter-btn px-4 py-1.5 rounded-full text-xs font-bold border border-gray-200 text-gray-600 hover:bg-gray-50" data-filter="paid">Denda Lunas</button>
                        <button type="button" class="filter-btn px-4 py-1.5 rounded-full text-xs font-bold border border-gray-200 text-gray-600 hover:bg-gray-50" data-filter="unpaid">Denda Belum Lunas</button>
                    </div>
                </div>

                <div class="p-6 bg-gray-50/30">
                    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5" id="returnsGrid">
                        <?php if (!empty($completed_returns)): ?>
                            <?php foreach ($completed_returns as $return): 
                                $hasPenalty = ($return->total_denda ?? 0) > 0;
                                
                                // Ambil data pembayaran
                                $db = \Config\Database::connect();
                                $totalDibayar = 0;
                                $paymentHistory = [];
                                
                                if ($hasPenalty && isset($return->id_pengembalian)) {
                                    $paymentResult = $db->table('pembayaran_denda')->select('COALESCE(SUM(jumlah_dibayar), 0) as total')->where('id_pengembalian', $return->id_pengembalian)->get()->getRow();
                                    $totalDibayar = (float)($paymentResult->total ?? 0);
                                    
                                    $paymentHistory = $db->table('pembayaran_denda')->select('*')->where('id_pengembalian', $return->id_pengembalian)->orderBy('created_at', 'DESC')->get()->getResult();
                                }
                                
                                $totalDenda = $return->total_denda ?? 0;
                                $sisaDenda = max(0, $totalDenda - $totalDibayar);
                                
                                if ($sisaDenda <= 0) { $paymentStatus = 'lunas'; $isPaid = true; } 
                                elseif ($totalDibayar > 0) { $paymentStatus = 'sebagian'; $isPaid = false; } 
                                else { $paymentStatus = 'belum_dibayar'; $isPaid = false; }
                                
                                $penaltyClass = $hasPenalty ? ($isPaid ? 'with-penalty paid' : 'with-penalty unpaid') : 'without-penalty';
                                $dataPenalty = $hasPenalty ? ($isPaid ? 'paid' : 'unpaid') : 'without-penalty';
                                
                                $tanggal_pinjam = $return->tanggal_pinjam ? date('d/m/Y', strtotime($return->tanggal_pinjam)) : '-';
                                $jadwal_kembali = $return->jadwal_kembali ? date('d/m/Y', strtotime($return->jadwal_kembali)) : '-';
                                $tanggal_dikembalikan = $return->tanggal_dikembalikan ? date('d/m/Y', strtotime($return->tanggal_dikembalikan)) : '-';
                                
                                $total_denda_kerusakan = 0; $total_baik = 0; $total_rusak = 0; $alat_names = [];
                                if (!empty($return->detail_pengembalian)) {
                                    foreach ($return->detail_pengembalian as $detail) {
                                        $total_denda_kerusakan += $detail->denda_kerusakan ?? 0;
                                        $total_baik += $detail->kondisi_baik ?? 0;
                                        $total_rusak += ($detail->kondisi_rusak_ringan ?? 0) + ($detail->kondisi_rusak_berat ?? 0) + ($detail->kondisi_hilang ?? 0);
                                        if (!empty($detail->nama_alat)) $alat_names[] = $detail->nama_alat;
                                    }
                                }
                                $denda_telat = max(0, ($totalDenda - $total_denda_kerusakan));
                                $all_alat_names = implode(' ', $alat_names);
                                $percentPaid = $totalDenda > 0 ? round(($totalDibayar / $totalDenda) * 100) : 0;
                            ?>
                            
                            <div class="request-item bg-white rounded-2xl p-5 border border-gray-200 hover:shadow-md transition-all flex flex-col justify-between <?= $penaltyClass ?>"
                                 data-penalty="<?= $dataPenalty ?>"
                                 data-search="<?= strtolower($return->nama_peminjam . ' ' . ($return->nisn ?? '') . ' ' . $return->id_pengembalian . ' ' . $all_alat_names) ?>"
                                 data-tanggal="<?= date('Y-m-d', strtotime($return->tanggal_dikembalikan ?? $return->created_at ?? 'now')) ?>"
                                 data-denda="<?= $totalDenda ?>"
                                 data-sisa="<?= $sisaDenda ?>"
                                 data-alat="<?= strtolower($all_alat_names) ?>">
                                 
                                <div>
                                    <div class="flex justify-between items-start border-b border-gray-100 pb-3 mb-3">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center text-gray-500 font-bold text-xs">#<?= str_pad($return->id_pengembalian, 4, '0', STR_PAD_LEFT) ?></div>
                                            <div>
                                                <h6 class="font-bold text-gray-800 text-sm"><?= htmlspecialchars($return->nama_peminjam) ?></h6>
                                                <p class="text-[10px] text-gray-500 uppercase font-semibold">NISN: <?= $return->nisn ?? '-' ?></p>
                                            </div>
                                        </div>
                                        
                                        <?php if ($hasPenalty): ?>
                                            <?php if ($isPaid): ?>
                                                <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 px-2.5 py-1 rounded-md text-[10px] font-bold border border-green-200"><i class="fas fa-check-circle"></i> DENDA LUNAS</span>
                                            <?php elseif ($totalDibayar > 0): ?>
                                                <span class="inline-flex items-center gap-1 bg-orange-50 text-orange-700 px-2.5 py-1 rounded-md text-[10px] font-bold border border-orange-200"><i class="fas fa-clock"></i> SEBAGIAN (<?= $percentPaid ?>%)</span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1 bg-red-50 text-red-700 px-2.5 py-1 rounded-md text-[10px] font-bold border border-red-200"><i class="fas fa-exclamation-circle"></i> BELUM LUNAS</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md text-[10px] font-bold border border-blue-200"><i class="fas fa-check-circle"></i> TEPAT WAKTU</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="grid grid-cols-3 gap-2 mb-4 text-xs">
                                        <div class="bg-gray-50 p-2 rounded border border-gray-100">
                                            <p class="text-gray-400 mb-0.5">Tgl Pinjam</p>
                                            <p class="font-bold text-gray-700"><?= $tanggal_pinjam ?></p>
                                        </div>
                                        <div class="bg-gray-50 p-2 rounded border border-gray-100">
                                            <p class="text-gray-400 mb-0.5">Deadline</p>
                                            <p class="font-bold text-gray-700"><?= $jadwal_kembali ?></p>
                                        </div>
                                        <div class="bg-primary-50 p-2 rounded border border-primary-100">
                                            <p class="text-primary-400 mb-0.5">Kembali</p>
                                            <p class="font-bold text-primary-700"><?= $tanggal_dikembalikan ?></p>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between mb-3 text-xs">
                                        <span class="text-gray-600 font-medium"><i class="fas fa-tools text-gray-400 mr-1"></i> <?= count($alat_names) ?> Jenis Alat</span>
                                        <div class="flex gap-2">
                                            <span class="text-green-600 font-bold"><i class="fas fa-check mr-0.5"></i> <?= $total_baik ?></span>
                                            <?php if($total_rusak > 0): ?><span class="text-red-500 font-bold"><i class="fas fa-times mr-0.5"></i> <?= $total_rusak ?></span><?php endif; ?>
                                        </div>
                                    </div>

                                    <?php if ($hasPenalty): ?>
                                    <div class="bg-gray-50 rounded-xl p-3 border border-gray-200 mb-4 text-xs">
                                        <div class="flex justify-between mb-1 text-gray-600"><span>Denda Keterlambatan:</span> <span>Rp <?= number_format($denda_telat, 0, ',', '.') ?></span></div>
                                        <div class="flex justify-between mb-2 text-gray-600"><span>Denda Kerusakan:</span> <span>Rp <?= number_format($total_denda_kerusakan, 0, ',', '.') ?></span></div>
                                        <div class="flex justify-between pt-2 border-t border-gray-200 font-bold text-gray-800 text-sm">
                                            <span>Total Tagihan:</span> <span>Rp <?= number_format($totalDenda, 0, ',', '.') ?></span>
                                        </div>
                                        
                                        <div class="mt-2 flex justify-between items-center p-2 rounded-lg <?= $sisaDenda > 0 ? 'bg-red-100 border border-red-200' : 'bg-green-100 border border-green-200' ?>">
                                            <span class="font-bold <?= $sisaDenda > 0 ? 'text-red-700' : 'text-green-700' ?>">Sisa Bayar:</span>
                                            <span class="font-black text-base <?= $sisaDenda > 0 ? 'text-red-700' : 'text-green-700' ?>">Rp <?= number_format($sisaDenda, 0, ',', '.') ?></span>
                                        </div>

                                        <?php if ($totalDenda > 0 && $totalDibayar > 0 && $sisaDenda > 0): ?>
                                        <div class="mt-2">
                                            <div class="w-full bg-gray-200 rounded-full h-1.5 mb-1">
                                                <div class="bg-green-500 h-1.5 rounded-full" style="width: <?= $percentPaid ?>%"></div>
                                            </div>
                                            <p class="text-right text-[9px] text-gray-500 font-bold"><?= $percentPaid ?>% Terbayar</p>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <div class="flex gap-2 border-t border-gray-100 pt-3">
                                    <a href="<?= base_url('petugas/returns/detail/' . $return->id_pengembalian) ?>" class="flex-1 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 font-medium py-2 px-3 rounded-lg flex items-center justify-center gap-2 text-xs transition-colors">
                                        <i class="fas fa-list-alt"></i> Detail Lengkap
                                    </a>
                                    
                                    <?php if ($hasPenalty && $sisaDenda > 0): ?>
                                        <a href="<?= base_url('petugas/returns/pay/' . $return->id_pengembalian) ?>" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-3 rounded-lg flex items-center justify-center gap-2 text-xs transition-colors shadow-sm shadow-orange-200">
                                            <i class="fas fa-wallet"></i> Bayar Denda
                                        </a>
                                    <?php elseif ($hasPenalty && $isPaid): ?>
                                        <button disabled class="flex-1 bg-green-100 text-green-700 font-bold py-2 px-3 rounded-lg flex items-center justify-center gap-2 text-xs opacity-70 cursor-not-allowed">
                                            <i class="fas fa-check-circle"></i> Lunas
                                        </button>
                                    <?php else: ?>
                                        <a href="<?= base_url('petugas/returns/print/' . $return->id_pengembalian) ?>" target="_blank" class="flex-1 bg-primary-50 hover:bg-primary-100 text-primary-700 font-medium py-2 px-3 rounded-lg flex items-center justify-center gap-2 text-xs transition-colors">
                                            <i class="fas fa-print"></i> Cetak Bukti
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-span-1 xl:col-span-2 flex flex-col items-center justify-center py-16 text-center">
                                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4 text-gray-300 text-4xl">
                                    <i class="fas fa-history"></i>
                                </div>
                                <h4 class="text-gray-800 font-bold mb-1 text-lg">Belum Ada Riwayat</h4>
                                <p class="text-gray-500 text-sm">Tidak ada data riwayat pengembalian yang ditemukan.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div id="pagination" class="pagination mt-6 flex justify-center flex-wrap gap-2"></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6" data-aos="fade-up">
            <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center text-sm"><i class="fas fa-chart-line"></i></div>
                <h3 class="font-bold text-gray-800 text-lg">Statistik Pengembalian Bulanan</h3>
            </div>
            <div class="p-6">
                <div id="returnsChart" class="w-full" style="height: 320px;"></div>
            </div>
        </div>

        <footer class="border-t border-gray-200 pt-6 pb-2 text-center flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-gray-500 font-medium">Sistem Peminjaman Alat &copy; <?= date('Y') ?></p>
            <div class="flex flex-wrap justify-center items-center gap-3 text-xs font-medium text-gray-500">
                <span class="flex items-center gap-1"><i class="fas fa-clock text-orange-400"></i> <?= $pending_count ?> Antrean</span>
                <span class="flex items-center gap-1"><i class="fas fa-check-circle text-green-500"></i> <?= $accurate_stats['tepat_waktu'] ?? 0 ?> Tepat</span>
                <span class="flex items-center gap-1"><i class="fas fa-exclamation-triangle text-red-500"></i> <?= $accurate_stats['terlambat'] ?? 0 ?> Telat</span>
                <span class="flex items-center gap-1 ml-2"><i class="fas fa-sync text-primary-500"></i> <span id="currentTime"><?= date('H:i:s') ?></span></span>
            </div>
        </footer>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.35.0/dist/apexcharts.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    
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

            // --- SweetAlert Confirmations ---
            $('.confirm-return-btn').click(function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                Swal.fire({
                    title: 'Konfirmasi Pengembalian?',
                    text: 'Anda akan dialihkan ke halaman pengecekan kondisi alat.',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: 'Lanjutkan',
                    cancelButtonText: 'Batal',
                    customClass: { popup: 'rounded-2xl font-sans' }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingOverlay').removeClass('hidden').addClass('flex');
                        window.location.href = href;
                    }
                });
            });

            // Alerts Auto Close
            $('.close-alert').click(function() { $(this).parent('.alert-box').slideUp(300); });
            setTimeout(() => { $('.alert-box').slideUp(500); }, 4000);

            // Refresh Page
            $('#refreshBtn').click(function() {
                $(this).find('i').addClass('fa-spin');
                setTimeout(() => location.reload(), 400);
            });

            // Live Clock
            setInterval(() => {
                $('#currentTime').text(new Date().toLocaleTimeString('id-ID', { hour12: false }));
            }, 1000);

            // Hide Loading Overlay automatically
            $('#loadingOverlay').addClass('hidden').removeClass('flex');

            // --- Tab Switching Logic ---
            const savedStatus = localStorage.getItem('activeReturnTab') || 'menunggu';
            
            $('.status-tab').click(function() {
                const status = $(this).data('status');
                
                $('.status-tab').removeClass('active bg-primary-600 text-white').addClass('text-gray-600 bg-transparent');
                $('.status-tab .status-tab-count').removeClass('bg-white/20 text-white').addClass('bg-gray-100 text-gray-600');
                
                $(this).addClass('active bg-primary-600 text-white').removeClass('text-gray-600 bg-transparent');
                $(this).find('.status-tab-count').addClass('bg-white/20 text-white').removeClass('bg-gray-100 text-gray-600');
                
                $('.status-section').removeClass('active');
                $(`#section-${status}`).addClass('active');
                
                localStorage.setItem('activeReturnTab', status);
            });
            
            // Activate saved tab
            $(`.status-tab[data-status="${savedStatus}"]`).click();

            // Auto-refresh if there are pending returns (every 60s)
            <?php if ($pending_count > 0): ?>
                setTimeout(() => { location.reload(); }, 60000);
            <?php endif; ?>

            // --- FILTER LOGIC ---
            
            // Toggle Filter Panel
            $('#toggleFilterBtn').click(function() {
                $('#filterPanel').toggleClass('show');
                const icon = $(this).find('i');
                if ($('#filterPanel').hasClass('show')) {
                    icon.removeClass('fa-filter').addClass('fa-times');
                    $(this).addClass('bg-primary-100');
                } else {
                    icon.removeClass('fa-times').addClass('fa-filter');
                    $(this).removeClass('bg-primary-100');
                }
            });
            
            // Date Range Picker
            $('#dateRange').daterangepicker({
                locale: {
                    format: 'YYYY-MM-DD', separator: ' s/d ', applyLabel: 'Terapkan', cancelLabel: 'Batal',
                    daysOfWeek: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
                    monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                },
                autoUpdateInput: false,
                opens: 'center'
            });
            $('#dateRange').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('YYYY-MM-DD') + ' s/d ' + picker.endDate.format('YYYY-MM-DD'));
            });
            $('#dateRange').on('cancel.daterangepicker', function(ev, picker) { $(this).val(''); });
            
            // Quick Filter Buttons
            let currentQuickFilter = 'all';
            
            $('.filter-btn').click(function() {
                $('.filter-btn').removeClass('active bg-primary-600 text-white border-primary-600').addClass('bg-white text-gray-600');
                $(this).addClass('active bg-primary-600 text-white border-primary-600').removeClass('bg-white text-gray-600');
                
                currentQuickFilter = $(this).data('filter');
                
                // Sync with advanced dropdown
                if (currentQuickFilter === 'all') $('#penaltyStatusFilter').val('all');
                else $('#penaltyStatusFilter').val(currentQuickFilter);
                
                applyAllFilters();
            });
            
            // Filter Application
            function applyAllFilters() {
                const searchText = $('#searchInput').val().toLowerCase();
                const dateRange = $('#dateRange').val();
                const penaltyStatus = $('#penaltyStatusFilter').val();
                const minFine = parseInt($('#minFineFilter').val()) || 0;
                const maxFine = parseInt($('#maxFineFilter').val()) || Infinity;
                const toolName = $('#toolNameFilter').val().toLowerCase();
                
                let dateStart = null; let dateEnd = null;
                if (dateRange) {
                    const dates = dateRange.split(' s/d ');
                    if (dates.length === 2) { dateStart = dates[0]; dateEnd = dates[1]; }
                }
                
                $('#returnsGrid .request-item').each(function() {
                    const $item = $(this);
                    let show = true;
                    
                    if (searchText && ($item.data('search') || '').indexOf(searchText) === -1) show = false;
                    
                    if (show && dateStart && dateEnd) {
                        const itemDate = $item.data('tanggal');
                        if (itemDate && (itemDate < dateStart || itemDate > dateEnd)) show = false;
                    }
                    
                    if (show && penaltyStatus !== 'all' && $item.data('penalty') !== penaltyStatus) show = false;
                    
                    if (show && (minFine > 0 || maxFine !== Infinity)) {
                        const itemFine = parseInt($item.data('denda')) || 0;
                        if (itemFine < minFine || itemFine > maxFine) show = false;
                    }
                    
                    if (show && toolName && ($item.data('alat') || '').indexOf(toolName) === -1) show = false;
                    
                    // Toggle visibility WITHOUT interfering with pagination class right now
                    // We'll add a class 'filtered-visible' to help pagination
                    if(show) { $item.addClass('filtered-visible').show(); } 
                    else { $item.removeClass('filtered-visible').hide(); }
                });
                
                // Reset to page 1 and recalculate pagination
                currentPage = 1;
                updatePagination();
            }

            $('#resetFiltersBtn').click(function() {
                $('#searchInput, #dateRange, #minFineFilter, #maxFineFilter, #toolNameFilter').val('');
                $('#penaltyStatusFilter').val('all');
                $('.filter-btn').removeClass('active bg-primary-600 text-white').addClass('bg-white text-gray-600');
                $('.filter-btn[data-filter="all"]').addClass('active bg-primary-600 text-white').removeClass('bg-white text-gray-600');
                currentQuickFilter = 'all';
                applyAllFilters();
            });

            $('#applyFiltersBtn').click(applyAllFilters);
            
            // Search Debounce
            let searchTimeout;
            $('#searchInput, #toolNameFilter').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(applyAllFilters, 400);
            });
            $('#penaltyStatusFilter').change(applyAllFilters);

            // --- PAGINATION LOGIC ---
            let currentPage = 1;
            const itemsPerPage = 8; // Show 8 items per page on completed returns
            
            // Initially mark all items as visible to filter logic
            $('#returnsGrid .request-item').addClass('filtered-visible');

            function updatePagination() {
                const visibleItems = $('#returnsGrid .request-item.filtered-visible');
                const totalItems = visibleItems.length;
                const totalPages = Math.ceil(totalItems / itemsPerPage);
                
                const paginationContainer = $('#pagination');
                paginationContainer.empty();
                
                if (totalPages <= 1) {
                    // Just show all visible if 1 page
                    visibleItems.show();
                    return; 
                }
                
                let paginationHtml = `<button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''} class="px-3"><i class="fas fa-chevron-left"></i></button>`;
                
                const startPage = Math.max(1, currentPage - 2);
                const endPage = Math.min(totalPages, currentPage + 2);
                
                if (startPage > 1) {
                    paginationHtml += `<button onclick="changePage(1)">1</button>`;
                    if (startPage > 2) paginationHtml += `<button disabled class="border-transparent bg-transparent hover:bg-transparent">...</button>`;
                }
                
                for (let i = startPage; i <= endPage; i++) {
                    paginationHtml += `<button onclick="changePage(${i})" class="${i === currentPage ? 'active' : ''}">${i}</button>`;
                }
                
                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) paginationHtml += `<button disabled class="border-transparent bg-transparent hover:bg-transparent">...</button>`;
                    paginationHtml += `<button onclick="changePage(${totalPages})">${totalPages}</button>`;
                }
                
                paginationHtml += `<button onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''} class="px-3"><i class="fas fa-chevron-right"></i></button>`;
                
                paginationContainer.html(paginationHtml);
                
                // Hide all first, then show only the items for current page
                visibleItems.hide().each(function(index) {
                    if (index >= (currentPage - 1) * itemsPerPage && index < currentPage * itemsPerPage) {
                        $(this).show();
                    }
                });

                // Handle Empty State
                $('#noResultsMsg').remove();
                if(totalItems === 0) {
                    $('#returnsGrid').append('<div id="noResultsMsg" class="col-span-1 xl:col-span-2 text-center py-10"><div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400 text-2xl"><i class="fas fa-search"></i></div><p class="font-bold text-gray-700">Tidak ada data sesuai filter</p><p class="text-sm text-gray-500">Coba ubah kata kunci atau hapus filter</p></div>');
                }
            }
            
            // Expose globally for inline onclick
            window.changePage = function(page) {
                if (page < 1) return;
                const totalPages = Math.ceil($('#returnsGrid .request-item.filtered-visible').length / itemsPerPage);
                if (page > totalPages) return;
                currentPage = page;
                updatePagination();
                $('html, body').animate({ scrollTop: $('#section-selesai').offset().top - 30 }, 400);
            };

            // Run initial pagination
            updatePagination();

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
            
            // --- ApexCharts Logic ---
            function renderChart() {
                <?php
                $monthlyData = $returns_model->getMonthlyReturns(date('Y'));
                $months = []; $returns = []; $fines = [];
                foreach ($monthlyData as $month => $data) {
                    $months[] = date('M', strtotime($month . '-01'));
                    $returns[] = $data['returns'];
                    $fines[] = $data['fines'];
                }
                ?>
                var options = {
                    series: [
                        { name: 'Total Pengembalian', type: 'column', data: <?= json_encode($returns) ?> },
                        { name: 'Total Denda (Rp)', type: 'line', data: <?= json_encode($fines) ?> }
                    ],
                    chart: { 
                        height: 320, 
                        type: 'line', 
                        toolbar: { show: false },
                        fontFamily: 'Poppins, sans-serif'
                    },
                    stroke: { width: [0, 3], curve: 'smooth' },
                    colors: ['#8b5cf6', '#ef4444'], // Bright purple & Red
                    fill: {
                        type: ['solid', 'solid'],
                        opacity: [0.15, 1], // Transparent bars
                    },
                    dataLabels: {
                        enabled: true,
                        enabledOnSeries: [1],
                        style: { fontSize: '10px', fontWeight: 'bold' },
                        background: { borderWidth: 0, borderRadius: 4, dropShadow: { enabled: false } },
                        formatter: function(val) { return val > 0 ? (val / 1000).toFixed(0) + 'K' : ''; }
                    },
                    labels: <?= json_encode($months) ?>,
                    xaxis: {
                        labels: { style: { colors: '#6b7280', fontSize: '11px', fontWeight: 500 } },
                        axisBorder: { show: false },
                        axisTicks: { show: false }
                    },
                    yaxis: [
                        { 
                            title: { text: 'Frekuensi Pengembalian', style: { color: '#8b5cf6', fontWeight: 600 } },
                            labels: { style: { colors: '#6b7280' } }
                        },
                        { 
                            opposite: true, 
                            title: { text: 'Nominal Denda (Rp)', style: { color: '#ef4444', fontWeight: 600 } },
                            labels: { 
                                style: { colors: '#6b7280' },
                                formatter: function(val) { return val > 0 ? (val / 1000).toFixed(0) + 'K' : '0'; }
                            }
                        }
                    ],
                    tooltip: {
                        shared: true, intersect: false,
                        y: { formatter: function(val, { seriesIndex }) {
                                return seriesIndex === 0 ? val + ' Transaksi' : 'Rp ' + val.toLocaleString('id-ID');
                            }
                        }
                    },
                    grid: { borderColor: '#f3f4f6', strokeDashArray: 4, padding: { top: 0, right: 0, bottom: 0, left: 10 } },
                    legend: { position: 'top', horizontalAlign: 'right', markers: { radius: 12 } }
                };
                
                var chart = new ApexCharts(document.querySelector("#returnsChart"), options);
                chart.render();
            }
            renderChart();
        });
    </script>
</body>
</html>