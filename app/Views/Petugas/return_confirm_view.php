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
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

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

        /* Form Custom Controls */
        .custom-input { border: 1px solid #d1d5db; border-radius: 0.5rem; padding: 0.5rem 1rem; width: 100%; outline: none; transition: all 0.2s; font-size: 0.875rem; }
        .custom-input:focus { border-color: #7e22ce; box-shadow: 0 0 0 3px #f3e8ff; }
        
        /* Table Input specific */
        .input-kondisi { width: 100%; text-align: center; border: 1px solid #e5e7eb; border-radius: 0.375rem; padding: 0.25rem; font-size: 0.875rem; font-weight: 600; outline: none; transition: all 0.2s;}
        .input-kondisi.baik:focus { border-color: #10b981; box-shadow: 0 0 0 3px #d1fae5; }
        .input-kondisi.rusak-ringan:focus { border-color: #f59e0b; box-shadow: 0 0 0 3px #fef3c7; }
        .input-kondisi.rusak-berat:focus { border-color: #ef4444; box-shadow: 0 0 0 3px #fee2e2; }
        .input-kondisi.hilang:focus { border-color: #6b7280; box-shadow: 0 0 0 3px #f3f4f6; }
        .input-kondisi.is-invalid { border-color: #ef4444 !important; background-color: #fef2f2; color: #b91c1c; }

        /* Modal Overlay */
        #previewModal.show { display: flex !important; }
    </style>
</head>
<body class="text-gray-700 antialiased overflow-x-hidden">

    <div id="loadingOverlay" class="fixed inset-0 bg-white/80 z-[9999] hidden items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="flex flex-col items-center gap-3 bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
            <div class="loader-spinner"></div>
            <p class="text-primary-700 font-bold text-sm animate-pulse">Menyiapkan konfirmasi...</p>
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
                    <span class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shadow-inner">
                        <i class="fas fa-check-circle"></i>
                    </span>
                    Konfirmasi Pengembalian
                </h1>
                <p class="text-gray-500 text-sm mt-1 ml-13">Form konfirmasi barang kembali dan validasi kondisi alat.</p>
            </div>
            <div class="flex items-center gap-2 w-full md:w-auto">
                <a href="<?= base_url('petugas/returns') ?>" class="flex-1 md:flex-none flex justify-center items-center gap-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-5 py-2.5 rounded-xl font-medium transition-colors shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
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

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-5 py-4 rounded-xl shadow-sm mb-6 flex justify-between items-start alert-box" data-aos="zoom-in">
                <div class="flex items-start gap-3 mt-1">
                    <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 shrink-0"><i class="fas fa-exclamation-triangle"></i></div>
                    <ul class="list-disc list-inside text-sm font-medium space-y-1">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <button class="text-yellow-600 hover:text-yellow-800 close-alert bg-yellow-100 hover:bg-yellow-200 rounded-lg p-1.5 transition-colors shrink-0"><i class="fas fa-times"></i></button>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8" data-aos="fade-up">
            
            <div class="bg-primary-600 px-6 py-5 border-b border-primary-700 flex justify-between items-center flex-wrap gap-4">
                <h3 class="font-bold text-white text-lg flex items-center gap-2">
                    <i class="fas fa-clipboard-check text-primary-200"></i> Form Cek Barang Kembali
                </h3>
                <span class="bg-white/20 text-white border border-white/30 px-3 py-1 rounded-full text-xs font-bold tracking-wider">
                    ID Peminjaman: #<?= str_pad($loan->id_peminjaman, 4, '0', STR_PAD_LEFT) ?>
                </span>
            </div>

            <div class="p-6 lg:p-8">
                
                <div class="bg-gray-50 rounded-xl border border-gray-200 p-5 mb-8">
                    <div class="flex items-center gap-2 mb-4 pb-3 border-b border-gray-200">
                        <i class="fas fa-user-circle text-primary-500 text-lg"></i>
                        <h4 class="font-bold text-gray-800">Detail Peminjaman Asli</h4>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
                        <div class="space-y-3">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-200/50 pb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase">Nama Peminjam</span>
                                <span class="text-sm font-bold text-gray-800"><?= htmlspecialchars($loan->nama_peminjam) ?></span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-200/50 pb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase">NISN / NIP</span>
                                <span class="text-sm font-medium text-gray-700"><?= $loan->nisn ?? '-' ?></span>
                            </div>
                            <?php if (isset($loan->kelas) && $loan->kelas): ?>
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-200/50 pb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase">Kelas / Instansi</span>
                                <span class="text-sm font-medium text-gray-700"><?= $loan->kelas ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="space-y-3">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-200/50 pb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase">Tanggal Mulai Pinjam</span>
                                <span class="text-sm font-bold text-gray-800 flex items-center gap-1.5"><i class="fas fa-calendar-plus text-green-500"></i> <?= date('d/m/Y', strtotime($loan->tanggal_pinjam)) ?></span>
                            </div>
                            
                            <?php
                                $today = new DateTime();
                                $due_date = new DateTime($loan->tanggal_kembali);
                                $due_date->setTime(0, 0, 0); $today->setTime(0, 0, 0);
                                $isOverdue = $today > $due_date;
                                $interval = $isOverdue ? $today->diff($due_date)->days : 0;
                            ?>
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-200/50 pb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase">Batas Akhir (Deadline)</span>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold <?= $isOverdue ? 'text-red-600' : 'text-gray-800' ?> flex items-center gap-1.5"><i class="fas fa-hourglass-end <?= $isOverdue ? 'text-red-500' : 'text-orange-400' ?>"></i> <?= date('d/m/Y', strtotime($loan->tanggal_kembali)) ?></span>
                                    <?php if ($isOverdue): ?>
                                        <span class="bg-red-100 text-red-700 px-1.5 py-0.5 rounded text-[10px] font-bold">Telat <?= $interval ?> Hr</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-200/50 pb-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase">Total Keseluruhan Barang</span>
                                <span class="bg-primary-100 text-primary-700 px-2.5 py-0.5 rounded text-xs font-bold"><?= $loan->total_items ?> Item Valid</span>
                            </div>
                        </div>
                    </div>
                </div>

                <form id="confirmForm" action="<?= base_url('petugas/returns/confirm/' . $loan->id_peminjaman) ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="mb-8">
                        <label for="tanggal_dikembalikan" class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-calendar-check text-success-color mr-1"></i> Tanggal Pengembalian <span class="text-red-500">*</span>
                        </label>
                        <div class="relative w-full md:w-1/3">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar text-gray-400"></i>
                            </div>
                            <input type="text" id="tanggal_dikembalikan" name="tanggal_dikembalikan" class="custom-input pl-10" value="<?= date('Y-m-d') ?>" required onchange="calculateLateFine()">
                        </div>
                        <p class="text-xs text-gray-500 mt-2"><i class="fas fa-info-circle text-primary-400"></i> Pilih tanggal saat fisik barang diserahkan ke ruang petugas.</p>
                        
                        <div id="lateFineInfo" class="mt-3 bg-red-50 border border-red-200 text-red-700 p-3 rounded-xl text-sm font-medium flex items-center gap-3 hidden">
                            <i class="fas fa-exclamation-triangle text-lg"></i>
                            <div>
                                Keterlambatan terdeteksi! Denda telat: <strong id="lateFineAmount" class="text-red-800 text-base ml-1">Rp 0</strong>
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-3 border-b border-gray-100 pb-2">
                            <label class="text-sm font-bold text-gray-700 flex items-center gap-2">
                                <i class="fas fa-boxes text-primary-500"></i> Pengecekan Kondisi Alat (<span class="text-primary-600"><?= count($loan->alat_details) ?> Jenis</span>)
                            </label>
                            <span class="text-xs text-gray-500"><i class="fas fa-info-circle text-primary-400"></i> Inputkan jumlah fisik berdasarkan kondisinya</span>
                        </div>

                        <div class="overflow-x-auto bg-white rounded-xl border border-gray-200">
                            <table class="w-full text-sm text-left">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-3 border-b border-gray-200 text-center w-12">No</th>
                                        <th class="px-4 py-3 border-b border-gray-200 min-w-[150px]">Nama Alat</th>
                                        <th class="px-4 py-3 border-b border-gray-200 text-center w-24">Jml Pinjam</th>
                                        <th class="px-2 py-3 border-b border-gray-200 text-center text-green-700 bg-green-50/50 w-20">Baik</th>
                                        <th class="px-2 py-3 border-b border-gray-200 text-center text-yellow-700 bg-yellow-50/50 w-20">R. Ringan</th>
                                        <th class="px-2 py-3 border-b border-gray-200 text-center text-red-700 bg-red-50/50 w-20">R. Berat</th>
                                        <th class="px-2 py-3 border-b border-gray-200 text-center text-gray-700 bg-gray-100/50 w-20">Hilang</th>
                                        <th class="px-4 py-3 border-b border-gray-200 text-right min-w-[140px]">Denda Fisik (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php if (!empty($loan->alat_details)): ?>
                                        <?php $no = 1; foreach ($loan->alat_details as $alat): ?>
                                        <tr class="hover:bg-gray-50 transition-colors alat-row" data-alat-id="<?= $alat->id_alat ?>" data-jumlah="<?= $alat->jumlah ?>">
                                            <td class="px-4 py-3 text-center font-medium text-gray-500"><?= $no++ ?></td>
                                            <td class="px-4 py-3">
                                                <p class="font-bold text-gray-800 mb-0.5"><?= htmlspecialchars($alat->nama_alat) ?></p>
                                                <span class="text-[10px] bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded"><?= htmlspecialchars($alat->nama_kategori ?? '-') ?></span>
                                                <input type="hidden" name="harga_alat_<?= $alat->id_alat ?>" id="harga_alat_<?= $alat->id_alat ?>" value="<?= $alat->harga_beli ?? 0 ?>">
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center font-bold mx-auto text-xs" id="jumlah_pinjam_<?= $alat->id_alat ?>"><?= $alat->jumlah ?></div>
                                            </td>
                                            
                                            <td class="px-2 py-3">
                                                <input type="number" class="input-kondisi baik" name="kondisi_baik_<?= $alat->id_alat ?>" id="kondisi_baik_<?= $alat->id_alat ?>" data-alat-id="<?= $alat->id_alat ?>" data-kondisi="baik" value="<?= $alat->jumlah ?>" min="0" onchange="validateKondisi(<?= $alat->id_alat ?>); calculateDamageFine(<?= $alat->id_alat ?>)">
                                            </td>
                                            <td class="px-2 py-3">
                                                <input type="number" class="input-kondisi rusak-ringan" name="kondisi_rusak_ringan_<?= $alat->id_alat ?>" id="kondisi_rusak_ringan_<?= $alat->id_alat ?>" data-alat-id="<?= $alat->id_alat ?>" data-kondisi="rusak_ringan" value="0" min="0" onchange="validateKondisi(<?= $alat->id_alat ?>); calculateDamageFine(<?= $alat->id_alat ?>)">
                                            </td>
                                            <td class="px-2 py-3">
                                                <input type="number" class="input-kondisi rusak-berat" name="kondisi_rusak_berat_<?= $alat->id_alat ?>" id="kondisi_rusak_berat_<?= $alat->id_alat ?>" data-alat-id="<?= $alat->id_alat ?>" data-kondisi="rusak_berat" value="0" min="0" onchange="validateKondisi(<?= $alat->id_alat ?>); calculateDamageFine(<?= $alat->id_alat ?>)">
                                            </td>
                                            <td class="px-2 py-3">
                                                <input type="number" class="input-kondisi hilang" name="kondisi_hilang_<?= $alat->id_alat ?>" id="kondisi_hilang_<?= $alat->id_alat ?>" data-alat-id="<?= $alat->id_alat ?>" data-kondisi="hilang" value="0" min="0" onchange="validateKondisi(<?= $alat->id_alat ?>); calculateDamageFine(<?= $alat->id_alat ?>)">
                                            </td>
                                            
                                            <td class="px-4 py-3 text-right">
                                                <span class="font-bold text-red-600 block" id="denda_<?= $alat->id_alat ?>">Rp 0</span>
                                                <input type="hidden" name="denda_kerusakan_<?= $alat->id_alat ?>" id="denda_input_<?= $alat->id_alat ?>" value="0">
                                                <div class="text-[10px] text-gray-400 mt-1 leading-tight text-right" id="info_denda_<?= $alat->id_alat ?>"></div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-6 text-gray-500 bg-gray-50/50">
                                                <i class="fas fa-exclamation-circle mr-2"></i> Rincian alat tidak ditemukan dalam database.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        
                        <div>
                            <label for="catatan" class="block text-sm font-bold text-gray-700 mb-2">
                                <i class="fas fa-sticky-note text-warning-color mr-1"></i> Catatan Petugas (Opsional)
                            </label>
                            <textarea id="catatan" name="catatan" rows="4" class="custom-input w-full bg-gray-50" placeholder="Ketik keterangan atau kondisi khusus saat serah terima barang disini..."></textarea>
                        </div>
                        
                        <div class="bg-gray-800 rounded-xl p-5 text-white shadow-md relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 opacity-10">
                                <i class="fas fa-calculator" style="font-size: 100px;"></i>
                            </div>

                            <h4 class="font-bold text-sm text-gray-300 border-b border-gray-600 pb-2 mb-3 relative z-10"><i class="fas fa-receipt mr-2"></i> Rincian Total Denda</h4>
                            
                            <div class="flex justify-between items-center mb-2 relative z-10">
                                <span class="text-gray-300 text-sm">Denda Kerusakan:</span>
                                <span class="font-medium text-red-300" id="totalDamageFine">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center mb-3 relative z-10">
                                <span class="text-gray-300 text-sm">Denda Keterlambatan:</span>
                                <span class="font-medium text-orange-300" id="totalLateFineText">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-gray-600 relative z-10">
                                <span class="font-bold text-gray-100">TOTAL KESELURUHAN:</span>
                                <span class="text-xl font-black text-green-400" id="totalAllFine">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-6 border-t border-gray-200 mt-6">
                        <a href="<?= base_url('petugas/returns') ?>" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 px-6 py-2.5 rounded-xl font-medium text-sm transition-colors text-center shadow-sm">
                            Batalkan
                        </a>
                        <button type="button" onclick="previewConfirmation()" class="bg-primary-50 text-primary-700 border border-primary-200 hover:bg-primary-100 px-6 py-2.5 rounded-xl font-medium text-sm transition-colors text-center flex justify-center items-center gap-2 shadow-sm">
                            <i class="fas fa-eye"></i> Pratinjau
                        </button>
                        <button type="submit" id="submitBtn" class="bg-green-600 hover:bg-green-700 text-white px-8 py-2.5 rounded-xl font-semibold text-sm transition-colors shadow-md text-center flex justify-center items-center gap-2 hover:-translate-y-0.5">
                            <i class="fas fa-check-circle"></i> Proses Pengembalian
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <footer class="border-t border-gray-200 pt-6 pb-2 text-center text-sm text-gray-500 font-medium">
            <p>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Formulir ID #<?= str_pad($loan->id_peminjaman, 4, '0', STR_PAD_LEFT) ?></p>
        </footer>
    </main>

    <div id="previewModal" class="fixed inset-0 z-[60] hidden overflow-y-auto items-center justify-center" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div id="modalBackdrop" class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity"></div>
        
        <div class="relative bg-white rounded-2xl w-full max-w-3xl m-4 shadow-2xl overflow-hidden z-10 flex flex-col max-h-[90vh]">
            <div class="bg-primary-600 px-6 py-4 flex justify-between items-center shrink-0">
                <h5 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fas fa-eye text-primary-200"></i> Pratinjau Data Pengembalian
                </h5>
                <button type="button" class="closePreviewBtn text-primary-200 hover:text-white transition-colors w-8 h-8 rounded-lg hover:bg-primary-700 flex items-center justify-center">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            
            <div class="p-6 overflow-y-auto bg-gray-50/50">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex flex-col justify-center">
                        <span class="text-xs text-gray-500 uppercase font-semibold">Peminjam</span>
                        <span class="font-bold text-gray-800 text-lg"><?= htmlspecialchars($loan->nama_peminjam) ?></span>
                        <span class="text-xs text-gray-400 mt-1">ID Transaksi: #<?= str_pad($loan->id_peminjaman, 4, '0', STR_PAD_LEFT) ?></span>
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex flex-col justify-center">
                        <span class="text-xs text-gray-500 uppercase font-semibold">Tgl Pengembalian Final</span>
                        <span class="font-bold text-primary-700 text-lg" id="previewTanggal">-</span>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm mb-6">
                    <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                        <h6 class="font-bold text-gray-700 text-sm"><i class="fas fa-boxes mr-2 text-primary-500"></i> Rincian Final Fisik Alat</h6>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 text-gray-500 text-xs uppercase border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-2 font-medium">Alat</th>
                                    <th class="px-4 py-2 font-medium text-center">Jml</th>
                                    <th class="px-4 py-2 font-medium">Kondisi Hasil Cek</th>
                                    <th class="px-4 py-2 font-medium text-right">Denda Kerusakan</th>
                                </tr>
                            </thead>
                            <tbody id="previewAlatList" class="divide-y divide-gray-100">
                                </tbody>
                        </table>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h6 class="font-bold text-gray-700 text-sm mb-2"><i class="fas fa-sticky-note mr-2 text-primary-500"></i>Catatan:</h6>
                        <div class="bg-white p-3 rounded-lg border border-gray-200 text-sm text-gray-600 min-h-[80px]" id="previewCatatan">
                            -
                        </div>
                    </div>
                    <div class="bg-red-50 p-4 rounded-xl border border-red-200">
                        <h6 class="font-bold text-red-800 text-sm mb-3 border-b border-red-200/50 pb-2"><i class="fas fa-calculator mr-2"></i>Total Tagihan Denda</h6>
                        <div class="text-sm text-red-700 space-y-1.5" id="previewDenda">
                            </div>
                    </div>
                </div>

            </div>

            <div class="bg-white px-6 py-4 border-t border-gray-200 flex justify-end gap-3 shrink-0">
                <button type="button" class="closePreviewBtn bg-white border border-gray-300 text-gray-700 px-5 py-2 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors">
                    Tinjau Ulang
                </button>
                <button type="button" onclick="submitForm()" class="bg-green-600 text-white px-6 py-2 rounded-xl text-sm font-bold hover:bg-green-700 transition-colors shadow-sm flex items-center gap-2">
                    <i class="fas fa-check"></i> Ya, Simpan Permanen
                </button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
    // Initialize AOS
    AOS.init({ duration: 600, once: true, offset: 30 });

    $(document).ready(function() {
        // --- Sidebar Logic ---
        const sidebar = $('#sidebar');
        const mainContent = $('#mainContent');
        const toggleBtn = $('#toggleSidebarBtn');
        const mobileBtn = $('#mobileMenuBtn');
        const overlay = $('#sidebarOverlay');
        
        let isCollapsed = localStorage.getItem('sidebarState') === 'collapsed';
        if (isCollapsed && window.innerWidth >= 1024) applyCollapsed();

        function applyCollapsed() {
            sidebar.removeClass('sidebar-expanded').addClass('sidebar-collapsed');
            mainContent.removeClass('content-expanded').addClass('content-collapsed');
            toggleBtn.find('i').removeClass('fa-chevron-left').addClass('fa-chevron-right');
        }

        function applyExpanded() {
            sidebar.removeClass('sidebar-collapsed').addClass('sidebar-expanded');
            mainContent.removeClass('content-collapsed').addClass('content-expanded');
            toggleBtn.find('i').removeClass('fa-chevron-right').addClass('fa-chevron-left');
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

        // Logout
        $('#btnLogout').click(function(e) {
            e.preventDefault();
            const href = $(this).attr('href');
            Swal.fire({
                title: 'Akhiri Sesi?',
                text: 'Anda akan keluar dari sistem.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#9ca3af',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl font-sans' }
            }).then((result) => {
                if (result.isConfirmed) window.location.href = href;
            });
        });
        
        // Auto-dismiss alerts
        $('.close-alert').click(function() { $(this).parent('.alert-box').slideUp(300); });
        setTimeout(() => { $('.alert-box').slideUp(500); }, 5000);
        
        // Inisialisasi perhitungan & events
        <?php if (!empty($loan->alat_details)): ?>
            <?php foreach ($loan->alat_details as $alat): ?>
                initializeKondisiInputs(<?= $alat->id_alat ?>);
                validateKondisi(<?= $alat->id_alat ?>);
                calculateDamageFine(<?= $alat->id_alat ?>);
            <?php endforeach; ?>
        <?php endif; ?>
        
        calculateLateFine();
        
        // Initialize flatpickr (UI kalender modern)
        flatpickr("#tanggal_dikembalikan", {
            dateFormat: "Y-m-d",
            maxDate: "today",
            locale: "id", // Gunakan bahasa Indonesia
            disableMobile: "true",
            onChange: function(selectedDates, dateStr, instance) {
                calculateLateFine();
            }
        });

        // Close Modal Preview Events
        $('.closePreviewBtn, #modalBackdrop').click(function() {
            $('#previewModal').removeClass('show');
        });
    });

    // --- FUNGSI LOGIKA VALIDASI DAN DENDA (TIDAK ADA YG DIHILANGKAN) ---

    function initializeKondisiInputs(alatId) {
        var jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
        
        // Max attribute
        $('#kondisi_baik_' + alatId).attr('max', jumlahPinjam);
        $('#kondisi_rusak_ringan_' + alatId).attr('max', jumlahPinjam);
        $('#kondisi_rusak_berat_' + alatId).attr('max', jumlahPinjam);
        $('#kondisi_hilang_' + alatId).attr('max', jumlahPinjam);
        
        // Set initial baik if empty
        if ($('#kondisi_baik_' + alatId).val() === '') {
            $('#kondisi_baik_' + alatId).val(jumlahPinjam);
        }
        
        bindKondisiEvents(alatId);
    }

    function bindKondisiEvents(alatId) {
        var jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
        
        // Helper recalculate function for rr, rb, hilang
        function recalculateFromBad(element) {
            var val = parseInt(element.val()) || 0;
            var rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
            var rb = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
            var hl = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;

            var currentTotalBad = rr + rb + hl;

            // Jika total kerusakan melebihi pinjaman, cap value nya
            if(currentTotalBad > jumlahPinjam) {
                var overflow = currentTotalBad - jumlahPinjam;
                val = Math.max(0, val - overflow);
                element.val(val);
                
                // Recalculate bad after capping
                rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
                rb = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
                hl = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
            }

            var newBaik = Math.max(0, jumlahPinjam - (rr + rb + hl));
            $('#kondisi_baik_' + alatId).val(newBaik);

            validateKondisi(alatId);
            calculateDamageFine(alatId);
        }

        $('#kondisi_rusak_ringan_' + alatId).on('input', function() { recalculateFromBad($(this)); });
        $('#kondisi_rusak_berat_' + alatId).on('input', function() { recalculateFromBad($(this)); });
        $('#kondisi_hilang_' + alatId).on('input', function() { recalculateFromBad($(this)); });
        
        // Event untuk Baik (manual override)
        $('#kondisi_baik_' + alatId).on('input', function() {
            var baik = parseInt($(this).val()) || 0;
            var rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
            var rb = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
            var hl = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
            
            var otherTotal = rr + rb + hl;
            if (baik > jumlahPinjam - otherTotal) {
                baik = Math.max(0, jumlahPinjam - otherTotal);
                $(this).val(baik);
            }
            
            validateKondisi(alatId);
            calculateDamageFine(alatId);
        });
        
        // Prevent negative
        $('.input-kondisi[data-alat-id="' + alatId + '"]').on('blur', function() {
            var value = parseInt($(this).val()) || 0;
            if (value < 0) $(this).val(0);
            $(this).trigger('input');
        });
    }

    function validateKondisi(alatId) {
        var jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
        var baik = parseInt($('#kondisi_baik_' + alatId).val()) || 0;
        var rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
        var rb = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
        var hl = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
        
        var total = baik + rr + rb + hl;
        
        // Handle warning row creation using Tailwind classes
        if ($('#warning_' + alatId).length === 0) {
            var warningRow = '<tr class="bg-red-50" id="warning_' + alatId + '" style="display: none;">' +
                '<td colspan="8" class="px-4 py-2 border-b border-red-100">' +
                '<div class="flex items-center text-xs font-bold text-red-600">' +
                '<i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>' +
                '<span id="warning_msg_' + alatId + '"></span>' +
                '</div>' +
                '</td>' +
                '</tr>';
            $('.alat-row[data-alat-id="' + alatId + '"]').after(warningRow);
        }
        
        if (total > jumlahPinjam) {
            $('#warning_' + alatId).show();
            $('#warning_msg_' + alatId).text('Total kondisi (' + total + ') melebihi jumlah pinjam (' + jumlahPinjam + ')');
            $('.input-kondisi[data-alat-id="' + alatId + '"]').addClass('is-invalid border-red-500 bg-red-50');
            return false;
        } else if (total < jumlahPinjam) {
            $('#warning_' + alatId).show();
            $('#warning_msg_' + alatId).text('Total kondisi (' + total + ') kurang dari jumlah pinjam (' + jumlahPinjam + ')').removeClass('text-red-600').addClass('text-orange-600');
            $('.input-kondisi[data-alat-id="' + alatId + '"]').removeClass('is-invalid border-red-500 bg-red-50');
            return false;
        } else {
            $('#warning_' + alatId).hide();
            $('.input-kondisi[data-alat-id="' + alatId + '"]').removeClass('is-invalid border-red-500 bg-red-50');
            return true;
        }
    }

    function calculateDamageFine(alatId) {
        var rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
        var rb = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
        var hl = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
        var hargaAlat = parseFloat($('#harga_alat_' + alatId).val()) || 0;
        
        var dendaRR = (hargaAlat * 0.25) * rr;
        var dendaRB = (hargaAlat * 0.7) * rb;
        var dendaHl = (hargaAlat * 1) * hl;
        
        var totalDenda = dendaRR + dendaRB + dendaHl;
        
        var rincian = [];
        if (rr > 0) rincian.push('<span class="text-yellow-600">RR ('+rr+'x25%):</span> ' + formatRupiah(dendaRR));
        if (rb > 0) rincian.push('<span class="text-red-600">RB ('+rb+'x70%):</span> ' + formatRupiah(dendaRB));
        if (hl > 0) rincian.push('<span class="text-gray-600">HL ('+hl+'x100%):</span> ' + formatRupiah(dendaHl));
        
        $('#denda_' + alatId).text(formatRupiah(totalDenda));
        $('#denda_input_' + alatId).val(totalDenda);
        
        if (rincian.length > 0) {
            $('#info_denda_' + alatId).html(rincian.join('<br>')).show();
        } else {
            $('#info_denda_' + alatId).html('Aman').show();
        }
        
        calculateTotalFines();
    }

    function calculateLateFine() {
        var returnDate = $('#tanggal_dikembalikan').val();
        var dueDate = '<?= $loan->tanggal_kembali ?>';
        
        if (!returnDate || !dueDate) return;
        
        var returnDateObj = new Date(returnDate);
        var dueDateObj = new Date(dueDate);
        
        returnDateObj.setHours(0, 0, 0, 0);
        dueDateObj.setHours(0, 0, 0, 0);
        
        var timeDiff = returnDateObj.getTime() - dueDateObj.getTime();
        var daysLate = Math.ceil(timeDiff / (1000 * 3600 * 24));
        
        var lateFine = 0;
        
        if (daysLate > 0) {
            lateFine = daysLate * 5000;
            $('#lateFineInfo').removeClass('hidden');
            $('#lateFineAmount').text(formatRupiah(lateFine) + ' (' + daysLate + ' hari)');
            $('#totalLateFineText').text(formatRupiah(lateFine));
        } else {
            $('#lateFineInfo').addClass('hidden');
            $('#totalLateFineText').text('Rp 0');
        }

        // Simpan nilai mentah telat ke attribute (jika butuh referensi)
        $('#totalLateFineText').attr('data-value', lateFine);
        
        calculateTotalFines();
    }

    function calculateTotalFines() {
        var totalDamage = 0;
        
        <?php if (!empty($loan->alat_details)): ?>
            <?php foreach ($loan->alat_details as $alat): ?>
                var denda = parseFloat($('#denda_input_<?= $alat->id_alat ?>').val()) || 0;
                totalDamage += denda;
            <?php endforeach; ?>
        <?php endif; ?>
        
        var lateFine = parseFloat($('#totalLateFineText').attr('data-value')) || 0;
        
        $('#totalDamageFine').text(formatRupiah(totalDamage));
        var totalAll = totalDamage + lateFine;
        $('#totalAllFine').text(formatRupiah(totalAll));
    }

    function formatRupiah(angka) {
        if (angka === 0 || !angka) return 'Rp 0';
        var number_string = Math.round(angka).toString().replace(/[^,\d]/g, ''),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        
        if (ribuan) {
            var separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        return 'Rp ' + rupiah;
    }

    function previewConfirmation() {
        // Cek validasi
        var isValid = true;
        var errorMessages = [];
        
        <?php if (!empty($loan->alat_details)): ?>
            <?php foreach ($loan->alat_details as $alat): ?>
                if (!validateKondisi(<?= $alat->id_alat ?>)) {
                    isValid = false;
                    errorMessages.push('Hitungan kondisi fisik "<?= $alat->nama_alat ?>" belum sesuai dengan jumlah yang dipinjam.');
                }
            <?php endforeach; ?>
        <?php endif; ?>
        
        if (!isValid) {
            Swal.fire({
                icon: 'error',
                title: 'Data Fisik Tidak Sesuai',
                text: errorMessages[0], // Tampilkan error pertama saja biar rapi
                confirmButtonColor: '#ef4444',
                customClass: { popup: 'rounded-2xl font-sans' }
            });
            return;
        }
        
        // Prepare data for Preview Modal
        var returnDate = $('#tanggal_dikembalikan').val();
        var catatan = $('#catatan').val() || '-';
        var totalLateFine = $('#totalLateFineText').text();
        var totalDamageFine = $('#totalDamageFine').text();
        var totalAllFine = $('#totalAllFine').text();
        
        // Format Tgl untuk preview
        if (returnDate) {
            var dateParts = returnDate.split('-');
            $('#previewTanggal').text(dateParts[2] + '/' + dateParts[1] + '/' + dateParts[0]);
        } else {
            $('#previewTanggal').text('-');
        }
        
        $('#previewCatatan').html(catatan.replace(/\n/g, "<br>"));
        $('#previewDenda').html(
            `<div class="flex justify-between border-b border-red-200/50 pb-1 mb-1"><span>Denda Keterlambatan:</span> <span>${totalLateFine}</span></div>` +
            `<div class="flex justify-between border-b border-red-200/50 pb-1 mb-1"><span>Denda Kerusakan:</span> <span>${totalDamageFine}</span></div>` +
            `<div class="flex justify-between font-black mt-2 text-base"><span>TOTAL TAGIHAN:</span> <span>${totalAllFine}</span></div>`
        );
        
        // Prepare list Alat untuk preview
        var previewAlatHtml = '';
        <?php if (!empty($loan->alat_details)): ?>
            <?php foreach ($loan->alat_details as $alat): ?>
                var baik = parseInt($('#kondisi_baik_<?= $alat->id_alat ?>').val()) || 0;
                var rr = parseInt($('#kondisi_rusak_ringan_<?= $alat->id_alat ?>').val()) || 0;
                var rb = parseInt($('#kondisi_rusak_berat_<?= $alat->id_alat ?>').val()) || 0;
                var hilang = parseInt($('#kondisi_hilang_<?= $alat->id_alat ?>').val()) || 0;
                var denda = parseFloat($('#denda_input_<?= $alat->id_alat ?>').val()) || 0;
                
                var kondisiParts = [];
                if (baik > 0) kondisiParts.push(`<span class="bg-green-50 text-green-600 px-1.5 rounded mr-1 whitespace-nowrap">Baik: ${baik}</span>`);
                if (rr > 0) kondisiParts.push(`<span class="bg-yellow-50 text-yellow-600 px-1.5 rounded mr-1 whitespace-nowrap">R.Ringan: ${rr}</span>`);
                if (rb > 0) kondisiParts.push(`<span class="bg-red-50 text-red-600 px-1.5 rounded mr-1 whitespace-nowrap">R.Berat: ${rb}</span>`);
                if (hilang > 0) kondisiParts.push(`<span class="bg-gray-100 text-gray-600 px-1.5 rounded mr-1 whitespace-nowrap">Hilang: ${hilang}</span>`);
                
                var dendaText = denda > 0 ? `<span class="text-red-600 font-bold">${formatRupiah(denda)}</span>` : '<span class="text-gray-400">-</span>';
                
                previewAlatHtml += `
                    <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold text-gray-800"><?= $alat->nama_alat ?></td>
                        <td class="px-4 py-3 text-center"><span class="bg-primary-50 text-primary-700 px-2 py-0.5 rounded font-bold text-xs"><?= $alat->jumlah ?></span></td>
                        <td class="px-4 py-3 text-xs leading-relaxed">${kondisiParts.join('')}</td>
                        <td class="px-4 py-3 text-right">${dendaText}</td>
                    </tr>
                `;
            <?php endforeach; ?>
        <?php endif; ?>
        
        $('#previewAlatList').html(previewAlatHtml);
        
        // Show Modal
        $('#previewModal').addClass('show');
    }

    function submitForm() {
        $('#loadingOverlay').removeClass('hidden').addClass('flex');
        $('#previewModal').removeClass('show');
        $('#confirmForm').submit();
    }

    // Intercept form submit untuk validasi akhir
    $('#confirmForm').on('submit', function(e) {
        var isValid = true;
        <?php if (!empty($loan->alat_details)): ?>
            <?php foreach ($loan->alat_details as $alat): ?>
                if (!validateKondisi(<?= $alat->id_alat ?>)) { isValid = false; }
            <?php endforeach; ?>
        <?php endif; ?>
        
        if (!isValid) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Data Fisik Tidak Sesuai',
                text: 'Mohon pastikan total unit per kondisi sesuai dengan jumlah awal alat yang dipinjam.',
                confirmButtonColor: '#ef4444',
                customClass: { popup: 'rounded-2xl font-sans' }
            });
            return false;
        }
        
        $('#loadingOverlay').removeClass('hidden').addClass('flex');
        return true;
    });

    </script>
</body>
</html>