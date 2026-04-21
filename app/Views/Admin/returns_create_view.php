<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Tambah Pengembalian' ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts: Inter + Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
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

        .btn-add {
            background: var(--primary-gradient);
            color: white;
            border: none;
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

        .btn-add:hover {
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

        /* Form Elements */
        .form-label {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 8px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-label.required:after {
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

        textarea.form-control {
            resize: vertical;
            border-radius: 20px;
        }

        /* Select2 Custom */
        .select2-container--bootstrap-5 .select2-selection {
            border: 1px solid var(--gray-200);
            border-radius: 40px;
            min-height: 46px;
            background: white;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 44px;
            padding-left: 18px;
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
            height: 44px;
            right: 12px;
        }

        /* Info Box */
        .info-box {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid var(--glass-border);
            margin-bottom: 24px;
        }

        .info-box-title {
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

        .info-box-title i {
            color: var(--primary);
        }

        .info-box-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed rgba(0, 0, 0, 0.05);
        }

        .info-box-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .info-box-label {
            color: var(--gray-600);
            font-size: 0.8rem;
        }

        .info-box-value {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.85rem;
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
        }

        .table {
            margin-bottom: 0;
            width: 100%;
        }

        .table > :not(caption) > * > * {
            padding: 12px 8px;
            vertical-align: middle;
            border-bottom-color: rgba(0, 0, 0, 0.05);
        }

        .table thead th {
            background: rgba(0, 0, 0, 0.02);
            color: var(--gray-700);
            font-weight: 700;
            font-size: 0.75rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .table tfoot {
            background: rgba(0, 0, 0, 0.02);
            font-weight: 600;
        }

        /* Condition Badges */
        .badge-condition {
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-condition.baik { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-condition.rusak-ringan { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .badge-condition.rusak-berat { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        .kondisi-input {
            width: 70px;
            text-align: center;
            border-radius: 40px;
            padding: 6px 8px;
        }

        .denda-kerusakan {
            font-weight: 700;
            color: var(--danger);
            font-size: 0.8rem;
        }

        /* Summary Table */
        .summary-table {
            width: auto;
            margin-left: auto;
            background: transparent;
        }

        .summary-table td {
            padding: 8px 12px;
            border: none;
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

        /* Modal */
        .modal-content {
            border: none;
            border-radius: 28px;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
        }
        .modal-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 22px 26px;
        }
        .modal-header h5 {
            font-weight: 700;
            color: var(--dark);
        }
        .modal-body {
            padding: 26px;
            max-height: 70vh;
            overflow-y: auto;
        }
        .modal-footer {
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 20px 26px;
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
            .card-header { flex-direction: column; align-items: flex-start; padding: 18px 20px; }
            .card-body { padding: 20px; }
            .table-responsive { margin: 0 -16px; padding: 0 16px; width: calc(100% + 32px); }
            .kondisi-input { width: 55px; font-size: 0.7rem; }
            .form-actions .d-flex { flex-direction: column; }
            .form-actions .btn { width: 100%; justify-content: center; }
            .info-box-item { flex-direction: column; align-items: flex-start; gap: 4px; }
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
                <h1>Tambah Pengembalian</h1>
                <p>Form untuk menambahkan data pengembalian alat ✨</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/returns') ?>" class="btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
                <button type="button" class="btn-outline-secondary" onclick="window.location.reload()"><i class="fas fa-sync-alt"></i></button>
            </div>
        </div>
        
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show"><div class="d-flex align-items-start"><i class="fas fa-exclamation-circle me-3 mt-1"></i><div class="flex-grow-1"><h6 class="alert-heading mb-1">Error!</h6><p class="mb-0 small"><?= session()->getFlashdata('error') ?></p></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-warning alert-custom alert-dismissible fade show"><div class="d-flex align-items-start"><i class="fas fa-exclamation-triangle me-3 mt-1"></i><div class="flex-grow-1"><h6 class="alert-heading mb-1">Validasi Gagal!</h6><ul class="mb-0 small"><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= $error ?></li><?php endforeach; ?></ul></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
        <?php endif; ?>
        
        <!-- Form Pengembalian -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-undo-alt"></i> Form Tambah Pengembalian</h3>
                <span class="badge" style="background: var(--primary-soft); color: var(--primary); padding: 6px 12px; border-radius: 40px;"><i class="fas fa-plus me-1"></i> Tambah Baru</span>
            </div>
            <div class="card-body">
                <form id="returnForm" action="<?= base_url('admin/returns/store') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <!-- Pilih Peminjaman -->
                    <div class="mb-4">
                        <label for="id_peminjaman" class="form-label required"><i class="fas fa-hand-holding me-2 text-primary"></i> Pilih Peminjaman</label>
                        <select class="form-select select2" id="id_peminjaman" name="id_peminjaman" required>
                            <option value="">-- Pilih Peminjaman --</option>
                            <?php foreach ($loans as $loan): ?>
                                <option value="<?= $loan['id_peminjaman'] ?>" data-tanggal-pinjam="<?= $loan['tanggal_pinjam'] ?>" data-tanggal-kembali="<?= $loan['tanggal_kembali'] ?>" data-peminjam="<?= htmlspecialchars($loan['nama_peminjam']) ?>" data-nisn="<?= $loan['nisn'] ?? '' ?>" data-kelas="<?= $loan['kelas'] ?? '' ?>" data-status="<?= $loan['status'] ?>">#<?= str_pad($loan['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?> - <?= $loan['nama_peminjam'] ?> (<?= date('d/m/Y', strtotime($loan['tanggal_pinjam'])) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Pilih peminjaman yang akan diproses pengembaliannya</small>
                    </div>
                    
                    <!-- Informasi Peminjam (akan diisi via AJAX) -->
                    <div id="loanInfo" style="display: none;">
                        <div class="info-box">
                            <div class="info-box-title"><i class="fas fa-user-circle"></i> Informasi Peminjam</div>
                            <div class="row">
                                <div class="col-md-6"><div class="info-box-item"><span class="info-box-label">Nama Peminjam</span><span class="info-box-value" id="infoNamaPeminjam">-</span></div><div class="info-box-item"><span class="info-box-label">NISN/NIP</span><span class="info-box-value" id="infoNisn">-</span></div><div class="info-box-item"><span class="info-box-label">Kelas</span><span class="info-box-value" id="infoKelas">-</span></div></div>
                                <div class="col-md-6"><div class="info-box-item"><span class="info-box-label">Tanggal Pinjam</span><span class="info-box-value" id="infoTanggalPinjam">-</span></div><div class="info-box-item"><span class="info-box-label">Jatuh Tempo</span><span class="info-box-value" id="infoJatuhTempo">-</span></div><div class="info-box-item"><span class="info-box-label">Total Item</span><span class="info-box-value" id="infoTotalItems">-</span></div></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tanggal Pengembalian -->
                    <div id="returnDateSection" style="display: none;">
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label for="tanggal_dikembalikan" class="form-label required"><i class="fas fa-calendar-check me-2 text-success"></i> Tanggal Dikembalikan</label>
                                <input type="date" class="form-control" id="tanggal_dikembalikan" name="tanggal_dikembalikan" value="<?= date('Y-m-d') ?>" required onchange="calculateLateFine()">
                                <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Tanggal saat alat dikembalikan</small>
                                <div id="lateFineInfo" class="mt-2 p-2 bg-light rounded d-none"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Daftar Alat yang Dikembalikan -->
                    <div id="alatListSection" style="display: none;">
                        <div class="mb-4">
                            <label class="form-label"><i class="fas fa-boxes me-2 text-primary"></i> Daftar Alat yang Dikembalikan</label>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr><th width="5%" rowspan="2">No</th><th width="25%" rowspan="2">Nama Alat</th><th width="10%" rowspan="2">Kategori</th><th width="8%" rowspan="2" class="text-center">Jumlah Pinjam</th><th width="10%" rowspan="2" class="text-center">Kondisi Awal</th><th colspan="4" class="text-center">Kondisi Kembali (Distribusi Jumlah)</th><th width="12%" rowspan="2" class="text-center">Denda Kerusakan</th></tr>
                                        <tr><th class="text-center" style="background: rgba(6,214,160,0.1);">Baik</th><th class="text-center" style="background: rgba(255,183,3,0.1);">Rusak Ringan</th><th class="text-center" style="background: rgba(239,71,111,0.1);">Rusak Berat</th><th class="text-center" style="background: rgba(100,116,139,0.1);">Hilang</th></tr>
                                    </thead>
                                    <tbody id="alatListBody"><tr><td colspan="11" class="text-center text-muted py-4"><i class="fas fa-spinner fa-spin me-2"></i> Memuat data...</td></tr></tbody>
                                </table>
                            </div>
                            
                            <div class="mt-3">
                                <table class="summary-table"><tr><td class="text-end"><strong>Total Denda Kerusakan:</strong></td><td><strong id="totalDamageFine" class="text-danger">Rp 0</strong></td></tr>
                                <tr><td class="text-end"><strong>Denda Keterlambatan:</strong></td><td><strong id="totalLateFine" class="text-danger">Rp 0</strong></td></tr>
                                <tr style="border-top: 2px solid rgba(0,0,0,0.05);"><td class="text-end"><strong>Total Denda Keseluruhan:</strong></td><td><strong id="totalAllFine" class="text-danger" style="font-size: 1rem;">Rp 0</strong></td></tr>
                                </table>
                            </div>
                            <small class="text-muted d-block mt-2"><i class="fas fa-info-circle me-1"></i> Pastikan total jumlah per kondisi sama dengan jumlah yang dipinjam. Denda kerusakan: Rusak Ringan (25% harga), Rusak Berat (70% harga), Hilang (100% harga)</small>
                        </div>
                    </div>
                    
                    <!-- Catatan -->
                    <div id="catatanSection" style="display: none;">
                        <div class="mb-4">
                            <label for="catatan" class="form-label"><i class="fas fa-sticky-note me-2 text-primary"></i> Catatan (Opsional)</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Masukkan catatan tambahan jika diperlukan..."></textarea>
                        </div>
                    </div>
                    
                    <!-- Tombol Aksi -->
                    <div id="actionButtons" style="display: none;">
                        <div class="form-actions">
                            <div class="d-flex gap-3 flex-wrap">
                                <a href="<?= base_url('admin/returns') ?>" class="btn-outline-secondary"><i class="fas fa-times me-2"></i> Batal</a>
                                <button type="button" class="btn-add" onclick="previewConfirmation()"><i class="fas fa-eye me-2"></i> Preview</button>
                                <button type="submit" class="btn-add" id="submitBtn"><i class="fas fa-save me-2"></i> Simpan Pengembalian</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-undo-alt me-1" style="color: var(--primary);"></i> Form Pengembalian</span>
                <span><i class="fas fa-tools me-1" style="color: var(--success);"></i> Kelola Pengembalian Alat</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small>
        </div>
    </div>
    
    <!-- Modal Preview -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title"><i class="fas fa-eye text-primary me-2"></i> Preview Pengembalian</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="table-responsive"><table class="table table-bordered"><tr><th width="40%">ID Peminjaman</th><td id="previewIdPeminjaman">-</td></tr><tr><th>Nama Peminjam</th><td id="previewNamaPeminjam">-</td></tr><tr><th>Tanggal Pengembalian</th><td id="previewTanggal">-</td></tr><tr><th>Total Denda</th><td id="previewDenda">-</td></tr><tr><th>Catatan</th><td id="previewCatatan">-</td></tr></table></div>
                    <h6 class="fw-bold mt-4 mb-3"><i class="fas fa-boxes me-2 text-primary"></i> Detail Kondisi Alat:</h6>
                    <div class="table-responsive"><table class="table table-sm table-bordered"><thead><tr><th>No</th><th>Nama Alat</th><th class="text-center">Jumlah</th><th>Kondisi Awal</th><th>Kondisi Kembali</th><th class="text-end">Denda</th></tr></thead><tbody id="previewAlatList"></tbody></table></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn-outline-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-2"></i>Tutup</button><button type="button" class="btn-add" onclick="submitForm()"><i class="fas fa-save me-2"></i>Simpan Sekarang</button></div>
            </div>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay"><div class="spinner"></div></div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        // Initialize Select2
        $('#id_peminjaman').select2({ theme: 'bootstrap-5', width: '100%', placeholder: '-- Pilih Peminjaman --' });
        
        // Sidebar functionality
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
            
            $('#btnLogout').click(function(e) { e.preventDefault(); const href = $(this).attr('href'); Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) window.location.href = href; }); });
            setTimeout(() => { $('.alert').alert('close'); }, 5000);
        });
        
        // Global variables
        let currentAlatData = [], currentLoanId = null;
        
        // Load loan details when selection changes
        $('#id_peminjaman').on('change', function() { 
            const loanId = $(this).val(); 
            if (loanId) { loadLoanDetails(loanId); } 
            else { $('#loanInfo, #returnDateSection, #alatListSection, #catatanSection, #actionButtons').hide(); currentAlatData = []; currentLoanId = null; } 
        });
        
        function loadLoanDetails(loanId) {
            showLoading();
            $.ajax({ url: '<?= base_url('admin/returns/getLoanDetails') ?>/' + loanId, type: 'GET', dataType: 'json', timeout: 30000,
                success: function(response) {
                    hideLoading();
                    if (response.success) {
                        currentLoanId = loanId;
                        displayLoanInfo(response.loan);
                        displayAlatList(response.loan.alat_details);
                        $('#loanInfo, #returnDateSection, #alatListSection, #catatanSection, #actionButtons').show();
                        $('#tanggal_dikembalikan').val('<?= date('Y-m-d') ?>');
                        calculateLateFine();
                        calculateTotalAllFines();
                    } else { Swal.fire({ icon: 'error', title: 'Gagal Memuat Data', text: response.message || 'Gagal memuat data peminjaman', confirmButtonColor: '#dc3545' }); $('#id_peminjaman').val('').trigger('change'); }
                },
                error: function() { hideLoading(); Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan saat memuat data', confirmButtonColor: '#dc3545' }); $('#id_peminjaman').val('').trigger('change'); }
            });
        }
        
        function displayLoanInfo(loan) {
            $('#infoNamaPeminjam').text(loan.nama_peminjam);
            $('#infoNisn').text(loan.nisn || '-');
            $('#infoKelas').text(loan.kelas || '-');
            $('#infoTanggalPinjam').text(formatDate(loan.tanggal_pinjam));
            $('#infoJatuhTempo').text(formatDate(loan.tanggal_kembali));
            $('#infoTotalItems').html('<span class="badge" style="background: var(--primary-soft); color: var(--primary);">' + loan.total_items + ' Item</span>');
            window.dueDate = loan.tanggal_kembali;
            if (loan.hari_terlambat > 0) { $('#lateFineInfo').removeClass('d-none'); $('#lateFineInfo').html('<i class="fas fa-exclamation-triangle text-warning me-1"></i> Terlambat <strong>' + loan.hari_terlambat + ' hari</strong> × Rp 5.000 = ' + formatRupiah(loan.denda_telat)); } else { $('#lateFineInfo').addClass('d-none'); }
        }
        
        function displayAlatList(alatDetails) {
            currentAlatData = alatDetails;
            if (!alatDetails || alatDetails.length === 0) { $('#alatListBody').html('<tr><td colspan="11" class="text-center text-muted py-4"><i class="fas fa-exclamation-circle me-2"></i> Tidak ada data alat</td></tr>'); return; }
            let html = '', no = 1;
            alatDetails.forEach(alat => {
                const jumlah = alat.jumlah, kondisiAwal = alat.kondisi_alat || 'baik', kondisiClass = kondisiAwal === 'baik' ? 'baik' : (kondisiAwal === 'rusak_ringan' ? 'rusak-ringan' : 'rusak-berat');
                html += `<tr class="alat-row" data-alat-id="${alat.id_alat}" data-jumlah="${jumlah}"><td class="text-center"><strong>${no++}</strong></td>
                <td><strong>${escapeHtml(alat.nama_alat)}</strong><input type="hidden" name="harga_alat_${alat.id_alat}" id="harga_alat_${alat.id_alat}" value="${alat.harga_beli || 0}"></td>
                <td><span class="badge" style="background: rgba(59,130,246,0.15); color: #3b82f6;">${escapeHtml(alat.nama_kategori || '-')}</span></td>
                <td class="text-center"><span class="badge" style="background: var(--primary-soft); color: var(--primary);" id="jumlah_pinjam_${alat.id_alat}">${jumlah}</span></td>
                <td class="text-center"><span class="badge-condition ${kondisiClass}">${capitalizeFirstLetter(kondisiAwal.replace('_', ' '))}</span></td>
                <td class="text-center"><input type="number" class="form-control form-control-sm kondisi-input" name="kondisi_baik_${alat.id_alat}" id="kondisi_baik_${alat.id_alat}" data-alat-id="${alat.id_alat}" data-kondisi="baik" value="${jumlah}" min="0" max="${jumlah}" onchange="validateKondisi(${alat.id_alat}); calculateDamageFine(${alat.id_alat})"></td>
                <td class="text-center"><input type="number" class="form-control form-control-sm kondisi-input" name="kondisi_rusak_ringan_${alat.id_alat}" id="kondisi_rusak_ringan_${alat.id_alat}" data-alat-id="${alat.id_alat}" data-kondisi="rusak_ringan" value="0" min="0" max="${jumlah}" onchange="validateKondisi(${alat.id_alat}); calculateDamageFine(${alat.id_alat})"></td>
                <td class="text-center"><input type="number" class="form-control form-control-sm kondisi-input" name="kondisi_rusak_berat_${alat.id_alat}" id="kondisi_rusak_berat_${alat.id_alat}" data-alat-id="${alat.id_alat}" data-kondisi="rusak_berat" value="0" min="0" max="${jumlah}" onchange="validateKondisi(${alat.id_alat}); calculateDamageFine(${alat.id_alat})"></td>
                <td class="text-center"><input type="number" class="form-control form-control-sm kondisi-input" name="kondisi_hilang_${alat.id_alat}" id="kondisi_hilang_${alat.id_alat}" data-alat-id="${alat.id_alat}" data-kondisi="hilang" value="0" min="0" max="${jumlah}" onchange="validateKondisi(${alat.id_alat}); calculateDamageFine(${alat.id_alat})"></td>
                <td class="text-end"><span class="denda-kerusakan" id="denda_${alat.id_alat}">Rp 0</span><input type="hidden" name="denda_kerusakan_${alat.id_alat}" id="denda_input_${alat.id_alat}" value="0"><div class="small text-muted mt-1" id="info_denda_${alat.id_alat}"></div></td></tr>`;
            });
            $('#alatListBody').html(html);
            alatDetails.forEach(alat => { initializeKondisiInputs(alat.id_alat); validateKondisi(alat.id_alat); calculateDamageFine(alat.id_alat); });
        }
        
        function initializeKondisiInputs(alatId) { const jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0; $('#kondisi_baik_' + alatId).attr('max', jumlahPinjam); $('#kondisi_rusak_ringan_' + alatId).attr('max', jumlahPinjam); $('#kondisi_rusak_berat_' + alatId).attr('max', jumlahPinjam); $('#kondisi_hilang_' + alatId).attr('max', jumlahPinjam); bindKondisiEvents(alatId); }
        
        function bindKondisiEvents(alatId) {
            const jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
            $('#kondisi_rusak_ringan_' + alatId).on('input', function() { const rr = parseInt($(this).val())||0, rb = parseInt($('#kondisi_rusak_berat_' + alatId).val())||0, hilang = parseInt($('#kondisi_hilang_' + alatId).val())||0; let max = jumlahPinjam - (rb + hilang); if (rr > max) $(this).val(max); $('#kondisi_baik_' + alatId).val(jumlahPinjam - (rr + rb + hilang)); validateKondisi(alatId); calculateDamageFine(alatId); });
            $('#kondisi_rusak_berat_' + alatId).on('input', function() { const rb = parseInt($(this).val())||0, rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val())||0, hilang = parseInt($('#kondisi_hilang_' + alatId).val())||0; let max = jumlahPinjam - (rr + hilang); if (rb > max) $(this).val(max); $('#kondisi_baik_' + alatId).val(jumlahPinjam - (rr + rb + hilang)); validateKondisi(alatId); calculateDamageFine(alatId); });
            $('#kondisi_hilang_' + alatId).on('input', function() { const hilang = parseInt($(this).val())||0, rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val())||0, rb = parseInt($('#kondisi_rusak_berat_' + alatId).val())||0; let max = jumlahPinjam - (rr + rb); if (hilang > max) $(this).val(max); $('#kondisi_baik_' + alatId).val(jumlahPinjam - (rr + rb + hilang)); validateKondisi(alatId); calculateDamageFine(alatId); });
            $('#kondisi_baik_' + alatId).on('input', function() { const baik = parseInt($(this).val())||0, rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val())||0, rb = parseInt($('#kondisi_rusak_berat_' + alatId).val())||0, hilang = parseInt($('#kondisi_hilang_' + alatId).val())||0; if (baik > jumlahPinjam - (rr + rb + hilang)) $(this).val(jumlahPinjam - (rr + rb + hilang)); validateKondisi(alatId); calculateDamageFine(alatId); });
        }
        
        function validateKondisi(alatId) { const jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0; const baik = parseInt($('#kondisi_baik_' + alatId).val())||0; const rr = parseInt($('#kondisi_rusak_ringan_' + alatId).val())||0; const rb = parseInt($('#kondisi_rusak_berat_' + alatId).val())||0; const hilang = parseInt($('#kondisi_hilang_' + alatId).val())||0; return (baik + rr + rb + hilang) === jumlahPinjam; }
        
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
            if (daysLate > 0) { $('#lateFineInfo').removeClass('d-none').html('<i class="fas fa-exclamation-triangle text-warning me-1"></i> Terlambat <strong>' + daysLate + ' hari</strong> × Rp 5.000 = ' + formatRupiah(lateFine)); $('#totalLateFine').text(formatRupiah(lateFine)); }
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
        
        function previewConfirmation() {
            let isValid = true, errorMessages = [];
            if (currentAlatData) currentAlatData.forEach(alat => { if (!validateKondisi(alat.id_alat)) { isValid = false; errorMessages.push(`Alat ${alat.nama_alat}: total kondisi harus sama dengan jumlah pinjam`); } });
            if (!isValid) { Swal.fire({ icon: 'error', title: 'Validasi Gagal', html: errorMessages.join('<br>'), confirmButtonColor: '#dc3545' }); return; }
            $('#previewModal').modal('show');
            const loanId = currentLoanId, selectedOption = $('#id_peminjaman option:selected'), namaPeminjam = selectedOption.data('peminjam') || '-', returnDate = $('#tanggal_dikembalikan').val(), catatan = $('#catatan').val() || '-';
            const totalLateFine = $('#totalLateFine').text(), totalDamageFine = $('#totalDamageFine').text(), totalAllFine = $('#totalAllFine').text();
            $('#previewIdPeminjaman').text('#' + String(loanId).padStart(4, '0')); $('#previewNamaPeminjam').text(namaPeminjam); $('#previewTanggal').text(returnDate ? formatDate(returnDate) : '-'); $('#previewDenda').html(`Denda Telat: ${totalLateFine}<br>Denda Kerusakan: ${totalDamageFine}<br><strong>Total: ${totalAllFine}</strong>`); $('#previewCatatan').text(catatan);
            let previewHtml = '', no = 1;
            if (currentAlatData) currentAlatData.forEach(alat => {
                const baik = parseInt($('#kondisi_baik_' + alat.id_alat).val())||0, rr = parseInt($('#kondisi_rusak_ringan_' + alat.id_alat).val())||0, rb = parseInt($('#kondisi_rusak_berat_' + alat.id_alat).val())||0, hilang = parseInt($('#kondisi_hilang_' + alat.id_alat).val())||0, denda = parseFloat($('#denda_input_' + alat.id_alat).val())||0;
                let kondisiParts = []; if (baik > 0) kondisiParts.push(`Baik: ${baik}`); if (rr > 0) kondisiParts.push(`RR: ${rr}`); if (rb > 0) kondisiParts.push(`RB: ${rb}`); if (hilang > 0) kondisiParts.push(`Hilang: ${hilang}`);
                previewHtml += `<tr><td class="text-center">${no++}</td><td>${escapeHtml(alat.nama_alat)}</td><td class="text-center">${alat.jumlah}</td><td>${capitalizeFirstLetter((alat.kondisi_alat || 'baik').replace('_', ' '))}</td><td>${kondisiParts.join(', ') || 'Semua baik'}</td><td class="text-end">${denda > 0 ? formatRupiah(denda) : '-'}</td></tr>`;
            });
            $('#previewAlatList').html(previewHtml || '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>');
        }
        
        function submitForm() { $('#returnForm').submit(); }
        $('#returnForm').on('submit', function(e) { let isValid = true; if (currentAlatData) currentAlatData.forEach(alat => { if (!validateKondisi(alat.id_alat)) isValid = false; }); if (!isValid) { e.preventDefault(); Swal.fire({ icon: 'error', title: 'Validasi Gagal', text: 'Mohon periksa kembali input kondisi alat. Total harus sama dengan jumlah yang dipinjam.', confirmButtonColor: '#dc3545' }); return false; } showLoading(); return true; });
        
        function formatRupiah(angka) { if (angka === 0 || !angka) return 'Rp 0'; return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
        function formatDate(dateString) { if (!dateString) return '-'; const date = new Date(dateString); return date.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' }); }
        function capitalizeFirstLetter(string) { if (!string) return ''; return string.charAt(0).toUpperCase() + string.slice(1); }
        function escapeHtml(text) { if (!text) return ''; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
        function showLoading() { $('#loadingOverlay').fadeIn(); }
        function hideLoading() { $('#loadingOverlay').fadeOut(); }
    </script>
</body>
</html>