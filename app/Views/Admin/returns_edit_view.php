<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?> - Sistem Peminjaman Alat</title>
    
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

        .btn-outline-primary-custom {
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
        .btn-outline-primary-custom:hover {
            background: var(--primary);
            color: white;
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

        /* Info Box */
        .info-section {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 28px;
            border: 1px solid var(--glass-border);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--gray-600);
            font-weight: 500;
            font-size: 0.8rem;
        }

        .info-value {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.85rem;
        }

        /* Form Elements */
        .form-label {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        .form-label.required:after {
            content: " *";
            color: var(--danger);
        }

        .form-control, .form-select {
            border-radius: 40px;
            border: 1px solid var(--gray-200);
            padding: 10px 18px;
            transition: var(--transition);
            font-size: 0.85rem;
            background: white;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        /* Table Styles */
        .table-responsive {
            border-radius: 20px;
            overflow-x: auto;
            border: 1px solid var(--glass-border);
            background: rgba(255, 255, 255, 0.5);
        }

        .items-table {
            width: 100%;
            background: transparent;
            border-collapse: collapse;
            min-width: 1000px;
        }

        .items-table th {
            background: rgba(0, 0, 0, 0.02);
            padding: 14px 12px;
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--gray-800);
            text-align: center;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            vertical-align: middle;
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
            vertical-align: middle;
        }

        .items-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Badge Styles */
        .badge-condition {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-condition.baik { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-condition.rusak_ringan { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .badge-condition.rusak_berat { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        .bg-success-light { background: rgba(6, 214, 160, 0.1) !important; }
        .bg-warning-light { background: rgba(255, 183, 3, 0.1) !important; }
        .bg-danger-light { background: rgba(239, 71, 111, 0.1) !important; }
        .bg-dark-light { background: rgba(100, 116, 139, 0.1) !important; }

        .kondisi-input {
            width: 100%;
            text-align: center;
            padding: 6px 8px;
            font-size: 0.8rem;
            border-radius: 40px;
        }

        .denda-kerusakan {
            font-weight: 700;
            color: var(--danger);
            display: block;
            text-align: right;
            font-size: 0.8rem;
        }

        /* Alert */
        .alert-custom {
            border-radius: 20px;
            border: none;
            padding: 16px 22px;
            margin-bottom: 28px;
        }
        .alert-success { background: rgba(6, 214, 160, 0.15); color: var(--success); border-left: 4px solid var(--success); }
        .alert-danger { background: rgba(239, 71, 111, 0.15); color: var(--danger); border-left: 4px solid var(--danger); }
        .alert-warning { background: rgba(255, 183, 3, 0.15); color: var(--warning); border-left: 4px solid var(--warning); }

        /* Form Actions */
        .form-actions {
            margin-top: 28px;
            padding-top: 28px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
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

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
            .quick-actions { width: 100%; }
            .quick-actions a { width: 100%; justify-content: center; }
            .card-header { flex-direction: column; align-items: flex-start; padding: 18px 20px; }
            .card-body { padding: 20px; }
            .info-row { flex-direction: column; gap: 5px; }
            .form-actions .d-flex { flex-direction: column; gap: 10px; }
            .form-actions .btn { width: 100%; }
        }
        @media (max-width: 576px) {
            .page-title h1 { font-size: 1.4rem; }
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
            <div class="user-avatar">
                <?= isset($user['name']) ? strtoupper(substr($user['name'], 0, 1)) : 'A' ?>
            </div>
            <div class="user-info">
                <h3><?= $user['name'] ?? 'Administrator' ?></h3>
                <p>Administrator</p>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-item"><a href="<?= base_url('admin/home') ?>" class="nav-link" data-tooltip="Dashboard"><i class="fas fa-home"></i><span>Dashboard</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/users') ?>" class="nav-link" data-tooltip="Manajemen User"><i class="fas fa-users"></i><span>Manajemen User</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/tools') ?>" class="nav-link" data-tooltip="Data Alat"><i class="fas fa-tools"></i><span>Data Alat</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/loans') ?>" class="nav-link" data-tooltip="Peminjaman"><i class="fas fa-hand-holding"></i><span>Peminjaman</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/returns') ?>" class="nav-link active" data-tooltip="Pengembalian"><i class="fas fa-undo-alt"></i><span>Pengembalian</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/activities') ?>" class="nav-link" data-tooltip="Log Aktivitas"><i class="fas fa-history"></i><span>Log Aktivitas</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/reports') ?>" class="nav-link" data-tooltip="Laporan"><i class="fas fa-chart-bar"></i><span>Laporan</span></a></div>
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
                <h1>Edit Pengembalian</h1>
                <p>Form untuk mengubah data pengembalian #<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?> ✨</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/returns') ?>" class="btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali ke Pengembalian</a>
            </div>
        </div>
        
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-warning alert-custom alert-dismissible fade show"><i class="fas fa-exclamation-triangle me-2"></i><ul class="mb-0"><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= $error ?></li><?php endforeach; ?></ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        
        <!-- Form Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-edit"></i> Form Edit Pengembalian</h3>
                <span class="badge" style="background: var(--primary-soft); color: var(--primary); padding: 6px 14px; border-radius: 40px;">Edit Data</span>
            </div>
            <div class="card-body">
                <form id="returnForm" action="<?= base_url('admin/returns/update/' . $return['id_pengembalian']) ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="id_peminjaman" value="<?= $return['id_peminjaman'] ?>">
                    
                    <!-- Informasi Peminjaman -->
                    <div class="info-section">
                        <h5 class="mb-3 fw-bold"><i class="fas fa-user-circle me-2" style="color: var(--primary);"></i> Informasi Peminjaman Terkait</h5>
                        <div class="row">
                            <div class="col-md-6"><div class="info-row"><span class="info-label">ID Peminjaman</span><span class="info-value">#<?= str_pad($loan['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?></span></div><div class="info-row"><span class="info-label">Nama Peminjam</span><span class="info-value"><?= htmlspecialchars($loan['nama_peminjam']) ?></span></div><div class="info-row"><span class="info-label">NISN/NIP</span><span class="info-value"><?= $loan['nisn'] ?? '-' ?></span></div></div>
                            <div class="col-md-6"><div class="info-row"><span class="info-label">Tanggal Pinjam</span><span class="info-value"><?= date('d/m/Y', strtotime($loan['tanggal_pinjam'])) ?></span></div><div class="info-row"><span class="info-label">Jatuh Tempo</span><span class="info-value"><?= date('d/m/Y', strtotime($loan['tanggal_kembali'])) ?></span></div><div class="info-row"><span class="info-label">Total Item</span><span class="info-value"><span class="badge" style="background: var(--primary-soft); color: var(--primary);"><?= $loan['total_items'] ?> Item</span></span></div></div>
                        </div>
                    </div>
                    
                    <!-- Tanggal Dikembalikan -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="tanggal_dikembalikan" class="form-label required"><i class="fas fa-calendar-check me-2 text-success"></i> Tanggal Dikembalikan</label>
                            <input type="date" class="form-control" id="tanggal_dikembalikan" name="tanggal_dikembalikan" value="<?= date('Y-m-d', strtotime($return['tanggal_dikembalikan'])) ?>" required onchange="calculateLateFine()">
                            <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Tanggal saat alat dikembalikan</small>
                            <div id="lateFineInfo" class="mt-2 p-2 bg-light rounded d-none"><span class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i> Denda keterlambatan: <strong id="lateFineAmount">Rp 0</strong></span></div>
                        </div>
                    </div>
                    
                    <!-- Daftar Alat -->
                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-boxes me-2 text-success"></i> Daftar Alat yang Dikembalikan</label>
                        <div class="table-responsive">
                            <table class="items-table">
                                <thead>
                                    <tr><th width="5%" rowspan="2">No</th><th width="25%" rowspan="2">Nama Alat</th><th width="10%" rowspan="2">Kategori</th><th width="8%" rowspan="2">Jumlah Pinjam</th><th width="10%" rowspan="2">Kondisi Awal</th><th colspan="4" class="text-center">Kondisi Kembali (Distribusi Jumlah)</th><th width="12%" rowspan="2">Denda Kerusakan</th></tr>
                                    <tr><th class="bg-success-light">Baik</th><th class="bg-warning-light">Rusak Ringan</th><th class="bg-danger-light">Rusak Berat</th><th class="bg-dark-light">Hilang</th></tr>
                                </thead>
                                <tbody id="alatListBody">
                                    <?php $no = 1; foreach($return_details as $alat): 
                                        $kondisiAwal = $alat['kondisi_alat'] ?? 'baik';
                                        $kondisiClass = $kondisiAwal === 'baik' ? 'baik' : ($kondisiAwal === 'rusak_ringan' ? 'rusak_ringan' : 'rusak_berat');
                                    ?>
                                    <tr class="alat-row" data-alat-id="<?= $alat['id_alat'] ?>">
                                        <td class="text-center"><strong><?= $no++ ?></strong></td>
                                        <td><strong><?= htmlspecialchars($alat['nama_alat']) ?></strong><input type="hidden" name="harga_alat_<?= $alat['id_alat'] ?>" id="harga_alat_<?= $alat['id_alat'] ?>" value="<?= $alat['harga_beli'] ?? 0 ?>"></td>
                                        <td><span class="badge" style="background: rgba(59,130,246,0.15); color: #3b82f6;"><?= htmlspecialchars($alat['nama_kategori'] ?? '-') ?></span></td>
                                        <td class="text-center"><span class="badge" style="background: var(--primary-soft); color: var(--primary);" id="jumlah_pinjam_<?= $alat['id_alat'] ?>"><?= $alat['jumlah'] ?></span></td>
                                        <td><span class="badge-condition <?= $kondisiClass ?>"><?= ucwords(str_replace('_', ' ', $kondisiAwal)) ?></span></td>
                                        <td class="text-center"><input type="number" class="form-control form-control-sm kondisi-input kondisi-baik" name="kondisi_baik_<?= $alat['id_alat'] ?>" id="kondisi_baik_<?= $alat['id_alat'] ?>" value="<?= $alat['kondisi_baik'] ?>" min="0" max="<?= $alat['jumlah'] ?>" onchange="validateKondisi(<?= $alat['id_alat'] ?>); calculateDamageFine(<?= $alat['id_alat'] ?>)"></td>
                                        <td class="text-center"><input type="number" class="form-control form-control-sm kondisi-input kondisi-rusak-ringan" name="kondisi_rusak_ringan_<?= $alat['id_alat'] ?>" id="kondisi_rusak_ringan_<?= $alat['id_alat'] ?>" value="<?= $alat['kondisi_rusak_ringan'] ?>" min="0" max="<?= $alat['jumlah'] ?>" onchange="validateKondisi(<?= $alat['id_alat'] ?>); calculateDamageFine(<?= $alat['id_alat'] ?>)"></td>
                                        <td class="text-center"><input type="number" class="form-control form-control-sm kondisi-input kondisi-rusak-berat" name="kondisi_rusak_berat_<?= $alat['id_alat'] ?>" id="kondisi_rusak_berat_<?= $alat['id_alat'] ?>" value="<?= $alat['kondisi_rusak_berat'] ?>" min="0" max="<?= $alat['jumlah'] ?>" onchange="validateKondisi(<?= $alat['id_alat'] ?>); calculateDamageFine(<?= $alat['id_alat'] ?>)"></td>
                                        <td class="text-center"><input type="number" class="form-control form-control-sm kondisi-input kondisi-hilang" name="kondisi_hilang_<?= $alat['id_alat'] ?>" id="kondisi_hilang_<?= $alat['id_alat'] ?>" value="<?= $alat['kondisi_hilang'] ?>" min="0" max="<?= $alat['jumlah'] ?>" onchange="validateKondisi(<?= $alat['id_alat'] ?>); calculateDamageFine(<?= $alat['id_alat'] ?>)"></td>
                                        <td><span class="denda-kerusakan" id="denda_<?= $alat['id_alat'] ?>">Rp 0</span><input type="hidden" name="denda_kerusakan_<?= $alat['id_alat'] ?>" id="denda_input_<?= $alat['id_alat'] ?>" value="0"><div class="small text-muted mt-1" id="info_denda_<?= $alat['id_alat'] ?>"></div></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            <table class="table table-sm" style="width: auto; margin-left: auto;">
                                <tr><td class="text-end"><strong>Total Denda Kerusakan:</strong></td><td><strong id="totalDamageFine" class="text-danger">Rp 0</strong></td></tr>
                                <tr><td class="text-end"><strong>Denda Keterlambatan:</strong></td><td><strong id="totalLateFine" class="text-danger">Rp 0</strong></td></tr>
                                <tr><td class="text-end"><strong>Total Denda Keseluruhan:</strong></td><td><strong id="totalAllFine" class="text-danger">Rp 0</strong></td></tr>
                            </table>
                        </div>
                        
                        <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle me-1"></i> Pastikan total jumlah per kondisi sama dengan jumlah yang dipinjam. Denda kerusakan: Rusak Ringan (25% harga), Rusak Berat (70% harga), Hilang (100% harga)</small>
                    </div>
                    
                    <!-- Catatan -->
                    <div class="mb-4">
                        <label for="catatan" class="form-label"><i class="fas fa-sticky-note me-2 text-success"></i> Catatan (Opsional)</label>
                        <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Masukkan catatan tambahan jika diperlukan..."><?= htmlspecialchars($return['catatan'] ?? '') ?></textarea>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="form-actions">
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="<?= base_url('admin/returns') ?>" class="btn-outline-primary-custom"><i class="fas fa-times me-2"></i> Batal</a>
                            <button type="submit" class="btn-primary-custom" id="submitBtn"><i class="fas fa-save me-2"></i> Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay"><div class="spinner"></div></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
    $(document).ready(function() {
        const sidebar = $('#sidebar'), mainContent = $('#mainContent'), toggleBtn = $('#sidebarToggle'), mobileToggle = $('#mobileMenuToggle'), overlay = $('#sidebarOverlay');
        const collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        function handleResponsive() {
            if (window.innerWidth < 992) { mobileToggle.show(); toggleBtn.hide(); sidebar.removeClass('collapsed show'); mainContent.removeClass('expanded'); overlay.removeClass('show'); $('body').css('overflow', 'auto'); }
            else { mobileToggle.hide(); overlay.removeClass('show'); toggleBtn.show(); if (collapsed) { sidebar.addClass('collapsed'); mainContent.addClass('expanded'); toggleBtn.find('i').removeClass('fa-chevron-left').addClass('fa-chevron-right'); } else { sidebar.removeClass('collapsed'); mainContent.removeClass('expanded'); toggleBtn.find('i').removeClass('fa-chevron-right').addClass('fa-chevron-left'); } }
        }
        handleResponsive();
        $(window).resize(function() { setTimeout(handleResponsive, 150); });
        toggleBtn.click(function() { if (window.innerWidth >= 992) { sidebar.toggleClass('collapsed'); mainContent.toggleClass('expanded'); localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed')); const icon = toggleBtn.find('i'); if (sidebar.hasClass('collapsed')) icon.removeClass('fa-chevron-left').addClass('fa-chevron-right'); else icon.removeClass('fa-chevron-right').addClass('fa-chevron-left'); } });
        mobileToggle.click(function() { if (window.innerWidth < 992) { sidebar.toggleClass('show'); overlay.toggleClass('show'); mobileToggle.find('i').toggleClass('fa-bars fa-times'); $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto'); } });
        overlay.click(function() { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); });
        $('.nav-link').click(function() { if (window.innerWidth < 992) { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); } });
        setTimeout(() => { $('.alert').alert('close'); }, 5000);
        $('#btnLogout').click(function(e) { e.preventDefault(); const href = $(this).attr('href'); Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) window.location.href = href; }); });
    });
    
    let currentAlatData = <?= json_encode($return_details) ?>;
    window.dueDate = '<?= $loan['tanggal_kembali'] ?>';

    $(document).ready(function() {
        currentAlatData.forEach(alat => { initializeKondisiInputs(alat.id_alat); validateKondisi(alat.id_alat); calculateDamageFine(alat.id_alat); });
        calculateLateFine();
    });
    
    function initializeKondisiInputs(alatId) {
        const jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
        $('#kondisi_baik_' + alatId).attr('max', jumlahPinjam);
        $('#kondisi_rusak_ringan_' + alatId).attr('max', jumlahPinjam);
        $('#kondisi_rusak_berat_' + alatId).attr('max', jumlahPinjam);
        $('#kondisi_hilang_' + alatId).attr('max', jumlahPinjam);
        bindKondisiEvents(alatId);
    }
    
    function bindKondisiEvents(alatId) {
        const jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
        $('#kondisi_rusak_ringan_' + alatId).on('input', function() { const rr = parseInt($(this).val())||0, rb = parseInt($('#kondisi_rusak_berat_' + alatId).val())||0, hilang = parseInt($('#kondisi_hilang_' + alatId).val())||0; let max = jumlahPinjam - (rb + hilang); if (rr > max) $(this).val(max); $('#kondisi_baik_' + alatId).val(jumlahPinjam - (rr + rb + hilang)); validateKondisi(alatId); calculateDamageFine(alatId); });
        $('#kondisi_rusak_berat_' + alatId).on('input', function() { const rb = parseInt($(this).val())||0, rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val())||0, hilang = parseInt($('#kondisi_hilang_' + alatId).val())||0; let max = jumlahPinjam - (rr + hilang); if (rb > max) $(this).val(max); $('#kondisi_baik_' + alatId).val(jumlahPinjam - (rr + rb + hilang)); validateKondisi(alatId); calculateDamageFine(alatId); });
        $('#kondisi_hilang_' + alatId).on('input', function() { const hilang = parseInt($(this).val())||0, rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val())||0, rb = parseInt($('#kondisi_rusak_berat_' + alatId).val())||0; let max = jumlahPinjam - (rr + rb); if (hilang > max) $(this).val(max); $('#kondisi_baik_' + alatId).val(jumlahPinjam - (rr + rb + hilang)); validateKondisi(alatId); calculateDamageFine(alatId); });
        $('#kondisi_baik_' + alatId).on('input', function() { const baik = parseInt($(this).val())||0, rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val())||0, rb = parseInt($('#kondisi_rusak_berat_' + alatId).val())||0, hilang = parseInt($('#kondisi_hilang_' + alatId).val())||0; if (baik > jumlahPinjam - (rr + rb + hilang)) $(this).val(jumlahPinjam - (rr + rb + hilang)); validateKondisi(alatId); calculateDamageFine(alatId); });
    }
    
    function validateKondisi(alatId) {
        const jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
        const baik = parseInt($('#kondisi_baik_' + alatId).val())||0, rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val())||0, rb = parseInt($('#kondisi_rusak_berat_' + alatId).val())||0, hilang = parseInt($('#kondisi_hilang_' + alatId).val())||0;
        return (baik + rr + rb + hilang) === jumlahPinjam;
    }
    
    function calculateDamageFine(alatId) {
        const rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val())||0, rb = parseInt($('#kondisi_rusak_berat_' + alatId).val())||0, hilang = parseInt($('#kondisi_hilang_' + alatId).val())||0, harga = parseFloat($('#harga_alat_' + alatId).val())||0;
        const denda = (harga * 0.25 * rr) + (harga * 0.7 * rb) + (harga * hilang);
        $('#denda_' + alatId).text(formatRupiah(denda)); $('#denda_input_' + alatId).val(denda);
        let rincian = []; if (rr > 0) rincian.push(`RR: ${rr} item × 25% = ${formatRupiah(harga * 0.25 * rr)}`); if (rb > 0) rincian.push(`RB: ${rb} item × 70% = ${formatRupiah(harga * 0.7 * rb)}`); if (hilang > 0) rincian.push(`Hilang: ${hilang} item × 100% = ${formatRupiah(harga * hilang)}`);
        $('#info_denda_' + alatId).html(rincian.length > 0 ? rincian.join('<br>') : 'Tidak ada denda kerusakan');
        calculateTotalAllFines();
    }
    
    function calculateLateFine() {
        const returnDate = $('#tanggal_dikembalikan').val(), dueDate = window.dueDate;
        if (!returnDate || !dueDate) return;
        const returnDateObj = new Date(returnDate), dueDateObj = new Date(dueDate);
        returnDateObj.setHours(0,0,0,0); dueDateObj.setHours(0,0,0,0);
        const daysLate = Math.ceil((returnDateObj.getTime() - dueDateObj.getTime()) / (1000 * 3600 * 24));
        let lateFine = daysLate > 0 ? daysLate * 5000 : 0;
        if (daysLate > 0) { $('#lateFineInfo').removeClass('d-none'); $('#lateFineInfo').html('<span class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i>Terlambat <strong>' + daysLate + ' hari</strong> × Rp 5.000 = ' + formatRupiah(lateFine) + '</span>'); $('#totalLateFine').text(formatRupiah(lateFine)); }
        else { $('#lateFineInfo').addClass('d-none'); $('#totalLateFine').text('Rp 0'); }
        calculateTotalAllFines();
    }
    
    function calculateTotalAllFines() {
        let totalDamage = 0;
        if (currentAlatData) currentAlatData.forEach(alat => { totalDamage += parseFloat($('#denda_input_' + alat.id_alat).val()) || 0; });
        $('#totalDamageFine').text(formatRupiah(totalDamage));
        let lateFineText = $('#totalLateFine').text(), lateFine = parseFloat(lateFineText.replace(/[^0-9,-]/g, '').replace(',', '.')) || 0;
        $('#totalAllFine').text(formatRupiah(totalDamage + lateFine));
    }
    
    $('#returnForm').on('submit', function(e) {
        let isValid = true;
        if (currentAlatData) currentAlatData.forEach(alat => { if (!validateKondisi(alat.id_alat)) isValid = false; });
        if (!isValid) { e.preventDefault(); Swal.fire({ icon: 'error', title: 'Validasi Gagal', text: 'Mohon periksa kembali input kondisi alat. Total distribusi kondisi harus sama dengan jumlah yang dipinjam.', confirmButtonColor: '#ef476f' }); return false; }
        $('#loadingOverlay').fadeIn(); return true;
    });
    
    function formatRupiah(angka) { if (angka === 0 || !angka) return 'Rp 0'; return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
    </script>
</body>
</html>