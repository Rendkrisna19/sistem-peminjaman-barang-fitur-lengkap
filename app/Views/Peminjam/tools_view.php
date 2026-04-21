<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Daftar Alat' ?> - Sistem Peminjaman Alat</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary: {
                            50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe', 300: '#a5b4fc',
                            400: '#818cf8', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca',
                            800: '#3730a3', 900: '#312e81',
                        },
                        secondary: '#f72585',
                        info: '#4cc9f0'
                    }
                }
            }
        }
    </script>
    
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f2f8; min-height: 100vh; overflow-x: hidden; }
        
        /* Dekorasi Orb */
        .bg-orb { position: fixed; width: 100%; height: 100%; top: 0; left: 0; z-index: -1; pointer-events: none; overflow: hidden; }
        .orb { position: absolute; border-radius: 50%; filter: blur(40px); animation: floatOrb 25s infinite ease-in-out; }
        .orb-1 { width: 600px; height: 600px; top: -250px; right: -200px; background: radial-gradient(circle, rgba(76,201,240,0.15) 0%, transparent 80%); animation-duration: 28s; }
        .orb-2 { width: 500px; height: 500px; bottom: -200px; left: -150px; background: radial-gradient(circle, rgba(247,37,133,0.08) 0%, transparent 80%); animation-duration: 22s; animation-delay: -5s; }
        @keyframes floatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(25px, -35px) scale(1.08); }
        }

        /* Sidebar transition */
        #sidebar { transition: width 0.3s ease, transform 0.3s ease; }
        .sidebar-expanded { width: 280px; }
        .sidebar-collapsed { width: 80px; }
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

        /* Tool Cards */
        .tool-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .tool-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(0, 0, 0, 0.12), 0 0 20px rgba(79, 70, 229, 0.2); border-color: rgba(79, 70, 229, 0.3); }
        .tool-image-container img { transition: transform 0.3s ease; }
        .tool-card:hover .tool-image-container img { transform: scale(1.05); }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        /* Loading Spinner */
        .loader-spinner { border: 4px solid #e5e7eb; border-top: 4px solid #4f46e5; border-radius: 50%; width: 48px; height: 48px; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* Modal Transitions (Tailwind Custom) */
        .modal-overlay { opacity: 0; pointer-events: none; transition: opacity 0.3s ease; }
        .modal-overlay.active { opacity: 1; pointer-events: auto; }
        .modal-content-box { transform: scale(0.95) translateY(10px); opacity: 0; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .modal-overlay.active .modal-content-box { transform: scale(1) translateY(0); opacity: 1; }
    </style>
</head>
<body class="text-gray-700 antialiased relative">

    <div class="bg-orb">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
    </div>

    <div id="loadingOverlay" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-white/80 backdrop-blur-sm transition-opacity">
        <div class="flex flex-col items-center gap-3">
            <div class="loader-spinner"></div>
            <p class="text-primary-700 font-bold text-sm animate-pulse">Memproses...</p>
        </div>
    </div>

    <div class="lg:hidden fixed top-0 w-full bg-white/80 backdrop-blur-md shadow-sm z-40 flex items-center justify-between p-4 border-b border-white/20">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-400 to-primary-600 text-white flex items-center justify-center font-bold shadow-md">
                <?= isset($user['name']) ? strtoupper(substr($user['name'], 0, 1)) : 'U' ?>
            </div>
            <span class="font-bold text-gray-800">Sistem Peminjaman</span>
        </div>
        <button id="mobileMenuBtn" class="text-primary-600 hover:bg-primary-50 w-10 h-10 rounded-xl flex items-center justify-center border border-primary-100 transition-colors bg-white/50 shadow-sm">
            <i class="fas fa-bars text-lg"></i>
        </button>
    </div>

    <div id="sidebarOverlay" class="fixed inset-0 bg-gray-900/50 z-40 hidden lg:hidden backdrop-blur-sm transition-opacity"></div>

    <aside id="sidebar" class="sidebar-expanded fixed top-0 left-0 h-screen bg-white/85 backdrop-blur-xl shadow-[0_8px_32px_0_rgba(31,38,135,0.07)] border-r border-white/30 z-50 flex flex-col pt-20 lg:pt-0">
        
        <!-- <button id="toggleSidebarBtn" class="hidden lg:flex absolute -right-4 top-8 w-8 h-8 bg-primary-600 text-white rounded-full items-center justify-center shadow-[0_0_20px_rgba(79,70,229,0.3)] hover:bg-primary-700 hover:scale-110 transition-transform z-10">
            <i class="fas fa-chevron-left text-sm"></i>
        </button> -->

        <div class="px-6 pb-6 border-b border-gray-200/50 flex items-center gap-4 mt-2 lg:mt-8">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-md shrink-0 overflow-hidden bg-gradient-to-br from-primary-400 to-primary-600 border-2 border-white">
                <?php 
                $namaPeminjam = session()->get('peminjam_nama') ?? ($user['nama'] ?? 'User');
                $fotoProfil = $user['foto_profil'] ?? null;
                if (!empty($fotoProfil) && file_exists(FCPATH . $fotoProfil)): 
                ?>
                    <img src="<?= base_url($fotoProfil) ?>" alt="Foto Profil" class="w-full h-full object-cover">
                <?php else: ?>
                    <span class="drop-shadow-sm"><?= strtoupper(substr($namaPeminjam, 0, 1)) ?></span>
                <?php endif; ?>
            </div>
            <div class="user-info flex-1 overflow-hidden">
                <h3 class="text-gray-800 font-bold text-sm truncate" title="<?= $namaPeminjam ?>"><?= $namaPeminjam ?></h3>
                <p class="text-primary-600 text-xs font-semibold truncate">Peminjam Aktif</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1.5">
            <a href="<?= base_url('peminjam/dashboard') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-primary-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Dashboard">
                <i class="fas fa-home w-6 text-lg mr-3 text-center group-hover:-translate-y-1 transition-transform"></i>
                <span class="nav-text font-semibold text-sm">Dashboard</span>
            </a>
            <a href="<?= base_url('peminjam/tools') ?>" class="nav-link flex items-center px-4 py-3 bg-gradient-to-r from-primary-600 to-indigo-800 text-white rounded-xl font-bold shadow-[0_0_20px_rgba(79,70,229,0.3)] group relative" data-tooltip="Daftar Alat">
                <i class="fas fa-tools w-6 text-lg mr-3 text-center"></i>
                <span class="nav-text text-sm">Daftar Alat</span>
            </a>
            <a href="<?= base_url('peminjam/riwayat') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-primary-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Riwayat">
                <i class="fas fa-history w-6 text-lg mr-3 text-center group-hover:-translate-y-1 transition-transform"></i>
                <span class="nav-text font-semibold text-sm">Riwayat Peminjaman</span>
            </a>
            <a href="<?= base_url('peminjam/profile') ?>" class="nav-link flex items-center px-4 py-3 text-gray-600 rounded-xl hover:bg-primary-50 hover:text-primary-600 transition-colors group relative" data-tooltip="Profil">
                <i class="fas fa-user w-6 text-lg mr-3 text-center group-hover:-translate-y-1 transition-transform"></i>
                <span class="nav-text font-semibold text-sm">Profil Saya</span>
            </a>
            
            <a href="<?= base_url('logout') ?>" id="btnLogout" class="nav-link flex items-center px-4 py-3 bg-red-50/80 text-red-600 border border-red-100 rounded-xl hover:bg-red-600 hover:text-white transition-colors group relative" data-tooltip="Keluar">
                <i class="fas fa-sign-out-alt w-6 text-lg mr-3 text-center group-hover:-translate-y-1 transition-transform"></i>
                <span class="nav-text font-bold text-sm">Keluar</span>
            </a>
        </nav>
</aside>

    <main id="mainContent" class="content-expanded min-h-screen p-4 pt-24 lg:pt-8 lg:p-8 relative z-10">
        
        <div class="bg-white/85 backdrop-blur-xl rounded-3xl p-5 lg:p-6 mb-8 shadow-[0_8px_32px_0_rgba(31,38,135,0.07)] border border-white/40 flex flex-col md:flex-row justify-between items-start md:items-center gap-4" data-aos="fade-down">
            <div>
                <h1 class="text-2xl lg:text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-indigo-800 tracking-tight mb-1">
                    Eksplorasi Alat
                </h1>
                <p class="text-gray-500 text-sm font-medium">Temukan dan pinjam perlengkapan yang Anda butuhkan ✨</p>
            </div>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <button onclick="showHelp()" class="flex-1 md:flex-none flex justify-center items-center gap-2 bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 px-4 py-2.5 rounded-xl font-semibold text-sm transition-colors shadow-sm">
                    <i class="fas fa-question-circle text-primary-500"></i> Panduan
                </button>
            </div>
        </div>

        <div class="bg-white/85 backdrop-blur-xl rounded-3xl p-6 mb-8 shadow-sm border border-white/40" data-aos="fade-up">
            <form action="<?= base_url('peminjam/tools/search') ?>" method="GET" id="searchForm" class="flex flex-col gap-5">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label for="keyword" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2"><i class="fas fa-search text-primary-400 mr-1"></i> Cari Alat</label>
                        <input type="text" id="keyword" name="keyword" placeholder="Ketik nama alat..." value="<?= esc($search_params['keyword'] ?? '') ?>" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                    </div>
                    <div>
                        <label for="kategori" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2"><i class="fas fa-filter text-primary-400 mr-1"></i> Kategori</label>
                        <select id="kategori" name="kategori" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                            <option value="all">Semua Kategori</option>
                            <?php foreach ($kategori_list as $kategori): ?>
                                <option value="<?= $kategori['id_kategori'] ?>" <?= (($search_params['kategori'] ?? '') == $kategori['id_kategori']) ? 'selected' : '' ?>><?= esc($kategori['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="sort" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2"><i class="fas fa-sort-amount-down text-primary-400 mr-1"></i> Urutkan</label>
                        <select id="sort" name="sort" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                            <?php foreach ($sort_options as $value => $label): ?>
                                <option value="<?= $value ?>" <?= (($search_params['sort'] ?? 'nama_asc') == $value) ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="limit" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2"><i class="fas fa-eye text-primary-400 mr-1"></i> Tampilan</label>
                        <select id="limit" name="limit" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                            <option value="12" <?= (($search_params['limit'] ?? 12) == 12) ? 'selected' : '' ?>>12 Item</option>
                            <option value="24" <?= (($search_params['limit'] ?? 12) == 24) ? 'selected' : '' ?>>24 Item</option>
                            <option value="48" <?= (($search_params['limit'] ?? 12) == 48) ? 'selected' : '' ?>>48 Item</option>
                            <option value="0" <?= (($search_params['limit'] ?? 12) == 0) ? 'selected' : '' ?>>Semua</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-4 border-t border-gray-100 mt-2">
                    <div class="flex gap-2 w-full sm:w-auto">
                        <button type="submit" class="flex-1 sm:flex-none bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-xl font-semibold text-sm transition-colors shadow-sm flex items-center justify-center gap-2">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <button type="button" onclick="resetSearch()" class="flex-1 sm:flex-none bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-redo text-xs"></i> Reset
                        </button>
                    </div>
                    <div class="text-sm font-medium text-gray-500 bg-white px-4 py-2 rounded-lg border border-gray-100 shadow-sm">
                        <i class="fas fa-box text-primary-500 mr-1.5"></i> Ditemukan <span class="font-bold text-gray-800 text-base"><?= $total_alat ?? 0 ?></span> Alat
                    </div>
                </div>
            </form>
        </div>

        <?php if (!empty($alat_list)): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-10" data-aos="fade-up">
                <?php foreach ($alat_list as $index => $alat): 
                    $stok_total = $alat['stok'] + (isset($alat['stok_rusak_ringan']) ? $alat['stok_rusak_ringan'] : 0);
                    $dipinjam = $alat['dipinjam'] ?? 0;
                    $available = $stok_total - $dipinjam;
                ?>
                <div class="tool-card bg-white/90 backdrop-blur-md rounded-3xl border border-white/60 shadow-[0_8px_32px_0_rgba(31,38,135,0.07)] overflow-hidden flex flex-col h-full group">
                    <div class="tool-image-container relative h-48 bg-gray-100 overflow-hidden flex items-center justify-center shrink-0">
                        <?php if (!empty($alat['foto_alat'])): ?>
                            <img src="<?= base_url('uploads/foto_alat/' . $alat['foto_alat']) ?>" alt="<?= htmlspecialchars($alat['nama_alat']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="text-5xl font-black text-primary-200"><?= strtoupper(substr($alat['nama_alat'], 0, 1)) ?></div>
                        <?php endif; ?>
                        
                        <?php if (!empty($alat['nama_kategori'])): ?>
                            <div class="absolute top-3 right-3 bg-white/95 backdrop-blur shadow-sm px-3 py-1 rounded-full text-[10px] font-bold text-primary-700 tracking-wide uppercase border border-white/50">
                                <?= htmlspecialchars($alat['nama_kategori']) ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-gray-900/80 to-transparent p-3 pt-8">
                            <span class="text-white/90 text-xs font-mono font-semibold tracking-wider">#ALT<?= str_pad($alat['id_alat'], 4, '0', STR_PAD_LEFT) ?></span>
                        </div>
                    </div>
                    
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="font-bold text-gray-800 text-lg leading-tight mb-2 group-hover:text-primary-600 transition-colors line-clamp-2"><?= htmlspecialchars($alat['nama_alat']) ?></h3>
                        
                        <?php if (!empty($alat['deskripsi'])): ?>
                            <p class="text-xs text-gray-500 mb-4 line-clamp-2 leading-relaxed flex-1">
                                <?= htmlspecialchars($alat['deskripsi']) ?>
                            </p>
                        <?php else: ?>
                            <div class="flex-1"></div>
                        <?php endif; ?>
                        
                        <div class="flex justify-between items-center bg-gray-50 rounded-xl p-3 mb-4 border border-gray-100/80">
                            <div class="text-center flex-1 border-r border-gray-200/60">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Tersedia</p>
                                <p class="font-black text-lg text-green-500 leading-none"><?= $available ?></p>
                            </div>
                            <div class="text-center flex-1">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Dipinjam</p>
                                <p class="font-black text-lg text-orange-500 leading-none"><?= $dipinjam ?></p>
                            </div>
                        </div>
                        
                        <div class="flex gap-2 mt-auto">
                            <button type="button" onclick="showToolDetail(<?= $alat['id_alat'] ?>)" class="flex-[2] bg-blue-50 hover:bg-blue-100 text-blue-600 py-2.5 rounded-xl text-sm font-semibold transition-colors flex items-center justify-center gap-2 border border-blue-100">
                                <i class="fas fa-info-circle"></i> Detail
                            </button>
                            <button type="button" onclick="openDirectLoanModal(<?= $alat['id_alat'] ?>, '<?= htmlspecialchars($alat['nama_alat'], ENT_QUOTES) ?>', <?= $available ?>)" class="flex-[3] bg-primary-600 hover:bg-primary-700 text-white py-2.5 rounded-xl text-sm font-bold shadow-sm shadow-primary-200 transition-transform hover:-translate-y-0.5 flex items-center justify-center gap-2" <?= ($available <= 0) ? 'disabled style="background-color: #9ca3af; box-shadow: none;"' : '' ?>>
                                <i class="fas fa-paper-plane"></i> Pinjam
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-white/80 backdrop-blur-md rounded-3xl p-12 text-center border border-white shadow-sm my-10" data-aos="fade-up">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-5 text-gray-300 text-4xl">
                    <i class="fas fa-search"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-800 mb-2">Tidak Ada Alat Ditemukan</h4>
                <p class="text-gray-500 text-sm mb-6 max-w-md mx-auto">Kami tidak dapat menemukan alat yang cocok dengan pencarian Anda. Coba kata kunci atau kategori lain.</p>
                <button onclick="resetSearch()" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-xl font-semibold text-sm transition-colors shadow-sm inline-flex items-center gap-2">
                    <i class="fas fa-redo"></i> Reset Pencarian
                </button>
            </div>
        <?php endif; ?>
        
        <?php 
        $toolsModel = new \App\Models\Peminjam\Tools_model();
        $popularTools = $toolsModel->getPopularTools(4); // 4 item agar grid rapi
        ?>
        <?php if (!empty($popularTools) && empty($search_params['keyword'])): ?>
            <div class="mt-12 mb-4 flex items-center gap-3 px-2" data-aos="fade-right">
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-500 flex items-center justify-center text-lg shadow-sm">
                    <i class="fas fa-fire"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Sering Dipinjam</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10" data-aos="fade-up" data-aos-delay="100">
                <?php foreach ($popularTools as $index => $tool): 
                    $stok_total = $tool['stok'];
                    $dipinjam = $tool['dipinjam'] ?? 0;
                    $available = $stok_total - $dipinjam;
                ?>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow overflow-hidden flex items-center p-3 gap-4 group cursor-pointer" onclick="showToolDetail(<?= $tool['id_alat'] ?>)">
                    <div class="w-20 h-20 bg-gray-50 rounded-xl overflow-hidden shrink-0 border border-gray-100 flex items-center justify-center relative">
                        <?php if (!empty($tool['foto_alat'])): ?>
                            <img src="<?= base_url('uploads/foto_alat/' . $tool['foto_alat']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <?php else: ?>
                            <i class="fas fa-toolbox text-gray-300 text-2xl"></i>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0 pr-2">
                        <h4 class="font-bold text-gray-800 text-sm truncate group-hover:text-primary-600 transition-colors"><?= htmlspecialchars($tool['nama_alat']) ?></h4>
                        <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider mb-2 truncate"><?= htmlspecialchars($tool['nama_kategori'] ?? 'Umum') ?></p>
                        <div class="flex gap-2">
                            <span class="bg-green-50 text-green-600 px-2 py-0.5 rounded text-[10px] font-bold border border-green-100"><?= $available ?> Sisa</span>
                            <span class="bg-orange-50 text-orange-500 px-2 py-0.5 rounded text-[10px] font-bold border border-orange-100"><i class="fas fa-star mr-0.5"></i> Hits</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <footer class="mt-12 pt-6 border-t border-white/40 text-center">
            <div class="flex justify-center items-center gap-6 mb-3">
                <span class="bg-white/60 backdrop-blur px-4 py-1.5 rounded-full text-xs font-bold text-primary-700 shadow-sm border border-white"><i class="fas fa-tools mr-1.5"></i> <?= $total_alat ?? 0 ?> Alat Terdata</span>
            </div>
            <p class="text-xs text-gray-500 font-medium">Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Dipercaya & Aman <i class="fas fa-shield-alt text-green-500 ml-1"></i></p>
        </footer>
    </main>

    <div id="toolDetailModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4 sm:p-6 modal-overlay">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="closeTailwindModal('toolDetailModal')"></div>
        
        <div class="relative bg-white/95 backdrop-blur-xl shadow-2xl rounded-3xl w-full max-w-4xl max-h-[95vh] flex flex-col z-10 modal-content-box overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-white/80 shrink-0">
                <h5 class="text-lg font-bold text-gray-800 flex items-center gap-2" id="modalToolTitle">
                    <i class="fas fa-spinner fa-spin text-primary-500"></i> Memuat...
                </h5>
                <button type="button" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-red-50 hover:text-red-500 transition-colors" onclick="closeTailwindModal('toolDetailModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="p-6 lg:p-8 overflow-y-auto">
                <div class="flex flex-col md:flex-row gap-8">
                    <div class="w-full md:w-5/12 shrink-0">
                        <div id="modalToolImage" class="w-full aspect-[4/3] bg-gray-50 rounded-2xl border border-gray-100 overflow-hidden shadow-inner flex items-center justify-center relative">
                            </div>
                        <div class="mt-4 flex gap-2">
                            <span class="bg-blue-50 text-blue-600 border border-blue-100 px-3 py-1.5 rounded-xl text-xs font-bold w-full text-center" id="modalToolCode">-</span>
                        </div>
                    </div>
                    
                    <div class="w-full md:w-7/12 flex flex-col">
                        <div class="mb-4">
                            <span class="bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider inline-block mb-2" id="modalToolCategory">-</span>
                            <h3 class="text-2xl font-bold text-gray-800 mb-1" id="modalToolName">-</h3>
                            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold mt-1" id="modalToolCondition">-</div>
                        </div>
                        
                        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-4 mb-5">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Deskripsi Alat</p>
                            <p class="text-sm text-gray-600 leading-relaxed" id="modalToolDescription">-</p>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-3 mt-auto">
                            <div class="bg-white border border-gray-200 rounded-xl p-3 text-center shadow-sm flex flex-col justify-center">
                                <p class="text-[10px] font-bold text-gray-400 uppercase">Stok Fisik</p>
                                <p class="text-xl font-black text-gray-700 leading-tight" id="modalToolStock">0</p>
                            </div>
                            <div class="bg-orange-50 border border-orange-100 rounded-xl p-3 text-center shadow-sm flex flex-col justify-center">
                                <p class="text-[10px] font-bold text-orange-400 uppercase">Dipinjam</p>
                                <p class="text-xl font-black text-orange-600 leading-tight" id="modalToolBorrowed">0</p>
                            </div>
                            <div class="bg-green-50 border border-green-100 rounded-xl p-3 text-center shadow-sm flex flex-col justify-center">
                                <p class="text-[10px] font-bold text-green-500 uppercase">Tersedia</p>
                                <p class="text-xl font-black text-green-600 leading-tight" id="modalToolAvailable">0</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50/80 px-6 py-4 border-t border-gray-100 flex justify-end gap-3 shrink-0">
                <button type="button" class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors" onclick="closeTailwindModal('toolDetailModal')">
                    Tutup
                </button>
                <button type="button" id="modalBorrowBtn" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i> Ajukan Peminjaman
                </button>
            </div>
        </div>
    </div>

    <div id="directLoanModal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 sm:p-6 modal-overlay">
        <div class="fixed inset-0 bg-gray-900/70 backdrop-blur-md transition-opacity"></div>
        
        <div class="relative bg-white rounded-3xl w-full max-w-2xl max-h-[95vh] flex flex-col z-10 shadow-2xl modal-content-box overflow-hidden">
            
            <div class="px-6 py-5 border-b border-white/10 bg-gradient-to-r from-primary-600 to-indigo-700 flex justify-between items-center shrink-0">
                <h5 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="fas fa-paper-plane text-primary-200"></i> Form Pengajuan Peminjaman
                </h5>
                <button type="button" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/20 text-white hover:bg-white/30 transition-colors" onclick="closeTailwindModal('directLoanModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto">
                <form id="directLoanForm" onsubmit="processDirectLoan(event)">
                    <input type="hidden" id="dl_tool_id" name="tool_id" value="">
                    
                    <div class="bg-primary-50 rounded-xl p-4 border border-primary-100 flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center text-primary-500 text-xl shadow-sm shrink-0">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-bold text-primary-400 uppercase tracking-wider mb-0.5">Alat yang akan dipinjam</p>
                            <h4 class="font-bold text-primary-900 text-base leading-tight" id="dl_tool_name">-</h4>
                            <p class="text-xs text-primary-600 font-medium mt-1">Sisa Stok Fisik: <span id="dl_max_stock" class="font-bold text-green-600 px-1 bg-green-100 rounded">0</span> unit</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                <i class="fas fa-sort-numeric-up text-primary-500 mr-1"></i> Berapa Jumlahnya? <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-center gap-3">
                                <button type="button" onclick="changeDlQuantity(-1)" class="w-10 h-10 rounded-xl bg-gray-100 text-gray-600 hover:bg-gray-200 border border-gray-200 flex items-center justify-center transition-colors focus:outline-none">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" id="dl_quantity" name="quantity" value="1" min="1" class="w-20 h-10 border border-gray-300 rounded-xl text-center font-bold text-gray-800 focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all text-lg shadow-inner" readonly required>
                                <button type="button" onclick="changeDlQuantity(1)" class="w-10 h-10 rounded-xl bg-primary-100 text-primary-700 hover:bg-primary-200 border border-primary-200 flex items-center justify-center transition-colors focus:outline-none">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-calendar-alt text-primary-500 mr-1"></i> Mulai Pinjam
                                </label>
                                <input type="date" id="dl_tanggal_pinjam" name="tanggal_pinjam" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-700 cursor-not-allowed focus:outline-none" readonly required>
                                <p class="text-[10px] text-gray-400 mt-1"><i class="fas fa-info-circle"></i> Mulai terhitung hari ini</p>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    <i class="fas fa-calendar-check text-green-500 mr-1"></i> Batas Kembali
                                </label>
                                <input type="date" id="dl_tanggal_kembali" name="tanggal_kembali" class="w-full bg-green-50 border border-green-200 rounded-xl px-3 py-2.5 text-sm font-bold text-green-700 focus:outline-none cursor-not-allowed" readonly required>
                                <p class="text-[10px] text-green-600 mt-1 font-medium"><i class="fas fa-lock"></i> Otomatis batas 7 Hari</p>
                            </div>
                        </div>

                        <div>
                            <label for="dl_keterangan" class="block text-sm font-bold text-gray-700 mb-2">
                                <i class="fas fa-comment-dots text-primary-500 mr-1"></i> Keperluan (Opsional)
                            </label>
                            <textarea id="dl_keterangan" name="keterangan" rows="3" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all resize-none shadow-inner" placeholder="Contoh: Digunakan untuk praktikum bengkel sesi siang..."></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end gap-3 shrink-0 rounded-b-3xl">
                <button type="button" class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors" onclick="closeTailwindModal('directLoanModal')">
                    Batal
                </button>
                <button type="submit" form="directLoanForm" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i> Kirim Pengajuan
                </button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
    $(document).ready(function() {
        AOS.init({ duration: 600, once: true, offset: 50 });

        // --- Sidebar Logic ---
        const sidebar = $('#sidebar'), mainContent = $('#mainContent'), toggleBtn = $('#toggleSidebarBtn'), mobileToggle = $('#mobileMenuBtn'), overlay = $('#sidebarOverlay');
        const collapsed = localStorage.getItem('sidebarCollapsed') === 'true';

        function handleResponsive() {
            if (window.innerWidth < 1024) {
                mobileToggle.show(); toggleBtn.hide();
                sidebar.removeClass('sidebar-collapsed').addClass('sidebar-expanded');
                sidebar.css('transform', 'translateX(-100%)');
                mainContent.removeClass('content-expanded content-collapsed').css('margin-left', '0');
                overlay.addClass('hidden');
            } else {
                mobileToggle.hide(); overlay.addClass('hidden'); toggleBtn.show();
                sidebar.css('transform', 'translateX(0)');
                if (collapsed) { 
                    sidebar.removeClass('sidebar-expanded').addClass('sidebar-collapsed'); 
                    mainContent.removeClass('content-expanded').addClass('content-collapsed'); 
                    toggleBtn.find('i').removeClass('fa-chevron-left').addClass('fa-chevron-right'); 
                } else { 
                    sidebar.removeClass('sidebar-collapsed').addClass('sidebar-expanded'); 
                    mainContent.removeClass('content-collapsed').addClass('content-expanded'); 
                    toggleBtn.find('i').removeClass('fa-chevron-right').addClass('fa-chevron-left'); 
                }
            }
        }
        
        handleResponsive();
        $(window).resize(handleResponsive);
        
        toggleBtn.click(function() {
            if (window.innerWidth >= 1024) {
                const isCollapsed = sidebar.hasClass('sidebar-collapsed');
                if (isCollapsed) {
                    sidebar.removeClass('sidebar-collapsed').addClass('sidebar-expanded');
                    mainContent.removeClass('content-collapsed').addClass('content-expanded');
                    toggleBtn.find('i').removeClass('fa-chevron-right').addClass('fa-chevron-left');
                    localStorage.setItem('sidebarCollapsed', 'false');
                } else {
                    sidebar.removeClass('sidebar-expanded').addClass('sidebar-collapsed');
                    mainContent.removeClass('content-expanded').addClass('content-collapsed');
                    toggleBtn.find('i').removeClass('fa-chevron-left').addClass('fa-chevron-right');
                    localStorage.setItem('sidebarCollapsed', 'true');
                }
            }
        });

        mobileToggle.click(function() { sidebar.css('transform', 'translateX(0)'); overlay.removeClass('hidden'); });
        overlay.click(function() { sidebar.css('transform', 'translateX(-100%)'); overlay.addClass('hidden'); });

        // Select Filters Trigger Auto-Submit
        $('#kategori, #sort, #limit').change(function() { performSearch(); });
        let searchTimeout; 
        $('#keyword').on('input', function() { clearTimeout(searchTimeout); searchTimeout = setTimeout(() => { performSearch(); }, 600); });

        // Logout
        $('#btnLogout').click(function(e) {
            e.preventDefault(); const href = $(this).attr('href');
            Swal.fire({ title: 'Keluar Sesi?', text: 'Anda akan keluar dari sistem peminjaman.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#9ca3af', confirmButtonText: 'Ya, Keluar', cancelButtonText: 'Batal', customClass: { popup: 'rounded-2xl font-sans' } }).then(result => { if (result.isConfirmed) window.location.href = href; });
        });
    });

    // --- Core Functions ---
    function resetSearch() { $('#keyword').val(''); $('#kategori').val('all'); $('#sort').val('nama_asc'); $('#limit').val('12'); performSearch(); }
    function performSearch() { $('#loadingOverlay').removeClass('hidden').addClass('flex'); const formData = $('#searchForm').serialize(); window.location.href = '<?= base_url('peminjam/tools') ?>?' + formData; }
    
    // --- Custom Tailwind Modal Logic ---
    function openTailwindModal(modalId) {
        const modal = $('#' + modalId);
        modal.removeClass('hidden').addClass('flex');
        // Trigger reflow untuk animasi CSS
        modal[0].offsetHeight;
        modal.addClass('active');
        $('body').css('overflow', 'hidden'); // Mencegah body scroll di latar belakang
    }

    function closeTailwindModal(modalId) {
        const modal = $('#' + modalId);
        modal.removeClass('active');
        $('body').css('overflow', 'auto');
        // Tunggu animasi transisi CSS (300ms) sebelum sembunyikan element
        setTimeout(() => { modal.removeClass('flex').addClass('hidden'); }, 300);
    }

    // Tampilkan Detail Modal
    function showToolDetail(toolId) {
        $('#modalToolTitle').html('<i class="fas fa-spinner fa-spin mr-2"></i> Memuat...');
        openTailwindModal('toolDetailModal');
        
        fetch(`<?= base_url('peminjam/tools/detail/') ?>${toolId}`).then(res => res.json()).then(data => {
            if (data.success) {
                const tool = data.data;
                $('#modalToolTitle').text('Detail: ' + tool.nama_alat);
                $('#modalToolCode').text(`#ALT${tool.id_alat.toString().padStart(4, '0')}`);
                $('#modalToolName').text(tool.nama_alat);
                $('#modalToolCategory').text(tool.nama_kategori || 'Umum');
                $('#modalToolDescription').text(tool.deskripsi || 'Tidak ada deskripsi tersedia untuk alat ini.');
                
                const conditionEl = $('#modalToolCondition');
                conditionEl.removeClass('bg-green-100 text-green-700 bg-red-100 text-red-700');
                if ((tool.kondisi || '').toLowerCase() === 'baik') { conditionEl.addClass('bg-green-100 text-green-700 border border-green-200').html('<i class="fas fa-check-circle mr-1"></i> Baik'); } 
                else { conditionEl.addClass('bg-red-100 text-red-700 border border-red-200').html('<i class="fas fa-times-circle mr-1"></i> ' + tool.kondisi); }
                
                const borrowed = tool.dipinjam || 0, stok_total = tool.stok, available = stok_total - borrowed;
                $('#modalToolStock').text(stok_total); $('#modalToolBorrowed').text(borrowed); $('#modalToolAvailable').text(available);
                
                const imgContainer = $('#modalToolImage');
                if (tool.foto_alat) { imgContainer.html(`<img src="<?= base_url('uploads/foto_alat/') ?>${tool.foto_alat}" class="w-full h-full object-cover absolute inset-0">`); } 
                else { imgContainer.html(`<i class="fas fa-tools text-6xl text-gray-300"></i>`); }
                
                // Set parameter tombol pinjam di dalam modal
                const btnBorrow = $('#modalBorrowBtn');
                if (available <= 0) {
                    btnBorrow.prop('disabled', true).addClass('opacity-50 cursor-not-allowed').html('<i class="fas fa-ban"></i> Stok Habis').attr('onclick', '');
                } else {
                    btnBorrow.prop('disabled', false).removeClass('opacity-50 cursor-not-allowed').html('<i class="fas fa-paper-plane"></i> Ajukan Peminjaman').attr('onclick', `openDirectLoanModal(${tool.id_alat}, '${tool.nama_alat.replace(/'/g, "\\'")}', ${available}, true)`);
                }
            } else {
                closeTailwindModal('toolDetailModal');
                Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message || 'Gagal memuat detail alat', confirmButtonColor: '#4f46e5' });
            }
        });
    }

    // Variabel global form
    let currentMaxStock = 0;

    // Buka Modal Pengajuan Langsung
    function openDirectLoanModal(toolId, toolName, maxStock, fromDetailModal = false) {
        if(fromDetailModal) closeTailwindModal('toolDetailModal');
        currentMaxStock = maxStock;
        
        // Setup Form Data
        $('#dl_tool_id').val(toolId);
        $('#dl_tool_name').text(toolName);
        $('#dl_max_stock').text(maxStock);
        $('#dl_quantity').val(1).removeClass('border-red-500 bg-red-50 text-red-600').addClass('border-gray-300 text-gray-800');
        $('#dl_keterangan').val('');

        const today = new Date();
        const nextWeek = new Date(today);
        nextWeek.setDate(today.getDate() + 7);
        
        $('#dl_tanggal_pinjam').val(today.toISOString().split('T')[0]);
        $('#dl_tanggal_kembali').val(nextWeek.toISOString().split('T')[0]);

        setTimeout(() => { openTailwindModal('directLoanModal'); }, fromDetailModal ? 300 : 0);
    }

    // Fungsi +/- Jumlah
    function changeDlQuantity(delta) {
        const input = $('#dl_quantity');
        let val = parseInt(input.val()) || 1;
        val += delta;
        if(val < 1) val = 1;
        if(val > currentMaxStock) {
            val = currentMaxStock;
            input.addClass('border-red-500 bg-red-50 text-red-600').removeClass('border-gray-300 text-gray-800');
            setTimeout(() => input.removeClass('border-red-500 bg-red-50 text-red-600').addClass('border-gray-300 text-gray-800'), 300);
        }
        input.val(val);
    }

    // Eksekusi Peminjaman Langsung (Integrasi Backend)
    function processDirectLoan(event) {
        event.preventDefault();
        
        Swal.fire({
            title: 'Kirim Pengajuan?',
            text: 'Admin/Petugas akan mereview permohonan pinjam alat ini.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'Ya, Ajukan!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-2xl font-sans' }
        }).then((result) => {
            if (result.isConfirmed) {
                
                closeTailwindModal('directLoanModal');
                $('#loadingOverlay').removeClass('hidden').addClass('flex');

                const tool_id = $('#dl_tool_id').val();
                const qty = $('#dl_quantity').val();
                const tgl_pinjam = $('#dl_tanggal_pinjam').val();
                const tgl_kembali = $('#dl_tanggal_kembali').val();
                const ket = $('#dl_keterangan').val();

                fetch('<?= base_url('peminjam/cart/clear') ?>', { method: 'POST' })
                .then(() => fetch('<?= base_url('peminjam/cart/add') ?>', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: `tool_id=${tool_id}&quantity=${qty}` }))
                .then(res => res.json())
                .then(data => {
                    if(!data.success) throw new Error(data.message);
                    const formData = new FormData();
                    formData.append('tanggal_pinjam', tgl_pinjam);
                    formData.append('tanggal_kembali', tgl_kembali);
                    formData.append('keterangan', ket);
                    return fetch('<?= base_url('peminjam/loans/create') ?>', { method: 'POST', body: formData });
                })
                .then(res => res.json())
                .then(data => {
                    $('#loadingOverlay').addClass('hidden').removeClass('flex');
                    if (data.success) {
                        Swal.fire({ icon: 'success', title: 'Pengajuan Berhasil!', text: 'Permohonan peminjaman berhasil dikirim.', timer: 2000, showConfirmButton: false, customClass: { popup: 'rounded-2xl font-sans' } })
                        .then(() => { window.location.href = '<?= base_url("peminjam/riwayat") ?>'; });
                    } else { throw new Error(data.message); }
                })
                .catch(error => {
                    $('#loadingOverlay').addClass('hidden').removeClass('flex');
                    Swal.fire({ icon: 'error', title: 'Gagal', text: error.message || 'Terjadi kesalahan sistem', confirmButtonColor: '#4f46e5', customClass: { popup: 'rounded-2xl font-sans' } });
                });
            }
        });
    }

    function showHelp() {
        Swal.fire({
            title: 'Panduan Peminjaman Praktis',
            html: `
            <div class="text-left text-sm space-y-4 font-sans text-gray-600 mt-2">
                <div class="bg-primary-50 p-3 rounded-xl border border-primary-100">
                    <p class="font-bold text-primary-700 mb-1"><i class="fas fa-search mr-1"></i> Pencarian</p>
                    <p>Gunakan kolom pencarian atau filter kategori untuk menemukan alat dengan cepat.</p>
                </div>
                <div class="bg-green-50 p-3 rounded-xl border border-green-100">
                    <p class="font-bold text-green-700 mb-1"><i class="fas fa-paper-plane mr-1"></i> Cara Pinjam</p>
                    <p>Klik tombol <strong>Pinjam</strong> pada alat yang diinginkan. Tentukan jumlah dan langsung ajukan. Proses serba otomatis dan ringkas.</p>
                </div>
                <div class="bg-orange-50 p-3 rounded-xl border border-orange-100">
                    <p class="font-bold text-orange-700 mb-1"><i class="fas fa-clock mr-1"></i> Durasi Peminjaman</p>
                    <p>Maksimal durasi adalah <strong>7 hari</strong>. Pengembalian yang terlambat akan dikenakan denda oleh petugas.</p>
                </div>
            </div>`,
            icon: 'info',
            confirmButtonColor: '#4f46e5',
            confirmButtonText: 'Mengerti',
            customClass: { popup: 'rounded-2xl font-sans' }
        });
    }
    </script>
</body>
</html>