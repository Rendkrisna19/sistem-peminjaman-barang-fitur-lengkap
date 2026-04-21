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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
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

        .btn-outline-primary-custom {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid var(--primary);
            color: var(--primary);
            border-radius: 40px;
            padding: 8px 18px;
            font-weight: 500;
            font-size: 0.8rem;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-outline-primary-custom:hover {
            background: var(--primary);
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

        .stat-card:nth-child(1)::before { background: var(--primary); }
        .stat-card:nth-child(2)::before { background: var(--success); }
        .stat-card:nth-child(3)::before { background: var(--warning); }
        .stat-card:nth-child(4)::before { background: var(--danger); }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 16px;
        }

        .stat-card:nth-child(1) .stat-icon { background: rgba(67, 97, 238, 0.15); color: var(--primary); }
        .stat-card:nth-child(2) .stat-icon { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .stat-card:nth-child(3) .stat-icon { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .stat-card:nth-child(4) .stat-icon { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 5px;
            line-height: 1.1;
        }

        .stat-card:nth-child(1) .stat-number { color: var(--primary); }
        .stat-card:nth-child(2) .stat-number { color: var(--success); }
        .stat-card:nth-child(3) .stat-number { color: var(--warning); }
        .stat-card:nth-child(4) .stat-number { color: var(--danger); }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.85rem;
            margin: 0;
            font-weight: 500;
        }

        /* Report Tabs */
        .report-tabs {
            display: flex;
            gap: 12px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .report-tab {
            padding: 10px 24px;
            border-radius: 40px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--gray-600);
            background: white;
            border: 1px solid var(--gray-200);
        }

        .report-tab:hover {
            color: var(--primary);
            border-color: var(--primary);
        }

        .report-tab.active {
            background: var(--primary-gradient);
            color: white;
            border-color: var(--primary);
            box-shadow: var(--shadow-glow);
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

        /* Filter Card */
        .filter-card {
            background: rgba(255, 255, 255, 0.4);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 24px;
            border: 1px solid var(--glass-border);
        }

        .form-label {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 8px;
            font-size: 0.75rem;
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
        }

        .table-report {
            width: 100%;
            background: transparent;
            border-collapse: collapse;
        }

        .table-report thead th {
            background: rgba(0, 0, 0, 0.02);
            padding: 14px 12px;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--gray-800);
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .table-report tbody td {
            padding: 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
            vertical-align: middle;
            font-size: 0.85rem;
        }

        .table-report tbody tr:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Badge Styles */
        .badge-status {
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-menunggu { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .badge-disetujui { background: rgba(59, 130, 246, 0.15); color: var(--info); }
        .badge-dipinjam { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-selesai { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-ditolak { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .badge-aktif { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-nonaktif { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        /* Quick Generate */
        .quick-generate {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            padding: 28px;
            margin-top: 28px;
        }

        .quick-generate-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }
        .empty-state i {
            font-size: 2.5rem;
            color: var(--gray-300);
            margin-bottom: 12px;
        }
        .empty-state p {
            color: var(--gray-600);
            font-size: 0.85rem;
            margin-bottom: 0;
        }

        /* Print Modal */
        .print-modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }
        .print-filter-group {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 20px;
        }
        .print-preview {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-top: 20px;
            max-height: 400px;
            overflow-y: auto;
        }
        .group-list {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            padding: 8px;
        }
        .group-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-bottom: 1px solid var(--gray-200);
            cursor: pointer;
            transition: var(--transition);
        }
        .group-item:hover {
            background: var(--primary-soft);
        }
        .group-item.selected {
            background: var(--primary-gradient);
            color: white;
        }
        .group-item.selected .text-muted {
            color: rgba(255,255,255,0.7) !important;
        }
        .group-item:last-child {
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

        /* Print Styles */
        @media print {
            .sidebar, .top-bar, .stats-grid, .report-tabs, .filter-card, .quick-generate, .footer, .btn, .action-buttons, .no-print {
                display: none !important;
            }
            .main-content {
                margin: 0 !important;
                padding: 0 !important;
            }
            .content-card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                margin-bottom: 20px !important;
            }
            .table-report {
                font-size: 10pt !important;
            }
            body {
                background: white !important;
            }
            .print-only-header {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
            }
            .group-header {
                background: #f5f5f5;
                page-break-after: avoid;
            }
        }

        .print-only-header {
            display: none;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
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
            .quick-actions { width: 100%; flex-direction: column; }
            .quick-actions button, .quick-actions a { width: 100%; justify-content: center; }
            .stats-grid { grid-template-columns: 1fr; }
            .card-header { flex-direction: column; align-items: flex-start; padding: 18px 20px; }
            .card-body { padding: 20px; }
            .report-tabs { flex-direction: column; }
            .report-tab { text-align: center; width: 100%; }
            .filter-card .row { flex-direction: column; }
            .quick-generate .row { flex-direction: column; gap: 12px; }
            .quick-generate .btn { width: 100%; }
        }
        @media (max-width: 576px) {
            .page-title h1 { font-size: 1.4rem; }
            .table-report thead th, .table-report tbody td { padding: 8px; font-size: 0.75rem; }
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
            <div class="nav-item"><a href="<?= base_url('admin/activities') ?>" class="nav-link" data-tooltip="Log Aktivitas"><i class="fas fa-history"></i><span>Log Aktivitas</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/laporan') ?>" class="nav-link active" data-tooltip="Laporan"><i class="fas fa-chart-bar"></i><span>Laporan</span></a></div>
            
            <div class="nav-item"><a href="<?= base_url('logout') ?>" class="logout-btn" id="btnLogout" data-tooltip="Logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1>Laporan</h1>
                <p>Kelola dan export laporan sistem peminjaman alat ✨</p>
            </div>
            
            <div class="quick-actions">
                <button class="btn-outline-secondary" id="refreshBtn"><i class="fas fa-sync-alt me-2"></i> Refresh</button>
                <button class="btn-primary-custom" id="printLaporanBtn"><i class="fas fa-print me-2"></i> Cetak Laporan</button>
            </div>
        </div>
        
        <!-- Stats Overview -->
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-hand-holding"></i></div><div class="stat-number"><?= number_format($stats['total_peminjaman'] ?? 0) ?></div><div class="stat-label">Total Peminjaman</div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-undo-alt"></i></div><div class="stat-number"><?= number_format($stats['total_pengembalian'] ?? 0) ?></div><div class="stat-label">Total Pengembalian</div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-tools"></i></div><div class="stat-number"><?= number_format($stats['total_alat'] ?? 0) ?></div><div class="stat-label">Total Alat</div></div>
            <div class="stat-card"><div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div><div class="stat-number">Rp <?= number_format($stats['total_denda'] ?? 0, 0, ',', '.') ?></div><div class="stat-label">Total Pendapatan Denda</div></div>
        </div>
        
        <!-- Report Tabs -->
        <div class="report-tabs">
            <div class="report-tab active" data-tab="peminjaman"><i class="fas fa-hand-holding me-2"></i>Laporan Peminjaman</div>
            <div class="report-tab" data-tab="alat"><i class="fas fa-tools me-2"></i>Laporan Alat</div>
            <div class="report-tab" data-tab="user"><i class="fas fa-users me-2"></i>Laporan User</div>
        </div>
        
        <!-- Laporan Peminjaman -->
        <div class="content-card" id="laporan-peminjaman">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-hand-holding"></i> Laporan Peminjaman</h3><div class="d-flex gap-2"><button class="btn-outline-primary-custom btn-sm" onclick="filterPeminjaman()"><i class="fas fa-filter me-1"></i>Filter</button><button class="btn-outline-primary-custom btn-sm" onclick="openPrintModal('peminjaman')"><i class="fas fa-print me-1"></i>Print</button><a href="<?= base_url('admin/laporan/exportPDFPeminjaman') ?>" class="btn-primary-custom btn-sm" target="_blank"><i class="fas fa-file-pdf me-1"></i>PDF</a></div></div>
            <div class="card-body">
                <div class="filter-card"><div class="row"><div class="col-md-3"><div class="mb-2"><label class="form-label">Periode</label><select class="form-select" id="filterPeriode"><option value="bulan_ini" selected>Bulan Ini</option><option value="bulan_lalu">Bulan Lalu</option><option value="minggu_ini">Minggu Ini</option><option value="minggu_lalu">Minggu Lalu</option><option value="tahun_ini">Tahun Ini</option><option value="custom">Custom</option></select></div></div><div class="col-md-3"><div class="mb-2"><label class="form-label">Tanggal Mulai</label><input type="date" class="form-control" id="tglMulai" value="<?= $selected_tgl_mulai ?? date('Y-m-01') ?>"></div></div><div class="col-md-3"><div class="mb-2"><label class="form-label">Tanggal Akhir</label><input type="date" class="form-control" id="tglAkhir" value="<?= $selected_tgl_akhir ?? date('Y-m-d') ?>"></div></div><div class="col-md-3"><div class="mb-2"><label class="form-label">Status</label><select class="form-select" id="filterStatus"><option value="">Semua</option><option value="menunggu">Menunggu</option><option value="disetujui">Disetujui</option><option value="dipinjam">Dipinjam</option><option value="ditolak">Ditolak</option><option value="selesai">Selesai</option></select></div></div></div></div>
                <div class="table-responsive"><table class="table-report" id="tablePeminjaman" width="100%"><thead><tr><th>ID</th><th>Peminjam</th><th>Tanggal Pinjam</th><th>Tanggal Kembali</th><th>Jumlah Alat</th><th>Status</th><th>Aksi</th></tr></thead><tbody><tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fas fa-spinner fa-spin"></i><p>Memuat data...</p></div></td></tbody></table></div>
            </div>
        </div>
        
        <!-- Laporan Alat -->
        <div class="content-card" id="laporan-alat" style="display: none;">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-tools"></i> Laporan Inventaris Alat</h3><div class="d-flex gap-2"><button class="btn-outline-primary-custom btn-sm" onclick="filterAlat()"><i class="fas fa-filter me-1"></i>Filter</button><button class="btn-outline-primary-custom btn-sm" onclick="openPrintModal('alat')"><i class="fas fa-print me-1"></i>Print</button><button class="btn-primary-custom btn-sm" onclick="exportPDFAlat()"><i class="fas fa-file-pdf me-1"></i>PDF</button></div></div>
            <div class="card-body">
                <div class="filter-card"><div class="row"><div class="col-md-6"><div class="mb-2"><label class="form-label">Kategori</label><select class="form-select" id="filterKategori"><option value="">Semua Kategori</option><?php foreach ($kategori as $kat): ?><option value="<?= $kat['id_kategori'] ?>"><?= $kat['nama_kategori'] ?></option><?php endforeach; ?></select></div></div><div class="col-md-6"><div class="mb-2"><label class="form-label">Kondisi</label><select class="form-select" id="filterKondisi"><option value="">Semua Kondisi</option><option value="Baik">Baik</option><option value="rusak_ringan">Rusak Ringan</option><option value="rusak_berat">Rusak Berat</option><option value="hilang">Hilang</option></select></div></div></div></div>
                <div class="table-responsive"><table class="table-report" id="tableAlat" width="100%"><thead><tr><th>Kode</th><th>Nama Alat</th><th>Kategori</th><th>Stok Tersedia</th><th>Kondisi</th><th>Harga</th><th>Total Nilai</th></tr></thead><tbody><tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fas fa-spinner fa-spin"></i><p>Memuat data...</p></div></td></tbody></table></div>
            </div>
        </div>
        
        <!-- Laporan User -->
        <div class="content-card" id="laporan-user" style="display: none;">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-users"></i> Laporan Aktivitas User</h3><div class="d-flex gap-2"><button class="btn-outline-primary-custom btn-sm" onclick="filterUser()"><i class="fas fa-filter me-1"></i>Filter</button><button class="btn-outline-primary-custom btn-sm" onclick="openPrintModal('user')"><i class="fas fa-print me-1"></i>Print</button><button class="btn-primary-custom btn-sm" onclick="exportPDFUser()"><i class="fas fa-file-pdf me-1"></i>PDF</button></div></div>
            <div class="card-body">
                <div class="filter-card"><div class="row"><div class="col-md-6"><div class="mb-2"><label class="form-label">Role</label><select class="form-select" id="filterRole"><option value="">Semua Role</option><?php foreach ($roles as $role): ?><option value="<?= $role['id_role'] ?>"><?= $role['nama_role'] ?></option><?php endforeach; ?></select></div></div><div class="col-md-6"><div class="mb-2"><label class="form-label">Status Akun</label><select class="form-select" id="filterStatusAkun"><option value="">Semua</option><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div></div></div></div>
                <div class="table-responsive"><table class="table-report" id="tableUser" width="100%"><thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Role</th><th>Kelas</th><th>Total Pinjam</th><th>Status</th></tr></thead><tbody><tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fas fa-spinner fa-spin"></i><p>Memuat data...</p></div></td></tbody></table></div>
            </div>
        </div>
        
        <!-- Quick Generate Laporan -->
        <div class="quick-generate">
            <h4 class="quick-generate-title"><i class="fas fa-bolt me-2" style="color: var(--warning);"></i> Generate Laporan Cepat</h4>
            <div class="row align-items-end">
                <div class="col-md-3"><div class="mb-3"><label class="form-label">Periode</label><select class="form-select" id="quickPeriode"><option value="hari_ini">Hari Ini</option><option value="kemarin">Kemarin</option><option value="minggu_ini">Minggu Ini</option><option value="minggu_lalu">Minggu Lalu</option><option value="bulan_ini" selected>Bulan Ini</option><option value="bulan_lalu">Bulan Lalu</option><option value="tahun_ini">Tahun Ini</option></select></div></div>
                <div class="col-md-3"><div class="mb-3"><label class="form-label">Tanggal Mulai</label><input type="date" class="form-control" id="quickTglMulai" value="<?= date('Y-m-01') ?>"></div></div>
                <div class="col-md-3"><div class="mb-3"><label class="form-label">Tanggal Akhir</label><input type="date" class="form-control" id="quickTglAkhir" value="<?= date('Y-m-d') ?>"></div></div>
                <div class="col-md-3"><button class="btn-primary-custom w-100" id="btnGenerate"><i class="fas fa-play me-2"></i>Generate</button></div>
            </div>
            <div id="quickResult" style="display: none; margin-top: 24px;"><hr><div class="row"><div class="col-md-4"><div class="stat-card p-3"><div class="stat-number" id="quickTotalPinjam">0</div><div class="stat-label">Total Peminjaman</div></div></div><div class="col-md-4"><div class="stat-card p-3"><div class="stat-number" id="quickTotalKembali">0</div><div class="stat-label">Total Pengembalian</div></div></div><div class="col-md-4"><div class="stat-card p-3"><div class="stat-number" id="quickTotalDenda">Rp 0</div><div class="stat-label">Total Denda</div></div></div></div></div>
        </div>
        
        <!-- Footer -->
        <div class="footer"><div class="footer-stats"><span><i class="fas fa-chart-line me-1" style="color: var(--primary);"></i> Laporan Real-time</span></div><small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small></div>
    </div>
    
    <!-- Modal Print -->
    <div class="modal fade" id="printModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-print text-primary me-2"></i> Cetak Laporan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body print-modal-body">
                    <div class="print-filter-group">
                        <h6 class="fw-bold mb-3"><i class="fas fa-filter me-2"></i>Filter Data</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Peminjam / User</label>
                                <input type="text" class="form-control" id="printFilterNama" placeholder="Cari nama...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="printFilterStatus">
                                    <option value="">Semua Status</option>
                                    <option value="menunggu">Menunggu</option>
                                    <option value="disetujui">Disetujui</option>
                                    <option value="dipinjam">Dipinjam</option>
                                    <option value="ditolak">Ditolak</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="printTglMulai">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Akhir</label>
                                <input type="date" class="form-control" id="printTglAkhir">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kategori Alat</label>
                                <select class="form-select" id="printFilterKategori">
                                    <option value="">Semua Kategori</option>
                                    <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= $kat['id_kategori'] ?>"><?= $kat['nama_kategori'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Role User</label>
                                <select class="form-select" id="printFilterRole">
                                    <option value="">Semua Role</option>
                                    <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role['id_role'] ?>"><?= $role['nama_role'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="print-filter-group">
                        <h6 class="fw-bold mb-3"><i class="fas fa-users me-2"></i>Kelompokkan Berdasarkan Nama</h6>
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex gap-3 mb-3">
                                    <label class="d-flex align-items-center gap-2"><input type="radio" name="groupBy" value="none" checked> Tanpa Kelompok</label>
                                    <label class="d-flex align-items-center gap-2"><input type="radio" name="groupBy" value="nama"> Kelompokkan per Nama</label>
                                </div>
                                <div id="namaGroupList" style="display: none;">
                                    <label class="form-label">Pilih Nama yang akan dicetak:</label>
                                    <div class="group-list" id="namaGroupCheckboxes"></div>
                                    <div class="mt-2">
                                        <button type="button" class="btn-outline-secondary btn-sm" onclick="selectAllNama()">Pilih Semua</button>
                                        <button type="button" class="btn-outline-secondary btn-sm" onclick="deselectAllNama()">Hapus Semua</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-end">
                        <button class="btn-outline-secondary" onclick="previewPrint()"><i class="fas fa-eye me-2"></i>Preview</button>
                        <button class="btn-primary-custom" onclick="doPrint()"><i class="fas fa-print me-2"></i>Cetak</button>
                    </div>
                    <div id="printPreview" class="print-preview" style="display: none;">
                        <h6 class="fw-bold mb-3"><i class="fas fa-file-alt me-2"></i>Preview Laporan</h6>
                        <div id="printPreviewContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        let currentPrintType = 'peminjaman';
        let peminjamanData = [], alatData = [], userData = [];
        
        $(document).ready(function() {
            // Sidebar functionality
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
            
            // Initialize Select2
            $('#filterKategori, #filterRole').select2({ theme: 'bootstrap-5', width: '100%', placeholder: 'Pilih...', allowClear: true });
            
            // Radio button change for grouping
            $('input[name="groupBy"]').change(function() {
                if ($(this).val() === 'nama') {
                    $('#namaGroupList').slideDown();
                    updateNamaGroupList();
                } else {
                    $('#namaGroupList').slideUp();
                }
            });
            
            $('#filterPeriode').change(function() { const periode = $(this).val(); if (periode === 'custom') { $('#tglMulai, #tglAkhir').prop('disabled', false); } else { $('#tglMulai, #tglAkhir').prop('disabled', true); setPeriodeDates(periode); } });
            $('#quickPeriode').change(function() { setQuickPeriodeDates($(this).val()); });
            $('#btnGenerate').click(generateQuickLaporan);
            $('#refreshBtn').click(() => location.reload());
            $('#printLaporanBtn').click(() => { currentPrintType = $('.report-tab.active').data('tab'); resetPrintModal(); $('#printModal').modal('show'); });
            
            $('.report-tab').click(function() { const tab = $(this).data('tab'); $('.report-tab').removeClass('active'); $(this).addClass('active'); $('.content-card').hide(); $(`#laporan-${tab}`).show(); });
            
            loadLaporanPeminjaman(); loadLaporanAlat(); loadLaporanUser();
            
            $('#btnLogout').click(function(e) { e.preventDefault(); const href = $(this).attr('href'); Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) window.location.href = href; }); });
        });
        
        function resetPrintModal() {
            $('#printFilterNama').val('');
            $('#printFilterStatus').val('');
            $('#printTglMulai').val('');
            $('#printTglAkhir').val('');
            $('#printFilterKategori').val('').trigger('change');
            $('#printFilterRole').val('').trigger('change');
            $('input[name="groupBy"][value="none"]').prop('checked', true);
            $('#namaGroupList').hide();
            $('#printPreview').hide();
        }
        
        function updateNamaGroupList() {
            let uniqueNames = [];
            if (currentPrintType === 'peminjaman') {
                uniqueNames = [...new Set(peminjamanData.map(item => item.nama_peminjam))];
            } else if (currentPrintType === 'user') {
                uniqueNames = [...new Set(userData.map(item => item.nama))];
            } else {
                $('#namaGroupCheckboxes').html('<div class="text-muted">Tidak ada data untuk dikelompokkan</div>');
                return;
            }
            
            if (uniqueNames.length === 0) {
                $('#namaGroupCheckboxes').html('<div class="text-muted">Tidak ada data untuk dikelompokkan</div>');
                return;
            }
            
            let html = '';
            uniqueNames.forEach(name => {
                html += `<label class="group-item d-flex align-items-center gap-2" style="cursor: pointer;">
                            <input type="checkbox" class="nama-checkbox" value="${escapeHtml(name)}" checked>
                            <span>${escapeHtml(name)}</span>
                            <span class="text-muted ms-auto small">(${currentPrintType === 'peminjaman' ? peminjamanData.filter(i => i.nama_peminjam === name).length : userData.filter(i => i.nama === name).length} item)</span>
                         </label>`;
            });
            $('#namaGroupCheckboxes').html(html);
            
            // Add click event to the whole label
            $('.group-item').click(function(e) {
                if (e.target.type !== 'checkbox') {
                    const checkbox = $(this).find('.nama-checkbox');
                    checkbox.prop('checked', !checkbox.prop('checked'));
                }
            });
        }
        
        function selectAllNama() { $('.nama-checkbox').prop('checked', true); }
        function deselectAllNama() { $('.nama-checkbox').prop('checked', false); }
        
        function setPeriodeDates(periode) {
            const today = new Date(); let tglMulai, tglAkhir;
            if (periode === 'minggu_ini') { const firstDay = new Date(today); firstDay.setDate(today.getDate() - today.getDay() + (today.getDay() === 0 ? -6 : 1)); const lastDay = new Date(firstDay); lastDay.setDate(firstDay.getDate() + 6); tglMulai = formatDate(firstDay); tglAkhir = formatDate(lastDay); }
            else if (periode === 'minggu_lalu') { const lastWeek = new Date(today); lastWeek.setDate(lastWeek.getDate() - 7); const firstDayLast = new Date(lastWeek); firstDayLast.setDate(lastWeek.getDate() - lastWeek.getDay() + (lastWeek.getDay() === 0 ? -6 : 1)); const lastDayLast = new Date(firstDayLast); lastDayLast.setDate(firstDayLast.getDate() + 6); tglMulai = formatDate(firstDayLast); tglAkhir = formatDate(lastDayLast); }
            else if (periode === 'bulan_ini') { tglMulai = formatDate(new Date(today.getFullYear(), today.getMonth(), 1)); tglAkhir = formatDate(new Date(today.getFullYear(), today.getMonth() + 1, 0)); }
            else if (periode === 'bulan_lalu') { tglMulai = formatDate(new Date(today.getFullYear(), today.getMonth() - 1, 1)); tglAkhir = formatDate(new Date(today.getFullYear(), today.getMonth(), 0)); }
            else if (periode === 'tahun_ini') { tglMulai = formatDate(new Date(today.getFullYear(), 0, 1)); tglAkhir = formatDate(new Date(today.getFullYear(), 11, 31)); }
            else { tglMulai = formatDate(today); tglAkhir = formatDate(today); }
            $('#tglMulai').val(tglMulai); $('#tglAkhir').val(tglAkhir);
        }
        
        function setQuickPeriodeDates(periode) {
            const today = new Date(); let tglMulai, tglAkhir;
            if (periode === 'hari_ini') { tglMulai = formatDate(today); tglAkhir = formatDate(today); }
            else if (periode === 'kemarin') { const yesterday = new Date(today); yesterday.setDate(yesterday.getDate() - 1); tglMulai = formatDate(yesterday); tglAkhir = formatDate(yesterday); }
            else if (periode === 'minggu_ini') { const firstDay = new Date(today); firstDay.setDate(today.getDate() - today.getDay() + (today.getDay() === 0 ? -6 : 1)); const lastDay = new Date(firstDay); lastDay.setDate(firstDay.getDate() + 6); tglMulai = formatDate(firstDay); tglAkhir = formatDate(lastDay); }
            else if (periode === 'minggu_lalu') { const lastWeek = new Date(today); lastWeek.setDate(lastWeek.getDate() - 7); const firstDayLast = new Date(lastWeek); firstDayLast.setDate(lastWeek.getDate() - lastWeek.getDay() + (lastWeek.getDay() === 0 ? -6 : 1)); const lastDayLast = new Date(firstDayLast); lastDayLast.setDate(firstDayLast.getDate() + 6); tglMulai = formatDate(firstDayLast); tglAkhir = formatDate(lastDayLast); }
            else if (periode === 'bulan_ini') { tglMulai = formatDate(new Date(today.getFullYear(), today.getMonth(), 1)); tglAkhir = formatDate(new Date(today.getFullYear(), today.getMonth() + 1, 0)); }
            else if (periode === 'bulan_lalu') { tglMulai = formatDate(new Date(today.getFullYear(), today.getMonth() - 1, 1)); tglAkhir = formatDate(new Date(today.getFullYear(), today.getMonth(), 0)); }
            else if (periode === 'tahun_ini') { tglMulai = formatDate(new Date(today.getFullYear(), 0, 1)); tglAkhir = formatDate(new Date(today.getFullYear(), 11, 31)); }
            $('#quickTglMulai').val(tglMulai); $('#quickTglAkhir').val(tglAkhir);
        }
        
        function formatDate(date) { const year = date.getFullYear(); const month = String(date.getMonth() + 1).padStart(2, '0'); const day = String(date.getDate()).padStart(2, '0'); return `${year}-${month}-${day}`; }
        
        function loadLaporanPeminjaman() {
            $.ajax({ url: '<?= base_url("admin/laporan/getLaporanPeminjaman") ?>', type: 'GET', data: { tgl_mulai: $('#tglMulai').val(), tgl_akhir: $('#tglAkhir').val(), status: $('#filterStatus').val() }, dataType: 'json', success: function(response) {
                if (response.success) { peminjamanData = response.data; let html = ''; if (response.data.length > 0) { response.data.forEach(function(item) { let statusClass = item.status === 'menunggu' ? 'badge-menunggu' : (item.status === 'disetujui' ? 'badge-disetujui' : (item.status === 'dipinjam' ? 'badge-dipinjam' : (item.status === 'selesai' ? 'badge-selesai' : 'badge-ditolak'))); html += `<tr><td class="text-center">#${item.id_peminjaman}</td><td><strong>${item.nama_peminjam}</strong><br><small class="text-muted">${item.kelas || '-'}</small></td><td class="text-center">${item.tanggal_pinjam_formatted}</td><td class="text-center">${item.tanggal_kembali_formatted || '-'}</td><td class="text-center">${item.total_alat || 0} unit</td><td class="text-center"><span class="badge-status ${statusClass}">${item.status_label || item.status}</span></td><td class="text-center"><a href="<?= base_url("admin/loans/detail/") ?>/${item.id_peminjaman}" class="btn-outline-primary-custom btn-sm"><i class="fas fa-eye"></i> Detail</a></td>`; }); } else { html = `<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fas fa-file-alt"></i><p>Tidak ada data peminjaman</p></div></td></tr>`; } $('#tablePeminjaman tbody').html(html); } } });
        }
        
        function loadLaporanAlat() {
            $.ajax({ url: '<?= base_url("admin/laporan/getLaporanAlat") ?>', type: 'GET', data: { kategori: $('#filterKategori').val(), kondisi: $('#filterKondisi').val() }, dataType: 'json', success: function(response) {
                if (response.success) { alatData = response.data; let html = ''; if (response.data.length > 0) { response.data.forEach(function(item) { html += `<tr><td class="text-center"><span class="badge bg-light text-dark">A${String(item.id_alat).padStart(4, '0')}</span></td><td><strong>${item.nama_alat}</strong></td><td>${item.nama_kategori || '-'}</td><td class="text-center">${item.stok} unit</td><td class="text-center"><span class="badge-status ${item.kondisi === 'Baik' ? 'badge-aktif' : 'badge-ditolak'}">${item.kondisi_label || item.kondisi}</span></td><td class="text-end">Rp ${new Intl.NumberFormat('id-ID').format(item.harga_beli)}</td><td class="text-end">Rp ${new Intl.NumberFormat('id-ID').format(item.total_nilai || 0)}</td></tr>`; }); } else { html = `<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fas fa-tools"></i><p>Tidak ada data alat</p></div></td></tr>`; } $('#tableAlat tbody').html(html); } } });
        }
        
        function loadLaporanUser() {
            $.ajax({ url: '<?= base_url("admin/laporan/getLaporanUser") ?>', type: 'GET', data: { role: $('#filterRole').val(), status_akun: $('#filterStatusAkun').val() }, dataType: 'json', success: function(response) {
                if (response.success) { userData = response.data; let html = ''; if (response.data.length > 0) { response.data.forEach(function(item, index) { let statusClass = item.status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif'; html += `<tr><td class="text-center">${index + 1}</td><td><strong>${item.nama}</strong></td><td>${item.username || '-'}</td><td>${item.nama_role || '-'}</td><td>${item.kelas || '-'}</td><td class="text-center">${item.total_peminjaman || 0}</td><td class="text-center"><span class="badge-status ${statusClass}">${item.status_label || item.status}</span></td></tr>`; }); } else { html = `<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fas fa-users"></i><p>Tidak ada data user</p></div></td></tr>`; } $('#tableUser tbody').html(html); } } });
        }
        
        function filterPeminjaman() { loadLaporanPeminjaman(); }
        function filterAlat() { loadLaporanAlat(); }
        function filterUser() { loadLaporanUser(); }
        function exportPDFAlat() { const kategori = $('#filterKategori').val(), kondisi = $('#filterKondisi').val(); let url = '<?= base_url("admin/laporan/exportPDFAlat") ?>'; let params = []; if (kategori) params.push('kategori=' + kategori); if (kondisi) params.push('kondisi=' + encodeURIComponent(kondisi)); if (params.length > 0) url += '?' + params.join('&'); window.open(url, '_blank'); }
        function exportPDFUser() { const role = $('#filterRole').val(), statusAkun = $('#filterStatusAkun').val(); let url = '<?= base_url("admin/laporan/exportPDFUser") ?>'; let params = []; if (role) params.push('role=' + role); if (statusAkun) params.push('status_akun=' + encodeURIComponent(statusAkun)); if (params.length > 0) url += '?' + params.join('&'); window.open(url, '_blank'); }
        
        function generateQuickLaporan() {
            $('#btnGenerate').html('<i class="fas fa-spinner fa-spin me-2"></i>Loading...').prop('disabled', true);
            $.ajax({ url: '<?= base_url("admin/laporan/generateLaporanCepat") ?>', type: 'POST', data: { periode: $('#quickPeriode').val(), tgl_mulai: $('#quickTglMulai').val(), tgl_akhir: $('#quickTglAkhir').val() }, dataType: 'json', success: function(response) { if (response.success) { $('#quickTotalPinjam').text(response.data.peminjaman.length); $('#quickTotalKembali').text(response.data.pengembalian.length); $('#quickTotalDenda').text('Rp ' + new Intl.NumberFormat('id-ID').format(response.data.pendapatan_denda)); $('#quickResult').slideDown(); } $('#btnGenerate').html('<i class="fas fa-play me-2"></i>Generate').prop('disabled', false); }, error: function() { $('#btnGenerate').html('<i class="fas fa-play me-2"></i>Generate').prop('disabled', false); Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal generate laporan' }); } });
        }
        
        function openPrintModal(type) {
            currentPrintType = type;
            resetPrintModal();
            $('#printModal').modal('show');
            // Update nama list when modal opens
            setTimeout(() => { updateNamaGroupList(); }, 100);
        }
        
        function getFilteredData() {
            let dataToPrint = [];
            if (currentPrintType === 'peminjaman') {
                dataToPrint = [...peminjamanData];
                const namaFilter = $('#printFilterNama').val().toLowerCase();
                const statusFilter = $('#printFilterStatus').val();
                const tglMulai = $('#printTglMulai').val();
                const tglAkhir = $('#printTglAkhir').val();
                
                dataToPrint = dataToPrint.filter(item => {
                    if (namaFilter && !item.nama_peminjam.toLowerCase().includes(namaFilter)) return false;
                    if (statusFilter && item.status !== statusFilter) return false;
                    if (tglMulai && item.tanggal_pinjam < tglMulai) return false;
                    if (tglAkhir && item.tanggal_pinjam > tglAkhir) return false;
                    return true;
                });
            } 
            else if (currentPrintType === 'alat') {
                dataToPrint = [...alatData];
                const kategoriFilter = $('#printFilterKategori').val();
                if (kategoriFilter) {
                    dataToPrint = dataToPrint.filter(item => item.id_kategori == kategoriFilter);
                }
            } 
            else if (currentPrintType === 'user') {
                dataToPrint = [...userData];
                const namaFilter = $('#printFilterNama').val().toLowerCase();
                const roleFilter = $('#printFilterRole').val();
                
                dataToPrint = dataToPrint.filter(item => {
                    if (namaFilter && !item.nama.toLowerCase().includes(namaFilter)) return false;
                    if (roleFilter && item.id_role != roleFilter) return false;
                    return true;
                });
            }
            return dataToPrint;
        }
        
        function previewPrint() {
            let dataToPrint = getFilteredData();
            let title = currentPrintType === 'peminjaman' ? 'LAPORAN DATA PEMINJAMAN' : (currentPrintType === 'alat' ? 'LAPORAN INVENTARIS ALAT' : 'LAPORAN DATA USER');
            
            const groupBy = $('input[name="groupBy"]:checked').val();
            let selectedNames = [];
            if (groupBy === 'nama') {
                $('.nama-checkbox:checked').each(function() { selectedNames.push($(this).val()); });
            }
            
            let html = `<div class="print-report">`;
            html += `<div style="text-align: center; margin-bottom: 20px;">`;
            html += `<h3 style="margin-bottom: 5px;">${title}</h3>`;
            html += `<p>Sistem Peminjaman Alat</p>`;
            html += `<p>Tanggal Cetak: ${new Date().toLocaleDateString('id-ID')} ${new Date().toLocaleTimeString('id-ID')}</p>`;
            html += `<hr>`;
            html += `</div>`;
            
            if (groupBy === 'nama' && selectedNames.length > 0) {
                // Group by selected names
                selectedNames.forEach(name => {
                    let groupData = dataToPrint.filter(item => {
                        if (currentPrintType === 'peminjaman') return item.nama_peminjam === name;
                        if (currentPrintType === 'user') return item.nama === name;
                        return false;
                    });
                    
                    if (groupData.length > 0) {
                        html += `<div style="margin-top: 30px; page-break-before: avoid;">`;
                        html += `<h4 style="background: #f0f0f0; padding: 10px; border-radius: 5px;"><i class="fas fa-user me-2"></i> ${escapeHtml(name)}</h4>`;
                        html += generateTableHtml(groupData, currentPrintType);
                        html += `<div style="text-align: right; margin-top: 10px;"><strong>Total: ${groupData.length} item</strong></div>`;
                        html += `</div>`;
                    }
                });
            } else {
                html += generateTableHtml(dataToPrint, currentPrintType);
            }
            
            html += `<div style="text-align: center; margin-top: 20px; font-size: 10px;">`;
            html += `<hr>`;
            html += `<p>&copy; ${new Date().getFullYear()} Sistem Peminjaman Alat - Laporan Resmi</p>`;
            html += `</div></div>`;
            
            $('#printPreviewContent').html(html);
            $('#printPreview').slideDown();
        }
        
        function generateTableHtml(data, type) {
            if (data.length === 0) {
                return `<div class="empty-state"><i class="fas fa-file-alt"></i><p>Tidak ada data yang sesuai dengan filter</p></div>`;
            }
            
            let html = `<table class="table table-bordered" style="width: 100%; border-collapse: collapse;">`;
            
            if (type === 'peminjaman') {
                html += `<thead><tr>
                    <th style="border: 1px solid #ddd; padding: 8px;">ID</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Peminjam</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Kelas</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Tanggal Pinjam</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Tanggal Kembali</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Jumlah Alat</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Status</th>
                </tr></thead><tbody>`;
                data.forEach(item => {
                    html += `<tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">#${item.id_peminjaman}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${escapeHtml(item.nama_peminjam)}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.kelas || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.tanggal_pinjam_formatted}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.tanggal_kembali_formatted || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.total_alat || 0} unit</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.status_label || item.status}</td>
                    </tr>`;
                });
            } 
            else if (type === 'alat') {
                html += `<thead><tr>
                    <th style="border: 1px solid #ddd; padding: 8px;">Kode</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Nama Alat</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Kategori</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Stok</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Kondisi</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Harga</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Total Nilai</th>
                </tr></thead><tbody>`;
                data.forEach(item => {
                    html += `<tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">A${String(item.id_alat).padStart(4, '0')}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${escapeHtml(item.nama_alat)}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.nama_kategori || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.stok} unit</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.kondisi_label || item.kondisi}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">Rp ${new Intl.NumberFormat('id-ID').format(item.harga_beli)}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">Rp ${new Intl.NumberFormat('id-ID').format(item.total_nilai || 0)}</td>
                    </tr>`;
                });
            } 
            else if (type === 'user') {
                html += `<thead><tr>
                    <th style="border: 1px solid #ddd; padding: 8px;">No</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Nama</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Username</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Role</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Kelas</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Total Pinjam</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Status</th>
                </tr></thead><tbody>`;
                data.forEach((item, idx) => {
                    html += `<tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">${idx + 1}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${escapeHtml(item.nama)}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.username || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.nama_role || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.kelas || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.total_peminjaman || 0}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.status_label || item.status}</td>
                    </tr>`;
                });
            }
            
            html += `<tfoot><tr><td colspan="${type === 'peminjaman' ? 7 : 7}" style="padding: 8px; text-align: right;"><strong>Total Data: ${data.length}</strong></td></tr></tfoot>`;
            html += `</tbody></table>`;
            return html;
        }
        
        function doPrint() {
            let dataToPrint = getFilteredData();
            let title = currentPrintType === 'peminjaman' ? 'LAPORAN DATA PEMINJAMAN' : (currentPrintType === 'alat' ? 'LAPORAN INVENTARIS ALAT' : 'LAPORAN DATA USER');
            
            const groupBy = $('input[name="groupBy"]:checked').val();
            let selectedNames = [];
            if (groupBy === 'nama') {
                $('.nama-checkbox:checked').each(function() { selectedNames.push($(this).val()); });
            }
            
            let printContent = `<!DOCTYPE html>
            <html>
            <head>
                <title>${title}</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    .header { text-align: center; margin-bottom: 20px; }
                    .header h2 { margin-bottom: 5px; }
                    .header p { margin: 3px 0; color: #666; }
                    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f2f2f2; }
                    .group-header { background-color: #e8f4f8; margin-top: 30px; page-break-after: avoid; }
                    .footer { text-align: center; margin-top: 20px; font-size: 10px; color: #666; }
                    @media print {
                        body { margin: 0; padding: 10px; }
                        .group-header { page-break-inside: avoid; }
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <h2>${title}</h2>
                    <p>Sistem Peminjaman Alat</p>
                    <p>Tanggal Cetak: ${new Date().toLocaleDateString('id-ID')} ${new Date().toLocaleTimeString('id-ID')}</p>
                    <hr>
                </div>`;
            
            if (groupBy === 'nama' && selectedNames.length > 0) {
                selectedNames.forEach(name => {
                    let groupData = dataToPrint.filter(item => {
                        if (currentPrintType === 'peminjaman') return item.nama_peminjam === name;
                        if (currentPrintType === 'user') return item.nama === name;
                        return false;
                    });
                    
                    if (groupData.length > 0) {
                        printContent += `<div class="group-header">`;
                        printContent += `<h3 style="background: #f0f0f0; padding: 10px; border-radius: 5px;">📋 ${escapeHtml(name)}</h3>`;
                        printContent += generateTableHtmlForPrint(groupData, currentPrintType);
                        printContent += `<div style="text-align: right; margin-top: 5px;"><strong>Total: ${groupData.length} item</strong></div>`;
                        printContent += `</div>`;
                    }
                });
            } else {
                printContent += generateTableHtmlForPrint(dataToPrint, currentPrintType);
            }
            
            printContent += `
                <div class="footer">
                    <hr>
                    <p>&copy; ${new Date().getFullYear()} Sistem Peminjaman Alat - Laporan Resmi</p>
                </div>
                <script>
                    window.onload = function() { window.print(); setTimeout(function() { window.close(); }, 500); };
                <\/script>
            </body>
            </html>`;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(printContent);
            printWindow.document.close();
        }
        
        function generateTableHtmlForPrint(data, type) {
            if (data.length === 0) {
                return `<div style="text-align: center; padding: 20px;">Tidak ada data yang sesuai dengan filter</div>`;
            }
            
            let html = `<table style="width: 100%; border-collapse: collapse;">`;
            
            if (type === 'peminjaman') {
                html += `<thead><tr>
                    <th style="border: 1px solid #ddd; padding: 8px;">ID</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Peminjam</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Kelas</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Tgl Pinjam</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Tgl Kembali</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Jumlah</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Status</th>
                </tr></thead><tbody>`;
                data.forEach(item => {
                    html += `<tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">#${item.id_peminjaman}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${escapeHtml(item.nama_peminjam)}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.kelas || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.tanggal_pinjam_formatted}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.tanggal_kembali_formatted || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.total_alat || 0} unit</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.status_label || item.status}</td>
                    </tr>`;
                });
            } 
            else if (type === 'alat') {
                html += `<thead><tr>
                    <th style="border: 1px solid #ddd; padding: 8px;">Kode</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Nama Alat</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Kategori</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Stok</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Kondisi</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Harga</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Total Nilai</th>
                </tr></thead><tbody>`;
                data.forEach(item => {
                    html += `<tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">A${String(item.id_alat).padStart(4, '0')}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${escapeHtml(item.nama_alat)}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.nama_kategori || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.stok} unit</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.kondisi_label || item.kondisi}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">Rp ${new Intl.NumberFormat('id-ID').format(item.harga_beli)}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">Rp ${new Intl.NumberFormat('id-ID').format(item.total_nilai || 0)}</td>
                    </tr>`;
                });
            } 
            else if (type === 'user') {
                html += `<thead><tr>
                    <th style="border: 1px solid #ddd; padding: 8px;">No</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Nama</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Username</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Role</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Kelas</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Total Pinjam</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Status</th>
                </tr></thead><tbody>`;
                data.forEach((item, idx) => {
                    html += `<tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">${idx + 1}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${escapeHtml(item.nama)}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.username || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.nama_role || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.kelas || '-'}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.total_peminjaman || 0}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">${item.status_label || item.status}</td>
                    </tr>`;
                });
            }
            
            html += `<tfoot><tr><td colspan="${type === 'peminjaman' ? 7 : 7}" style="padding: 8px; text-align: right;"><strong>Total: ${data.length} item</strong></td></tr></tfoot>`;
            html += `</tbody></table>`;
            return html;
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