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
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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
        table.dataTable { border-collapse: collapse; width: 100%; }
        table.dataTable thead th { border-bottom: 2px solid #e5e7eb; background-color: #f9fafb; font-weight: 600; color: #4b5563; padding: 12px 16px; text-align: left; }
        table.dataTable tbody td { border-bottom: 1px solid #e5e7eb; padding: 12px 16px; color: #374151; vertical-align: middle; }
        table.dataTable tbody tr:hover { background-color: #f9fafb; }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button { padding: 0.25rem 0.75rem; margin: 0 0.25rem; border-radius: 0.375rem; border: 1px solid #e5e7eb; background: white; cursor: pointer; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #7e22ce; color: white !important; border-color: #7e22ce; }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) { background: #f3f4f6; }
        .dataTables_filter input { border: 1px solid #d1d5db; border-radius: 0.375rem; padding: 0.25rem 0.5rem; outline: none; }
        .dataTables_filter input:focus { border-color: #7e22ce; ring: 2px solid #e9d5ff; }
        
        /* Modal Backdrop */
        .modal-backdrop { background-color: rgba(0, 0, 0, 0.5); backdrop-filter: blur(2px); }
    </style>
</head>
<body class="text-gray-700 antialiased overflow-x-hidden">

    <div class="lg:hidden fixed top-0 w-full bg-white shadow-sm z-40 flex items-center justify-between p-4">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded bg-primary-100 text-primary-700 flex items-center justify-center font-bold">
                <?= isset($user['name']) ? strtoupper(substr($user['name'], 0, 1)) : 'P' ?>
            </div>
            <span class="font-semibold text-gray-800">Panel Petugas</span>
        </div>
        <button id="mobileMenuBtn" class="text-gray-600 hover:text-primary-600 focus:outline-none">
            <i class="fas fa-bars text-2xl"></i>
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
                
                // 3. Cek apakah string foto tidak kosong dan file-nya ada di server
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
            <a href="<?= base_url('petugas/tools') ?>" class="nav-link flex items-center px-4 py-3 bg-primary-50 text-primary-700 rounded-xl font-semibold border-l-4 border-primary-600 shadow-sm group relative" data-tooltip="Data Alat">
                <i class="fas fa-tools w-6 text-lg mr-3 text-center"></i>
                <span class="nav-text">Data Alat</span>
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

    <main id="mainContent" class="content-expanded min-h-screen p-4 pt-20 lg:pt-8 lg:p-8">
        
        <div class="bg-white rounded-2xl p-6 mb-8 shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Monitoring Data Alat</h1>
                <p class="text-gray-500 text-sm mt-1">Pantau ketersediaan dan kondisi alat di sistem peminjaman.</p>
            </div>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <span class="bg-primary-50 text-primary-700 px-4 py-2 rounded-lg font-semibold text-sm border border-primary-100 shadow-sm hidden sm:inline-block">
                    <?= count($tools) ?> Jenis Alat
                </span>
                <button id="refreshBtn" class="flex-1 md:flex-none flex items-center justify-center gap-2 border-2 border-gray-200 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-50 hover:border-gray-300 font-medium transition-colors">
                    <i class="fas fa-sync-alt"></i> Segarkan
                </button>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-sm mb-6 flex justify-between items-center alert-box">
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-xl"></i>
                    <p class="font-medium"><?= session()->getFlashdata('success') ?></p>
                </div>
                <button class="text-green-500 hover:text-green-700 close-alert"><i class="fas fa-times"></i></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-sm mb-6 flex justify-between items-center alert-box">
                <div class="flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-xl"></i>
                    <p class="font-medium"><?= session()->getFlashdata('error') ?></p>
                </div>
                <button class="text-red-500 hover:text-red-700 close-alert"><i class="fas fa-times"></i></button>
            </div>
        <?php endif; ?>

        <?php
        $totalAlat = count($tools);
        $totalStok = 0;
        $baikCount = 0;
        $rusakRingan = 0;
        $rusakBerat = 0;
        $hilang = 0;
        $tersedia = 0;

        foreach ($tools as $tool) {
            $totalStok += $tool['stok'] ?? 0;
            if (($tool['kondisi'] ?? '') == 'Baik') $baikCount++;
            if (($tool['stok'] ?? 0) > 0) $tersedia++;
            $rusakRingan += $tool['stok_rusak_ringan'] ?? 0;
            $rusakBerat += $tool['stok_rusak_berat'] ?? 0;
            $hilang += $tool['stok_hilang'] ?? 0;
        }
        ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-primary-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="text-gray-500 text-sm font-medium mb-1">Total Jenis Alat</div>
                <div class="text-3xl font-bold text-gray-800"><?= $totalAlat ?></div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="text-gray-500 text-sm font-medium mb-1">Total Stok Keseluruhan</div>
                <div class="text-3xl font-bold text-gray-800"><?= $totalStok ?></div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="text-gray-500 text-sm font-medium mb-1">Jenis Kondisi Baik</div>
                <div class="text-3xl font-bold text-gray-800"><?= $baikCount ?></div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all relative overflow-hidden group z-10">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-primary-50 rounded-full opacity-50 group-hover:scale-150 transition-transform -z-10"></div>
                <div class="text-gray-500 text-sm font-medium mb-1">Jenis Tersedia (Stok > 0)</div>
                <div class="text-3xl font-bold text-primary-600"><?= $tersedia ?></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-yellow-50 text-yellow-500 flex items-center justify-center text-2xl shrink-0"><i class="fas fa-tools"></i></div>
                <div>
                    <h4 class="text-2xl font-bold text-gray-800 leading-none mb-1"><?= $rusakRingan ?></h4>
                    <p class="text-sm text-gray-500 font-medium">Stok Rusak Ringan</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-red-50 text-red-500 flex items-center justify-center text-2xl shrink-0"><i class="fas fa-dumpster-fire"></i></div>
                <div>
                    <h4 class="text-2xl font-bold text-gray-800 leading-none mb-1"><?= $rusakBerat ?></h4>
                    <p class="text-sm text-gray-500 font-medium">Stok Rusak Berat</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center text-2xl shrink-0"><i class="fas fa-search-minus"></i></div>
                <div>
                    <h4 class="text-2xl font-bold text-gray-800 leading-none mb-1"><?= $hilang ?></h4>
                    <p class="text-sm text-gray-500 font-medium">Stok Hilang</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
            <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-filter text-primary-500"></i> Filter Pencarian
                </h3>
            </div>
            <div class="p-6">
                <form method="GET" action="<?= base_url('petugas/tools') ?>" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <div class="md:col-span-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Alat</label>
                        <input type="text" name="search" value="<?= $_GET['search'] ?? '' ?>" placeholder="Cari..." class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary-200 focus:border-primary-500 transition-colors">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select name="kategori" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary-200 focus:border-primary-500 transition-colors bg-white">
                            <option value="all">Semua Kategori</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category->id_kategori ?>" <?= ($_GET['kategori'] ?? '') == $category->id_kategori ? 'selected' : '' ?>>
                                    <?= $category->nama_kategori ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi Dominan</label>
                        <select name="kondisi" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-primary-200 focus:border-primary-500 transition-colors bg-white">
                            <option value="all">Semua Kondisi</option>
                            <option value="Baik" <?= ($_GET['kondisi'] ?? '') == 'Baik' ? 'selected' : '' ?>>Baik</option>
                            <option value="Rusak ringan" <?= ($_GET['kondisi'] ?? '') == 'Rusak ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                            <option value="Rusak berat" <?= ($_GET['kondisi'] ?? '') == 'Rusak berat' ? 'selected' : '' ?>>Rusak Berat</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-4 rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-search"></i> Terapkan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
            <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-white">
                <h3 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center"><i class="fas fa-list"></i></span> 
                    Daftar Alat
                </h3>
            </div>
            
            <div class="p-6">
                <?php if (!empty($tools)): ?>
                    <table id="toolsTable" class="w-full text-sm text-left">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Visual</th>
                                <th>Informasi Alat</th>
                                <th>Kategori</th>
                                <th>Stok Baik</th>
                                <th>Kerusakan</th>
                                <th>Kondisi Dominan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($tools as $tool): ?>
                                <?php
                                $stock = $tool['stok'] ?? 0;
                                $stockClass = $stock >= 10 ? 'bg-green-100 text-green-700' : ($stock >= 5 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700');
                                
                                $kondisi = $tool['kondisi'] ?? 'Baik';
                                if(strtolower($kondisi) == 'baik') $condBadge = 'bg-green-100 text-green-700';
                                elseif(strtolower($kondisi) == 'rusak ringan') $condBadge = 'bg-yellow-100 text-yellow-700';
                                else $condBadge = 'bg-red-100 text-red-700';
                                ?>
                                <tr class="hover:bg-gray-50 transition-colors group border-b border-gray-100 last:border-0">
                                    <td class="font-medium text-gray-500"><?= $no++ ?></td>
                                    <td>
                                        <?php if (!empty($tool['foto_alat']) && file_exists(FCPATH . 'uploads/foto_alat/' . $tool['foto_alat'])): ?>
                                            <img src="<?= base_url('uploads/foto_alat/' . $tool['foto_alat']) ?>" class="w-12 h-12 rounded-lg object-cover shadow-sm border border-gray-200">
                                        <?php else: ?>
                                            <div class="w-12 h-12 rounded-lg bg-primary-50 text-primary-400 flex items-center justify-center border border-primary-100">
                                                <i class="fas fa-toolbox text-xl"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <p class="font-bold text-gray-800 mb-0.5"><?= $tool['nama_alat'] ?></p>
                                        <span class="text-xs font-medium text-primary-600 bg-primary-50 px-2 py-0.5 rounded">ID: #<?= $tool['id_alat'] ?></span>
                                    </td>
                                    <td class="text-gray-600"><?= $tool['nama_kategori'] ?? 'Tanpa Kategori' ?></td>
                                    <td><span class="px-3 py-1 rounded-full text-xs font-bold <?= $stockClass ?>"><?= $stock ?> Unit</span></td>
                                    <td>
                                        <div class="text-xs font-medium space-y-1">
                                            <div class="flex justify-between w-24"><span class="text-yellow-600">R. Ringan:</span> <span class="text-gray-700"><?= $tool['stok_rusak_ringan'] ?? 0 ?></span></div>
                                            <div class="flex justify-between w-24"><span class="text-red-600">R. Berat:</span> <span class="text-gray-700"><?= $tool['stok_rusak_berat'] ?? 0 ?></span></div>
                                            <div class="flex justify-between w-24"><span class="text-gray-500">Hilang:</span> <span class="text-gray-700"><?= $tool['stok_hilang'] ?? 0 ?></span></div>
                                        </div>
                                    </td>
                                    <td><span class="px-3 py-1 rounded-full text-xs font-bold <?= $condBadge ?>"><?= ucfirst($kondisi) ?></span></td>
                                    <td>
                                        <button onclick='showToolDetail(<?= json_encode($tool, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-box-open text-3xl text-gray-400"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800 mb-2">Tidak Ada Data Ditemukan</h4>
                        <p class="text-gray-500 mb-6">Alat yang Anda cari tidak tersedia atau filter terlalu spesifik.</p>
                        <a href="<?= base_url('petugas/tools') ?>" class="inline-flex items-center gap-2 bg-primary-600 text-white px-5 py-2.5 rounded-lg hover:bg-primary-700 font-medium transition-colors">
                            <i class="fas fa-redo"></i> Reset Pencarian
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <footer class="border-t border-gray-200 pt-6 pb-2 text-center">
            <p class="text-sm text-gray-500 font-medium">Sistem Peminjaman Alat &copy; <?= date('Y') ?> <span class="text-primary-600 ml-1">Panel Petugas</span></p>
        </footer>

    </main>

    <div id="toolModal" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            
            <div id="modalBackdrop" class="fixed inset-0 bg-gray-900 bg-opacity-40 backdrop-blur-sm transition-opacity opacity-0" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            <div id="modalPanel" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl w-full opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg leading-6 font-bold text-gray-900 flex items-center gap-2" id="modal-title">
                        <div class="w-8 h-8 rounded bg-primary-50 text-primary-600 flex items-center justify-center text-sm"><i class="fas fa-info"></i></div>
                        Rincian Alat
                    </h3>
                    <button type="button" class="closeModalBtn text-gray-400 hover:text-red-500 hover:bg-red-50 w-8 h-8 rounded-lg flex items-center justify-center transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="bg-gray-50 px-6 py-6" id="toolDetailContent">
                    </div>

                <div class="bg-white px-6 py-4 border-t border-gray-100 flex justify-end">
                    <button type="button" class="closeModalBtn bg-white border border-gray-300 rounded-lg shadow-sm px-5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none transition-colors">
                        Tutup Panel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Setup DataTable with Tailwind Styling touches
            if ($('#toolsTable tbody tr').length) {
                $('#toolsTable').DataTable({
                    responsive: true,
                    language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
                    pageLength: 10,
                    order: [[0, 'asc']],
                    dom: '<"flex flex-col md:flex-row justify-between items-center mb-4"lf>rt<"flex flex-col md:flex-row justify-between items-center mt-4"ip>'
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

            // Alerts
            $('.close-alert').click(function() {
                $(this).parent('.alert-box').slideUp(300);
            });
            setTimeout(() => { $('.alert-box').slideUp(500); }, 4000);

            // Refresh Btn
            $('#refreshBtn').click(function() {
                $(this).find('i').addClass('fa-spin');
                setTimeout(() => location.reload(), 400);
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

            // Modal Close Logic
            $('.closeModalBtn').click(function() {
                const backdrop = $('#modalBackdrop');
                const panel = $('#modalPanel');
                
                backdrop.removeClass('opacity-100').addClass('opacity-0');
                panel.removeClass('opacity-100 translate-y-0 sm:scale-100').addClass('opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95');
                
                setTimeout(() => { $('#toolModal').addClass('hidden'); }, 300);
            });
        });

        // Function to populate and show Modal
        function showToolDetail(tool) {
            const baseUrl = '<?= base_url() ?>';
            const fotoUrl = tool.foto_alat ? `${baseUrl}uploads/foto_alat/${tool.foto_alat}` : null;
            
            const totalFisik = (parseInt(tool.stok) || 0) + (parseInt(tool.stok_rusak_ringan) || 0) + (parseInt(tool.stok_rusak_berat) || 0) + (parseInt(tool.stok_hilang) || 0);

            let kondColor = 'text-green-700 bg-green-100';
            if((tool.kondisi || '').toLowerCase() == 'rusak ringan') kondColor = 'text-yellow-700 bg-yellow-100';
            if((tool.kondisi || '').toLowerCase() == 'rusak berat') kondColor = 'text-red-700 bg-red-100';

            const html = `
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="w-full md:w-1/3 flex flex-col gap-3">
                        ${fotoUrl ? 
                            `<img src="${fotoUrl}" class="w-full h-48 object-cover rounded-xl shadow-sm border border-gray-200">` : 
                            `<div class="w-full h-48 bg-primary-50 rounded-xl border border-primary-100 flex items-center justify-center">
                                <i class="fas fa-toolbox text-5xl text-primary-300"></i>
                            </div>`
                        }
                        <div class="bg-white p-3 rounded-xl border border-gray-200 text-center shadow-sm">
                            <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">Kondisi Dominan</p>
                            <span class="inline-block mt-1 px-3 py-1 rounded-md text-sm font-bold ${kondColor}">${escapeHtml(tool.kondisi || 'Baik')}</span>
                        </div>
                    </div>

                    <div class="w-full md:w-2/3 space-y-4">
                        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                            <h4 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2 mb-3"><i class="fas fa-list text-primary-500 mr-2"></i> Spesifikasi</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between"><span class="text-gray-500">Nama Alat</span> <span class="font-bold text-gray-800">${escapeHtml(tool.nama_alat)}</span></div>
                                <div class="flex justify-between"><span class="text-gray-500">Kategori</span> <span class="font-medium text-gray-700">${escapeHtml(tool.nama_kategori || '-')}</span></div>
                                <div class="flex justify-between"><span class="text-gray-500">Harga Perolehan</span> <span class="font-medium text-gray-700">Rp ${new Intl.NumberFormat('id-ID').format(tool.harga_beli || 0)}</span></div>
                            </div>
                        </div>

                        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                            <h4 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2 mb-3"><i class="fas fa-cubes text-primary-500 mr-2"></i> Rincian Fisik (<span class="text-primary-600">${totalFisik} Total</span>)</h4>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                <div class="bg-green-50 p-2 rounded-lg text-center border border-green-100">
                                    <div class="text-lg font-bold text-green-700">${tool.stok || 0}</div>
                                    <div class="text-[10px] uppercase font-bold text-green-600">Baik</div>
                                </div>
                                <div class="bg-yellow-50 p-2 rounded-lg text-center border border-yellow-100">
                                    <div class="text-lg font-bold text-yellow-700">${tool.stok_rusak_ringan || 0}</div>
                                    <div class="text-[10px] uppercase font-bold text-yellow-600">R. Ringan</div>
                                </div>
                                <div class="bg-red-50 p-2 rounded-lg text-center border border-red-100">
                                    <div class="text-lg font-bold text-red-700">${tool.stok_rusak_berat || 0}</div>
                                    <div class="text-[10px] uppercase font-bold text-red-600">R. Berat</div>
                                </div>
                                <div class="bg-gray-100 p-2 rounded-lg text-center border border-gray-200">
                                    <div class="text-lg font-bold text-gray-700">${tool.stok_hilang || 0}</div>
                                    <div class="text-[10px] uppercase font-bold text-gray-500">Hilang</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                ${tool.deskripsi ? `
                <div class="mt-4 bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                    <h4 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2 mb-2"><i class="fas fa-align-left text-primary-500 mr-2"></i> Keterangan</h4>
                    <p class="text-sm text-gray-600 leading-relaxed">${escapeHtml(tool.deskripsi)}</p>
                </div>` : ''}
            `;
            
            $('#toolDetailContent').html(html);
            
            // Show modal with animation
            $('#toolModal').removeClass('hidden');
            setTimeout(() => {
                $('#modalBackdrop').removeClass('opacity-0').addClass('opacity-100');
                $('#modalPanel').removeClass('opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95').addClass('opacity-100 translate-y-0 sm:scale-100');
            }, 10);
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>