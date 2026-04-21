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
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    
    <!-- SweetAlert2 -->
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
            gap: 15px;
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

        .btn-add {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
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
            padding: 10px 20px;
            font-weight: 500;
            transition: var(--transition);
        }
        .btn-outline-secondary:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            padding: 22px;
            border: 1px solid var(--glass-border);
            transition: var(--transition);
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(67, 97, 238, 0.3);
        }

        .stat-card.active {
            border-color: var(--primary);
            background: rgba(67, 97, 238, 0.1);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 16px;
        }

        .stat-icon.users { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: var(--primary); }
        .stat-icon.active { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: var(--success); }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 5px;
            line-height: 1.1;
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.85rem;
            margin: 0;
            font-weight: 500;
        }

        /* Filter Section */
        .filter-section {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            padding: 22px 28px;
            margin-bottom: 28px;
            border: 1px solid var(--glass-border);
        }

        .filter-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-title i {
            color: var(--primary);
        }

        .filter-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-item {
            flex: 1;
            min-width: 160px;
        }

        .filter-item label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-600);
            margin-bottom: 6px;
            display: block;
        }

        .filter-item select,
        .filter-item input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--gray-200);
            border-radius: 40px;
            font-size: 0.85rem;
            transition: var(--transition);
            background: white;
        }

        .filter-item select:focus,
        .filter-item input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .filter-actions {
            display: flex;
            gap: 10px;
        }

        .btn-filter {
            padding: 10px 24px;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-filter-primary {
            background: var(--primary-gradient);
            color: white;
        }

        .btn-filter-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
        }

        .btn-filter-secondary {
            background: rgba(255, 255, 255, 0.7);
            color: var(--gray-700);
            border: 1px solid var(--gray-200);
        }

        .btn-filter-secondary:hover {
            background: var(--gray-100);
        }

        /* Table Card */
        .table-card {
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

        .selected-counter {
            background: var(--primary-soft);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-bulk-delete {
            background: var(--danger);
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }

        .btn-bulk-delete:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 71, 111, 0.4);
        }

        .btn-bulk-delete:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Alert */
        .alert-custom {
            margin: 20px 28px 0 28px;
            border-radius: 16px;
            border: none;
            padding: 16px 22px;
        }

        /* Table Styles */
        .table-responsive {
            padding: 0 24px 24px 24px;
        }

        .table {
            margin-bottom: 0;
            width: 100% !important;
        }

        .table > :not(caption) > * > * {
            padding: 16px 12px;
            vertical-align: middle;
            border-bottom-color: rgba(0, 0, 0, 0.05);
        }

        .table thead th {
            background: rgba(0, 0, 0, 0.02);
            color: var(--gray-700);
            font-weight: 700;
            font-size: 0.85rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            white-space: nowrap;
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .table tbody tr.selected {
            background: rgba(67, 97, 238, 0.1) !important;
        }

        /* Checkbox */
        .select-checkbox, .select-all {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--primary);
        }

        /* User Avatar */
        .user-avatar-sm {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            object-fit: cover;
            border: 2px solid white;
            box-shadow: var(--shadow-sm);
        }

        /* Role Badge */
        .role-badge {
            background: var(--primary-soft);
            color: var(--primary);
            padding: 5px 14px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .role-badge.admin { background: #e0e7ff; color: #4f46e5; }
        .role-badge.petugas { background: #fef3c7; color: #d97706; }
        .role-badge.peminjam { background: #d1fae5; color: #059669; }

        /* Status Badge */
        .status-badge {
            padding: 5px 14px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-badge.aktif {
            background: var(--success);
            color: white;
        }

        .status-badge.nonaktif {
            background: var(--danger);
            color: white;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-view { background: var(--primary); }
        .btn-edit { background: var(--warning); }
        .btn-toggle { background: var(--success); }
        .btn-toggle.off { background: var(--gray-600); }
        .btn-delete { background: var(--danger); }

        /* DataTables Custom */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 20px;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--gray-200);
            border-radius: 40px;
            padding: 8px 16px;
            font-size: 0.85rem;
        }

        .dataTables_info, .dataTables_paginate {
            margin-top: 20px;
        }

        .paginate_button.current {
            background: var(--primary-gradient) !important;
            color: white !important;
            border: none !important;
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
        }

        .detail-avatar {
            width: 100px;
            height: 100px;
            border-radius: 30px;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: var(--shadow-md);
            margin-bottom: 16px;
        }

        .info-table {
            width: 100%;
        }

        .info-table td {
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .info-table td:first-child {
            font-weight: 600;
            color: var(--gray-600);
            width: 35%;
        }

        .info-table td:last-child {
            color: var(--dark);
        }

        .info-table tr:last-child td {
            border-bottom: none;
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
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .sidebar.collapsed { width: var(--sidebar-width); transform: translateX(-100%); }
            .sidebar.collapsed.show { transform: translateX(0); }
            .main-content, .main-content.expanded { margin-left: 0; padding: 20px; }
            .mobile-menu-toggle { display: flex; }
            .sidebar-toggle { display: none; }
        }
        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: 1fr; }
            .top-bar { margin-top: 65px; flex-direction: column; align-items: flex-start; }
            .card-header { flex-direction: column; align-items: flex-start; }
            .filter-group { flex-direction: column; }
            .filter-item { width: 100%; }
            .filter-actions { width: 100%; }
            .btn-filter { flex: 1; text-align: center; }
            .main-content { padding: 16px; }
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
            <div class="nav-item">
                <a href="<?= base_url('admin/home') ?>" class="nav-link" data-tooltip="Dashboard">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/users') ?>" class="nav-link active" data-tooltip="Manajemen User">
                    <i class="fas fa-users"></i>
                    <span>Manajemen User</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/tools') ?>" class="nav-link" data-tooltip="Data Alat">
                    <i class="fas fa-tools"></i>
                    <span>Data Alat</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/loans') ?>" class="nav-link" data-tooltip="Peminjaman">
                    <i class="fas fa-hand-holding"></i>
                    <span>Peminjaman</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/returns') ?>" class="nav-link" data-tooltip="Pengembalian">
                    <i class="fas fa-undo-alt"></i>
                    <span>Pengembalian</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/activities') ?>" class="nav-link" data-tooltip="Log Aktivitas">
                    <i class="fas fa-history"></i>
                    <span>Log Aktivitas</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/laporan') ?>" class="nav-link" data-tooltip="Laporan">
                    <i class="fas fa-chart-bar"></i>
                    <span>Laporan</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="<?= base_url('logout') ?>" class="logout-btn" id="btnLogout" data-tooltip="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1>Manajemen User</h1>
                <p>Kelola data pengguna sistem peminjaman alat ✨</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="<?= base_url('admin/users/create') ?>" class="btn-add">
                    <i class="fas fa-plus me-2"></i>Tambah User
                </a>
                <button class="btn btn-outline-secondary" id="refreshBtn">
                    <i class="fas fa-sync-alt me-2"></i>Refresh
                </button>
            </div>
        </div>
        
        <!-- Stats Overview -->
        <div class="stats-grid">
            <?php
            $total_users = count($users);
            $active_users = count(array_filter($users, function($u) { return $u['status'] == 'aktif'; }));
            ?>
            
            <div class="stat-card" data-filter="all">
                <div class="stat-icon users">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?= $total_users ?></div>
                <div class="stat-label">Total Pengguna</div>
            </div>
            
            <div class="stat-card" data-filter="active">
                <div class="stat-icon active">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-number"><?= $active_users ?></div>
                <div class="stat-label">Pengguna Aktif</div>
            </div>
            
            <div class="stat-card" data-filter="inactive">
                <div class="stat-icon users">
                    <i class="fas fa-user-slash"></i>
                </div>
                <div class="stat-number"><?= $total_users - $active_users ?></div>
                <div class="stat-label">Pengguna Nonaktif</div>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-title">
                <i class="fas fa-filter"></i>
                <span>Filter Data</span>
            </div>
            <div class="filter-group">
                <div class="filter-item">
                    <label><i class="fas fa-search me-1"></i> Cari User</label>
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari nama, username, email...">
                </div>
                <div class="filter-item">
                    <label><i class="fas fa-circle me-1"></i> Status</label>
                    <select id="statusFilter" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button class="btn-filter btn-filter-primary" id="applyFilterBtn">
                        <i class="fas fa-check me-2"></i>Terapkan
                    </button>
                    <button class="btn-filter btn-filter-secondary" id="resetFilterBtn">
                        <i class="fas fa-undo-alt me-2"></i>Reset
                    </button>
                </div>
            </div>
        </div>
        
        <!-- User Table Card -->
        <div class="table-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users-cog"></i>
                    Daftar Pengguna
                </h3>
                <div class="d-flex align-items-center gap-3">
                    <div id="selectedCounter" class="selected-counter" style="display: none;">
                        <i class="fas fa-check-circle"></i>
                        <span id="selectedCount">0</span> user dipilih
                    </div>
                    <button id="bulkDeleteBtn" class="btn-bulk-delete" disabled>
                        <i class="fas fa-trash-alt me-2"></i>Hapus Masal
                    </button>
                </div>
            </div>
            
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table id="usersTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">
                                <input type="checkbox" id="selectAllCheckbox" class="select-all">
                            </th>
                            <th width="5%">No</th>
                            <th width="25%">User</th>
                            <th width="12%">Role</th>
                            <th width="18%">Kontak</th>
                            <th width="10%">Status</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($users as $u) : ?>
                            <tr data-id="<?= $u['id_user'] ?>" 
                                data-role="<?= htmlspecialchars($u['nama_role']) ?>"
                                data-status="<?= $u['status'] ?>"
                                data-created="<?= $u['created_at'] ?>">
                                <td class="text-center">
                                    <?php if ($u['id_user'] != session()->get('admin_id') && !($u['id_role'] == 1 && $u['username'] == 'admin')) : ?>
                                        <input type="checkbox" class="select-checkbox" value="<?= $u['id_user'] ?>">
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold"><?= $no++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= !empty($u['foto_profil']) ? base_url($u['foto_profil']) : 'https://ui-avatars.com/api/?name='.urlencode($u['nama']).'&background=4361ee&color=fff&bold=true&size=200' ?>" 
                                             class="user-avatar-sm me-3" 
                                             alt="Avatar"
                                             loading="lazy">
                                        <div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($u['nama']) ?></div>
                                            <small class="text-muted">@<?= htmlspecialchars($u['username']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="role-badge <?= strtolower($u['nama_role']) ?>">
                                        <?= htmlspecialchars($u['nama_role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if(!empty($u['email'])): ?>
                                        <div class="small"><i class="fas fa-envelope me-1" style="color: var(--primary);"></i> <?= htmlspecialchars($u['email']) ?></div>
                                    <?php endif; ?>
                                    <?php if(!empty($u['no_hp'])): ?>
                                        <div class="small"><i class="fas fa-phone me-1" style="color: var(--success);"></i> <?= htmlspecialchars($u['no_hp']) ?></div>
                                    <?php endif; ?>
                                    <?php if(empty($u['email']) && empty($u['no_hp'])): ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge <?= $u['status'] ?>">
                                        <i class="fas fa-circle"></i>
                                        <?= ucfirst($u['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button onclick='viewDetail(<?= json_encode($u) ?>)' class="action-btn btn-view" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        
                                        <a href="<?= base_url('admin/users/edit/' . $u['id_user']) ?>" class="action-btn btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <?php if ($u['id_user'] != session()->get('admin_id')) : ?>
                                            <button onclick="toggleStatus(<?= $u['id_user'] ?>, '<?= htmlspecialchars(addslashes($u['nama'])) ?>', '<?= $u['status'] ?>')" 
                                                    class="action-btn <?= $u['status'] == 'aktif' ? 'btn-toggle' : 'btn-toggle off' ?>" 
                                                    title="<?= $u['status'] == 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                                <i class="fas fa-power-off"></i>
                                            </button>
                                            
                                            <?php if (!($u['id_role'] == 1 && $u['username'] == 'admin')) : ?>
                                            <button onclick="deleteUser(<?= $u['id_user'] ?>, '<?= htmlspecialchars(addslashes($u['nama'])) ?>')" class="action-btn btn-delete" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-users me-1" style="color: var(--primary);"></i> <?= $total_users ?> Pengguna</span>
                <span><i class="fas fa-user-check me-1" style="color: var(--success);"></i> <?= $active_users ?> Aktif</span>
                <span><i class="fas fa-user-slash me-1" style="color: var(--danger);"></i> <?= $total_users - $active_users ?> Nonaktif</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small>
        </div>
    </div>
    
    <!-- Detail Modal -->
    <div class="modal fade" id="userDetailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-circle me-2"></i>Detail Pengguna
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="userDetailContent">
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary px-4" style="border-radius: 40px;" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        let dataTable;
        let selectedUsers = new Set();
        
        $(document).ready(function() {
            // Initialize DataTable
            dataTable = $('#usersTable').DataTable({
                responsive: false,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                pageLength: 10,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
                order: [[1, 'asc']],
                columnDefs: [
                    { targets: [0, 1, 6], orderable: false }
                ],
                drawCallback: function() {
                    updateSelectedCounter();
                    updateBulkDeleteButton();
                }
            });
            
            // Filter functions
            function applyFilters() {
                const searchTerm = $('#searchInput').val().toLowerCase();
                const statusFilter = $('#statusFilter').val();
                
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    const row = dataTable.row(dataIndex).node();
                    const $row = $(row);
                    const status = $row.data('status');
                    const name = data[2] ? data[2].toLowerCase() : '';
                    const emailContact = data[4] ? data[4].toLowerCase() : '';
                    
                    // Search filter
                    if (searchTerm && !name.includes(searchTerm) && !emailContact.includes(searchTerm)) {
                        return false;
                    }
                    
                    // Status filter
                    if (statusFilter && status !== statusFilter) {
                        return false;
                    }
                    
                    return true;
                });
                
                dataTable.draw();
                $.fn.dataTable.ext.search.pop();
            }
            
            $('#applyFilterBtn').click(function() { applyFilters(); clearSelectedUsers(); });
            $('#resetFilterBtn').click(function() {
                $('#searchInput').val('');
                $('#statusFilter').val('');
                applyFilters();
                clearSelectedUsers();
            });
            $('#searchInput').on('keyup', function() { applyFilters(); });
            $('#statusFilter').change(function() { applyFilters(); });
            
            // Stat card click filter
            $('.stat-card').click(function() {
                $('.stat-card').removeClass('active');
                $(this).addClass('active');
                const filter = $(this).data('filter');
                
                switch(filter) {
                    case 'all':
                        $('#statusFilter').val('');
                        break;
                    case 'active':
                        $('#statusFilter').val('aktif');
                        break;
                    case 'inactive':
                        $('#statusFilter').val('nonaktif');
                        break;
                }
                applyFilters();
                clearSelectedUsers();
            });
            
            // Select All functionality
            $('#selectAllCheckbox').change(function() {
                const isChecked = $(this).prop('checked');
                const visibleRows = dataTable.rows({ search: 'applied' }).nodes();
                
                $(visibleRows).each(function() {
                    const $row = $(this);
                    const checkbox = $row.find('.select-checkbox');
                    const userId = checkbox.val();
                    
                    if (checkbox.length && userId) {
                        checkbox.prop('checked', isChecked);
                        if (isChecked) {
                            selectedUsers.add(userId);
                            $row.addClass('selected');
                        } else {
                            selectedUsers.delete(userId);
                            $row.removeClass('selected');
                        }
                    }
                });
                
                updateSelectedCounter();
                updateBulkDeleteButton();
            });
            
            // Individual checkbox change
            $('#usersTable tbody').on('change', '.select-checkbox', function() {
                const userId = $(this).val();
                const $row = $(this).closest('tr');
                
                if ($(this).prop('checked')) {
                    selectedUsers.add(userId);
                    $row.addClass('selected');
                } else {
                    selectedUsers.delete(userId);
                    $row.removeClass('selected');
                }
                
                const totalVisible = dataTable.rows({ search: 'applied' }).count();
                const selectedVisible = dataTable.rows({ search: 'applied' }).nodes().filter(function() {
                    return $(this).find('.select-checkbox').prop('checked');
                }).length;
                
                $('#selectAllCheckbox').prop('checked', totalVisible > 0 && selectedVisible === totalVisible);
                
                updateSelectedCounter();
                updateBulkDeleteButton();
            });
            
            // Bulk delete button
            $('#bulkDeleteBtn').click(function() {
                if (selectedUsers.size === 0) return;
                
                const selectedCount = selectedUsers.size;
                const selectedIds = Array.from(selectedUsers);
                
                Swal.fire({
                    title: 'Hapus Masal User?',
                    html: `Anda akan menghapus <strong>${selectedCount}</strong> user secara permanen.<br><br>
                           <span class="text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Perhatian: User yang memiliki peminjaman aktif tidak dapat dihapus!</span>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef476f',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: `Ya, Hapus ${selectedCount} User!`,
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    showLoaderOnConfirm: true,
                    preConfirm: async () => {
                        try {
                            const response = await fetch('<?= base_url('admin/users/bulkDelete') ?>', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify({ ids: selectedIds })
                            });
                            
                            const result = await response.json();
                            
                            if (result.success) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    html: `${result.message}<br>Berhasil: ${result.deleted} user, Gagal: ${result.failed} user`,
                                    icon: 'success',
                                    timer: 3000
                                }).then(() => { location.reload(); });
                            } else {
                                throw new Error(result.message);
                            }
                        } catch (error) {
                            Swal.fire('Error!', error.message, 'error');
                        }
                    }
                });
            });
            
            function updateSelectedCounter() {
                const count = selectedUsers.size;
                if (count > 0) {
                    $('#selectedCounter').show();
                    $('#selectedCount').text(count);
                } else {
                    $('#selectedCounter').hide();
                }
            }
            
            function updateBulkDeleteButton() {
                $('#bulkDeleteBtn').prop('disabled', selectedUsers.size === 0);
            }
            
            function clearSelectedUsers() {
                selectedUsers.clear();
                $('.select-checkbox').prop('checked', false);
                $('#selectAllCheckbox').prop('checked', false);
                $('tr').removeClass('selected');
                updateSelectedCounter();
                updateBulkDeleteButton();
            }
            
            // Sidebar functionality
            const sidebar = $('#sidebar');
            const mainContent = $('#mainContent');
            const toggleBtn = $('#sidebarToggle');
            const mobileMenuToggle = $('#mobileMenuToggle');
            const sidebarOverlay = $('#sidebarOverlay');
            
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            
            function handleResponsive() {
                if (window.innerWidth < 992) {
                    mobileMenuToggle.show();
                    toggleBtn.hide();
                    sidebar.removeClass('collapsed show');
                    mainContent.removeClass('expanded');
                    sidebarOverlay.removeClass('show');
                    $('body').css('overflow', 'auto');
                } else {
                    mobileMenuToggle.hide();
                    sidebarOverlay.removeClass('show');
                    toggleBtn.show();
                    
                    if (sidebarCollapsed) {
                        sidebar.addClass('collapsed');
                        mainContent.addClass('expanded');
                        toggleBtn.find('i').removeClass('fa-chevron-left').addClass('fa-chevron-right');
                    } else {
                        sidebar.removeClass('collapsed');
                        mainContent.removeClass('expanded');
                        toggleBtn.find('i').removeClass('fa-chevron-right').addClass('fa-chevron-left');
                    }
                }
            }
            
            handleResponsive();
            
            let resizeTimer;
            $(window).resize(function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(handleResponsive, 150);
            });
            
            toggleBtn.click(function() {
                if (window.innerWidth >= 992) {
                    sidebar.toggleClass('collapsed');
                    mainContent.toggleClass('expanded');
                    localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed'));
                    
                    const icon = toggleBtn.find('i');
                    if (sidebar.hasClass('collapsed')) {
                        icon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
                    } else {
                        icon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
                    }
                }
            });
            
            mobileMenuToggle.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.toggleClass('show');
                    sidebarOverlay.toggleClass('show');
                    mobileMenuToggle.find('i').toggleClass('fa-bars fa-times');
                    $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto');
                }
            });
            
            sidebarOverlay.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                    $('body').css('overflow', 'auto');
                }
            });
            
            $('#refreshBtn').click(function() {
                $(this).find('i').addClass('fa-spin');
                setTimeout(() => location.reload(), 300);
            });
            
            function updateTime() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('id-ID', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' });
                $('#currentTime').text(timeString);
            }
            setInterval(updateTime, 1000);
        });
        
        function viewDetail(user) {
            const userData = typeof user === 'string' ? JSON.parse(user) : user;
            const avatarUrl = userData.foto_profil 
                ? `<?= base_url() ?>${userData.foto_profil}` 
                : `https://ui-avatars.com/api/?name=${encodeURIComponent(userData.nama)}&background=4361ee&color=fff&bold=true&size=200`;
            
            const roleClass = userData.nama_role ? userData.nama_role.toLowerCase() : '';
            
            const html = `
                <div class="text-center mb-4">
                    <img src="${avatarUrl}" class="detail-avatar" alt="Foto Profil" loading="lazy">
                    <h5 class="fw-bold mb-1">${escapeHtml(userData.nama)}</h5>
                    <div class="text-primary mb-2">@${escapeHtml(userData.username)}</div>
                    <div class="mb-3">
                        <span class="status-badge ${userData.status}">
                            <i class="fas fa-circle"></i> ${userData.status}
                        </span>
                    </div>
                </div>
                <table class="info-table">
                    <tr><td>Role</td><td><span class="role-badge ${roleClass}">${escapeHtml(userData.nama_role)}</span></td></tr>
                    <tr><td>Email</td><td>${userData.email ? escapeHtml(userData.email) : '<span class="text-muted">-</span>'}</td></tr>
                    <tr><td>No HP</td><td>${userData.no_hp ? escapeHtml(userData.no_hp) : '<span class="text-muted">-</span>'}</td></tr>
                    <tr><td>NISN/NIP</td><td>${userData.nisn ? escapeHtml(userData.nisn) : '<span class="text-muted">-</span>'}</td></tr>
                    <tr><td>Kelas/Jabatan</td><td>${userData.kelas ? escapeHtml(userData.kelas) : '<span class="text-muted">-</span>'}</td></tr>
                    <tr><td>Alamat</td><td>${userData.alamat ? escapeHtml(userData.alamat) : '<span class="text-muted">-</span>'}</td></tr>
                    <tr><td>Tanggal Registrasi</td><td>${formatDate(userData.created_at)}</td></tr>
                </table>
            `;
            
            $('#userDetailContent').html(html);
            new bootstrap.Modal(document.getElementById('userDetailModal')).show();
        }
        
        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        }
        
        function escapeHtml(text) {
            if (!text) return text;
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        function deleteUser(userId, userName) {
            Swal.fire({
                title: 'Hapus User?',
                html: `Anda yakin ingin menghapus <strong>${escapeHtml(userName)}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef476f',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => { window.location.href = `<?= base_url('admin/users/delete/') ?>${userId}`; }
            });
        }
        
        function toggleStatus(userId, userName, currentStatus) {
            const newStatus = currentStatus === 'aktif' ? 'nonaktifkan' : 'aktifkan';
            const color = currentStatus === 'aktif' ? '#ef476f' : '#06d6a0';
            
            Swal.fire({
                title: `${currentStatus === 'aktif' ? 'Nonaktifkan' : 'Aktifkan'} User?`,
                html: `Anda akan ${newStatus} <strong>${escapeHtml(userName)}</strong>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: color,
                cancelButtonColor: '#6b7280',
                confirmButtonText: `Ya, ${newStatus}!`,
                cancelButtonText: 'Batal',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => { window.location.href = `<?= base_url('admin/users/toggleStatus/') ?>${userId}`; }
            });
        }
        
        $('#btnLogout').click(function(e) {
            e.preventDefault();
            const href = $(this).attr('href');
            
            Swal.fire({
                title: 'Keluar?',
                text: 'Anda yakin ingin keluar?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef476f',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => { window.location.href = href; }
            });
        });
    </script>
</body>
</html>