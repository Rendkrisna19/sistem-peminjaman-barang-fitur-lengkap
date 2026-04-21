<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Detail Peminjaman' ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts: Inter + Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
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

        .user-avatar-sidebar {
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

        .quick-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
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

        .btn-outline-primary {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid var(--primary);
            color: var(--primary);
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
        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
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

        .btn-danger {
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
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 71, 111, 0.4);
        }

        /* Content Card */
        .content-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            margin-bottom: 28px;
        }

        .card-header {
            padding: 22px 28px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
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

        /* Status Badges */
        .status-badge {
            padding: 5px 14px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-menunggu { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .badge-disetujui { background: rgba(67, 97, 238, 0.15); color: var(--primary); }
        .badge-dipinjam { background: rgba(59, 130, 246, 0.15); color: var(--info); }
        .badge-selesai { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-ditolak { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .badge-proses_pengembalian { background: rgba(255, 183, 3, 0.15); color: var(--warning); }

        .badge-overdue {
            background: rgba(239, 71, 111, 0.15);
            color: var(--danger);
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.65rem;
            font-weight: 600;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 28px;
        }

        .info-card {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid var(--glass-border);
            transition: var(--transition);
        }

        .info-card:hover {
            border-color: rgba(67, 97, 238, 0.3);
            box-shadow: var(--shadow-sm);
        }

        .info-card h4 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .info-card h4 i {
            color: var(--primary);
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--gray-600);
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .info-value {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.85rem;
            text-align: right;
        }

        .deadline-info {
            margin-top: 4px;
            font-size: 0.7rem;
        }

        /* Table */
        .table-responsive {
            border-radius: 20px;
            overflow: auto;
            border: 1px solid var(--glass-border);
            margin-bottom: 16px;
        }

        .table-custom {
            width: 100%;
            background: transparent;
            border-collapse: collapse;
        }

        .table-custom th {
            background: rgba(0, 0, 0, 0.02);
            padding: 14px 12px;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--gray-800);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .table-custom td {
            padding: 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
            vertical-align: middle;
            font-size: 0.8rem;
        }

        .table-custom tbody tr:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Badge Custom */
        .badge-custom {
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.65rem;
            font-weight: 600;
            display: inline-block;
        }
        .badge-success { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-warning { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .badge-danger { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .badge-primary { background: rgba(67, 97, 238, 0.15); color: var(--primary); }
        .badge-info { background: rgba(59, 130, 246, 0.15); color: var(--info); }

        /* Return Info Card */
        .return-info-card {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 24px;
            padding: 24px;
            margin-top: 28px;
        }

        .return-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--info);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(59, 130, 246, 0.2);
        }

        /* Alert */
        .alert-custom {
            border-radius: 20px;
            border: none;
            padding: 16px 22px;
            margin-bottom: 28px;
            border-left: 4px solid transparent;
        }
        .alert-warning { background: rgba(255, 183, 3, 0.15); color: var(--warning); border-left-color: var(--warning); }
        .alert-info { background: rgba(59, 130, 246, 0.15); color: var(--info); border-left-color: var(--info); }
        .alert-success { background: rgba(6, 214, 160, 0.15); color: var(--success); border-left-color: var(--success); }
        .alert-danger { background: rgba(239, 71, 111, 0.15); color: var(--danger); border-left-color: var(--danger); }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 28px;
            padding-top: 28px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* Footer */
        .footer {
            margin-top: 35px;
            padding-top: 22px;
            border-top: 1px solid rgba(0, 0, 0, 0.06);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.75rem;
        }
        .footer-stats {
            display: flex;
            justify-content: center;
            gap: 28px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .spinner {
            width: 50px;
            height: 50px;
            border: 3px solid var(--gray-200);
            border-top: 3px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* Responsive */
        @media (max-width: 1200px) {
            .info-grid { grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
        }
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
            .card-header { flex-direction: column; align-items: flex-start; padding: 18px 20px; }
            .card-body { padding: 20px; }
            .info-grid { grid-template-columns: 1fr; }
            .info-item { flex-direction: column; align-items: flex-start; gap: 4px; }
            .info-value { text-align: left; }
            .action-buttons { flex-direction: column; }
            .action-buttons .btn { width: 100%; justify-content: center; }
            .footer-stats { flex-direction: column; gap: 6px; }
        }
        @media (max-width: 576px) {
            .page-title h1 { font-size: 1.4rem; }
            .quick-actions { width: 100%; }
            .btn-outline-primary { width: 100%; justify-content: center; }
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
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-chevron-left"></i>
        </div>
        
        <div class="sidebar-header">
            <div class="user-avatar-sidebar">
                <?php 
                $namaPeminjam = session()->get('peminjam_nama') ?? ($user['nama'] ?? 'User');
                $fotoProfil = $user['foto_profil'] ?? null;
                if (!empty($fotoProfil) && file_exists(FCPATH . $fotoProfil)): ?>
                    <img src="<?= base_url($fotoProfil) ?>" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover;">
                <?php else: ?>
                    <?= !empty($namaPeminjam) ? strtoupper(substr($namaPeminjam, 0, 1)) : 'U' ?>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h3><?= session()->get('peminjam_nama') ?? ($user['nama'] ?? 'User') ?></h3>
                <p>Peminjam</p>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-item"><a href="<?= base_url('peminjam/dashboard') ?>" class="nav-link" data-tooltip="Dashboard"><i class="fas fa-home"></i><span>Dashboard</span></a></div>
            <div class="nav-item"><a href="<?= base_url('peminjam/tools') ?>" class="nav-link" data-tooltip="Daftar Alat"><i class="fas fa-tools"></i><span>Daftar Alat</span></a></div>
            <div class="nav-item"><a href="<?= base_url('peminjam/riwayat') ?>" class="nav-link active" data-tooltip="Riwayat Peminjaman"><i class="fas fa-history"></i><span>Riwayat Peminjaman</span></a></div>
            <div class="nav-item"><a href="<?= base_url('peminjam/profile') ?>" class="nav-link" data-tooltip="Profil"><i class="fas fa-user"></i><span>Profil Saya</span></a></div>
        </div>
        
        <div class="sidebar-footer">
            <a href="<?= base_url('logout') ?>" class="logout-btn" id="btnLogout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1>Detail Peminjaman</h1>
                <p>Informasi lengkap peminjaman alat ✨</p>
            </div>
            <div class="quick-actions">
                <a href="<?= base_url('peminjam/riwayat') ?>" class="btn-outline-primary"><i class="fas fa-arrow-left me-2"></i> Kembali ke Riwayat</a>
            </div>
        </div>
        
        <!-- Main Detail Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-clipboard-list"></i> Peminjaman #<?= str_pad($peminjaman['id_peminjaman'] ?? '', 5, '0', STR_PAD_LEFT) ?></h3>
                <div class="d-flex align-items-center gap-2">
                    <?php 
                    $status_class = '';
                    if(isset($peminjaman['status'])) {
                        if($peminjaman['status'] == 'menunggu') $status_class = 'badge-menunggu';
                        elseif($peminjaman['status'] == 'disetujui') $status_class = 'badge-disetujui';
                        elseif($peminjaman['status'] == 'ditolak') $status_class = 'badge-ditolak';
                        elseif($peminjaman['status'] == 'dipinjam') $status_class = 'badge-dipinjam';
                        elseif($peminjaman['status'] == 'selesai') $status_class = 'badge-selesai';
                        elseif($peminjaman['status'] == 'proses_pengembalian') $status_class = 'badge-proses_pengembalian';
                    }
                    ?>
                    <span class="status-badge <?= $status_class ?>"><i class="fas fa-circle"></i> <?= ucfirst($peminjaman['status'] ?? '') ?></span>
                    <?php if($peminjaman['status'] == 'dipinjam' && strtotime($peminjaman['tanggal_kembali']) < time()): ?>
                    <span class="badge-overdue"><i class="fas fa-exclamation-triangle"></i> Telat</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <!-- Informasi Peminjaman -->
                <div class="info-grid">
                    <div class="info-card">
                        <h4><i class="fas fa-info-circle"></i> Informasi Peminjaman</h4>
                        <div class="info-item"><span class="info-label"><i class="fas fa-hashtag"></i> ID Peminjaman</span><span class="info-value">#<?= str_pad($peminjaman['id_peminjaman'] ?? '', 5, '0', STR_PAD_LEFT) ?></span></div>
                        <div class="info-item"><span class="info-label"><i class="fas fa-calendar-alt"></i> Tanggal Pinjam</span><span class="info-value"><?= !empty($peminjaman['tanggal_pinjam']) ? date('d F Y', strtotime($peminjaman['tanggal_pinjam'])) : '-' ?></span></div>
                        <div class="info-item"><span class="info-label"><i class="fas fa-calendar-check"></i> Tanggal Kembali</span><span class="info-value"><?= !empty($peminjaman['tanggal_kembali']) ? date('d F Y', strtotime($peminjaman['tanggal_kembali'])) : '-' ?><?php if($peminjaman['status'] == 'dipinjam'): ?><div class="deadline-info"><?php $diff = strtotime($peminjaman['tanggal_kembali']) - time(); $days = floor($diff / (60 * 60 * 24)); if($days > 0) echo "<span class='text-success'><i class='fas fa-clock'></i> $days hari lagi</span>"; elseif($days < 0) echo "<span class='text-danger'><i class='fas fa-exclamation-triangle'></i> Telat " . abs($days) . " hari</span>"; else echo "<span class='text-warning'><i class='fas fa-clock'></i> Hari ini batas waktu</span>"; endif; ?></div></span></div>
                        <?php if(!empty($peminjaman['keterangan'])): ?><div class="info-item"><span class="info-label"><i class="fas fa-sticky-note"></i> Keterangan</span><span class="info-value"><em>"<?= $peminjaman['keterangan'] ?>"</em></span></div><?php endif; ?>
                    </div>
                    
                    <div class="info-card">
                        <h4><i class="fas fa-user"></i> Informasi Peminjam</h4>
                        <div class="info-item"><span class="info-label"><i class="fas fa-user-circle"></i> Nama</span><span class="info-value"><?= $peminjaman['nama_peminjam'] ?? '-' ?></span></div>
                        <div class="info-item"><span class="info-label"><i class="fas fa-id-card"></i> NISN</span><span class="info-value"><?= $peminjaman['nisn'] ?? '-' ?></span></div>
                        <div class="info-item"><span class="info-label"><i class="fas fa-users"></i> Kelas</span><span class="info-value"><?= $peminjaman['kelas'] ?? '-' ?></span></div>
                        <div class="info-item"><span class="info-label"><i class="fas fa-phone"></i> No. HP</span><span class="info-value"><?= $peminjaman['no_hp'] ?? '-' ?></span></div>
                        <?php if(!empty($peminjaman['alamat'])): ?><div class="info-item"><span class="info-label"><i class="fas fa-map-marker-alt"></i> Alamat</span><span class="info-value"><?= $peminjaman['alamat'] ?></span></div><?php endif; ?>
                    </div>
                </div>
                
                <!-- Daftar Alat yang Dipinjam -->
                <div class="card-title mt-4 mb-3"><i class="fas fa-tools"></i> Daftar Alat yang Dipinjam</div>
                
                <?php if (empty($detail_alat)): ?>
                    <div class="alert alert-warning alert-custom"><div class="d-flex align-items-start"><i class="fas fa-exclamation-triangle me-3 mt-1"></i><div><h5 class="alert-heading mb-1">Tidak ada data alat</h5><p class="mb-0">Tidak ada data alat untuk peminjaman ini</p></div></div></div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead><tr><th>No</th><th>Nama Alat</th><th>Kategori</th><th>Kondisi</th><th>Jumlah</th></tr></thead>
                            <tbody>
                                <?php foreach ($detail_alat as $index => $alat): ?>
                                <tr><td><?= $index + 1 ?></td><td><strong><?= $alat['nama_alat'] ?? '-' ?></strong></td><td><?= $alat['nama_kategori'] ?? '-' ?></td><td><span class="badge-custom <?= ($alat['kondisi'] ?? '') == 'baik' ? 'badge-success' : 'badge-warning' ?>"><?= ucfirst($alat['kondisi'] ?? 'baik') ?></span></td><td><span class="badge-custom badge-primary"><?= $alat['jumlah'] ?? 0 ?></span></td></tr>
                                <?php endforeach; ?>
                                <tr style="background: rgba(0,0,0,0.02);"><td colspan="4" class="text-end fw-bold">Total Alat:</td><td><span class="fw-bold text-primary"><?= array_sum(array_column($detail_alat, 'jumlah')) ?></span></td></tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                
                <!-- Informasi Pengembalian (jika sudah dikembalikan) -->
                <?php if (!empty($pengembalian)): ?>
                <div class="return-info-card">
                    <h4 class="return-title"><i class="fas fa-undo-alt"></i> Informasi Pengembalian</h4>
                    <div class="row g-3">
                        <div class="col-md-3"><div class="info-item"><span class="info-label"><i class="fas fa-calendar-day"></i> Tanggal Dikembalikan</span><span class="info-value"><?= !empty($pengembalian['tanggal_dikembalikan']) ? date('d F Y', strtotime($pengembalian['tanggal_dikembalikan'])) : '-' ?></span></div></div>
                        <div class="col-md-3"><div class="info-item"><span class="info-label"><i class="fas fa-clock"></i> Denda Keterlambatan</span><span class="info-value"><?php if(($pengembalian['denda_telat'] ?? 0) > 0): ?><span class="text-danger fw-bold">Rp <?= number_format($pengembalian['denda_telat'], 0, ',', '.') ?></span><?php else: ?><span class="text-success fw-bold">Rp 0</span><?php endif; ?></span></div></div>
                        <div class="col-md-3"><div class="info-item"><span class="info-label"><i class="fas fa-money-bill-wave"></i> Total Denda</span><span class="info-value"><?php if(($pengembalian['total_denda'] ?? 0) > 0): ?><span class="text-danger fw-bold">Rp <?= number_format($pengembalian['total_denda'], 0, ',', '.') ?></span><?php else: ?><span class="text-success fw-bold">Tidak ada denda</span><?php endif; ?></span></div></div>
                        <div class="col-md-3"><div class="info-item"><span class="info-label"><i class="fas fa-sticky-note"></i> Keterangan</span><span class="info-value"><?= !empty($pengembalian['keterangan']) ? $pengembalian['keterangan'] : '-' ?></span></div></div>
                    </div>
                    
                    <?php if (!empty($detail_pengembalian)): ?>
                    <div class="mt-4"><h5 class="fw-semibold mb-3"><i class="fas fa-clipboard-check me-2"></i> Detail Kondisi Alat Saat Dikembalikan</h5>
                    <div class="table-responsive"><table class="table-custom"><thead><tr><th>No</th><th>Nama Alat</th><th>Jumlah</th><th>Kondisi</th><th>Denda Kerusakan</th></tr></thead>
                    <tbody>
                        <?php foreach ($detail_pengembalian as $index => $dp): ?>
                        <tr><td><?= $index + 1 ?></td><td><strong><?= $dp['nama_alat'] ?? '-' ?></strong></td><td><?= ($dp['kondisi_baik'] ?? 0) + ($dp['kondisi_rusak_ringan'] ?? 0) + ($dp['kondisi_rusak_berat'] ?? 0) + ($dp['kondisi_hilang'] ?? 0) ?></td>
                        <td><?php if(($dp['kondisi_baik'] ?? 0) > 0): ?><span class="badge-custom badge-success me-1">Baik: <?= $dp['kondisi_baik'] ?></span><?php endif; ?><?php if(($dp['kondisi_rusak_ringan'] ?? 0) > 0): ?><span class="badge-custom badge-warning me-1">Rusak Ringan: <?= $dp['kondisi_rusak_ringan'] ?></span><?php endif; ?><?php if(($dp['kondisi_rusak_berat'] ?? 0) > 0): ?><span class="badge-custom badge-danger me-1">Rusak Berat: <?= $dp['kondisi_rusak_berat'] ?></span><?php endif; ?><?php if(($dp['kondisi_hilang'] ?? 0) > 0): ?><span class="badge-custom badge-secondary me-1">Hilang: <?= $dp['kondisi_hilang'] ?></span><?php endif; ?></td>
                        <td><?php if(($dp['denda_kerusakan'] ?? 0) > 0): ?><span class="text-danger fw-bold">Rp <?= number_format($dp['denda_kerusakan'], 0, ',', '.') ?></span><?php else: ?><span class="text-success">-</span><?php endif; ?></td></tr>
                        <?php endforeach; ?>
                        <tr style="background: rgba(59,130,246,0.1);"><td colspan="4" class="text-end fw-bold">Total Denda Kerusakan:</td><td class="fw-bold text-danger">Rp <?= number_format(array_sum(array_column($detail_pengembalian, 'denda_kerusakan')), 0, ',', '.') ?></td></tr>
                    </tbody></table></div></div>
                    <?php endif; ?>
                    
                    <?php if(($pengembalian['denda_telat'] ?? 0) > 0 || array_sum(array_column($detail_pengembalian ?? [], 'denda_kerusakan')) > 0): ?>
                    <div class="mt-3 p-3 bg-light rounded"><h6 class="fw-semibold mb-2">Rincian Denda:</h6><div class="row"><?php if(($pengembalian['denda_telat'] ?? 0) > 0): ?><div class="col-md-6"><span>Denda Keterlambatan:</span><span class="float-end fw-bold text-warning">Rp <?= number_format($pengembalian['denda_telat'], 0, ',', '.') ?></span></div><?php endif; ?><?php if(array_sum(array_column($detail_pengembalian ?? [], 'denda_kerusakan')) > 0): ?><div class="col-md-6"><span>Denda Kerusakan:</span><span class="float-end fw-bold text-danger">Rp <?= number_format(array_sum(array_column($detail_pengembalian, 'denda_kerusakan')), 0, ',', '.') ?></span></div><?php endif; ?><div class="col-12 mt-2 pt-2 border-top"><span class="fw-bold">Total Denda:</span><span class="float-end fw-bold text-danger">Rp <?= number_format($pengembalian['total_denda'] ?? 0, 0, ',', '.') ?></span></div></div></div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <!-- Status Proses Pengembalian (jika dalam proses) -->
                <?php if($peminjaman['status'] == 'proses_pengembalian'): ?>
                <div class="alert alert-info alert-custom mt-4"><div class="d-flex align-items-start"><i class="fas fa-spinner fa-pulse me-3 mt-1" style="font-size: 1.1rem;"></i><div><h5 class="alert-heading mb-1">Pengembalian dalam Proses</h5><p class="mb-0">Pengajuan pengembalian sedang diproses oleh petugas. Silakan tunggu konfirmasi.</p></div></div></div>
                <?php endif; ?>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <?php if($can_cancel ?? false): ?>
                    <button class="btn-danger" onclick="cancelLoan(<?= $peminjaman['id_peminjaman'] ?? 0 ?>)"><i class="fas fa-times me-2"></i> Batalkan Peminjaman</button>
                    <?php endif; ?>
                    <a href="<?= base_url('peminjam/riwayat') ?>" class="btn-outline-primary"><i class="fas fa-arrow-left me-2"></i> Kembali ke Riwayat</a>
                    <button class="btn-outline-secondary" onclick="showHelp()"><i class="fas fa-question-circle me-2"></i> Bantuan</button>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer"><div class="footer-stats"><span><i class="fas fa-hashtag me-1" style="color: var(--primary);"></i> ID: <?= str_pad($peminjaman['id_peminjaman'] ?? '', 5, '0', STR_PAD_LEFT) ?></span><span><i class="fas fa-circle me-1" style="color: var(--success);"></i> Status: <?= ucfirst($peminjaman['status'] ?? '') ?></span><span><i class="fas fa-tools me-1" style="color: var(--info);"></i> <?= count($detail_alat) ?> Alat</span></div><small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small></div>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay"><div class="spinner"></div></div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
            const sidebar = $('#sidebar'), mainContent = $('#mainContent'), toggleBtn = $('#sidebarToggle'), mobileToggle = $('#mobileMenuToggle'), overlay = $('#sidebarOverlay');
            const collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            function handleResponsive() {
                if (window.innerWidth < 992) {
                    mobileToggle.show(); toggleBtn.hide();
                    sidebar.removeClass('collapsed show'); mainContent.removeClass('expanded');
                    overlay.removeClass('show'); $('body').css('overflow', 'auto');
                } else {
                    mobileToggle.hide(); overlay.removeClass('show'); toggleBtn.show();
                    if (collapsed) { sidebar.addClass('collapsed'); mainContent.addClass('expanded'); toggleBtn.find('i').removeClass('fa-chevron-left').addClass('fa-chevron-right'); }
                    else { sidebar.removeClass('collapsed'); mainContent.removeClass('expanded'); toggleBtn.find('i').removeClass('fa-chevron-right').addClass('fa-chevron-left'); }
                }
            }
            handleResponsive();
            $(window).resize(function() { setTimeout(handleResponsive, 150); });
            toggleBtn.click(function() { if (window.innerWidth >= 992) { sidebar.toggleClass('collapsed'); mainContent.toggleClass('expanded'); localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed')); const icon = toggleBtn.find('i'); if (sidebar.hasClass('collapsed')) icon.removeClass('fa-chevron-left').addClass('fa-chevron-right'); else icon.removeClass('fa-chevron-right').addClass('fa-chevron-left'); } });
            mobileToggle.click(function() { if (window.innerWidth < 992) { sidebar.toggleClass('show'); overlay.toggleClass('show'); mobileToggle.find('i').toggleClass('fa-bars fa-times'); $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto'); } });
            overlay.click(function() { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); });
            $('.nav-link').click(function() { if (window.innerWidth < 992) { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); } });
            $('#btnLogout').click(function(e) { e.preventDefault(); const href = $(this).attr('href'); Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) window.location.href = href; }); });
            setTimeout(() => { $('.alert').alert('close'); }, 5000);
        });

        function cancelLoan(loanId) {
            Swal.fire({ title: 'Batalkan Peminjaman?', text: 'Apakah Anda yakin ingin membatalkan peminjaman ini?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Batalkan!', cancelButtonText: 'Batal' }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Memproses...', text: 'Sedang membatalkan peminjaman', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
                    fetch(`<?= base_url('peminjam/riwayat/cancel/') ?>${loanId}`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } }).then(response => response.json()).then(data => { Swal.close(); if (data.status === 'success') { Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message, confirmButtonColor: '#4361ee' }).then(() => { window.location.href = '<?= base_url('peminjam/riwayat') ?>'; }); } else { Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message, confirmButtonColor: '#4361ee' }); } }).catch(error => { Swal.close(); Swal.fire({ icon: 'error', title: 'Error!', text: 'Terjadi kesalahan pada server', confirmButtonColor: '#4361ee' }); });
                }
            });
        }

        function showHelp() {
            Swal.fire({ title: 'Bantuan Detail Peminjaman', html: `<div class="text-start"><h6 style="color: #4361ee;"><i class="fas fa-info-circle me-2"></i>Informasi Halaman:</h6><p class="mb-3">Halaman ini menampilkan detail lengkap dari peminjaman yang Anda pilih.</p><h6 style="color: #4361ee;"><i class="fas fa-check-circle me-2"></i>Status Peminjaman:</h6><ul class="mb-3"><li><span class="badge-menunggu" style="padding: 2px 8px; border-radius: 12px;">Menunggu</span> - Menunggu persetujuan petugas</li><li><span class="badge-disetujui" style="padding: 2px 8px; border-radius: 12px;">Disetujui</span> - Telah disetujui, menunggu pengambilan</li><li><span class="badge-dipinjam" style="padding: 2px 8px; border-radius: 12px;">Dipinjam</span> - Alat sedang dipinjam</li><li><span class="badge-proses_pengembalian" style="padding: 2px 8px; border-radius: 12px;">Proses Pengembalian</span> - Pengembalian diajukan, menunggu konfirmasi</li><li><span class="badge-selesai" style="padding: 2px 8px; border-radius: 12px;">Selesai</span> - Alat telah dikembalikan</li><li><span class="badge-ditolak" style="padding: 2px 8px; border-radius: 12px;">Ditolak</span> - Pengajuan ditolak</li></ul><h6 style="color: #ef476f;"><i class="fas fa-exclamation-triangle me-2"></i>Catatan Denda:</h6><ul><li>Denda keterlambatan: Rp 5.000 per hari</li><li>Denda kerusakan ringan: 50% dari harga alat</li><li>Denda kerusakan berat: 80% dari harga alat</li><li>Denda hilang: 100% dari harga alat</li></ul></div>`, icon: 'info', confirmButtonColor: '#4361ee', confirmButtonText: 'Mengerti', width: '600px' });
        }
    </script>
</body>
</html>