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
    
    <style>
        :root {
            --primary: #8b5cf6;
            --primary-dark: #7c3aed;
            --primary-light: #a78bfa;
            --primary-gradient: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%);
            --primary-soft: #ede9fe;
            --primary-bg-light: #ddd6fe;
            --secondary: #ec4899;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --dark: #1e1b4b;
            --gray-50: #faf5ff;
            --gray-100: #f3e8ff;
            --gray-200: #e9d5ff;
            --gray-300: #d8b4fe;
            --gray-600: #6b21a5;
            --gray-700: #4c1d95;
            --gray-800: #2e1065;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.92);
            --glass-border: rgba(139, 92, 246, 0.2);
            --sidebar-width: 270px;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 16px 40px rgba(0, 0, 0, 0.12);
            --shadow-glow: 0 0 20px rgba(139, 92, 246, 0.4);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Poppins', sans-serif;
            background: linear-gradient(145deg, #f3e8ff 0%, #e9d5ff 50%, #ddd6fe 100%);
            min-height: 100vh;
            color: var(--gray-700);
            overflow-x: hidden;
            position: relative;
        }

        /* Dekorasi animasi orb - warna ungu */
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
            background: radial-gradient(circle, rgba(139, 92, 246, 0.12) 0%, rgba(139, 92, 246, 0.02) 70%);
            border-radius: 50%;
            animation: floatOrb 25s infinite ease-in-out;
            filter: blur(40px);
        }
        .orb-1 { width: 600px; height: 600px; top: -250px; right: -200px; animation-duration: 28s; background: radial-gradient(circle, rgba(167, 139, 250, 0.15) 0%, rgba(139, 92, 246, 0.02) 80%); }
        .orb-2 { width: 500px; height: 500px; bottom: -200px; left: -150px; animation-duration: 22s; animation-delay: -5s; background: radial-gradient(circle, rgba(236, 72, 153, 0.08) 0%, rgba(167, 139, 250, 0.02) 80%); }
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
            background: rgba(139, 92, 246, 0.1);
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
            background: rgba(239, 68, 68, 0.15);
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

        .btn-danger-custom {
            background: linear-gradient(135deg, #ef4444, #b91c1c);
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
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.4);
        }

        /* Filter Card */
        .filter-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            padding: 22px 28px;
            margin-bottom: 28px;
            border: 1px solid var(--glass-border);
            transition: var(--transition);
        }
        .filter-card:hover {
            box-shadow: var(--shadow-md);
            border-color: rgba(139, 92, 246, 0.3);
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            flex-wrap: wrap;
            gap: 12px;
        }

        .filter-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-title i {
            color: var(--primary);
        }

        /* Form Elements */
        .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 6px;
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
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2);
            outline: none;
        }

        /* Log Card */
        .log-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
        }

        .log-header {
            padding: 22px 28px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .log-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .log-title i {
            color: var(--primary);
        }

        .badge-count {
            background: var(--primary-soft);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Activity List */
        .activity-list {
            max-height: 600px;
            overflow-y: auto;
            padding: 0 20px;
        }

        .activity-list::-webkit-scrollbar {
            width: 5px;
        }
        .activity-list::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 10px;
        }
        .activity-list::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 10px;
        }

        /* Log Item */
        .log-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 18px 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
            transition: var(--transition);
        }

        .log-item:last-child {
            border-bottom: none;
        }

        .log-item:hover {
            background: rgba(139, 92, 246, 0.05);
            border-radius: 16px;
            transform: translateX(4px);
        }

        .log-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .log-icon.login { background: rgba(139, 92, 246, 0.15); color: var(--primary); }
        .log-icon.add { background: rgba(16, 185, 129, 0.15); color: var(--success); }
        .log-icon.update { background: rgba(139, 92, 246, 0.15); color: var(--primary); }
        .log-icon.delete { background: rgba(239, 68, 68, 0.15); color: var(--danger); }
        .log-icon.loan { background: rgba(245, 158, 11, 0.15); color: var(--warning); }
        .log-icon.return { background: rgba(139, 92, 246, 0.15); color: #8b5cf6; }

        .log-content {
            flex: 1;
        }

        .log-user-info {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 6px;
        }

        .log-user {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--dark);
        }

        .log-role {
            font-size: 0.65rem;
            padding: 3px 10px;
            border-radius: 40px;
            font-weight: 600;
        }
        .log-role.admin { background: rgba(139, 92, 246, 0.15); color: var(--primary); }
        .log-role.petugas { background: rgba(59, 130, 246, 0.15); color: var(--info); }
        .log-role.peminjam { background: rgba(16, 185, 129, 0.15); color: var(--success); }

        .log-activity {
            font-size: 0.85rem;
            color: var(--gray-700);
            margin-bottom: 8px;
        }

        .log-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .log-time {
            font-size: 0.7rem;
            color: var(--gray-500);
        }

        .log-id {
            font-size: 0.65rem;
            color: var(--gray-400);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray-600);
        }
        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }
        .empty-state h4 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }
        .empty-state p {
            font-size: 0.85rem;
            color: var(--gray-600);
            max-width: 400px;
            margin: 0 auto;
        }

        /* Pagination */
        .card-footer {
            background: transparent;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 20px 24px;
        }

        .pagination-custom {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .page-link {
            border: 1px solid var(--gray-200);
            color: var(--gray-600);
            padding: 8px 14px;
            border-radius: 10px;
            transition: var(--transition);
            background: white;
            text-decoration: none;
            font-size: 0.8rem;
        }

        .page-link:hover {
            background: var(--primary-soft);
            color: var(--primary);
            border-color: var(--primary-light);
        }

        .page-item.active .page-link {
            background: var(--primary-gradient);
            color: white;
            border-color: var(--primary);
            font-weight: 600;
        }

        .page-item.disabled .page-link {
            background: rgba(255, 255, 255, 0.5);
            color: var(--gray-400);
            cursor: not-allowed;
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
        .modal-header .modal-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark);
        }
        .modal-body {
            padding: 26px;
        }
        .modal-footer {
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 20px 26px;
        }
        .alert-warning {
            background: rgba(245, 158, 11, 0.15);
            color: var(--warning);
            border-left: 4px solid var(--warning);
            border-radius: 16px;
        }

        /* Footer */
        .dashboard-footer {
            margin-top: 35px;
            padding-top: 22px;
            border-top: 1px solid rgba(0, 0, 0, 0.06);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.75rem;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .main-content { padding: 20px; }
        }
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: var(--shadow-md); }
            .main-content, .main-content.expanded { margin-left: 0; padding: 20px; }
            .mobile-menu-toggle { display: flex; }
            .sidebar-toggle { display: none; }
            .filter-header { flex-direction: column; align-items: flex-start; gap: 12px; }
        }
        @media (max-width: 768px) {
            .main-content { padding: 16px; }
            .top-bar { margin-top: 65px; flex-direction: column; align-items: flex-start; padding: 16px 20px; }
            .quick-actions { width: 100%; }
            .log-item { flex-direction: column; }
            .log-meta { flex-direction: column; align-items: flex-start; }
            .row.g-3 > [class*="col-"] { margin-bottom: 12px; }
        }
        @media (max-width: 576px) {
            .page-title h1 { font-size: 1.4rem; }
            .filter-card, .log-card { padding: 16px; }
            .log-header { padding: 16px; flex-direction: column; align-items: flex-start; gap: 8px; }
            .empty-state { padding: 40px 15px; }
            .empty-state i { font-size: 2.5rem; }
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
        <!-- <div class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-chevron-left"></i>
        </div> -->
        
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
            <div class="nav-item"><a href="<?= base_url('admin/returns') ?>" class="nav-link" data-tooltip="Pengembalian"><i class="fas fa-undo-alt"></i><span>Pengembalian</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/activities') ?>" class="nav-link active" data-tooltip="Log Aktivitas"><i class="fas fa-history"></i><span>Log Aktivitas</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/laporan') ?>" class="nav-link" data-tooltip="Laporan"><i class="fas fa-chart-bar"></i><span>Laporan</span></a></div>
            
            <div class="nav-item"><a href="<?= base_url('logout') ?>" class="logout-btn" id="btnLogout" data-tooltip="Logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1>Log Aktivitas</h1>
                <p>Riwayat aktivitas sistem ✨ <?= date('l, d F Y') ?></p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/activities/export') ?>?<?= http_build_query($filters) ?>" class="btn-primary-custom"><i class="fas fa-file-export me-2"></i> Export CSV</a>
                <button class="btn-outline-secondary" id="refreshBtn"><i class="fas fa-sync-alt"></i></button>
            </div>
        </div>
        
        <!-- Filter Card -->
        <div class="filter-card">
            <div class="filter-header">
                <h4 class="filter-title"><i class="fas fa-filter"></i> Filter Log</h4>
                <button class="btn-outline-secondary" id="resetFilter"><i class="fas fa-redo me-2"></i> Reset</button>
            </div>
            
            <form method="get" action="<?= base_url('admin/activities') ?>" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4"><label for="search" class="form-label">Cari</label><input type="text" class="form-control" id="search" name="search" placeholder="Cari aktivitas atau pengguna..." value="<?= esc($filters['search'] ?? '') ?>"></div>
                    <div class="col-md-3"><label for="date_from" class="form-label">Dari Tanggal</label><input type="date" class="form-control" id="date_from" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>"></div>
                    <div class="col-md-3"><label for="date_to" class="form-label">Sampai Tanggal</label><input type="date" class="form-control" id="date_to" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>"></div>
                    <div class="col-md-2"><label for="user_id" class="form-label">Pengguna</label><select class="form-select" id="user_id" name="user_id"><option value="all">Semua</option><?php foreach ($users as $user_item): ?><option value="<?= $user_item->id_user ?>" <?= ($filters['user_id'] ?? '') == $user_item->id_user ? 'selected' : '' ?>><?= $user_item->nama ?> (<?= $user_item->nama_role ?>)</option><?php endforeach; ?></select></div>
                    <div class="col-12"><div class="d-flex justify-content-end gap-2 flex-wrap"><button type="button" class="btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#clearLogsModal"><i class="fas fa-trash-alt me-2"></i> Hapus Log Lama</button><button type="submit" class="btn-primary-custom"><i class="fas fa-search me-2"></i> Terapkan Filter</button></div></div>
                </div>
            </form>
        </div>
        
        <!-- Log Card -->
        <div class="log-card">
            <div class="log-header">
                <h3 class="log-title"><i class="fas fa-history"></i> Riwayat Aktivitas</h3>
                <span class="badge-count">Total: <?= $pager['total'] ?></span>
            </div>
            
            <div class="activity-list">
                <?php if (!empty($logs)): ?>
                    <?php foreach ($logs as $log): 
                        $icon_class = 'update';
                        $activity_lower = strtolower($log->aktivitas);
                        if (strpos($activity_lower, 'login') !== false) $icon_class = 'login';
                        elseif (strpos($activity_lower, 'tambah') !== false || strpos($activity_lower, 'add') !== false) $icon_class = 'add';
                        elseif (strpos($activity_lower, 'hapus') !== false || strpos($activity_lower, 'delete') !== false) $icon_class = 'delete';
                        elseif (strpos($activity_lower, 'pinjam') !== false) $icon_class = 'loan';
                        elseif (strpos($activity_lower, 'kembali') !== false) $icon_class = 'return';
                    ?>
                    <div class="log-item">
                        <div class="log-icon <?= $icon_class ?>"><i class="fas fa-<?= $icon_class == 'login' ? 'sign-in-alt' : ($icon_class == 'add' ? 'plus' : ($icon_class == 'delete' ? 'trash-alt' : ($icon_class == 'loan' ? 'hand-holding' : ($icon_class == 'return' ? 'undo-alt' : 'edit')))) ?>"></i></div>
                        <div class="log-content">
                            <div class="log-user-info"><span class="log-user"><?= $log->nama ?></span><span class="log-role <?= strtolower($log->nama_role) ?>"><?= $log->nama_role ?></span><small class="text-muted">@<?= $log->username ?></small></div>
                            <div class="log-activity"><?= $log->aktivitas ?></div>
                            <div class="log-meta"><span class="log-time"><i class="far fa-clock me-1"></i><?= date('d F Y H:i:s', strtotime($log->waktu)) ?></span><span class="log-id">ID: #<?= $log->id_log ?></span></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state"><i class="fas fa-history"></i><h4>Tidak ada aktivitas ditemukan</h4><p>Coba ubah filter pencarian Anda atau lihat periode waktu yang berbeda.</p></div>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($logs)): ?>
            <div class="card-footer">
                <nav aria-label="Page navigation">
                    <ul class="pagination-custom">
                        <?php $totalPages = ceil($pager['total'] / $pager['perPage']); $currentPage = $pager['currentPage']; $visiblePages = 5;
                        if ($currentPage > 1): ?><li class="page-item"><a class="page-link" href="<?= base_url('admin/activities?page=' . ($currentPage - 1) . '&' . http_build_query($filters)) ?>"><i class="fas fa-chevron-left"></i></a></li><?php endif;
                        $startPage = max(1, $currentPage - floor($visiblePages / 2)); $endPage = min($totalPages, $startPage + $visiblePages - 1); $startPage = max(1, $endPage - $visiblePages + 1);
                        for ($i = $startPage; $i <= $endPage; $i++): ?><li class="page-item <?= $i == $currentPage ? 'active' : '' ?>"><a class="page-link" href="<?= base_url('admin/activities?page=' . $i . '&' . http_build_query($filters)) ?>"><?= $i ?></a></li><?php endfor;
                        if ($currentPage < $totalPages): ?><li class="page-item"><a class="page-link" href="<?= base_url('admin/activities?page=' . ($currentPage + 1) . '&' . http_build_query($filters)) ?>"><i class="fas fa-chevron-right"></i></a></li><?php endif; ?>
                    </ul>
                    <div class="text-center mt-3"><small class="text-muted">Menampilkan <?= min($pager['perPage'], count($logs)) ?> dari <?= $pager['total'] ?> log (Halaman <?= $currentPage ?> dari <?= $totalPages ?>)</small></div>
                </nav>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Footer -->
        <div class="dashboard-footer">
            <p class="mb-0">Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <span class="text-primary fw-bold"><?= $pager['total'] ?> Log Aktivitas</span> • <span id="currentTime"><?= date('H:i:s') ?></span></p>
        </div>
    </div>
    
    <!-- Clear Logs Modal -->
    <div class="modal fade" id="clearLogsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title"><i class="fas fa-trash-alt text-danger me-2"></i> Hapus Log Lama</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form action="<?= base_url('admin/activities/clearOldLogs') ?>" method="post">
                    <div class="modal-body"><div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i>Tindakan ini akan menghapus log aktivitas yang lebih lama dari periode yang ditentukan.</div>
                    <div class="mb-3"><label for="days" class="form-label">Hapus log yang lebih lama dari:</label><select class="form-select" id="days" name="days" required><option value="30">30 hari</option><option value="60">60 hari</option><option value="90">90 hari</option><option value="180">180 hari</option><option value="365">1 tahun</option></select><div class="form-text">Log yang akan dihapus: sebelum <?= date('d/m/Y', strtotime('-30 days')) ?></div></div></div>
                    <div class="modal-footer"><button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-danger-custom"><i class="fas fa-trash-alt me-2"></i> Hapus Log Lama</button></div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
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
            toggleBtn.click(function() { if (window.innerWidth >= 992) { sidebar.toggleClass('collapsed'); mainContent.toggleClass('expanded'); localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed')); const icon = toggleBtn.find('i'); if (sidebar.hasClass('collapsed')) icon.removeClass('fa-chevron-left').addClass('fa-chevron-right'); else icon.removeClass('fa-chevron-right').addClass('fa-chevron-left'); } });
            mobileToggle.click(function() { if (window.innerWidth < 992) { sidebar.toggleClass('show'); overlay.toggleClass('show'); mobileToggle.find('i').toggleClass('fa-bars fa-times'); $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto'); } });
            overlay.click(function() { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); });
            $('.nav-link').click(function() { if (window.innerWidth < 992) { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); } });
            
            $('#resetFilter').click(function() { $('#search').val(''); $('#date_from').val(''); $('#date_to').val(''); $('#user_id').val('all'); $('#filterForm').submit(); });
            $('#refreshBtn').click(function() { $(this).find('i').addClass('fa-spin'); setTimeout(() => { location.reload(); }, 500); });
            
            function updateTime() { $('#currentTime').text(new Date().toLocaleTimeString('id-ID', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' })); }
            setInterval(updateTime, 1000);
            
            $('#date_from, #date_to').change(function() { const from = $('#date_from').val(); const to = $('#date_to').val(); if (from && to && from > to) { alert('Tanggal "Dari" tidak boleh lebih besar dari tanggal "Sampai"'); $('#date_from').val(''); $('#date_to').val(''); } });
            
            $('#btnLogout').click(function(e) { e.preventDefault(); const href = $(this).attr('href'); Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) window.location.href = href; }); });
        });
    </script>
</body>
</html>