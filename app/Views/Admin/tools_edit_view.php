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

        /* Tool Info Card */
        .tool-info-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            padding: 22px 28px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .tool-info-icon {
            width: 70px;
            height: 70px;
            background: var(--primary-gradient);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            flex-shrink: 0;
            box-shadow: var(--shadow-md);
        }

        .tool-info-content {
            flex: 1;
        }

        .tool-info-content h4 {
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 16px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .info-label {
            font-size: 0.7rem;
            color: var(--gray-600);
            font-weight: 500;
        }

        .info-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark);
        }

        .info-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-baik, .badge-stock-high { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-rusak-ringan, .badge-stock-medium { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .badge-rusak-berat, .badge-stock-low { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        /* Form Card */
        .form-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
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

        /* Form Styling */
        .form-section {
            margin-bottom: 32px;
            padding-bottom: 32px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .form-section-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-section-title i {
            color: var(--primary);
            font-size: 0.9rem;
            width: 32px;
            height: 32px;
            background: var(--primary-soft);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-label {
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .form-label .required {
            color: var(--danger);
            font-size: 0.9rem;
        }

        .input-group {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
            background: white;
        }

        .input-group:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .input-group-text {
            background-color: var(--gray-50);
            border: none;
            color: var(--gray-600);
            padding: 0 16px;
        }

        .form-control, .form-select {
            border: none;
            padding: 12px 16px;
            font-size: 0.9rem;
            transition: var(--transition);
            height: 48px;
            background: white;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: none;
        }

        .is-invalid .input-group {
            border-color: var(--danger) !important;
            box-shadow: 0 0 0 3px rgba(239, 71, 111, 0.2) !important;
        }

        .invalid-feedback {
            font-size: 0.75rem;
            margin-top: 6px;
            padding-left: 5px;
            display: block;
            color: var(--danger);
        }

        /* Condition Options */
        .condition-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-top: 5px;
        }

        .condition-option {
            border: 1px solid var(--gray-200);
            border-radius: 20px;
            padding: 16px;
            cursor: pointer;
            transition: var(--transition);
            background: white;
            position: relative;
        }

        .condition-option:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .condition-option.selected {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .condition-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .condition-content {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .condition-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .condition-baik .condition-icon { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .condition-rusak-ringan .condition-icon { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .condition-rusak-berat .condition-icon { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        .condition-text h6 {
            font-weight: 700;
            margin-bottom: 2px;
            font-size: 0.9rem;
        }
        .condition-text p { font-size: 0.7rem; color: var(--gray-600); margin-bottom: 0; }

        /* Preview Image */
        .img-preview-container {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 16px;
            min-height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        #img-preview { max-height: 130px; border-radius: 12px; }
        #img-preview-text { color: var(--gray-600); font-size: 0.85rem; text-align: center; }
        #img-preview-text i { font-size: 2rem; color: var(--gray-400); }

        /* Buttons */
        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 12px 28px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            box-shadow: var(--shadow-sm);
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
            color: white;
        }

        .btn-outline-danger {
            border: 1px solid var(--danger);
            background: transparent;
            color: var(--danger);
            padding: 12px 28px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }
        .btn-outline-danger:hover {
            background: var(--danger);
            color: white;
            transform: translateY(-2px);
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 28px;
            margin-top: 28px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            flex-wrap: wrap;
            gap: 16px;
        }

        .btn-group-left {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Alert */
        .alert-custom {
            border-radius: 20px;
            border: none;
            padding: 16px 22px;
            margin-bottom: 28px;
        }
        .alert-danger { background: rgba(239, 71, 111, 0.15); color: var(--danger); border-left: 4px solid var(--danger); }
        .alert-success { background: rgba(6, 214, 160, 0.15); color: var(--success); border-left: 4px solid var(--success); }
        .alert-warning { background: rgba(255, 183, 3, 0.15); color: var(--warning); border-left: 4px solid var(--warning); }
        .alert-info { background: rgba(59, 130, 246, 0.15); color: var(--info); border-left: 4px solid var(--info); }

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
            .form-actions { flex-direction: column; align-items: stretch; }
            .btn-group-left { justify-content: center; }
            .btn-primary-custom, .btn-outline-secondary, .btn-outline-danger { width: 100%; justify-content: center; }
            .tool-info-card { flex-direction: column; text-align: center; gap: 18px; padding: 20px; }
            .info-grid { grid-template-columns: 1fr 1fr; }
            .condition-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 576px) {
            .page-title h1 { font-size: 1.4rem; }
            .form-section { margin-bottom: 24px; padding-bottom: 24px; }
            .info-grid { grid-template-columns: 1fr; }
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
            <div class="nav-item">
                <a href="<?= base_url('admin/home') ?>" class="nav-link" data-tooltip="Dashboard">
                    <i class="fas fa-home"></i><span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/users') ?>" class="nav-link" data-tooltip="Manajemen User">
                    <i class="fas fa-users"></i><span>Manajemen User</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/tools') ?>" class="nav-link active" data-tooltip="Data Alat">
                    <i class="fas fa-tools"></i><span>Data Alat</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/loans') ?>" class="nav-link" data-tooltip="Peminjaman">
                    <i class="fas fa-hand-holding"></i><span>Peminjaman</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/returns') ?>" class="nav-link" data-tooltip="Pengembalian">
                    <i class="fas fa-undo-alt"></i><span>Pengembalian</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/activities') ?>" class="nav-link" data-tooltip="Log Aktivitas">
                    <i class="fas fa-history"></i><span>Log Aktivitas</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/reports') ?>" class="nav-link" data-tooltip="Laporan">
                    <i class="fas fa-chart-bar"></i><span>Laporan</span>
                </a>
            </div>
        </div>
        
        <div class="sidebar-footer">
            <a href="<?= base_url('logout') ?>" class="logout-btn" id="btnLogout">
                <i class="fas fa-sign-out-alt"></i><span>Logout</span>
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1>Edit Data Alat</h1>
                <p>Perbarui informasi alat yang ada dalam sistem peminjaman ✨</p>
            </div>
            
            <a href="<?= base_url('admin/tools') ?>" class="btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        
        <!-- Tool Info Card -->
        <div class="tool-info-card">
            <div class="tool-info-icon">
                <i class="fas fa-tools"></i>
            </div>
            <div class="tool-info-content">
                <h4>
                    <?= $tool['nama_alat'] ?>
                    <span class="info-badge <?= $tool['stok'] >= 10 ? 'badge-stock-high' : ($tool['stok'] >= 5 ? 'badge-stock-medium' : 'badge-stock-low') ?>">
                        Stok: <?= $tool['stok'] ?> Unit
                    </span>
                </h4>
                <div class="info-grid">
                    <div class="info-item"><span class="info-label">ID Alat</span><span class="info-value">#<?= $tool['id_alat'] ?></span></div>
                    <div class="info-item"><span class="info-label">Kategori</span><span class="info-value"><?= isset($tool['nama_kategori']) ? $tool['nama_kategori'] : 'Tidak ada kategori' ?></span></div>
                    <div class="info-item"><span class="info-label">Harga Beli</span><span class="info-value">Rp <?= number_format($tool['harga_beli'], 0, ',', '.') ?></span></div>
                    <div class="info-item"><span class="info-label">Kondisi</span><span class="info-value"><span class="info-badge <?= 'badge-' . str_replace(' ', '-', $tool['kondisi']) ?>"><?= ucfirst($tool['kondisi']) ?></span></span></div>
                </div>
            </div>
        </div>
        
        <!-- Form Card -->
        <div class="form-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i>
                    Form Edit Alat
                </h3>
            </div>
            
            <div class="card-body">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-exclamation-circle me-3 mt-1"></i>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1">Perhatian!</h6>
                                <p class="mb-0 small">Terdapat kesalahan dalam pengisian form. Silakan periksa kembali data yang Anda masukkan.</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-exclamation-circle me-3 mt-1"></i>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1">Error!</h6>
                                <p class="mb-0 small"><?= session()->getFlashdata('error') ?></p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form action="<?= base_url('admin/tools/update/' . $tool['id_alat']) ?>" method="post" id="toolForm" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="POST">
                    
                    <!-- Informasi Dasar -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-info-circle"></i>
                            Informasi Dasar
                        </div>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="nama_alat" class="form-label">Nama Alat <span class="required">*</span></label>
                                <div class="<?= (session()->getFlashdata('errors.nama_alat')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group"><span class="input-group-text"><i class="fas fa-tools"></i></span>
                                        <input type="text" class="form-control" id="nama_alat" name="nama_alat" value="<?= old('nama_alat', $tool['nama_alat']) ?>" placeholder="Contoh: Bor Listrik" required>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.nama_alat')): ?><div class="invalid-feedback"><i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('errors.nama_alat') ?></div><?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="id_kategori" class="form-label">Kategori <span class="required">*</span></label>
                                <div class="<?= (session()->getFlashdata('errors.id_kategori')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group"><span class="input-group-text"><i class="fas fa-tags"></i></span>
                                        <select class="form-select" id="id_kategori" name="id_kategori" required>
                                            <option value="">Pilih Kategori</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?= $category['id_kategori'] ?>" <?= (old('id_kategori', $tool['id_kategori']) == $category['id_kategori']) ? 'selected' : '' ?>><?= $category['nama_kategori'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.id_kategori')): ?><div class="invalid-feedback"><i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('errors.id_kategori') ?></div><?php endif; ?>
                                </div>
                                <div class="form-text mt-2"><a href="<?= base_url('admin/categories/create') ?>" class="text-primary text-decoration-none small"><i class="fas fa-plus-circle me-1"></i> Tambah kategori baru</a></div>
                            </div>

                            <div class="col-md-6">
                                <label for="harga_beli" class="form-label">Harga Beli <span class="required">*</span></label>
                                <div class="<?= (session()->getFlashdata('errors.harga_beli')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group"><span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                                        <input type="number" class="form-control" id="harga_beli" name="harga_beli" value="<?= old('harga_beli', $tool['harga_beli']) ?>" placeholder="3000000" min="0" required><span class="input-group-text">IDR</span>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.harga_beli')): ?><div class="invalid-feedback"><i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('errors.harga_beli') ?></div><?php endif; ?>
                                </div>
                                <div class="form-text mt-2 small"><i class="fas fa-info-circle text-primary me-1"></i>Harga beli saat ini: <strong>Rp <?= number_format($tool['harga_beli'], 0, ',', '.') ?></strong></div>
                            </div>

                            <div class="col-md-6">
                                <label for="stok" class="form-label">Stok Tersedia <span class="required">*</span></label>
                                <div class="<?= (session()->getFlashdata('errors.stok')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group"><span class="input-group-text"><i class="fas fa-box"></i></span>
                                        <input type="number" class="form-control" id="stok" name="stok" value="<?= old('stok', $tool['stok']) ?>" min="0" required>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.stok')): ?><div class="invalid-feedback"><i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('errors.stok') ?></div><?php endif; ?>
                                </div>
                                <div class="form-text mt-2 small"><i class="fas fa-info-circle text-primary me-1"></i>Stok saat ini: <strong><?= $tool['stok'] ?> unit</strong></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kondisi Alat -->
                    <div class="form-section">
                        <div class="form-section-title"><i class="fas fa-clipboard-check"></i>Kondisi Alat</div>
                        
                        <div class="condition-grid" id="conditionOptions">
                            <?php
                            $conditions = [
                                'baik' => ['icon' => 'check-circle', 'title' => 'Baik', 'desc' => 'Alat berfungsi normal'],
                                'rusak ringan' => ['icon' => 'exclamation-triangle', 'title' => 'Rusak Ringan', 'desc' => 'Perlu perbaikan kecil'],
                                'rusak berat' => ['icon' => 'times-circle', 'title' => 'Rusak Berat', 'desc' => 'Tidak dapat digunakan']
                            ];
                            foreach ($conditions as $value => $info):
                                $isSelected = (old('kondisi', $tool['kondisi']) == $value);
                                $conditionClass = 'condition-' . str_replace(' ', '-', $value);
                            ?>
                            <div class="condition-option <?= $conditionClass ?> <?= $isSelected ? 'selected' : '' ?>">
                                <input type="radio" name="kondisi" id="kondisi_<?= str_replace(' ', '_', $value) ?>" value="<?= $value ?>" <?= $isSelected ? 'checked' : '' ?> required>
                                <div class="condition-content"><div class="condition-icon"><i class="fas fa-<?= $info['icon'] ?>"></i></div><div class="condition-text"><h6><?= $info['title'] ?></h6><p><?= $info['desc'] ?></p></div></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (session()->getFlashdata('errors.kondisi')): ?><div class="invalid-feedback d-block"><i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('errors.kondisi') ?></div><?php endif; ?>
                    </div>

                    <!-- Media & Foto -->
                    <div class="form-section">
                        <div class="form-section-title"><i class="fas fa-image"></i>Media & Foto</div>
                        
                        <div class="row g-4">
                            <div class="col-md-8">
                                <label for="foto_alat" class="form-label">Update Foto Alat <small class="text-muted ms-2">(Kosongkan jika tidak ingin mengubah)</small></label>
                                <div class="<?= (session()->getFlashdata('errors.foto_alat')) ? 'is-invalid' : '' ?>">
                                    <input type="file" class="form-control" id="foto_alat" name="foto_alat" accept="image/png, image/jpeg, image/jpg, image/webp" onchange="previewImage()">
                                </div>
                                <?php if (session()->getFlashdata('errors.foto_alat')): ?><div class="invalid-feedback d-block"><i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('errors.foto_alat') ?></div><?php endif; ?>
                                <div class="form-text small"><i class="fas fa-info-circle text-primary me-1"></i>Format: JPG, JPEG, PNG, WEBP. Maks: 2MB</div>
                            </div>
                            <div class="col-md-4">
                                <div class="img-preview-container">
                                    <?php if (!empty($tool['foto_alat'])): ?>
                                        <img id="img-preview" src="<?= base_url('uploads/foto_alat/' . $tool['foto_alat']) ?>" alt="Preview" style="max-width: 100%; max-height: 130px;">
                                        <div id="img-preview-text" style="display: none;"><i class="fas fa-camera mb-2"></i><p class="mb-0 small">Preview Gambar Baru</p></div>
                                    <?php else: ?>
                                        <img id="img-preview" src="" alt="Preview" style="display: none;">
                                        <div id="img-preview-text"><i class="fas fa-image mb-2"></i><p class="mb-0 small">Belum Ada Foto</p></div>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($tool['foto_alat'])): ?><p class="text-center text-muted small mt-2">Foto Saat Ini</p><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <div class="btn-group-left">
                            <button type="reset" class="btn-outline-secondary" id="resetBtn"><i class="fas fa-redo me-2"></i> Reset</button>
                            <button type="button" class="btn-outline-danger" onclick="confirmDelete(<?= $tool['id_alat'] ?>, '<?= htmlspecialchars($tool['nama_alat'], ENT_QUOTES) ?>')"><i class="fas fa-trash me-2"></i> Hapus</button>
                        </div>
                        <button type="submit" class="btn-primary-custom"><i class="fas fa-save me-2"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
            // Sidebar functionality
            const sidebar = $('#sidebar'), mainContent = $('#mainContent'), toggleBtn = $('#sidebarToggle');
            const mobileToggle = $('#mobileMenuToggle'), overlay = $('#sidebarOverlay');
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
            toggleBtn.click(function() {
                if (window.innerWidth >= 992) {
                    sidebar.toggleClass('collapsed'); mainContent.toggleClass('expanded');
                    localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed'));
                    const icon = toggleBtn.find('i');
                    if (sidebar.hasClass('collapsed')) icon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
                    else icon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
                }
            });
            mobileToggle.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.toggleClass('show'); overlay.toggleClass('show');
                    mobileToggle.find('i').toggleClass('fa-bars fa-times');
                    $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto');
                }
            });
            overlay.click(function() {
                sidebar.removeClass('show'); overlay.removeClass('show');
                mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                $('body').css('overflow', 'auto');
            });
            $('.nav-link').click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show'); overlay.removeClass('show');
                    mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                    $('body').css('overflow', 'auto');
                }
            });
            
            // Condition option selection
            $('.condition-option').click(function() {
                $('.condition-option').removeClass('selected');
                $(this).addClass('selected');
                $(this).find('input[type="radio"]').prop('checked', true);
                $('#conditionOptions').removeClass('is-invalid');
            });
            
            // Form validation
            $('#toolForm').submit(function(e) {
                const toolName = $('#nama_alat').val().trim();
                const category = $('#id_kategori').val();
                const stock = $('#stok').val();
                const condition = $('input[name="kondisi"]:checked').val();
                let hasError = false;
                if (toolName.length < 3) { $('#nama_alat').closest('.input-group').parent().addClass('is-invalid'); hasError = true; }
                if (!category) { $('#id_kategori').closest('.input-group').parent().addClass('is-invalid'); hasError = true; }
                if (stock < 0 || stock === '') { $('#stok').closest('.input-group').parent().addClass('is-invalid'); hasError = true; }
                if (!condition) { $('#conditionOptions').addClass('is-invalid'); hasError = true; }
                if (hasError) {
                    e.preventDefault();
                    Swal.fire({ icon: 'error', title: 'Perhatian!', text: 'Harap lengkapi semua field yang wajib diisi dengan benar!', confirmButtonColor: '#4361ee' });
                    return false;
                }
            });
            
            // Clear validation on focus
            $('input, select').on('focus', function() { $(this).closest('.input-group').parent().removeClass('is-invalid'); });
            
            // Reset button
            $('#resetBtn').click(function() {
                Swal.fire({
                    title: 'Reset Form?', text: 'Semua perubahan yang belum disimpan akan dikembalikan ke data awal', icon: 'question',
                    showCancelButton: true, confirmButtonColor: '#4361ee', cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Reset!', cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#toolForm')[0].reset();
                        $('#nama_alat').val('<?= $tool['nama_alat'] ?>');
                        $('#id_kategori').val('<?= $tool['id_kategori'] ?>');
                        $('#stok').val('<?= $tool['stok'] ?>');
                        $('.condition-option').removeClass('selected');
                        const originalCondition = '<?= $tool['kondisi'] ?>';
                        $(`.condition-option input[value="${originalCondition}"]`).closest('.condition-option').addClass('selected');
                        $(`input[name="kondisi"][value="${originalCondition}"]`).prop('checked', true);
                        <?php if (!empty($tool['foto_alat'])): ?>
                        $('#img-preview').attr('src', '<?= base_url('uploads/foto_alat/' . $tool['foto_alat']) ?>').show();
                        $('#img-preview-text').hide();
                        <?php else: ?>
                        $('#img-preview').hide();
                        $('#img-preview-text').show();
                        <?php endif; ?>
                        $('.is-invalid').removeClass('is-invalid');
                        Swal.fire({ icon: 'success', title: 'Reset Berhasil', text: 'Form telah dikembalikan ke data awal', timer: 1500, showConfirmButton: false });
                    }
                });
            });
            
            // Logout confirmation
            $('#btnLogout').click(function(e) {
                e.preventDefault(); const href = $(this).attr('href');
                Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal', reverseButtons: true })
                    .then(result => { if (result.isConfirmed) window.location.href = href; });
            });
        });
        
        function previewImage() {
            const image = document.querySelector('#foto_alat');
            const imgPreview = document.querySelector('#img-preview');
            const previewText = document.querySelector('#img-preview-text');
            if (image.files && image.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) { imgPreview.src = e.target.result; imgPreview.style.display = 'block'; previewText.style.display = 'none'; };
                reader.readAsDataURL(image.files[0]);
            }
        }
        
        function confirmDelete(toolId, toolName) {
            Swal.fire({ title: 'Hapus Alat?', html: `Anda akan menghapus <strong>${toolName}</strong>`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal', reverseButtons: true })
                .then(result => { if (result.isConfirmed) window.location.href = `<?= base_url('admin/tools/delete/') ?>${toolId}`; });
        }
    </script>
</body>
</html>