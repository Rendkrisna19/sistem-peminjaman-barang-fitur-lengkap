<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Manajemen Peminjaman' ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts: Inter + Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Date Range Picker -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    
    <!-- Select2 CSS -->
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
            --border-radius: 20px;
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

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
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
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(67, 97, 238, 0.3);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .stat-card.waiting::before { background: var(--warning); }
        .stat-card.approved::before { background: var(--primary); }
        .stat-card.borrowed::before { background: var(--success); }
        .stat-card.completed::before { background: var(--danger); }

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

        .stat-card.waiting .stat-icon { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .stat-card.approved .stat-icon { background: var(--primary-soft); color: var(--primary); }
        .stat-card.borrowed .stat-icon { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .stat-card.completed .stat-icon { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 5px;
            line-height: 1.1;
        }

        .stat-card.waiting .stat-number { color: var(--warning); }
        .stat-card.approved .stat-number { color: var(--primary); }
        .stat-card.borrowed .stat-number { color: var(--success); }
        .stat-card.completed .stat-number { color: var(--danger); }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.85rem;
            margin: 0;
            font-weight: 500;
        }

        /* Content Card */
        .content-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            margin-bottom: 32px;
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
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-menunggu { background: rgba(255, 183, 3, 0.15); color: #d97706; }
        .badge-disetujui { background: rgba(67, 97, 238, 0.15); color: var(--primary); }
        .badge-dipinjam { background: rgba(6, 214, 160, 0.15); color: #059669; }
        .badge-selesai { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .badge-terlambat { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        /* Filter Section */
        .filter-section {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .filter-btn {
            padding: 8px 20px;
            border-radius: 40px;
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-700);
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .filter-btn:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
            color: var(--primary);
        }

        .filter-btn.active {
            border-color: var(--primary);
            background: var(--primary-gradient);
            color: white;
        }

        /* Advanced Filter */
        .advanced-filter {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 24px;
            margin-top: 20px;
            border: 1px solid var(--gray-200);
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-group label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--gray-700);
        }

        .filter-group select,
        .filter-group input {
            padding: 10px 14px;
            border: 1px solid var(--gray-200);
            border-radius: 40px;
            font-size: 0.85rem;
            transition: var(--transition);
            background: white;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .filter-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        /* DataTable */
        .data-table-wrapper {
            overflow-x: auto;
        }

        .dataTable {
            width: 100% !important;
        }

        .dataTable thead th {
            background: rgba(0, 0, 0, 0.02);
            color: var(--gray-700);
            font-weight: 700;
            font-size: 0.85rem;
            padding: 14px 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dataTable tbody td {
            padding: 14px 12px;
            vertical-align: middle;
            font-size: 0.85rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dataTable tbody tr:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: none;
            font-weight: 500;
            font-size: 0.8rem;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .btn-detail { background: var(--primary-soft); color: var(--primary); }
        .btn-detail:hover { background: var(--primary); color: white; }
        .btn-approve { background: rgba(6, 214, 160, 0.15); color: #059669; }
        .btn-approve:hover { background: var(--success); color: white; }
        .btn-reject { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .btn-reject:hover { background: var(--danger); color: white; }
        .btn-process { background: rgba(67, 97, 238, 0.15); color: var(--primary); }
        .btn-process:hover { background: var(--primary); color: white; }
        .btn-return { background: rgba(255, 183, 3, 0.15); color: #d97706; }
        .btn-return:hover { background: var(--warning); color: white; }
        .btn-edit { background: rgba(67, 97, 238, 0.15); color: var(--primary); }
        .btn-edit:hover { background: var(--primary); color: white; }
        .btn-delete { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .btn-delete:hover { background: var(--danger); color: white; }

        /* DataTables Custom */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 20px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--gray-200);
            border-radius: 40px;
            padding: 8px 16px;
            margin-left: 8px;
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid var(--gray-200);
            border-radius: 40px;
            padding: 6px 12px;
            margin: 0 4px;
        }

        .paginate_button.current {
            background: var(--primary-gradient) !important;
            color: white !important;
            border: none !important;
        }

        /* Alert Messages */
        .alert-custom {
            margin-bottom: 24px;
            border-radius: 20px;
            border: none;
            padding: 16px 22px;
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
        }

        .alert-success {
            background: rgba(6, 214, 160, 0.15);
            color: #059669;
            border-left: 4px solid var(--success);
        }

        .alert-danger {
            background: rgba(239, 71, 111, 0.15);
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        .alert-warning {
            background: rgba(255, 183, 3, 0.15);
            color: #d97706;
            border-left: 4px solid var(--warning);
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
            justify-center: center;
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

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Select2 Custom */
        .select2-container--bootstrap-5 .select2-selection {
            border-radius: 40px !important;
            border-color: var(--gray-200) !important;
            padding: 4px 0;
        }

        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            padding: 0 16px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .sidebar.collapsed {
                width: var(--sidebar-width);
                transform: translateX(-100%);
            }
            .sidebar.collapsed.show {
                transform: translateX(0);
            }
            .main-content, .main-content.expanded {
                margin-left: 0;
                padding: 20px;
            }
            .mobile-menu-toggle {
                display: flex;
            }
            .sidebar-toggle {
                display: none;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .top-bar {
                margin-top: 65px;
                flex-direction: column;
                align-items: flex-start;
            }
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .main-content {
                padding: 16px;
            }
            .filter-section {
                flex-direction: column;
            }
            .filter-btn {
                width: 100%;
                justify-content: center;
            }
            .filter-row {
                grid-template-columns: 1fr;
            }
            .filter-actions {
                flex-direction: column;
            }
            .filter-actions button {
                width: 100%;
                justify-content: center;
            }
            .action-buttons {
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            .footer-stats {
                flex-direction: column;
                gap: 8px;
            }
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
                <a href="<?= base_url('admin/users') ?>" class="nav-link" data-tooltip="Manajemen User">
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
                <a href="<?= base_url('admin/loans') ?>" class="nav-link active" data-tooltip="Peminjaman">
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
                <h1>Manajemen Peminjaman</h1>
                <p>Kelola semua proses peminjaman alat dalam sistem ✨</p>
            </div>
            
            <div class="quick-actions">
                <button onclick="resetAllFilters()" class="btn-outline-secondary">
                    <i class="fas fa-undo me-2"></i> Reset Filter
                </button>
                <a href="<?= base_url('admin/loans/create') ?>" class="btn-add">
                    <i class="fas fa-plus me-2"></i> Tambah Peminjaman
                </a>
            </div>
        </div>
        
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-warning alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Stats Overview -->
        <?php 
        $menunggu = array_filter($loans, function($loan) { return $loan['status'] == 'menunggu'; });
        $disetujui = array_filter($loans, function($loan) { return $loan['status'] == 'disetujui'; });
        $dipinjam = array_filter($loans, function($loan) { return $loan['status'] == 'dipinjam'; });
        $selesai = array_filter($loans, function($loan) { return $loan['status'] == 'selesai'; });
        $terlambat = array_filter($loans, function($loan) { 
            $today = new DateTime();
            $returnDate = new DateTime($loan['tanggal_kembali']);
            return $loan['status'] == 'dipinjam' && $today > $returnDate;
        });
        ?>
        
        <div class="stats-grid">
            <div class="stat-card waiting">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-number"><?= count($menunggu) ?></div>
                <div class="stat-label">Menunggu Persetujuan</div>
            </div>
            
            <div class="stat-card approved">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-number"><?= count($disetujui) ?></div>
                <div class="stat-label">Disetujui</div>
            </div>
            
            <div class="stat-card borrowed">
                <div class="stat-icon"><i class="fas fa-hand-holding"></i></div>
                <div class="stat-number"><?= count($dipinjam) ?></div>
                <div class="stat-label">Sedang Dipinjam</div>
            </div>
            
            <div class="stat-card completed">
                <div class="stat-icon"><i class="fas fa-check-double"></i></div>
                <div class="stat-number"><?= count($selesai) ?></div>
                <div class="stat-label">Selesai</div>
            </div>
        </div>
        
        <!-- Quick Filter Section -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-filter"></i> Filter Cepat</h3>
                <button onclick="toggleAdvancedFilter()" class="btn-outline-secondary"><i class="fas fa-sliders-h me-2"></i> Filter Lanjutan</button>
            </div>
            <div class="card-body">
                <div class="filter-section">
                    <a href="javascript:void(0)" onclick="applyQuickFilter('all')" class="filter-btn <?= !isset($statusFilter) ? 'active' : '' ?>"><i class="fas fa-list"></i> Semua (<?= count($loans) ?>)</a>
                    <a href="javascript:void(0)" onclick="applyQuickFilter('menunggu')" class="filter-btn <?= isset($statusFilter) && $statusFilter == 'menunggu' ? 'active' : '' ?>"><i class="fas fa-clock"></i> Menunggu (<?= count($menunggu) ?>)</a>
                    <a href="javascript:void(0)" onclick="applyQuickFilter('disetujui')" class="filter-btn <?= isset($statusFilter) && $statusFilter == 'disetujui' ? 'active' : '' ?>"><i class="fas fa-check-circle"></i> Disetujui (<?= count($disetujui) ?>)</a>
                    <a href="javascript:void(0)" onclick="applyQuickFilter('dipinjam')" class="filter-btn <?= isset($statusFilter) && $statusFilter == 'dipinjam' ? 'active' : '' ?>"><i class="fas fa-hand-holding"></i> Dipinjam (<?= count($dipinjam) ?>)</a>
                    <a href="javascript:void(0)" onclick="applyQuickFilter('selesai')" class="filter-btn <?= isset($statusFilter) && $statusFilter == 'selesai' ? 'active' : '' ?>"><i class="fas fa-check-double"></i> Selesai (<?= count($selesai) ?>)</a>
                    <a href="javascript:void(0)" onclick="applyQuickFilter('terlambat')" class="filter-btn <?= isset($statusFilter) && $statusFilter == 'terlambat' ? 'active' : '' ?>"><i class="fas fa-exclamation-triangle"></i> Terlambat (<?= count($terlambat) ?>)</a>
                </div>
                
                <!-- Advanced Filter Panel -->
                <div id="advancedFilterPanel" class="advanced-filter" style="display: none;">
                    <div class="filter-row">
                        <div class="filter-group"><label><i class="fas fa-user me-1"></i> Nama Peminjam</label><input type="text" id="filterPeminjam" class="form-control" placeholder="Cari nama peminjam..."></div>
                        <div class="filter-group"><label><i class="fas fa-tools me-1"></i> Nama Alat</label><input type="text" id="filterAlat" class="form-control" placeholder="Cari nama alat..."></div>
                        <div class="filter-group"><label><i class="fas fa-tag me-1"></i> Kategori</label><select id="filterKategori" class="form-control"><option value="">Semua Kategori</option><?php if (isset($kategoriList)): ?><?php foreach ($kategoriList as $kategori): ?><option value="<?= $kategori['nama_kategori'] ?>"><?= $kategori['nama_kategori'] ?></option><?php endforeach; ?><?php endif; ?></select></div>
                    </div>
                    <div class="filter-row">
                        <div class="filter-group"><label><i class="fas fa-calendar-alt me-1"></i> Rentang Tanggal Pinjam</label><input type="text" id="filterTanggalPinjam" class="form-control" placeholder="Pilih rentang tanggal"></div>
                        <div class="filter-group"><label><i class="fas fa-calendar-check me-1"></i> Rentang Tanggal Kembali</label><input type="text" id="filterTanggalKembali" class="form-control" placeholder="Pilih rentang tanggal"></div>
                        <div class="filter-group"><label><i class="fas fa-chart-line me-1"></i> Durasi (hari)</label><select id="filterDurasi" class="form-control"><option value="">Semua Durasi</option><option value="1-3">1-3 hari</option><option value="4-7">4-7 hari</option><option value="8-14">8-14 hari</option><option value="15-30">15-30 hari</option><option value="30+">> 30 hari</option></select></div>
                    </div>
                    <div class="filter-actions">
                        <button onclick="applyAdvancedFilters()" class="btn-add"><i class="fas fa-search me-2"></i> Terapkan Filter</button>
                        <button onclick="resetAdvancedFilters()" class="btn-outline-secondary"><i class="fas fa-undo me-2"></i> Reset</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Loans DataTable -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-table"></i> Daftar Peminjaman</h3>
                <div>
                    <button onclick="exportToExcel()" class="btn-outline-secondary"><i class="fas fa-file-excel me-2"></i> Export Excel</button>
                    <button onclick="printTable()" class="btn-outline-secondary"><i class="fas fa-print me-2"></i> Print</button>
                </div>
            </div>
            <div class="card-body">
                <div class="data-table-wrapper">
                    <table id="loansTable" class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Peminjam</th><th>Alat</th><th>Kategori</th><th>Tanggal Pinjam</th><th>Tanggal Kembali</th><th>Durasi</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans as $loan): 
                                $date1 = new DateTime($loan['tanggal_pinjam']);
                                $date2 = new DateTime($loan['tanggal_kembali']);
                                $interval = $date1->diff($date2);
                                $durasi = $interval->days;
                                $today = new DateTime();
                                $returnDate = new DateTime($loan['tanggal_kembali']);
                                $isOverdue = ($loan['status'] == 'dipinjam' && $today > $returnDate);
                                $status = $isOverdue ? 'terlambat' : $loan['status'];
                                $statusText = $isOverdue ? 'Terlambat' : ucfirst($loan['status']);
                            ?>
                            <tr data-status="<?= $status ?>" data-peminjam="<?= strtolower($loan['nama_peminjam']) ?>" data-alat="<?= strtolower($loan['nama_alat']) ?>" data-kategori="<?= strtolower($loan['nama_kategori']) ?>" data-tanggal-pinjam="<?= $loan['tanggal_pinjam'] ?>" data-tanggal-kembali="<?= $loan['tanggal_kembali'] ?>" data-durasi="<?= $durasi ?>">
                                <td>#<?= $loan['id_peminjaman'] ?></td>
                                <td><div class="fw-bold text-dark"><?= $loan['nama_peminjam'] ?></div><small class="text-muted"><?= $loan['email'] ?? '-' ?></small></td>
                                <td><?= $loan['nama_alat'] ?></td>
                                <td><?= $loan['nama_kategori'] ?></td>
                                <td><?= date('d/m/Y', strtotime($loan['tanggal_pinjam'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($loan['tanggal_kembali'])) ?></td>
                                <td><?= $durasi ?> hari</div>
                                <td><span class="status-badge badge-<?= $status ?>"><i class="fas fa-circle"></i> <?= $statusText ?></span></div>
                                <td><div class="action-buttons"><a href="<?= base_url('admin/loans/detail/' . $loan['id_peminjaman']) ?>" class="action-btn btn-detail" title="Detail"><i class="fas fa-eye"></i></a><?php if ($loan['status'] == 'menunggu'): ?><a href="<?= base_url('admin/loans/approve/' . $loan['id_peminjaman']) ?>" class="action-btn btn-approve" title="Setujui"><i class="fas fa-check"></i></a><a href="<?= base_url('admin/loans/reject/' . $loan['id_peminjaman']) ?>" class="action-btn btn-reject" title="Tolak"><i class="fas fa-times"></i></a><?php elseif ($loan['status'] == 'disetujui'): ?><a href="<?= base_url('admin/loans/process/' . $loan['id_peminjaman']) ?>" class="action-btn btn-process" title="Proses"><i class="fas fa-play"></i></a><?php elseif ($loan['status'] == 'dipinjam'): ?><a href="<?= base_url('admin/loans/return/' . $loan['id_peminjaman']) ?>" class="action-btn btn-return" title="Kembalikan"><i class="fas fa-undo-alt"></i></a><?php endif; ?><a href="<?= base_url('admin/loans/edit/' . $loan['id_peminjaman']) ?>" class="action-btn btn-edit" title="Edit"><i class="fas fa-edit"></i></a><?php if ($loan['status'] != 'dipinjam' && $loan['status'] != 'terlambat'): ?><button onclick="confirmDelete(<?= $loan['id_peminjaman'] ?>, '<?= addslashes($loan['nama_alat']) ?>')" class="action-btn btn-delete" title="Hapus"><i class="fas fa-trash"></i></button><?php endif; ?></div></div>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-list me-1" style="color: var(--primary);"></i> <span id="totalCount"><?= count($loans) ?></span> Total</span>
                <span><i class="fas fa-clock me-1" style="color: var(--warning);"></i> <?= count($menunggu) ?> Menunggu</span>
                <span><i class="fas fa-hand-holding me-1" style="color: var(--success);"></i> <?= count($dipinjam) ?> Aktif</span>
                <span><i class="fas fa-exclamation-triangle me-1" style="color: var(--danger);"></i> <?= count($terlambat) ?> Terlambat</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay"><div class="spinner"></div></div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.css"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        let dataTable;
        let currentFilters = {
            status: 'all',
            peminjam: '',
            alat: '',
            kategori: '',
            tanggalPinjamStart: '',
            tanggalPinjamEnd: '',
            tanggalKembaliStart: '',
            tanggalKembaliEnd: '',
            durasi: ''
        };
        
        $(document).ready(function() {
            // Initialize DataTable
            dataTable = $('#loansTable').DataTable({
                responsive: true,
                language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
                order: [[4, 'desc']],
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
                columnDefs: [{ orderable: false, targets: [8] }]
            });
            
            dataTable.on('draw', function() { $('#totalCount').text(dataTable.rows({search: 'applied'}).count()); });
            
            $('#filterKategori').select2({ theme: 'bootstrap-5', width: '100%' });
            
            $('#filterTanggalPinjam').daterangepicker({ autoUpdateInput: false, locale: { format: 'DD/MM/YYYY', cancelLabel: 'Clear' } });
            $('#filterTanggalPinjam').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
                currentFilters.tanggalPinjamStart = picker.startDate.format('YYYY-MM-DD');
                currentFilters.tanggalPinjamEnd = picker.endDate.format('YYYY-MM-DD');
            });
            $('#filterTanggalPinjam').on('cancel.daterangepicker', function() { $(this).val(''); currentFilters.tanggalPinjamStart = ''; currentFilters.tanggalPinjamEnd = ''; });
            
            $('#filterTanggalKembali').daterangepicker({ autoUpdateInput: false, locale: { format: 'DD/MM/YYYY', cancelLabel: 'Clear' } });
            $('#filterTanggalKembali').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
                currentFilters.tanggalKembaliStart = picker.startDate.format('YYYY-MM-DD');
                currentFilters.tanggalKembaliEnd = picker.endDate.format('YYYY-MM-DD');
            });
            $('#filterTanggalKembali').on('cancel.daterangepicker', function() { $(this).val(''); currentFilters.tanggalKembaliStart = ''; currentFilters.tanggalKembaliEnd = ''; });
            
            // Sidebar functionality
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
            setTimeout(() => { $('.alert').alert('close'); }, 5000);
            
            $('#btnLogout').click(function(e) { e.preventDefault(); const href = $(this).attr('href'); Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) window.location.href = href; }); });
        });
        
        function applyQuickFilter(status) {
            currentFilters.status = status;
            if (status === 'all') { dataTable.columns().search('').draw(); }
            else {
                dataTable.rows().every(function() { const row = this.node(); const rowStatus = $(row).data('status'); if (status === 'terlambat') { $(row).toggle(rowStatus === 'terlambat'); } else { $(row).toggle(rowStatus === status); } });
                dataTable.draw();
            }
            $('.filter-btn').removeClass('active'); $(`[onclick="applyQuickFilter('${status}')"]`).addClass('active');
        }
        
        function toggleAdvancedFilter() { $('#advancedFilterPanel').slideToggle(); }
        
        function applyAdvancedFilters() {
            currentFilters.peminjam = $('#filterPeminjam').val().toLowerCase();
            currentFilters.alat = $('#filterAlat').val().toLowerCase();
            currentFilters.kategori = $('#filterKategori').val();
            currentFilters.durasi = $('#filterDurasi').val();
            
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                const row = dataTable.row(dataIndex).node();
                const peminjam = $(row).data('peminjam');
                const alat = $(row).data('alat');
                const kategori = $(row).data('kategori');
                const tanggalPinjam = $(row).data('tanggal-pinjam');
                const tanggalKembali = $(row).data('tanggal-kembali');
                const durasi = parseInt($(row).data('durasi'));
                
                if (currentFilters.peminjam && !peminjam.includes(currentFilters.peminjam)) return false;
                if (currentFilters.alat && !alat.includes(currentFilters.alat)) return false;
                if (currentFilters.kategori && kategori !== currentFilters.kategori.toLowerCase()) return false;
                
                if (currentFilters.tanggalPinjamStart && currentFilters.tanggalPinjamEnd) {
                    const pinjamDate = new Date(tanggalPinjam);
                    const startDate = new Date(currentFilters.tanggalPinjamStart);
                    const endDate = new Date(currentFilters.tanggalPinjamEnd);
                    if (pinjamDate < startDate || pinjamDate > endDate) return false;
                }
                
                if (currentFilters.tanggalKembaliStart && currentFilters.tanggalKembaliEnd) {
                    const kembaliDate = new Date(tanggalKembali);
                    const startDate = new Date(currentFilters.tanggalKembaliStart);
                    const endDate = new Date(currentFilters.tanggalKembaliEnd);
                    if (kembaliDate < startDate || kembaliDate > endDate) return false;
                }
                
                if (currentFilters.durasi) {
                    const durasiRange = currentFilters.durasi.split('-');
                    if (durasiRange.length === 2) {
                        const minDurasi = parseInt(durasiRange[0]), maxDurasi = parseInt(durasiRange[1]);
                        if (durasi < minDurasi || durasi > maxDurasi) return false;
                    } else if (currentFilters.durasi === '30+') { if (durasi <= 30) return false; }
                }
                return true;
            });
            dataTable.draw();
            $.fn.dataTable.ext.search.pop();
            Swal.fire({ icon: 'success', title: 'Filter Diterapkan', text: `Menampilkan ${dataTable.rows({filter: 'applied'}).count()} data`, timer: 1500, showConfirmButton: false, toast: true, position: 'top-end' });
        }
        
        function resetAdvancedFilters() {
            $('#filterPeminjam').val(''); $('#filterAlat').val(''); $('#filterKategori').val('').trigger('change');
            $('#filterTanggalPinjam').val(''); $('#filterTanggalKembali').val(''); $('#filterDurasi').val('');
            currentFilters = { status: 'all', peminjam: '', alat: '', kategori: '', tanggalPinjamStart: '', tanggalPinjamEnd: '', tanggalKembaliStart: '', tanggalKembaliEnd: '', durasi: '' };
            dataTable.columns().search('').draw();
            $('.filter-btn').removeClass('active'); $('.filter-btn:first').addClass('active');
            Swal.fire({ icon: 'info', title: 'Filter Direset', text: 'Semua filter telah dihapus', timer: 1500, showConfirmButton: false, toast: true, position: 'top-end' });
        }
        
        function resetAllFilters() { resetAdvancedFilters(); applyQuickFilter('all'); }
        
        function exportToExcel() {
            const exportData = [['ID', 'Peminjam', 'Email', 'Alat', 'Kategori', 'Tanggal Pinjam', 'Tanggal Kembali', 'Durasi (hari)', 'Status']];
            dataTable.rows({filter: 'applied'}).every(function() {
                const row = this.data();
                exportData.push([
                    row[0].replace('#', ''), row[1].replace(/<[^>]*>/g, '').split('\n')[0].trim(),
                    (row[1].match(/<small[^>]*>([^<]*)<\/small>/)?.[1] || '-').trim(),
                    row[2], row[3], row[4], row[5], row[6], row[7].replace(/<[^>]*>/g, '').trim()
                ]);
            });
            const ws = XLSX.utils.aoa_to_sheet(exportData);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Data Peminjaman');
            XLSX.writeFile(wb, `peminjaman_${moment().format('YYYY-MM-DD_HH-mm-ss')}.xlsx`);
        }
        
        // FUNGSI PRINT YANG SUDAH DIPERBAIKI - BISA CETAK SESUAI FILTER
        function printTable() {
            const filteredCount = dataTable.rows({ filter: 'applied' }).count();
            if (filteredCount === 0) {
                Swal.fire({ icon: 'warning', title: 'Tidak Ada Data', text: 'Tidak ada data yang sesuai dengan filter yang dipilih untuk dicetak', confirmButtonColor: '#4361ee' });
                return;
            }
            
            const printWindow = window.open('', '_blank');
            let tableHtml = '<table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">';
            tableHtml += '<thead><tr>' + $('#loansTable thead tr').html() + '</tr></thead><tbody>';
            
            dataTable.rows({ filter: 'applied' }).every(function() {
                const rowNode = this.node();
                const cells = $(rowNode).find('td');
                let rowHtml = '<tr>';
                for (let i = 0; i < cells.length - 1; i++) {
                    rowHtml += '<td>' + $(cells[i]).html() + '</td>';
                }
                rowHtml += '</tr>';
                tableHtml += rowHtml;
            });
            tableHtml += '</tbody></table>';
            
            const filterInfo = getFilterInfo();
            
            printWindow.document.write(`
                <html>
                <head>
                    <title>Laporan Peminjaman</title>
                    <style>
                        body { font-family: 'Inter', Arial, sans-serif; margin: 20px; }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        .header { text-align: center; margin-bottom: 20px; }
                        .filter-info { background: #f8f9fa; padding: 10px; margin-bottom: 20px; border-radius: 5px; font-size: 12px; }
                        .footer { text-align: center; margin-top: 20px; font-size: 12px; }
                        @media print {
                            .no-print { display: none; }
                            body { margin: 0; padding: 10px; }
                        }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h2>Laporan Data Peminjaman</h2>
                        <p>Tanggal Cetak: ${moment().format('DD/MM/YYYY HH:mm:ss')}</p>
                        <p>Total Data: ${filteredCount}</p>
                    </div>
                    <div class="filter-info">
                        <strong>Informasi Filter:</strong><br>
                        ${filterInfo}
                    </div>
                    ${tableHtml}
                    <div class="footer">
                        <p>Sistem Peminjaman Alat - Laporan resmi sistem</p>
                        <p>Dicetak oleh: <?= $user['name'] ?? 'Administrator' ?></p>
                    </div>
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }
        
        function getFilterInfo() {
            let info = [];
            const activeFilterBtn = $('.filter-btn.active');
            if (activeFilterBtn.length && activeFilterBtn.text().trim() !== 'Semua') {
                info.push(`Status: ${activeFilterBtn.text().trim()}`);
            }
            const searchValue = $('.dataTables_filter input').val();
            if (searchValue) info.push(`Pencarian: "${searchValue}"`);
            if (currentFilters.peminjam) info.push(`Nama Peminjam: ${currentFilters.peminjam}`);
            if (currentFilters.alat) info.push(`Nama Alat: ${currentFilters.alat}`);
            if (currentFilters.kategori) info.push(`Kategori: ${currentFilters.kategori}`);
            if (currentFilters.tanggalPinjamStart && currentFilters.tanggalPinjamEnd) info.push(`Tanggal Pinjam: ${moment(currentFilters.tanggalPinjamStart).format('DD/MM/YYYY')} - ${moment(currentFilters.tanggalPinjamEnd).format('DD/MM/YYYY')}`);
            if (currentFilters.tanggalKembaliStart && currentFilters.tanggalKembaliEnd) info.push(`Tanggal Kembali: ${moment(currentFilters.tanggalKembaliStart).format('DD/MM/YYYY')} - ${moment(currentFilters.tanggalKembaliEnd).format('DD/MM/YYYY')}`);
            if (currentFilters.durasi) info.push(`Durasi: ${currentFilters.durasi} hari`);
            return info.length ? info.join('<br>') : 'Semua data (tanpa filter)';
        }
        
        function confirmDelete(loanId, toolName) {
            Swal.fire({ title: 'Hapus Peminjaman?', html: `Anda akan menghapus peminjaman untuk alat <strong>${escapeHtml(toolName)}</strong>`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) window.location.href = `<?= base_url('admin/loans/delete/') ?>${loanId}`; });
        }
        
        function escapeHtml(text) { if (!text) return text; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }
    </script>
</body>
</html>