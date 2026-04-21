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
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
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
        body { font-family: 'Poppins', sans-serif; background-color: theme('colors.background'); overflow-x: hidden; }
        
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
        
        /* Custom Inputs */
        .custom-input { border: 1px solid #d1d5db; border-radius: 0.5rem; padding: 0.5rem 1rem; width: 100%; outline: none; transition: all 0.2s; font-size: 0.875rem; background: white;}
        .custom-input:focus { border-color: #7e22ce; box-shadow: 0 0 0 3px #f3e8ff; }
        
        /* Tab Styles */
        .tab-btn { transition: all 0.3s ease; }
        .tab-btn.active { background-color: #f3e8ff; color: #7e22ce; border-color: #7e22ce; font-weight: 600; }
        .tab-content { display: none; animation: fadeIn 0.4s ease; }
        .tab-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Custom Table */
        .custom-table { width: 100%; border-collapse: collapse; text-align: left; }
        .custom-table th { background-color: #f9fafb; padding: 12px 16px; font-weight: 600; color: #4b5563; border-bottom: 2px solid #e5e7eb; font-size: 0.875rem; white-space: nowrap; }
        .custom-table td { padding: 12px 16px; border-bottom: 1px solid #f3f4f6; color: #374151; font-size: 0.875rem; vertical-align: middle; }
        .custom-table tbody tr:hover { background-color: #f9fafb; }
    </style>
</head>
<body class="text-gray-700 antialiased overflow-x-hidden">

    <div id="loadingOverlay" class="fixed inset-0 bg-white/80 z-[9999] flex items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="flex flex-col items-center gap-3 bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
            <div class="loader-spinner"></div>
            <p class="text-primary-700 font-bold text-sm animate-pulse" id="loadingText">Memuat data awal...</p>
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
        
        <div class="px-6 pb-6 border-b border-gray-100 flex items-center gap-4 mt-4 lg:mt-6">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-md shrink-0 overflow-hidden bg-gradient-to-br from-primary-400 to-primary-600 border-2 border-primary-50" id="userAvatarContainer">
                <?php 
                // Mengambil Session untuk Petugas
                $namaPetugas = session()->get('petugas_name') ?? ($user['name'] ?? 'Petugas');
                $fotoProfil = session()->get('petugas_foto') ?? ($user['foto_profil'] ?? null);
                
                // Cek ekstensi file (hapus slash awal jika ada agar FCPATH bekerja benar)
                $fotoProfilPath = ltrim($fotoProfil ?? '', '/');
                $fotoPath = !empty($fotoProfilPath) ? FCPATH . $fotoProfilPath : null;
                
                if (!empty($fotoProfilPath) && file_exists($fotoPath)): 
                ?>
                    <img src="<?= base_url($fotoProfilPath) ?>" alt="Foto Profil" id="userAvatarImg" class="w-full h-full object-cover">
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
            <a href="<?= base_url('petugas/returns') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Pengembalian">
                <i class="fas fa-undo-alt w-6 text-lg mr-3 group-hover:-translate-y-1 transition-transform text-center"></i>
                <span class="nav-text font-medium">Pengembalian</span>
            </a>
            <a href="<?= base_url('petugas/reports') ?>" class="nav-link flex items-center px-4 py-3 bg-primary-50 text-primary-700 rounded-xl font-semibold border-l-4 border-primary-600 shadow-sm group relative" data-tooltip="Laporan">
                <i class="fas fa-chart-bar w-6 text-lg mr-3 text-center"></i>
                <span class="nav-text">Laporan</span>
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
                        <i class="fas fa-chart-pie"></i>
                    </span>
                    Pusat Laporan
                </h1>
                <p class="text-gray-500 text-sm mt-1 ml-13">Analisis data peminjaman, performa denda, dan inventaris alat.</p>
            </div>
            <div class="flex items-center gap-2 w-full md:w-auto">
                <button id="refreshBtn" class="flex-1 md:flex-none flex justify-center items-center gap-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-5 py-2.5 rounded-xl font-medium transition-colors shadow-sm">
                    <i class="fas fa-sync-alt"></i> Segarkan
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="0">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-primary-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center text-xl shrink-0"><i class="fas fa-tools"></i></div>
                </div>
                <div class="text-3xl font-bold text-gray-800 mb-1" id="totalTools">-</div>
                <div class="text-sm font-medium text-gray-500">Total Jenis Alat</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center text-xl shrink-0"><i class="fas fa-clipboard-list"></i></div>
                </div>
                <div class="text-3xl font-bold text-gray-800 mb-1" id="totalLoans">-</div>
                <div class="text-sm font-medium text-gray-500">Total Peminjaman</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-xl shrink-0"><i class="fas fa-sync"></i></div>
                </div>
                <div class="text-3xl font-bold text-gray-800 mb-1" id="activeLoans">-</div>
                <div class="text-sm font-medium text-gray-500">Peminjaman Aktif</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-red-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-500 flex items-center justify-center text-xl shrink-0"><i class="fas fa-money-bill-wave"></i></div>
                </div>
                <div class="text-xl font-bold text-gray-800 mb-1 truncate" id="totalFines">-</div>
                <div class="text-sm font-medium text-gray-500">Total Nilai Denda</div>
            </div>
        </div>

        <div class="bg-white p-2 rounded-2xl shadow-sm border border-gray-100 mb-6 flex overflow-x-auto" data-aos="fade-up">
            <button class="tab-btn active px-5 py-3 rounded-xl text-sm font-medium text-gray-600 border border-transparent whitespace-nowrap flex items-center gap-2" data-target="loans">
                <i class="fas fa-journal-whills"></i> Laporan Peminjaman
            </button>
            <button class="tab-btn px-5 py-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 border border-transparent whitespace-nowrap flex items-center gap-2" data-target="tools">
                <i class="fas fa-tools"></i> Laporan Inventaris Alat
            </button>
            <button class="tab-btn px-5 py-3 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 border border-transparent whitespace-nowrap flex items-center gap-2" data-target="statistics">
                <i class="fas fa-chart-line"></i> Analitik & Grafik
            </button>
        </div>

        <div class="tab-content active" id="loans">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6" data-aos="fade-up">
                <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-700 text-sm flex items-center gap-2">
                        <i class="fas fa-filter text-primary-500"></i> Filter Laporan Peminjaman
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        <div class="md:col-span-3">
                            <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Tanggal Mulai</label>
                            <input type="date" id="loanStartDate" class="custom-input">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Tanggal Akhir</label>
                            <input type="date" id="loanEndDate" class="custom-input">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Status Peminjaman</label>
                            <select id="loanStatus" class="custom-input bg-white">
                                <option value="all">Semua Status</option>
                                <option value="menunggu">Menunggu</option>
                                <option value="disetujui">Disetujui</option>
                                <option value="dipinjam">Dipinjam</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="md:col-span-3 flex gap-2">
                            <button id="filterLoansBtn" class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-3 rounded-lg shadow-sm transition-colors text-sm flex items-center justify-center gap-2">
                                <i class="fas fa-search"></i> Terapkan
                            </button>
                            <button onclick="exportPDFPeminjaman()" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white border border-red-200 hover:border-red-600 font-medium py-2.5 px-3 rounded-lg transition-colors text-sm flex items-center justify-center gap-2" title="Unduh PDF">
                                <i class="fas fa-file-pdf"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-aos="fade-up">
                <div class="overflow-x-auto p-0">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Peminjaman</th>
                                <th>Peminjam</th>
                                <th>Tanggal Pinjam</th>
                                <th>Batas Kembali</th>
                                <th>Status</th>
                                <th class="text-center">Jml Item</th>
                                <th>Rincian Alat</th>
                            </tr>
                        </thead>
                        <tbody id="loansTableBody" class="divide-y divide-gray-100">
                            </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-content" id="tools">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
                <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-700 text-sm flex items-center gap-2">
                        <i class="fas fa-filter text-primary-500"></i> Filter Inventaris Alat
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        <div class="md:col-span-3">
                            <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Kategori</label>
                            <select id="toolCategory" class="custom-input bg-white">
                                <option value="all">Memuat Kategori...</option>
                            </select>
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Filter Kondisi</label>
                            <select id="toolCondition" class="custom-input bg-white">
                                <option value="all">Semua Kondisi</option>
                                <option value="Baik">Kondisi Baik</option>
                                <option value="Rusak ringan">Rusak Ringan</option>
                                <option value="Rusak berat">Rusak Berat</option>
                            </select>
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Urutkan Berdasar</label>
                            <select id="toolSortBy" class="custom-input bg-white">
                                <option value="nama_alat">Nama Alat</option>
                                <option value="stok">Sisa Stok Fisik</option>
                                <option value="kondisi">Status Kondisi</option>
                                <option value="nama_kategori">Nama Kategori</option>
                            </select>
                        </div>
                        <div class="md:col-span-3 flex gap-2">
                            <button id="filterToolsBtn" class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-3 rounded-lg shadow-sm transition-colors text-sm flex items-center justify-center gap-2">
                                <i class="fas fa-search"></i> Terapkan
                            </button>
                            <button onclick="exportPDFAlat()" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white border border-red-200 hover:border-red-600 font-medium py-2.5 px-3 rounded-lg transition-colors text-sm flex items-center justify-center gap-2" title="Unduh PDF">
                                <i class="fas fa-file-pdf"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto p-0">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Alat</th>
                                <th>Nama Alat</th>
                                <th>Kategori</th>
                                <th class="text-center">Sisa Stok</th>
                                <th>Kondisi Dominan</th>
                                <th>Harga Beli</th>
                            </tr>
                        </thead>
                        <tbody id="toolsTableBody" class="divide-y divide-gray-100">
                            </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-content" id="statistics">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
                <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-700 text-sm flex items-center gap-2">
                        <i class="fas fa-filter text-primary-500"></i> Atur Visualisasi Data
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        <div class="md:col-span-4">
                            <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Pilih Tahun</label>
                            <select id="statsYear" class="custom-input bg-white">
                                <?php foreach ($years as $year): ?>
                                    <option value="<?= $year ?>" <?= $year == $current_year ? 'selected' : '' ?>><?= $year ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Kelompokan Periode</label>
                            <select id="statsPeriod" class="custom-input bg-white">
                                <option value="monthly">Per Bulan</option>
                                <option value="quarterly">Triwulan (3 Bulan)</option>
                                <option value="yearly">Per Tahun</option>
                            </select>
                        </div>
                        <div class="md:col-span-4">
                            <button id="filterStatsBtn" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-3 rounded-lg shadow-sm transition-colors text-sm flex items-center justify-center gap-2">
                                <i class="fas fa-sync-alt"></i> Update Grafik
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2 mb-4 pb-3 border-b border-gray-100">
                        <i class="fas fa-chart-bar text-primary-500"></i> Frekuensi Peminjaman per Periode
                    </h3>
                    <div class="w-full relative h-[300px]">
                        <canvas id="loansChart"></canvas>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2 mb-4 pb-3 border-b border-gray-100">
                        <i class="fas fa-chart-line text-red-500"></i> Pertumbuhan Pendapatan Denda
                    </h3>
                    <div class="w-full relative h-[300px]">
                        <canvas id="finesChart"></canvas>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2 mb-4 pb-3 border-b border-gray-100">
                        <i class="fas fa-trophy text-yellow-500"></i> Top 5 Alat Paling Diminati
                    </h3>
                    <div class="w-full relative h-[300px]">
                        <canvas id="topToolsChart"></canvas>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2 mb-4 pb-3 border-b border-gray-100">
                        <i class="fas fa-users text-blue-500"></i> Top 5 Peminjam Paling Aktif
                    </h3>
                    <div class="w-full relative h-[300px]">
                        <canvas id="topBorrowersChart"></canvas>
                    </div>
                </div>

            </div>
        </div>

        <footer class="border-t border-gray-200 pt-6 pb-2 text-center flex flex-col md:flex-row justify-between items-center gap-4 mt-4">
            <p class="text-sm text-gray-500 font-medium">Sistem Peminjaman Alat &copy; <?= date('Y') ?></p>
            <div class="flex flex-wrap justify-center items-center gap-3 text-xs font-medium text-gray-500">
                <span class="flex items-center gap-1.5"><i class="fas fa-tools text-primary-500"></i> <span id="footerTotalTools">-</span> Data Alat</span>
                <span class="flex items-center gap-1.5"><i class="fas fa-hand-holding text-warning-500"></i> <span id="footerTotalLoans">-</span> Riwayat Pinjam</span>
                <span class="flex items-center gap-1.5"><i class="fas fa-check-circle text-green-500"></i> <span id="footerActiveLoans">-</span> Sedang Aktif</span>
                <span class="flex items-center gap-1.5 ml-2"><i class="fas fa-sync text-primary-400"></i> <span id="lastUpdateTime"><?= date('H:i:s') ?></span></span>
            </div>
        </footer>

    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <script>
        // Global variables for charts
        let loansChartInstance, finesChartInstance, topToolsChartInstance, topBorrowersChartInstance;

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
            });

            overlay.click(function() {
                sidebar.removeClass('mobile-open');
                overlay.addClass('hidden');
            });

            // --- Tab Switching Logic ---
            $('.tab-btn').click(function() {
                $('.tab-btn').removeClass('active bg-primary-50 text-primary-700 border-primary-600 hover:bg-gray-50').addClass('text-gray-600 hover:bg-gray-50');
                $(this).addClass('active bg-primary-50 text-primary-700 border-primary-600').removeClass('text-gray-600 hover:bg-gray-50');
                
                $('.tab-content').removeClass('active');
                $('#' + $(this).data('target')).addClass('active');
            });

            // Refresh Btn
            $('#refreshBtn').click(function() {
                $(this).find('i').addClass('fa-spin');
                setTimeout(() => location.reload(), 400);
            });

            // Real-time Clock
            setInterval(() => {
                $('#lastUpdateTime').text(new Date().toLocaleTimeString('id-ID', { hour12: false }));
            }, 1000);

            // --- Setup Flatpickr ---
            flatpickr("#loanStartDate", { dateFormat: "Y-m-d" });
            flatpickr("#loanEndDate", { dateFormat: "Y-m-d" });

            // --- AJAX DATA LOADING ---
            
            // 1. Dashboard Top Stats
            function loadDashboardStats() {
                $.ajax({
                    url: '<?= base_url("petugas/reports/getDashboardStats") ?>',
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $('#totalTools').text(response.data.total_tools);
                            $('#totalLoans').text(response.data.total_loans);
                            $('#activeLoans').text(response.data.active_loans);
                            $('#totalFines').text('Rp ' + formatNumber(response.data.total_fines));
                            
                            // Footer stats update
                            $('#footerTotalTools').text(response.data.total_tools);
                            $('#footerTotalLoans').text(response.data.total_loans);
                            $('#footerActiveLoans').text(response.data.active_loans);
                            
                            $('#loadingOverlay').addClass('hidden'); // Hide loading completely after first load
                        }
                    }
                });
            }

            // 2. Kategori untuk Dropdown
            function loadCategories() {
                $.ajax({
                    url: '<?= base_url("petugas/tools/getCategories") ?>',
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            let options = '<option value="all">Semua Kategori</option>';
                            response.data.forEach(c => {
                                options += `<option value="${c.id_kategori}">${c.nama_kategori}</option>`;
                            });
                            $('#toolCategory').html(options);
                        }
                    }
                });
            }

            // 3. Tabel Laporan Peminjaman
            function loadLoansReport() {
                const btn = $('#filterLoansBtn');
                btn.html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
                
                $.ajax({
                    url: '<?= base_url("petugas/reports/getLoansReport") ?>',
                    method: 'POST',
                    dataType: 'json',
                    data: JSON.stringify({
                        start_date: $('#loanStartDate').val(),
                        end_date: $('#loanEndDate').val(),
                        status: $('#loanStatus').val()
                    }),
                    contentType: 'application/json',
                    success: function(response) {
                        if (response.success) {
                            renderLoansTable(response.data);
                        }
                        btn.html('<i class="fas fa-search me-1"></i> Terapkan');
                    }
                });
            }

            function renderLoansTable(loans) {
                let html = '';
                if (loans.length === 0) {
                    html = '<tr><td colspan="8" class="text-center py-8 text-gray-500"><i class="fas fa-folder-open text-3xl mb-2 text-gray-300 block"></i> Tidak ada data peminjaman</td></tr>';
                } else {
                    loans.forEach((loan, index) => {
                        let statusClass = 'bg-gray-100 text-gray-600';
                        switch(loan.status) {
                            case 'menunggu': statusClass = 'bg-orange-50 text-orange-600 border border-orange-200'; break;
                            case 'disetujui': statusClass = 'bg-blue-50 text-blue-600 border border-blue-200'; break;
                            case 'dipinjam': statusClass = 'bg-green-50 text-green-600 border border-green-200'; break;
                            case 'selesai': statusClass = 'bg-gray-100 text-gray-600 border border-gray-200'; break;
                            case 'ditolak': statusClass = 'bg-red-50 text-red-600 border border-red-200'; break;
                        }
                        
                        html += `
                        <tr class="hover:bg-gray-50 transition-colors border-b border-gray-100 group">
                            <td class="px-4 py-3 font-medium text-gray-500 text-center">${index + 1}</td>
                            <td class="px-4 py-3 font-semibold text-primary-600">#${String(loan.id_peminjaman).padStart(4, '0')}</td>
                            <td class="px-4 py-3 font-medium text-gray-800">${loan.nama_peminjam || '-'}</td>
                            <td class="px-4 py-3 text-gray-600">${loan.tanggal_pinjam ? formatDateID(loan.tanggal_pinjam) : '-'}</td>
                            <td class="px-4 py-3 text-gray-600">${loan.tanggal_kembali ? formatDateID(loan.tanggal_kembali) : '-'}</td>
                            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider ${statusClass}">${loan.status}</span></td>
                            <td class="px-4 py-3 text-center"><span class="bg-gray-100 text-gray-700 px-2 py-0.5 rounded font-bold">${loan.total_items}</span></td>
                            <td class="px-4 py-3 text-xs text-gray-500">${loan.nama_alat || '-'}</td>
                        </tr>`;
                    });
                }
                $('#loansTableBody').html(html);
            }

            // 4. Tabel Laporan Alat
            function loadToolsReport() {
                const btn = $('#filterToolsBtn');
                btn.html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
                
                $.ajax({
                    url: '<?= base_url("petugas/reports/getToolsReport") ?>',
                    method: 'POST',
                    dataType: 'json',
                    data: JSON.stringify({
                        kategori: $('#toolCategory').val(),
                        kondisi: $('#toolCondition').val(),
                        sort_by: $('#toolSortBy').val(),
                        sort_order: 'ASC'
                    }),
                    contentType: 'application/json',
                    success: function(response) {
                        if (response.success) {
                            renderToolsTable(response.data);
                        }
                        btn.html('<i class="fas fa-search me-1"></i> Terapkan');
                    }
                });
            }

            function renderToolsTable(tools) {
                let html = '';
                if (tools.length === 0) {
                    html = '<tr><td colspan="7" class="text-center py-8 text-gray-500"><i class="fas fa-box-open text-3xl mb-2 text-gray-300 block"></i> Tidak ada data alat</td></tr>';
                } else {
                    tools.forEach((tool, index) => {
                        let kClass = 'bg-gray-100 text-gray-600';
                        if((tool.kondisi || '').toLowerCase() == 'baik') kClass = 'bg-green-50 text-green-600 border border-green-200';
                        else if((tool.kondisi || '').toLowerCase() == 'rusak ringan') kClass = 'bg-yellow-50 text-yellow-600 border border-yellow-200';
                        else if((tool.kondisi || '').toLowerCase() == 'rusak berat') kClass = 'bg-red-50 text-red-600 border border-red-200';

                        html += `
                        <tr class="hover:bg-gray-50 transition-colors border-b border-gray-100">
                            <td class="px-4 py-3 font-medium text-gray-500 text-center">${index + 1}</td>
                            <td class="px-4 py-3 text-xs font-semibold text-gray-400">#${tool.id_alat}</td>
                            <td class="px-4 py-3 font-bold text-gray-800">${tool.nama_alat}</td>
                            <td class="px-4 py-3"><span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs font-medium">${tool.nama_kategori || '-'}</span></td>
                            <td class="px-4 py-3 text-center"><span class="font-bold text-gray-700">${tool.stok || 0}</span></td>
                            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider ${kClass}">${tool.kondisi}</span></td>
                            <td class="px-4 py-3 font-medium text-gray-600">Rp ${formatNumber(tool.harga_beli)}</td>
                        </tr>`;
                    });
                }
                $('#toolsTableBody').html(html);
            }

            // 5. Setup & Update ChartJS
            function loadStatistics() {
                const btn = $('#filterStatsBtn');
                btn.html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
                const year = $('#statsYear').val();
                
                // Fetch Monthly Stats (Loans & Fines)
                $.ajax({
                    url: '<?= base_url("petugas/reports/getMonthlyStats") ?>',
                    method: 'GET',
                    data: { year: year },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            updateBarLineCharts(response.data);
                        }
                    }
                });
                
                // Fetch Top Borrowers
                $.ajax({
                    url: '<?= base_url("petugas/reports/getTopBorrowers") ?>',
                    method: 'GET',
                    data: { limit: 5 },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) updateTopBorrowersChart(response.data);
                    }
                });
                
                // Fetch Top Tools
                $.ajax({
                    url: '<?= base_url("petugas/reports/getMostBorrowedTools") ?>',
                    method: 'GET',
                    data: { limit: 5 },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) updateTopToolsChart(response.data);
                        btn.html('<i class="fas fa-sync-alt me-1"></i> Update Grafik');
                    }
                });
            }

            // Config General Chart.js
            Chart.defaults.font.family = "'Poppins', sans-serif";
            Chart.defaults.color = '#6b7280';

            function updateBarLineCharts(data) {
                const months = Object.keys(data);
                const totals = months.map(m => data[m].total);
                const fines = months.map(m => data[m].fines);
                
                // Chart Peminjaman (Bar)
                if (loansChartInstance) loansChartInstance.destroy();
                const ctxLoans = document.getElementById('loansChart').getContext('2d');
                loansChartInstance = new Chart(ctxLoans, {
                    type: 'bar',
                    data: {
                        labels: months.map(m => formatMonth(m)),
                        datasets: [{
                            label: 'Total Peminjaman',
                            data: totals,
                            backgroundColor: 'rgba(109, 40, 217, 0.8)',
                            borderRadius: 6,
                            borderSkipped: false
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, grid: { color: '#f3f4f6', drawBorder: false } },
                            x: { grid: { display: false } }
                        }
                    }
                });

                // Chart Denda (Line)
                if (finesChartInstance) finesChartInstance.destroy();
                const ctxFines = document.getElementById('finesChart').getContext('2d');
                finesChartInstance = new Chart(ctxFines, {
                    type: 'line',
                    data: {
                        labels: months.map(m => formatMonth(m)),
                        datasets: [{
                            label: 'Pendapatan Denda (Rp)',
                            data: fines,
                            borderColor: '#ef4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#ef4444',
                            pointBorderWidth: 2,
                            pointRadius: 4
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { 
                            legend: { display: false },
                            tooltip: { callbacks: { label: function(ctx) { return 'Rp ' + formatNumber(ctx.raw); } } }
                        },
                        scales: {
                            y: { 
                                beginAtZero: true, grid: { color: '#f3f4f6', drawBorder: false },
                                ticks: { callback: function(val) { return 'Rp ' + (val/1000) + 'K'; } }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }

            function updateTopToolsChart(data) {
                if (topToolsChartInstance) topToolsChartInstance.destroy();
                const ctx = document.getElementById('topToolsChart').getContext('2d');
                topToolsChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.map(i => truncateStr(i.nama_alat, 15)),
                        datasets: [{
                            label: 'Jml Dipinjam',
                            data: data.map(i => i.total_dipinjam),
                            backgroundColor: 'rgba(245, 158, 11, 0.8)',
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false, indexAxis: 'y',
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                            y: { grid: { display: false } }
                        }
                    }
                });
            }

            function updateTopBorrowersChart(data) {
                if (topBorrowersChartInstance) topBorrowersChartInstance.destroy();
                const ctx = document.getElementById('topBorrowersChart').getContext('2d');
                topBorrowersChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.map(i => truncateStr(i.nama, 15)),
                        datasets: [{
                            label: 'Total Transaksi',
                            data: data.map(i => i.jumlah_peminjaman),
                            backgroundColor: 'rgba(59, 130, 246, 0.8)',
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false, indexAxis: 'y',
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                            y: { grid: { display: false } }
                        }
                    }
                });
            }

            // --- Helper Functions ---
            function formatNumber(num) {
                return (num || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            function formatDateID(dateString) {
                if(!dateString) return '-';
                const options = { day: '2-digit', month: 'short', year: 'numeric' };
                return new Date(dateString).toLocaleDateString('id-ID', options);
            }

            function formatMonth(monthStr) {
                // expecting format YYYY-MM
                const date = new Date(monthStr + '-01');
                return date.toLocaleDateString('id-ID', { month: 'short' });
            }

            function truncateStr(str, n) {
                return (str.length > n) ? str.slice(0, n-1) + '...' : str;
            }

            // Logout Confirm
            $('#btnLogout').click(function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                Swal.fire({
                    title: 'Akhiri Sesi?',
                    text: 'Anda akan keluar dari panel.',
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

            // Action Triggers
            $('#filterLoansBtn').click(loadLoansReport);
            $('#filterToolsBtn').click(loadToolsReport);
            $('#filterStatsBtn').click(loadStatistics);

            // Initial Run
            $('#loadingOverlay').removeClass('hidden').addClass('flex');
            loadDashboardStats();
            loadCategories();
            loadLoansReport();
            loadToolsReport();
            loadStatistics();
        });

        // Global functions for PDF Export (Tetap menggunakan logic aslimu)
        function exportPDFPeminjaman() {
            // Karena UI baru tidak memakai month/year dropdown terpisah (melainkan date range),
            // fallback logic PDF tetap jalan atau dimodifikasi sedikit jika route backend nya masih pakai get parameters.
            const status = $('#loanStatus').val();
            let url = '<?= base_url("petugas/reports/exportPDFPeminjaman") ?>?status=' + (status === 'all' ? '' : status);
            window.open(url, '_blank');
        }

        function exportPDFAlat() {
            const kategori = $('#toolCategory').val();
            const kondisi = $('#toolCondition').val();
            let url = '<?= base_url("petugas/reports/exportPDFAlat") ?>';
            let params = [];
            if (kategori && kategori !== 'all') params.push('kategori=' + kategori);
            if (kondisi && kondisi !== 'all') params.push('kondisi=' + encodeURIComponent(kondisi));
            if (params.length > 0) url += '?' + params.join('&');
            window.open(url, '_blank');
        }
    </script>
</body>
</html>