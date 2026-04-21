<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Profil Saya' ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts: Inter + Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a0ca3;
            --primary-light: #4cc9f0;
            --primary-gradient: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            --primary-soft: #e0e7ff;
            --primary-bg-light: #c7d2fe;
            --secondary: #f72585;
            --success: #06d6a0;
            --warning: #ffb703;
            --danger: #ef476f;
            --info: #3b82f6;
            --dark: #1e293b;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(255, 255, 255, 0.3);
            --sidebar-width: 270px;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 16px 40px rgba(0, 0, 0, 0.12);
            --shadow-glow: 0 0 20px rgba(67, 97, 238, 0.3);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Poppins', sans-serif;
            background: linear-gradient(145deg, #eef2ff 0%, #ddd6fe 50%, #c7daf5 100%);
            min-height: 100vh;
            color: var(--gray-700);
            overflow-x: hidden;
            position: relative;
        }

        /* Dekorasi animasi orb */
        .bg-orb {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .orb {
            position: absolute;
            background: radial-gradient(circle, rgba(67,97,238,0.12) 0%, rgba(67,97,238,0.02) 70%);
            border-radius: 50%;
            animation: floatOrb 25s infinite ease-in-out;
            filter: blur(40px);
        }
        .orb-1 { width: 600px; height: 600px; top: -250px; right: -200px; animation-duration: 28s; background: radial-gradient(circle, rgba(76,201,240,0.15) 0%, rgba(67,97,238,0.02) 80%); }
        .orb-2 { width: 500px; height: 500px; bottom: -200px; left: -150px; animation-duration: 22s; animation-delay: -5s; background: radial-gradient(circle, rgba(247,37,133,0.08) 0%, rgba(76,201,240,0.02) 80%); }
        .orb-3 { width: 350px; height: 350px; top: 50%; left: -100px; animation-duration: 18s; animation-delay: -2s; opacity: 0.6; }
        .orb-4 { width: 280px; height: 280px; bottom: 30%; right: -80px; animation-duration: 24s; animation-delay: -8s; }
        
        @keyframes floatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(25px, -35px) scale(1.08); }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 5px;
        }
        ::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 18px;
            left: 18px;
            width: 46px;
            height: 46px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.2rem;
            z-index: 1040;
            box-shadow: var(--shadow-md);
            cursor: pointer;
            border: 1px solid var(--glass-border);
            transition: var(--transition);
        }
        .mobile-menu-toggle:hover {
            background: var(--white);
            transform: scale(1.02);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            z-index: 1041;
            backdrop-filter: blur(5px);
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* Sidebar Premium */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-right: 1px solid var(--glass-border);
            padding: 28px 0;
            z-index: 1042;
            transition: transform 0.3s ease, width 0.3s ease;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-lg);
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-header {
            padding: 0 20px 28px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            background: var(--primary-gradient);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .user-info {
            overflow: hidden;
            transition: var(--transition);
        }

        .sidebar.collapsed .user-info {
            display: none;
        }

        .user-info h3 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 3px;
            white-space: nowrap;
        }

        .user-info p {
            font-size: 0.7rem;
            color: var(--primary);
            margin: 0;
            white-space: nowrap;
            font-weight: 600;
        }

        /* Navigation */
        .sidebar-nav {
            padding: 24px 14px;
            flex: 1;
            overflow-y: auto;
        }

        .nav-item {
            margin-bottom: 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: var(--gray-600);
            text-decoration: none;
            border-radius: 14px;
            transition: var(--transition);
            font-size: 0.9rem;
            font-weight: 500;
            white-space: nowrap;
            gap: 12px;
        }

        .nav-link:hover {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            transform: translateX(4px);
        }

        .nav-link.active {
            background: var(--primary-gradient);
            color: white;
            box-shadow: var(--shadow-glow);
        }

        .nav-link i {
            width: 22px;
            font-size: 1.1rem;
            text-align: center;
        }

        .sidebar.collapsed .nav-link {
            padding: 12px;
            justify-content: center;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }

        .sidebar.collapsed .nav-link span {
            display: none;
        }

        .sidebar.collapsed .nav-link[data-tooltip]:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 100%;
            background: var(--dark);
            color: white;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.75rem;
            margin-left: 10px;
            white-space: nowrap;
            z-index: 1050;
            font-weight: 500;
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 20px 16px;
            border-top: 1px solid rgba(0, 0, 0, 0.06);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px;
            background: rgba(239, 71, 111, 0.15);
            color: var(--danger);
            border: none;
            border-radius: 14px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            width: 100%;
        }

        .logout-btn:hover {
            background: var(--danger);
            color: white;
            transform: translateY(-2px);
        }

        .sidebar.collapsed .logout-btn span {
            display: none;
        }

        /* Sidebar Toggle */
        .sidebar-toggle {
            position: absolute;
            right: -12px;
            top: 90px;
            width: 26px;
            height: 26px;
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            cursor: pointer;
            font-size: 0.7rem;
            box-shadow: var(--shadow-sm);
            z-index: 1043;
            transition: var(--transition);
        }
        .sidebar-toggle:hover {
            background: var(--primary);
            color: white;
            transform: scale(1.05);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 28px 32px;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        .main-content.expanded {
            margin-left: 80px;
        }

        /* Top Bar Glass */
        .top-bar {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            padding: 18px 28px;
            margin-bottom: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-sm);
        }

        .page-title h1 {
            font-size: 1.7rem;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }

        .page-title p {
            color: var(--gray-600);
            font-size: 0.85rem;
            margin: 0;
        }

        /* Profile Container */
        .profile-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Profile Card */
        .profile-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            transition: var(--transition);
            margin-bottom: 28px;
        }

        .profile-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            border-color: rgba(67, 97, 238, 0.3);
        }

        .card-header {
            padding: 22px 28px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            color: var(--primary);
        }

        .card-body {
            padding: 28px;
        }

        /* Photo Section */
        .photo-section {
            background: rgba(255, 255, 255, 0.4);
            border-radius: 24px;
            padding: 24px;
            text-align: center;
        }

        .photo-container {
            width: 130px;
            height: 130px;
            margin: 0 auto 20px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid var(--white);
            box-shadow: var(--shadow-md);
            background: var(--primary-soft);
        }

        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-gradient);
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
        }

        .photo-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Form Styles */
        .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }

        .form-label.required::after {
            content: " *";
            color: var(--danger);
        }

        .form-control, .form-select {
            border: 1px solid var(--gray-200);
            border-radius: 40px;
            padding: 10px 18px;
            font-size: 0.85rem;
            transition: var(--transition);
            background: white;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            outline: none;
        }

        .form-control:disabled, .form-control[readonly] {
            background-color: rgba(0, 0, 0, 0.02);
            border-color: var(--gray-200);
            color: var(--gray-600);
        }

        .form-text {
            color: var(--gray-600);
            font-size: 0.65rem;
            margin-top: 4px;
        }

        .form-control-static {
            padding: 10px 0;
            color: var(--dark);
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Input Group */
        .input-group {
            display: flex;
            align-items: center;
        }

        .input-group .form-control {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .input-group .btn {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            height: 100%;
        }

        .btn-outline-secondary {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid var(--gray-200);
            color: var(--gray-600);
            border-radius: 40px;
            padding: 10px 22px;
            font-weight: 500;
            font-size: 0.85rem;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-outline-secondary:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 10px 22px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: var(--shadow-sm);
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
            color: white;
        }

        .btn-success-custom {
            background: linear-gradient(135deg, #06d6a0, #059669);
            border: none;
            color: white;
            padding: 10px 22px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(6, 214, 160, 0.4);
        }

        .btn-danger-custom {
            background: linear-gradient(135deg, #ef476f, #c9184a);
            border: none;
            color: white;
            padding: 10px 22px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-danger-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 71, 111, 0.4);
        }

        .btn-sm {
            padding: 8px 18px;
            font-size: 0.8rem;
        }

        .password-toggle {
            padding: 10px 18px;
            border: 1px solid var(--gray-200);
            border-left: none;
            border-radius: 0 40px 40px 0;
            background: white;
            color: var(--gray-600);
        }
        .password-toggle:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        /* Alert */
        .alert-custom {
            border-radius: 20px;
            border: none;
            padding: 16px 22px;
            margin-bottom: 28px;
            border-left: 4px solid transparent;
        }
        .alert-success { background: rgba(6, 214, 160, 0.15); color: var(--success); border-left-color: var(--success); }
        .alert-danger { background: rgba(239, 71, 111, 0.15); color: var(--danger); border-left-color: var(--danger); }
        .alert-warning { background: rgba(255, 183, 3, 0.15); color: var(--warning); border-left-color: var(--warning); }

        /* Password Section */
        .password-section {
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            margin-top: 28px;
            padding-top: 28px;
        }

        /* Footer */
        .dashboard-footer {
            margin-top: 35px;
            padding: 20px;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.75rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: var(--shadow-md); }
            .main-content, .main-content.expanded { margin-left: 0; padding: 20px; }
            .mobile-menu-toggle { display: flex; }
            .sidebar-toggle { display: none; }
        }
        @media (max-width: 768px) {
            .main-content { padding: 16px; }
            .top-bar { margin-top: 65px; flex-direction: column; align-items: flex-start; padding: 16px 20px; }
            .card-header { padding: 18px 20px; }
            .card-body { padding: 20px; }
            .photo-container { width: 100px; height: 100px; }
            .photo-actions { flex-direction: column; align-items: center; }
            .photo-actions .btn { width: 100%; max-width: 200px; justify-content: center; }
            .row { margin-bottom: 10px; }
            .input-group { flex-direction: column; gap: 8px; }
            .input-group .form-control { border-radius: 40px; }
            .input-group .btn { border-radius: 40px; width: 100%; }
            .password-toggle { border-radius: 40px; border-left: 1px solid var(--gray-200); margin-top: 8px; }
        }
        @media (max-width: 576px) {
            .page-title h1 { font-size: 1.4rem; }
            .card-title { font-size: 1rem; }
            .form-control, .form-select { font-size: 0.8rem; }
        }
    </style>
</head>
<body>
    <!-- Background animasi orb -->
    <div class="bg-orb">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="orb orb-4"></div>
    </div>

    <!-- Mobile Menu Toggle -->
    <div class="mobile-menu-toggle" id="mobileMenuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
   <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="sidebar" id="sidebar">
        <!-- <div class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-chevron-left"></i>
        </div> -->
        
        <div class="sidebar-header">
            <div class="user-avatar">
                <?php 
                $namaPeminjam = session()->get('peminjam_nama') ?? ($user['nama'] ?? 'User');
                $fotoProfil = $user['foto_profil'] ?? null;
                if (!empty($fotoProfil) && file_exists(FCPATH . $fotoProfil)): ?>
                    <img src="<?= base_url($fotoProfil) ?>" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover;">
                <?php else: ?>
                    <?= strtoupper(substr($namaPeminjam, 0, 1)) ?>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h3><?= $namaPeminjam ?></h3>
                <p>Peminjam</p>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-item">
                <a href="<?= base_url('peminjam/dashboard') ?>" class="nav-link" data-tooltip="Dashboard">
                    <i class="fas fa-home"></i><span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('peminjam/tools') ?>" class="nav-link" data-tooltip="Daftar Alat">
                    <i class="fas fa-tools"></i><span>Daftar Alat</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('peminjam/riwayat') ?>" class="nav-link" data-tooltip="Riwayat Peminjaman">
                    <i class="fas fa-history"></i><span>Riwayat Peminjaman</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('peminjam/profile') ?>" class="nav-link active" data-tooltip="Profil">
                    <i class="fas fa-user"></i><span>Profil Saya</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="<?= base_url('logout') ?>" class="logout-btn" id="btnLogout" data-tooltip="Logout">
                    <i class="fas fa-sign-out-alt"></i><span>Logout</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1>Profil Saya</h1>
                <p>Kelola informasi profil dan akun Anda ✨ <?= date('l, d F Y') ?></p>
            </div>
        </div>
        
        <div class="profile-container">
            <!-- Success/Error Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert-custom alert-success alert-dismissible fade show"><div class="d-flex align-items-start"><i class="fas fa-check-circle me-3 mt-1" style="font-size: 1.1rem;"></i><div class="flex-grow-1"><p class="mb-0"><?= session()->getFlashdata('success') ?></p></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-custom alert-danger alert-dismissible fade show"><div class="d-flex align-items-start"><i class="fas fa-exclamation-circle me-3 mt-1" style="font-size: 1.1rem;"></i><div class="flex-grow-1"><p class="mb-0"><?= session()->getFlashdata('error') ?></p></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
            <?php endif; ?>
            
            <!-- Photo Upload Card -->
            <div class="profile-card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-camera"></i> Foto Profil</h3></div>
                <div class="card-body">
                    <div class="photo-section">
                        <div class="photo-container">
                            <?php if (!empty($user['foto_profil'])): ?>
                                <img src="<?= base_url($user['foto_profil']) ?>" alt="Foto Profil" id="profilePhoto">
                            <?php else: ?>
                                <div class="photo-placeholder" id="photoPlaceholder"><?= strtoupper(substr($user['nama'] ?? 'U', 0, 1)) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="photo-actions">
                            <form action="<?= base_url('peminjam/profile/upload-photo') ?>" method="POST" enctype="multipart/form-data" id="uploadForm" class="d-none"><?= csrf_field() ?><input type="file" name="foto_profil" id="photoInput" accept="image/jpeg,image/jpg,image/png"></form>
                            <button type="button" class="btn-primary-custom btn-sm" onclick="document.getElementById('photoInput').click()"><i class="fas fa-upload me-2"></i>Unggah Foto</button>
                            <?php if (!empty($user['foto_profil'])): ?>
                                <a href="<?= base_url('peminjam/profile/delete-photo') ?>" class="btn-danger-custom btn-sm" onclick="return confirm('Yakin ingin menghapus foto profil?')"><i class="fas fa-trash me-2"></i>Hapus Foto</a>
                            <?php endif; ?>
                        </div>
                        <p class="form-text text-center mt-3"><i class="fas fa-info-circle me-1"></i> Ukuran maksimal: 2MB. Format: JPG, JPEG, PNG</p>
                        <?php if (session()->getFlashdata('success_photo')): ?>
                            <div class="alert-custom alert-success alert-dismissible fade show mt-3"><div class="d-flex align-items-start"><i class="fas fa-check-circle me-3 mt-1" style="font-size: 1.1rem;"></i><div class="flex-grow-1"><p class="mb-0"><?= esc(session()->getFlashdata('success_photo')) ?></p></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('error_photo')): ?>
                            <div class="alert-custom alert-danger alert-dismissible fade show mt-3"><div class="d-flex align-items-start"><i class="fas fa-exclamation-circle me-3 mt-1" style="font-size: 1.1rem;"></i><div class="flex-grow-1"><p class="mb-0"><?= esc(session()->getFlashdata('error_photo')) ?></p></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Profile Update Card -->
            <div class="profile-card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-user-edit"></i> Informasi Pribadi</h3></div>
                <div class="card-body">
                    <form action="<?= base_url('peminjam/profile/update') ?>" method="POST" id="profileForm"><?= csrf_field() ?>
                        <?php if (session()->getFlashdata('errors')): ?>
                            <div class="alert-custom alert-danger alert-dismissible fade show"><div class="d-flex align-items-start"><i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.1rem;"></i><div class="flex-grow-1"><strong class="d-block mb-2">Perhatian! Terdapat kesalahan dalam pengisian form:</strong><ul class="mb-0 ps-3"><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
                        <?php endif; ?>
                        <div class="row g-4"><div class="col-md-6"><div class="form-group"><label for="nama" class="form-label required">Nama Lengkap</label><input type="text" class="form-control" id="nama" name="nama" value="<?= old('nama', $user['nama'] ?? '') ?>" required></div></div><div class="col-md-6"><div class="form-group"><label for="username" class="form-label required">Username</label><input type="text" class="form-control" id="username" name="username" value="<?= old('username', $user['username'] ?? '') ?>" required><div class="form-text">Username untuk login ke sistem</div></div></div></div>
                        <div class="row g-4 mt-2"><div class="col-md-6"><div class="form-group"><label for="nisn" class="form-label">NISN</label><input type="text" class="form-control" id="nisn" name="nisn" value="<?= old('nisn', $user['nisn'] ?? '') ?>" oninput="formatNisn(this)"><div class="form-text">Nomor Induk Siswa Nasional</div></div></div><div class="col-md-6"><div class="form-group"><label for="kelas" class="form-label">Kelas</label><input type="text" class="form-control" id="kelas" name="kelas" value="<?= old('kelas', $user['kelas'] ?? '') ?>"></div></div></div>
                        <div class="row g-4 mt-2"><div class="col-md-6"><div class="form-group"><label for="no_hp" class="form-label">No. Telepon</label><input type="tel" class="form-control" id="no_hp" name="no_hp" value="<?= old('no_hp', $user['no_hp'] ?? '') ?>" oninput="formatPhoneNumber(this)"><div class="form-text">Format: 08xx-xxxx-xxxx</div></div></div><div class="col-md-6"><div class="form-group"><label for="role" class="form-label">Peran</label><input type="text" class="form-control" id="role" value="<?= $user['nama_role'] ?? 'Peminjam' ?>" readonly disabled></div></div></div>
                        <div class="form-group mt-3"><label for="alamat" class="form-label">Alamat</label><textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap"><?= old('alamat', $user['alamat'] ?? '') ?></textarea></div>
                        <div class="form-group mt-3"><label for="status" class="form-label">Status Akun</label><input type="text" class="form-control" id="status" value="<?= ($user['status'] ?? 'aktif') == 'aktif' ? 'Aktif' : 'Nonaktif' ?>" readonly disabled></div>
                        <div class="d-flex justify-content-end mt-4 pt-3 border-top"><button type="submit" class="btn-primary-custom" id="saveProfileBtn"><i class="fas fa-save me-2"></i>Simpan Perubahan</button></div>
                    </form>
                    
                    <!-- Password Change Section -->
                    <div class="password-section">
                        <h4 class="card-title mb-3"><i class="fas fa-key"></i> Ubah Password</h4>
                        <?php if (session()->getFlashdata('success_password')): ?>
                            <div class="alert-custom alert-success alert-dismissible fade show"><div class="d-flex align-items-start"><i class="fas fa-check-circle me-3 mt-1" style="font-size: 1.1rem;"></i><div class="flex-grow-1"><p class="mb-0"><?= esc(session()->getFlashdata('success_password')) ?></p></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('error_password')): ?>
                            <div class="alert-custom alert-danger alert-dismissible fade show"><div class="d-flex align-items-start"><i class="fas fa-exclamation-circle me-3 mt-1" style="font-size: 1.1rem;"></i><div class="flex-grow-1"><p class="mb-0"><?= esc(session()->getFlashdata('error_password')) ?></p></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('errors_password')): ?>
                            <div class="alert-custom alert-danger alert-dismissible fade show"><div class="d-flex align-items-start"><i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.1rem;"></i><div class="flex-grow-1"><strong class="d-block mb-2">Perhatian! Terdapat kesalahan dalam pengisian password:</strong><ul class="mb-0 ps-3"><?php foreach (session()->getFlashdata('errors_password') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
                        <?php endif; ?>
                        <form action="<?= base_url('peminjam/profile/update-password') ?>" method="POST" id="passwordForm"><?= csrf_field() ?>
                            <div class="row g-4"><div class="col-md-4"><div class="form-group"><label for="current_password" class="form-label required">Password Saat Ini</label><div class="input-group"><input type="password" class="form-control" id="current_password" name="current_password" required><button type="button" class="btn-outline-secondary password-toggle" data-target="current_password"><i class="fas fa-eye"></i></button></div></div></div>
                            <div class="col-md-4"><div class="form-group"><label for="new_password" class="form-label required">Password Baru</label><div class="input-group"><input type="password" class="form-control" id="new_password" name="new_password" required><button type="button" class="btn-outline-secondary password-toggle" data-target="new_password"><i class="fas fa-eye"></i></button></div><div class="form-text">Minimal 6 karakter</div></div></div>
                            <div class="col-md-4"><div class="form-group"><label for="confirm_password" class="form-label required">Konfirmasi Password</label><div class="input-group"><input type="password" class="form-control" id="confirm_password" name="confirm_password" required><button type="button" class="btn-outline-secondary password-toggle" data-target="confirm_password"><i class="fas fa-eye"></i></button></div></div></div></div>
                            <div class="text-end mt-4"><button type="submit" class="btn-success-custom" id="changePasswordBtn"><i class="fas fa-key me-2"></i>Ubah Password</button></div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Account Info Card -->
            <div class="profile-card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle"></i> Informasi Akun</h3></div>
                <div class="card-body">
                    <div class="row g-4"><div class="col-md-6"><div class="form-group"><label class="form-label">ID Akun</label><div class="input-group"><input type="text" class="form-control" value="<?= $user['id_user'] ?? '-' ?>" readonly><button class="btn-outline-secondary" onclick="copyToClipboard('<?= $user['id_user'] ?? '' ?>')"><i class="fas fa-copy"></i></button></div></div></div>
                    <div class="col-md-6"><div class="form-group"><label class="form-label">Tanggal Bergabung</label><div class="form-control-static"><?php if (isset($user['created_at'])): ?><i class="fas fa-calendar-alt me-2 text-primary"></i><?= date('d F Y', strtotime($user['created_at'])) ?><small class="text-muted ms-2">(<?= date('H:i', strtotime($user['created_at'])) ?>)</small><?php else: ?>-<?php endif; ?></div></div></div></div>
                    <div class="alert-warning alert-custom mt-3"><div class="d-flex align-items-start"><i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.1rem; color: var(--warning);"></i><div><strong class="d-block mb-2">Tips Keamanan:</strong><ul class="mb-0 ps-3"><li>Jangan pernah membagikan password Anda kepada siapapun</li><li>Pastikan password Anda kuat dengan kombinasi huruf, angka, dan simbol</li><li>Selalu logout setelah menggunakan aplikasi di komputer bersama</li><li>Perbarui password secara berkala untuk keamanan yang lebih baik</li></ul></div></div></div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="dashboard-footer"><p class="mb-2"><i class="fas fa-user me-2 text-primary"></i><strong>Sistem Peminjaman Alat</strong> &copy; <?= date('Y') ?> | <span class="text-primary fw-bold"><?= $user['nama'] ?? 'Peminjam' ?></span> • <span class="text-success fw-bold"><?= $user['username'] ?? '' ?></span> • <span class="text-warning fw-bold"><?= ($user['status'] ?? 'aktif') == 'aktif' ? 'Aktif' : 'Nonaktif' ?></span></p><small class="text-muted">Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small></div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
    AOS.init({ duration: 800, once: true, offset: 100 });

    $(document).ready(function() {
        const sidebar = $('#sidebar'), mainContent = $('#mainContent'), toggleBtn = $('#sidebarToggle'), mobileToggle = $('#mobileMenuToggle'), overlay = $('#sidebarOverlay');
        const collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        function handleResponsive() {
            if (window.innerWidth < 992) {
                mobileToggle.show(); toggleBtn.hide();
                sidebar.removeClass('collapsed show'); mainContent.removeClass('expanded');
                overlay.removeClass('show'); $('body').css('overflow', 'auto');
                mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars');
            } else {
                mobileToggle.hide(); overlay.removeClass('show'); toggleBtn.show();
                if (collapsed) { sidebar.addClass('collapsed'); mainContent.addClass('expanded'); toggleBtn.find('i').removeClass('fa-chevron-left').addClass('fa-chevron-right'); }
                else { sidebar.removeClass('collapsed'); mainContent.removeClass('expanded'); toggleBtn.find('i').removeClass('fa-chevron-right').addClass('fa-chevron-left'); }
            }
        }
        handleResponsive();
        $(window).resize(function() { setTimeout(handleResponsive, 150); });
        toggleBtn.click(function() { if (window.innerWidth >= 992) { sidebar.toggleClass('collapsed'); mainContent.toggleClass('expanded'); localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed')); const icon = toggleBtn.find('i'); if (sidebar.hasClass('collapsed')) icon.removeClass('fa-chevron-left').addClass('fa-chevron-right'); else icon.removeClass('fa-chevron-right').addClass('fa-chevron-left'); toggleBtn.css('transform', 'rotate(180deg)'); setTimeout(() => toggleBtn.css('transform', ''), 300); } });
        mobileToggle.click(function() { if (window.innerWidth < 992) { sidebar.toggleClass('show'); overlay.toggleClass('show'); mobileToggle.find('i').toggleClass('fa-bars fa-times'); $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto'); } });
        overlay.click(function() { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); });
        $('.nav-link').click(function() { if (window.innerWidth < 992) { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); } });
        
        $('#photoInput').change(function() {
            if (this.files && this.files[0]) {
                if (this.files[0].size > 2 * 1024 * 1024) { Swal.fire({ icon: 'error', title: 'Ukuran file terlalu besar', text: 'Ukuran maksimal file adalah 2MB', confirmButtonColor: '#4361ee' }); $(this).val(''); return; }
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!validTypes.includes(this.files[0].type)) { Swal.fire({ icon: 'error', title: 'Format file tidak didukung', text: 'Hanya format JPG, JPEG, dan PNG yang didukung', confirmButtonColor: '#4361ee' }); $(this).val(''); return; }
                Swal.fire({ title: 'Mengunggah foto...', text: 'Mohon tunggu sebentar', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
                $('#uploadForm').submit();
            }
        });
        
        $('.password-toggle').click(function() { const targetId = $(this).data('target'); const input = $('#' + targetId); const icon = $(this).find('i'); if (input.attr('type') === 'password') { input.attr('type', 'text'); icon.removeClass('fa-eye').addClass('fa-eye-slash'); } else { input.attr('type', 'password'); icon.removeClass('fa-eye-slash').addClass('fa-eye'); } });
        
        $('#profileForm').on('submit', function(e) {
            $(this).find('.form-control').removeClass('is-invalid'); $(this).find('.invalid-feedback').remove();
            let isValid = true;
            $(this).find('input[required], select[required], textarea[required]').each(function() { if (!$(this).val().trim()) { $(this).addClass('is-invalid'); $(this).after('<div class="invalid-feedback">Field ini wajib diisi</div>'); isValid = false; } });
            if (!isValid) { e.preventDefault(); $('html, body').animate({ scrollTop: $(this).find('.is-invalid').first().offset().top - 100 }, 500); } else { $('#saveProfileBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...'); }
        });
        
        $('#passwordForm').on('submit', function(e) {
            $(this).find('.form-control').removeClass('is-invalid'); $(this).find('.invalid-feedback').remove();
            let isValid = true;
            $(this).find('input[required]').each(function() { if (!$(this).val().trim()) { $(this).addClass('is-invalid'); $(this).after('<div class="invalid-feedback">Field ini wajib diisi</div>'); isValid = false; } });
            const newPassword = $('#new_password'), confirmPassword = $('#confirm_password');
            if (newPassword.length && confirmPassword.length && newPassword.val() && confirmPassword.val()) { if (newPassword.val() !== confirmPassword.val()) { confirmPassword.addClass('is-invalid'); confirmPassword.after('<div class="invalid-feedback">Password tidak cocok</div>'); isValid = false; } if (newPassword.val().length < 6) { newPassword.addClass('is-invalid'); newPassword.after('<div class="invalid-feedback">Password minimal 6 karakter</div>'); isValid = false; } }
            if (!isValid) { e.preventDefault(); $('html, body').animate({ scrollTop: $(this).find('.is-invalid').first().offset().top - 100 }, 500); } else { $('#changePasswordBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Mengubah...'); }
        });
        
        setTimeout(() => { $('.alert').alert('close'); }, 5000);
        $('.profile-card').hover(function() { $(this).css('transform', 'translateY(-3px)'); }, function() { $(this).css('transform', 'translateY(0)'); });
        setInterval(() => { $('#currentTime').text(new Date().toLocaleTimeString('id-ID', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' })); }, 1000);
        
        $('#btnLogout').click(function(e) { e.preventDefault(); const href = $(this).attr('href'); Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) window.location.href = href; }); });
    });
    
    function formatPhoneNumber(input) { let phone = input.value.replace(/\D/g, ''); if (phone.length > 4) phone = phone.replace(/(\d{4})(\d{0,4})/, '$1-$2'); if (phone.length > 9) phone = phone.replace(/(\d{4})-(\d{4})(\d{0,4})/, '$1-$2-$3'); input.value = phone; }
    function formatNisn(input) { input.value = input.value.replace(/\D/g, ''); }
    function copyToClipboard(text) {
        if (!text || text === '-') { Swal.fire({ icon: 'warning', title: 'Tidak ada teks', text: 'Tidak ada ID untuk disalin', timer: 1500, showConfirmButton: false, confirmButtonColor: '#4361ee' }); return; }
        navigator.clipboard.writeText(text).then(() => { Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'ID akun telah disalin ke clipboard', timer: 1500, showConfirmButton: false, confirmButtonColor: '#4361ee' }); }).catch(err => { const textArea = document.createElement('textarea'); textArea.value = text; document.body.appendChild(textArea); textArea.select(); document.execCommand('copy'); document.body.removeChild(textArea); Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'ID akun telah disalin ke clipboard', timer: 1500, showConfirmButton: false, confirmButtonColor: '#4361ee' }); });
    }
    </script>
</body>
</html>