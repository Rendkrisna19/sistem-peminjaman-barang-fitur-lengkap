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

        * { margin: 0; padding: 0; box-sizing: border-box; }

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
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--gray-100); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }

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
        .mobile-menu-toggle:hover { background: var(--white); transform: scale(1.02); }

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
        .sidebar-overlay.show { display: block; }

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
        .sidebar.collapsed { width: 80px; }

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
        .user-info { overflow: hidden; transition: var(--transition); }
        .sidebar.collapsed .user-info { display: none; }
        .user-info h3 { font-size: 0.95rem; font-weight: 700; color: var(--dark); margin-bottom: 3px; white-space: nowrap; }
        .user-info p { font-size: 0.7rem; color: var(--primary); margin: 0; white-space: nowrap; font-weight: 600; }

        /* Navigation */
        .sidebar-nav { padding: 24px 14px; flex: 1; overflow-y: auto; }
        .nav-item { margin-bottom: 6px; }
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
        .nav-link:hover { background: rgba(67, 97, 238, 0.1); color: var(--primary); transform: translateX(4px); }
        .nav-link.active { background: var(--primary-gradient); color: white; box-shadow: var(--shadow-glow); }
        .nav-link i { width: 22px; font-size: 1.1rem; text-align: center; }
        .sidebar.collapsed .nav-link { padding: 12px; justify-content: center; }
        .sidebar.collapsed .nav-link i { margin-right: 0; }
        .sidebar.collapsed .nav-link span { display: none; }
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
        .sidebar-footer { padding: 20px 16px; border-top: 1px solid rgba(0, 0, 0, 0.06); }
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
        .logout-btn:hover { background: var(--danger); color: white; transform: translateY(-2px); }
        .sidebar.collapsed .logout-btn span { display: none; }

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
        .sidebar-toggle:hover { background: var(--primary); color: white; transform: scale(1.05); }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 28px 32px;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }
        .main-content.expanded { margin-left: 80px; }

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
        .page-title p { color: var(--gray-600); font-size: 0.85rem; margin: 0; }

        .quick-actions { display: flex; gap: 12px; flex-wrap: wrap; }

        /* Buttons */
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
        .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: var(--shadow-glow); color: white; }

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
        .btn-outline-secondary:hover { background: var(--primary); border-color: var(--primary); color: white; }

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
        .btn-success-custom:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(6, 214, 160, 0.4); }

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
        .btn-danger-custom:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(239, 71, 111, 0.4); }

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
        .stat-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); border-color: rgba(67, 97, 238, 0.3); }
        .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; }
        .stat-card.total::before { background: var(--primary); }
        .stat-card.penalty::before { background: var(--danger); }
        .stat-card.ontime::before { background: var(--success); }
        .stat-card.late::before { background: var(--warning); }

        .stat-icon { width: 52px; height: 52px; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 16px; }
        .stat-card.total .stat-icon { background: rgba(67, 97, 238, 0.15); color: var(--primary); }
        .stat-card.penalty .stat-icon { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .stat-card.ontime .stat-icon { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .stat-card.late .stat-icon { background: rgba(255, 183, 3, 0.15); color: var(--warning); }

        .stat-number { font-size: 2.2rem; font-weight: 800; margin-bottom: 5px; line-height: 1.1; }
        .stat-card.total .stat-number { color: var(--primary); }
        .stat-card.penalty .stat-number { color: var(--danger); }
        .stat-card.ontime .stat-number { color: var(--success); }
        .stat-card.late .stat-number { color: var(--warning); }
        .stat-label { color: var(--gray-600); font-size: 0.85rem; margin: 0; font-weight: 500; }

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
        .card-title { font-size: 1.1rem; font-weight: 700; color: var(--dark); margin: 0; display: flex; align-items: center; gap: 10px; }
        .card-title i { color: var(--primary); }
        .card-body { padding: 28px; }

        /* Filter Section */
        .filter-section { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
        .filter-btn {
            padding: 8px 18px;
            border-radius: 40px;
            border: 1px solid var(--gray-200);
            background: white;
            color: var(--gray-600);
            font-size: 0.8rem;
            transition: var(--transition);
            cursor: pointer;
            font-weight: 500;
        }
        .filter-btn:hover { border-color: var(--primary); background: var(--primary-soft); color: var(--primary); }
        .filter-btn.active { border-color: var(--primary); background: var(--primary); color: white; }
        .filter-btn i { margin-right: 6px; }

        /* Advanced Filter */
        .advanced-filter {
            background: rgba(255, 255, 255, 0.4);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 20px;
            border: 1px solid var(--glass-border);
        }
        .filter-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px; }
        .filter-group { display: flex; flex-direction: column; gap: 6px; }
        .filter-group label { font-size: 0.75rem; font-weight: 600; color: var(--gray-700); }
        .filter-group select, .filter-group input {
            padding: 10px 14px;
            border: 1px solid var(--gray-200);
            border-radius: 40px;
            font-size: 0.85rem;
            background: white;
        }
        .filter-group select:focus, .filter-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }
        .filter-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 15px; }

        /* Month Selector */
        .month-selector { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; margin-bottom: 20px; }
        .month-selector select { width: 200px; border-radius: 40px; padding: 8px 16px; border: 1px solid var(--gray-200); }

        /* Table Styles */
        .table-container { overflow-x: auto; }
        .dataTable { width: 100% !important; }
        .dataTable thead th { background: rgba(0, 0, 0, 0.02); color: var(--gray-700); font-weight: 700; font-size: 0.8rem; padding: 14px 12px; border-bottom: 1px solid rgba(0, 0, 0, 0.05); }
        .dataTable tbody td { padding: 14px 12px; vertical-align: middle; font-size: 0.85rem; border-bottom: 1px solid rgba(0, 0, 0, 0.04); }
        .dataTable tbody tr:hover { background: rgba(255, 255, 255, 0.5); }

        /* Badges */
        .status-badge { padding: 5px 14px; border-radius: 40px; font-size: 0.7rem; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }
        .badge-selesai { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-tepat-waktu { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-terlambat { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .badge-lunas { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-belum-lunas { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .badge-sebagian { background: rgba(59, 130, 246, 0.15); color: var(--info); }

        /* Action Buttons */
        .action-buttons { display: flex; gap: 6px; flex-wrap: wrap; }
        .action-btn {
            padding: 6px 12px;
            border-radius: 10px;
            border: none;
            font-weight: 500;
            font-size: 0.7rem;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-decoration: none;
        }
        .action-btn:hover { transform: translateY(-2px); box-shadow: var(--shadow-sm); }
        .btn-detail { background: rgba(100, 116, 139, 0.15); color: var(--gray-600); }
        .btn-detail:hover { background: var(--gray-600); color: white; }
        .btn-edit { background: rgba(59, 130, 246, 0.15); color: var(--info); }
        .btn-edit:hover { background: var(--info); color: white; }
        .btn-print { background: rgba(67, 97, 238, 0.15); color: var(--primary); }
        .btn-print:hover { background: var(--primary); color: white; }
        .btn-pay { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .btn-pay:hover { background: var(--success); color: white; }
        .btn-history { background: rgba(59, 130, 246, 0.15); color: var(--info); }
        .btn-history:hover { background: var(--info); color: white; }
        .btn-delete { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .btn-delete:hover { background: var(--danger); color: white; }

        /* Modal */
        .modal-content {
            border: none;
            border-radius: 28px;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
        }
        .modal-header { border-bottom: 1px solid rgba(0, 0, 0, 0.05); padding: 22px 26px; }
        .modal-header h5 { font-weight: 700; color: var(--dark); }
        .modal-body { padding: 26px; max-height: 70vh; overflow-y: auto; }
        .modal-footer { border-top: 1px solid rgba(0, 0, 0, 0.05); padding: 20px 26px; }

        .payment-summary {
            background: rgba(67, 97, 238, 0.1);
            border-radius: 20px;
            padding: 18px;
            margin-bottom: 18px;
        }
        .payment-history-item {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 16px;
            padding: 14px;
            margin-bottom: 12px;
        }

        /* Alert */
        .alert-custom { border-radius: 20px; border: none; padding: 16px 22px; margin-bottom: 28px; }
        .alert-success { background: rgba(6, 214, 160, 0.15); color: var(--success); border-left: 4px solid var(--success); }
        .alert-danger { background: rgba(239, 71, 111, 0.15); color: var(--danger); border-left: 4px solid var(--danger); }
        .alert-warning { background: rgba(255, 183, 3, 0.15); color: var(--warning); border-left: 4px solid var(--warning); }

        /* Empty State */
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 3rem; color: var(--gray-300); margin-bottom: 16px; }
        .empty-state h4 { color: var(--dark); font-weight: 700; margin-bottom: 8px; }

        /* Footer */
        .footer {
            margin-top: 35px;
            padding-top: 22px;
            border-top: 1px solid rgba(0, 0, 0, 0.06);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.75rem;
        }
        .footer-stats { display: flex; justify-content: center; gap: 28px; margin-bottom: 10px; flex-wrap: wrap; }

        /* Loading */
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
        @media (max-width: 1200px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content, .main-content.expanded { margin-left: 0; padding: 20px; }
            .mobile-menu-toggle { display: flex; }
            .sidebar-toggle { display: none; }
        }
        @media (max-width: 768px) {
            .main-content { padding: 16px; }
            .top-bar { margin-top: 65px; flex-direction: column; align-items: flex-start; padding: 16px 20px; }
            .stats-grid { grid-template-columns: 1fr; }
            .quick-actions { width: 100%; }
            .quick-actions a, .quick-actions button { flex: 1; text-align: center; justify-content: center; }
            .card-header { flex-direction: column; align-items: flex-start; padding: 18px 20px; }
            .card-body { padding: 20px; }
            .filter-section { flex-direction: column; }
            .filter-btn { width: 100%; text-align: center; }
            .filter-row { grid-template-columns: 1fr; }
            .footer-stats { flex-direction: column; gap: 8px; }
        }
        @media (max-width: 576px) { .page-title h1 { font-size: 1.4rem; } }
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
        <div class="nav-item"><a href="<?= base_url('admin/returns') ?>" class="nav-link active" data-tooltip="Pengembalian"><i class="fas fa-undo-alt"></i><span>Pengembalian</span></a></div>
        <div class="nav-item"><a href="<?= base_url('admin/activities') ?>" class="nav-link" data-tooltip="Log Aktivitas"><i class="fas fa-history"></i><span>Log Aktivitas</span></a></div>
        <div class="nav-item"><a href="<?= base_url('admin/laporan') ?>" class="nav-link" data-tooltip="Laporan"><i class="fas fa-chart-bar"></i><span>Laporan</span></a></div>
        
        <div class="nav-item"><a href="<?= base_url('logout') ?>" class="logout-btn" id="btnLogout" data-tooltip="Logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></div>
    </div>
</div>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="page-title">
            <h1>Manajemen Pengembalian</h1>
            <p>Kelola semua proses pengembalian alat dalam sistem ✨</p>
        </div>
        <div class="quick-actions">
            <a href="<?= base_url('admin/returns/create') ?>" class="btn-primary-custom"><i class="fas fa-plus me-2"></i> Tambah Pengembalian</a>
            <button onclick="exportToExcel()" class="btn-success-custom"><i class="fas fa-file-excel me-2"></i> Export Excel</button>
            <button onclick="exportToPDF()" class="btn-danger-custom"><i class="fas fa-file-pdf me-2"></i> Export PDF</button>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-custom alert-dismissible fade show"><i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-custom alert-dismissible fade show"><i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <!-- Stats Overview -->
    <?php 
    $completed_returns = $returns ?? [];
    $totalReturns = count($completed_returns);
    $totalPenalty = array_sum(array_column($completed_returns, 'total_denda'));
    $ontimeReturns = count(array_filter($completed_returns, function($r) { return ($r['total_denda'] ?? 0) == 0; }));
    $lateReturns = $totalReturns - $ontimeReturns;
    $totalPaid = array_sum(array_column($completed_returns, 'total_dibayar'));
    $unpaidPenalty = $totalPenalty - $totalPaid;
    ?>
    
    <div class="stats-grid">
        <div class="stat-card total"><div class="stat-icon"><i class="fas fa-undo-alt"></i></div><div class="stat-number"><?= $totalReturns ?></div><div class="stat-label">Total Pengembalian</div></div>
        <div class="stat-card penalty"><div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div><div class="stat-number">Rp <?= number_format($totalPenalty, 0, ',', '.') ?></div><div class="stat-label">Total Denda</div></div>
        <div class="stat-card ontime"><div class="stat-icon"><i class="fas fa-check-circle"></i></div><div class="stat-number"><?= $ontimeReturns ?></div><div class="stat-label">Tepat Waktu</div></div>
        <div class="stat-card late"><div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div><div class="stat-number"><?= $lateReturns ?></div><div class="stat-label">Terlambat</div></div>
    </div>

    <!-- Month Selector & Quick Filter -->
    <div class="content-card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-filter"></i> Filter Data</h3>
            <button onclick="toggleAdvancedFilter()" class="btn-outline-secondary"><i class="fas fa-sliders-h me-2"></i> Filter Lanjutan</button>
        </div>
        <div class="card-body">
            <div class="month-selector">
                <strong><i class="fas fa-calendar-alt me-1"></i> Filter Bulan:</strong>
                <select class="form-select" id="monthFilter" onchange="filterByMonth()">
                    <option value="">Semua Bulan</option>
                    <?php foreach ($months as $monthItem): 
                        $monthName = date('F Y', strtotime($monthItem['bulan'] . '-01'));
                        $isSelected = ($monthFilter == $monthItem['bulan']) ? 'selected' : '';
                    ?>
                    <option value="<?= $monthItem['bulan'] ?>" <?= $isSelected ?>><?= $monthName ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if ($monthFilter): ?>
                    <span class="text-muted">Menampilkan data untuk <?= date('F Y', strtotime($monthFilter . '-01')) ?></span>
                <?php else: ?>
                    <span class="text-muted">Menampilkan semua data</span>
                <?php endif; ?>
            </div>

            <div class="filter-section">
                <button class="filter-btn active" onclick="applyQuickFilter('all')"><i class="fas fa-list"></i> Semua</button>
                <button class="filter-btn" onclick="applyQuickFilter('ontime')"><i class="fas fa-check-circle"></i> Tepat Waktu</button>
                <button class="filter-btn" onclick="applyQuickFilter('late')"><i class="fas fa-exclamation-triangle"></i> Terlambat</button>
                <button class="filter-btn" onclick="applyQuickFilter('with-penalty')"><i class="fas fa-money-bill-wave"></i> Ada Denda</button>
                <button class="filter-btn" onclick="applyQuickFilter('paid')"><i class="fas fa-check-double"></i> Lunas</button>
                <button class="filter-btn" onclick="applyQuickFilter('unpaid')"><i class="fas fa-clock"></i> Belum Lunas</button>
                <button class="filter-btn" onclick="applyQuickFilter('partial')"><i class="fas fa-chart-line"></i> Sebagian</button>
            </div>

            <div id="advancedFilterPanel" class="advanced-filter" style="display: none;">
                <div class="filter-row">
                    <div class="filter-group"><label><i class="fas fa-user me-1"></i> Nama Peminjam</label><input type="text" id="filterPeminjam" class="form-control" placeholder="Cari nama peminjam..."></div>
                    <div class="filter-group"><label><i class="fas fa-tools me-1"></i> Nama Alat</label><input type="text" id="filterAlat" class="form-control" placeholder="Cari nama alat..."></div>
                    <div class="filter-group"><label><i class="fas fa-tag me-1"></i> Kategori</label><input type="text" id="filterKategori" class="form-control" placeholder="Cari kategori..."></div>
                </div>
                <div class="filter-row">
                    <div class="filter-group"><label><i class="fas fa-calendar-alt me-1"></i> Rentang Tanggal Dikembalikan</label><input type="text" id="filterTanggal" class="form-control" placeholder="Pilih rentang tanggal"></div>
                    <div class="filter-group"><label><i class="fas fa-money-bill me-1"></i> Jumlah Denda</label><select id="filterDenda" class="form-control"><option value="">Semua</option><option value="0">Tanpa Denda</option><option value="1-50000">Rp 1 - 50.000</option><option value="50001-100000">Rp 50.001 - 100.000</option><option value="100001-200000">Rp 100.001 - 200.000</option><option value="200000+">> Rp 200.000</option></select></div>
                    <div class="filter-group"><label><i class="fas fa-boxes me-1"></i> Status Barang</label><select id="filterKondisi" class="form-control"><option value="">Semua</option><option value="baik">Semua Baik</option><option value="rusak">Ada Kerusakan</option><option value="hilang">Ada Hilang</option></select></div>
                </div>
                <div class="filter-actions">
                    <button onclick="applyAdvancedFilters()" class="btn-primary-custom"><i class="fas fa-search me-2"></i> Terapkan Filter</button>
                    <button onclick="resetAdvancedFilters()" class="btn-outline-secondary"><i class="fas fa-undo me-2"></i> Reset</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Returns DataTable -->
    <div class="content-card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-table"></i> Daftar Pengembalian</h3>
            <div>
                <button onclick="printTable()" class="btn-outline-secondary"><i class="fas fa-print me-2"></i> Print</button>
                <button onclick="resetAllFilters()" class="btn-outline-secondary"><i class="fas fa-undo me-2"></i> Reset Filter</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table id="returnsTable" class="table table-hover">
                    <thead>
                        <tr><th>ID</th><th>Peminjam</th><th>Alat</th><th>Tanggal Pinjam</th><th>Jatuh Tempo</th><th>Tanggal Kembali</th><th>Telat (hari)</th><th>Denda</th><th>Status Denda</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($completed_returns as $return): 
                            $hasPenalty = ($return['total_denda'] ?? 0) > 0;
                            $status_pembayaran = $return['status_pembayaran'] ?? 'belum_dibayar';
                            $total_dibayar = $return['total_dibayar'] ?? 0;
                            $jatuhTempo = new DateTime($return['tanggal_kembali']);
                            $tanggalDikembalikan = new DateTime($return['tanggal_dikembalikan']);
                            $lateDays = $tanggalDikembalikan > $jatuhTempo ? $jatuhTempo->diff($tanggalDikembalikan)->days : 0;
                            
                            if (!$hasPenalty) {
                                $paymentBadge = '<span class="status-badge badge-tepat-waktu"><i class="fas fa-check-circle"></i> Tepat Waktu</span>';
                            } elseif ($status_pembayaran == 'lunas') {
                                $paymentBadge = '<span class="status-badge badge-lunas"><i class="fas fa-check-double"></i> Lunas</span>';
                            } elseif ($status_pembayaran == 'sebagian') {
                                $paymentBadge = '<span class="status-badge badge-sebagian"><i class="fas fa-chart-line"></i> Sebagian</span>';
                            } else {
                                $paymentBadge = '<span class="status-badge badge-belum-lunas"><i class="fas fa-clock"></i> Belum Lunas</span>';
                            }
                            
                            $hasDamage = false; $hasLost = false;
                            if (!empty($return['detail_pengembalian'])) {
                                foreach ($return['detail_pengembalian'] as $detail) {
                                    $kondisi = $detail['kondisi_kembali'] ?? $detail['kondisi'] ?? 'Baik';
                                    if ($kondisi == 'rusak_ringan' || $kondisi == 'rusak_berat') $hasDamage = true;
                                    if ($kondisi == 'hilang') $hasLost = true;
                                }
                            }
                        ?>
                        <tr data-id="<?= $return['id_pengembalian'] ?>"
                            data-peminjam="<?= strtolower($return['nama_peminjam']) ?>"
                            data-alat="<?= strtolower($return['nama_alat'] ?? ($return['detail_pengembalian'][0]['nama_alat'] ?? '')) ?>"
                            data-kategori="<?= strtolower($return['nama_kategori'] ?? '') ?>"
                            data-tanggal="<?= $return['tanggal_dikembalikan'] ?>"
                            data-denda="<?= $return['total_denda'] ?? 0 ?>"
                            data-status="<?= $status_pembayaran ?>"
                            data-late="<?= $lateDays ?>"
                            data-has-damage="<?= $hasDamage ? '1' : '0' ?>"
                            data-has-lost="<?= $hasLost ? '1' : '0' ?>">
                            <td>#<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?></td>
                            <td><strong><?= $return['nama_peminjam'] ?></strong><br><small class="text-muted"><?= $return['email'] ?? '-' ?></small></td>
                            <td><?= $return['nama_alat'] ?? ($return['detail_pengembalian'][0]['nama_alat'] ?? '-') ?></td>
                            <td><?= date('d/m/Y', strtotime($return['tanggal_pinjam'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($return['tanggal_kembali'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($return['tanggal_dikembalikan'])) ?></td>
                            <td class="text-center"><?php if ($lateDays > 0): ?><span class="text-danger fw-bold"><?= $lateDays ?> hari</span><?php else: ?><span class="text-success">0 hari</span><?php endif; ?></td>
                            <td><?php if ($hasPenalty): ?><div class="fw-bold text-danger">Rp <?= number_format($return['total_denda'], 0, ',', '.') ?></div><?php if ($total_dibayar > 0): ?><small class="text-muted">Dibayar: Rp <?= number_format($total_dibayar, 0, ',', '.') ?></small><?php endif; ?><?php else: ?><span class="text-success">-</span><?php endif; ?></td>
                            <td><?= $paymentBadge ?></td>
                            <td><div class="action-buttons"><a href="<?= base_url('admin/returns/detail/' . $return['id_pengembalian']) ?>" class="action-btn btn-detail" title="Detail"><i class="fas fa-eye"></i></a><a href="<?= base_url('admin/returns/edit/' . $return['id_peminjaman']) ?>" class="action-btn btn-edit" title="Edit"><i class="fas fa-edit"></i></a><a href="<?= base_url('admin/returns/printReceipt/' . $return['id_pengembalian']) ?>" class="action-btn btn-print" title="Cetak" target="_blank"><i class="fas fa-print"></i></a><?php if ($hasPenalty && $status_pembayaran != 'lunas'): ?><a href="<?= base_url('admin/returns/pay/' . $return['id_pengembalian']) ?>" class="action-btn btn-pay" title="Bayar Denda"><i class="fas fa-money-bill-wave"></i></a><?php endif; ?><?php if ($hasPenalty && !empty($return['payment_history'])): ?><button class="action-btn btn-history" title="Riwayat Pembayaran" onclick='showPaymentHistory(<?= $return['id_pengembalian'] ?>, "<?= addslashes($return['nama_peminjam']) ?>", <?= $return['total_denda'] ?? 0 ?>, <?= $total_dibayar ?>, <?= json_encode($return['payment_history']) ?>)'><i class="fas fa-history"></i></button><?php endif; ?><button onclick="confirmDelete(<?= $return['id_pengembalian'] ?>, '<?= addslashes($return['nama_peminjam']) ?>')" class="action-btn btn-delete" title="Hapus"><i class="fas fa-trash"></i></button></div></td>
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
            <span><i class="fas fa-list me-1"></i> <span id="totalCount"><?= $totalReturns ?></span> Total</span>
            <span><i class="fas fa-check-circle me-1"></i> <?= $ontimeReturns ?> Tepat Waktu</span>
            <span><i class="fas fa-exclamation-triangle me-1"></i> <?= $lateReturns ?> Terlambat</span>
            <span><i class="fas fa-money-bill-wave me-1"></i> Rp <?= number_format($totalPenalty, 0, ',', '.') ?></span>
            <span><i class="fas fa-clock me-1"></i> Rp <?= number_format($unpaidPenalty, 0, ',', '.') ?> Belum Dibayar</span>
        </div>
        <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small>
    </div>
</div>

<!-- Modal Riwayat Pembayaran -->
<div class="modal fade" id="paymentHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title"><i class="fas fa-history me-2"></i> Riwayat Pembayaran Denda</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body" id="paymentHistoryContent"></div>
            <div class="modal-footer"><button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">Tutup</button><button type="button" class="btn-primary-custom" id="printPaymentBtn" onclick="printPaymentSummary()"><i class="fas fa-print me-2"></i> Cetak</button></div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay"><div class="spinner"></div></div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
let dataTable;
let currentFilters = { status: 'all', peminjam: '', alat: '', kategori: '', tanggalStart: '', tanggalEnd: '', dendaRange: '', kondisi: '', lateStatus: '' };
let currentPaymentData = null;

$(document).ready(function() {
    if ($('#returnsTable tbody tr').length > 0) {
        dataTable = $('#returnsTable').DataTable({
            responsive: true, language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
            order: [[5, 'desc']], pageLength: 10, lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
        });
        dataTable.on('draw', function() { $('#totalCount').text(dataTable.rows({search: 'applied'}).count()); });
    }
    
    $('#filterTanggal').daterangepicker({ autoUpdateInput: false, locale: { format: 'DD/MM/YYYY', cancelLabel: 'Clear' } });
    $('#filterTanggal').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
        currentFilters.tanggalStart = picker.startDate.format('YYYY-MM-DD');
        currentFilters.tanggalEnd = picker.endDate.format('YYYY-MM-DD');
    });
    $('#filterTanggal').on('cancel.daterangepicker', function() { $(this).val(''); currentFilters.tanggalStart = ''; currentFilters.tanggalEnd = ''; });
    
    // Sidebar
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
    toggleBtn.click(function() {
        if (window.innerWidth >= 992) {
            sidebar.toggleClass('collapsed'); mainContent.toggleClass('expanded');
            localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed'));
            const icon = toggleBtn.find('i');
            if (sidebar.hasClass('collapsed')) icon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
            else icon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
        }
    });
    mobileToggle.click(function() { if (window.innerWidth < 992) { sidebar.toggleClass('show'); overlay.toggleClass('show'); mobileToggle.find('i').toggleClass('fa-bars fa-times'); $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto'); } });
    overlay.click(function() { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); });
    setTimeout(() => { $('.alert').alert('close'); }, 5000);
    
    $('#btnLogout').click(function(e) { e.preventDefault(); const href = $(this).attr('href'); Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal' }).then(result => { if (result.isConfirmed) window.location.href = href; }); });
});

function toggleAdvancedFilter() { $('#advancedFilterPanel').slideToggle(); }
function filterByMonth() { const month = $('#monthFilter').val(); window.location.href = month ? `<?= base_url('admin/returns') ?>?month=${month}` : `<?= base_url('admin/returns') ?>`; }

function applyQuickFilter(type) {
    $('.filter-btn').removeClass('active');
    $(`button[onclick*="applyQuickFilter('${type}')"]`).addClass('active');
    currentFilters.status = type;
    if (dataTable) {
        dataTable.rows().every(function() {
            const row = this.node(); const hasPenalty = $(row).data('denda') > 0; const paymentStatus = $(row).data('status'); const lateDays = $(row).data('late');
            let show = true;
            switch(type) {
                case 'all': show = true; break;
                case 'ontime': show = lateDays === 0; break;
                case 'late': show = lateDays > 0; break;
                case 'with-penalty': show = hasPenalty; break;
                case 'paid': show = paymentStatus === 'lunas'; break;
                case 'unpaid': show = paymentStatus === 'belum_dibayar'; break;
                case 'partial': show = paymentStatus === 'sebagian'; break;
                default: show = true;
            }
            $(row).toggle(show);
        });
        dataTable.draw(false);
    }
}

function applyAdvancedFilters() {
    currentFilters.peminjam = $('#filterPeminjam').val().toLowerCase();
    currentFilters.alat = $('#filterAlat').val().toLowerCase();
    currentFilters.kategori = $('#filterKategori').val().toLowerCase();
    currentFilters.dendaRange = $('#filterDenda').val();
    currentFilters.kondisi = $('#filterKondisi').val();
    if (dataTable) {
        dataTable.rows().every(function() {
            const row = this.node(); const peminjam = $(row).data('peminjam'); const alat = $(row).data('alat'); const kategori = $(row).data('kategori'); const tanggal = $(row).data('tanggal'); const denda = $(row).data('denda'); const hasDamage = $(row).data('has-damage') === 1; const hasLost = $(row).data('has-lost') === 1;
            let show = true;
            if (currentFilters.peminjam && !peminjam.includes(currentFilters.peminjam)) show = false;
            if (show && currentFilters.alat && !alat.includes(currentFilters.alat)) show = false;
            if (show && currentFilters.kategori && !kategori.includes(currentFilters.kategori)) show = false;
            if (show && currentFilters.tanggalStart && currentFilters.tanggalEnd) { const tgl = new Date(tanggal); const start = new Date(currentFilters.tanggalStart); const end = new Date(currentFilters.tanggalEnd); if (tgl < start || tgl > end) show = false; }
            if (show && currentFilters.dendaRange) {
                if (currentFilters.dendaRange === '0') { if (denda !== 0) show = false; }
                else if (currentFilters.dendaRange === '200000+') { if (denda <= 200000) show = false; }
                else { const [min, max] = currentFilters.dendaRange.split('-'); if (denda < parseInt(min) || denda > parseInt(max)) show = false; }
            }
            if (show && currentFilters.kondisi) {
                if (currentFilters.kondisi === 'rusak' && !hasDamage) show = false;
                if (currentFilters.kondisi === 'hilang' && !hasLost) show = false;
                if (currentFilters.kondisi === 'baik' && (hasDamage || hasLost)) show = false;
            }
            $(row).toggle(show);
        });
        dataTable.draw(false);
    }
}

function resetAdvancedFilters() {
    $('#filterPeminjam').val(''); $('#filterAlat').val(''); $('#filterKategori').val('');
    $('#filterTanggal').val(''); $('#filterDenda').val(''); $('#filterKondisi').val('');
    currentFilters = { status: 'all', peminjam: '', alat: '', kategori: '', tanggalStart: '', tanggalEnd: '', dendaRange: '', kondisi: '', lateStatus: '' };
    applyQuickFilter('all');
}

function resetAllFilters() { resetAdvancedFilters(); $('#monthFilter').val(''); Swal.fire({ icon: 'info', title: 'Filter Direset', text: 'Semua filter telah dihapus', timer: 1500, showConfirmButton: false }); }

function exportToExcel() {
    const exportData = [['ID', 'Peminjam', 'Email', 'Alat', 'Tanggal Pinjam', 'Jatuh Tempo', 'Tanggal Kembali', 'Telat (hari)', 'Denda', 'Sudah Dibayar', 'Sisa Denda', 'Status']];
    $('#returnsTable tbody tr:visible').each(function() {
        const row = $(this), cells = row.find('td'), denda = parseInt(row.data('denda')) || 0, status = row.data('status');
        let sudahDibayar = 0;
        if (status === 'lunas') sudahDibayar = denda;
        else if (status === 'sebagian') sudahDibayar = Math.floor(denda * 0.5);
        exportData.push([cells.eq(0).text().trim(), cells.eq(1).find('strong').text().trim(), cells.eq(1).find('.text-muted').text().trim(), cells.eq(2).text().trim(), cells.eq(3).text().trim(), cells.eq(4).text().trim(), cells.eq(5).text().trim(), cells.eq(6).text().trim(), cells.eq(7).find('.fw-bold').length ? cells.eq(7).find('.fw-bold').text().trim() : 'Rp 0', 'Rp ' + new Intl.NumberFormat('id-ID').format(sudahDibayar), 'Rp ' + new Intl.NumberFormat('id-ID').format(denda - sudahDibayar), cells.eq(8).text().trim()]);
    });
    const ws = XLSX.utils.aoa_to_sheet(exportData); const wb = XLSX.utils.book_new(); XLSX.utils.book_append_sheet(wb, ws, 'Data Pengembalian'); XLSX.writeFile(wb, `pengembalian_${moment().format('YYYY-MM-DD_HH-mm-ss')}.xlsx`);
}

function exportToPDF() {
    const printWindow = window.open('', '_blank'); let tableHtml = '<table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse;">';
    tableHtml += '<thead><tr>' + $('#returnsTable thead tr').html() + '</tr></thead><tbody>';
    $('#returnsTable tbody tr:visible').each(function() { tableHtml += '<tr>' + $(this).find('td').slice(0, -1).html() + '</tr>'; });
    tableHtml += '</tbody></table>';
    printWindow.document.write(`<html><head><title>Laporan Pengembalian</title><style>body{font-family:Arial;margin:20px}th{background:#f2f2f2}</style></head><body><h2 style="text-align:center">Laporan Data Pengembalian</h2><p style="text-align:center">Tanggal: ${moment().format('DD/MM/YYYY HH:mm:ss')}</p><p style="text-align:center">Total Data: ${$('#returnsTable tbody tr:visible').length}</p>${tableHtml}<p style="text-align:center;margin-top:20px">Sistem Peminjaman Alat - Laporan resmi sistem</p></body></html>`);
    printWindow.document.close(); printWindow.print();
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
    tableHtml += '<thead><tr>' + $('#returnsTable thead tr').html() + '</tr></thead><tbody>';
    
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
            <title>Laporan Pengembalian</title>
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
                <h2>Laporan Data Pengembalian</h2>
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
    if (currentFilters.tanggalStart && currentFilters.tanggalEnd) info.push(`Tanggal Dikembalikan: ${moment(currentFilters.tanggalStart).format('DD/MM/YYYY')} - ${moment(currentFilters.tanggalEnd).format('DD/MM/YYYY')}`);
    if (currentFilters.dendaRange) info.push(`Rentang Denda: ${currentFilters.dendaRange}`);
    if (currentFilters.kondisi) info.push(`Status Barang: ${currentFilters.kondisi}`);
    return info.length ? info.join('<br>') : 'Semua data (tanpa filter)';
}

function showPaymentHistory(returnId, peminjamName, totalDenda, totalDibayar, paymentHistory) {
    const sisaDenda = totalDenda - totalDibayar;
    let historyHtml = `<div class="payment-summary"><div class="d-flex justify-content-between mb-2"><span><strong>Peminjam:</strong></span><span>${peminjamName}</span></div><div class="d-flex justify-content-between mb-2"><span><strong>ID Pengembalian:</strong></span><span>#${String(returnId).padStart(4, '0')}</span></div><div class="d-flex justify-content-between mb-2"><span><strong>Total Denda:</strong></span><span class="text-danger">Rp ${new Intl.NumberFormat('id-ID').format(totalDenda)}</span></div><div class="d-flex justify-content-between mb-2"><span><strong>Sudah Dibayar:</strong></span><span class="text-success">Rp ${new Intl.NumberFormat('id-ID').format(totalDibayar)}</span></div><div class="d-flex justify-content-between pt-2 border-top"><span><strong>Sisa Denda:</strong></span><span class="text-warning fw-bold">Rp ${new Intl.NumberFormat('id-ID').format(sisaDenda)}</span></div></div><h6 class="mb-3"><i class="fas fa-list me-2"></i>Riwayat Pembayaran:</h6>`;
    if (paymentHistory && paymentHistory.length > 0) {
        paymentHistory.forEach(function(payment) {
            const paymentDate = new Date(payment.created_at || payment.tanggal_pembayaran);
            const formattedDate = paymentDate.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
            let methodIcon = payment.metode_pembayaran === 'tunai' ? 'fa-money-bill-wave' : (payment.metode_pembayaran === 'transfer' ? 'fa-university' : 'fa-mobile-alt');
            let statusBadge = payment.status === 'lunas' ? '<span class="badge bg-success">Lunas</span>' : '<span class="badge bg-warning">Sebagian</span>';
            historyHtml += `<div class="payment-history-item"><div class="d-flex justify-content-between align-items-start mb-2"><div><div class="payment-date"><i class="far fa-calendar-alt me-1"></i> ${formattedDate}</div><div class="payment-amount mt-1 fw-bold text-success">Rp ${new Intl.NumberFormat('id-ID').format(payment.jumlah_dibayar)}</div></div>${statusBadge}</div><div class="payment-method"><i class="fas ${methodIcon} me-1"></i> ${payment.metode_pembayaran ? payment.metode_pembayaran.charAt(0).toUpperCase() + payment.metode_pembayaran.slice(1) : '-'}</div>${payment.keterangan ? `<div class="mt-1"><small class="text-muted"><i class="fas fa-comment me-1"></i> ${payment.keterangan}</small></div>` : ''}<div class="mt-1"><small class="text-muted">Dibayar oleh: ${payment.dibayar_oleh || payment.nama_petugas || '-'}</small></div></div>`;
        });
    } else {
        historyHtml += '<div class="text-center text-muted py-4"><i class="fas fa-info-circle me-2"></i>Belum ada riwayat pembayaran</div>';
    }
    $('#paymentHistoryContent').html(historyHtml);
    $('#paymentHistoryModal').modal('show');
    currentPaymentData = { returnId, peminjamName, totalDenda, totalDibayar, sisaDenda, paymentHistory };
}

function printPaymentSummary() {
    if (!currentPaymentData) return;
    const data = currentPaymentData;
    let paymentRows = '';
    if (data.paymentHistory && data.paymentHistory.length > 0) {
        data.paymentHistory.forEach(function(payment) {
            const paymentDate = new Date(payment.created_at || payment.tanggal_pembayaran);
            const formattedDate = paymentDate.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
            paymentRows += `<tr><td>${formattedDate}</td><td>Rp ${new Intl.NumberFormat('id-ID').format(payment.jumlah_dibayar)}</div><td>${payment.metode_pembayaran || '-'}</td><td>${payment.status === 'lunas' ? 'Lunas' : 'Sebagian'}</td><td>${payment.dibayar_oleh || payment.nama_petugas || '-'}</td></tr>`;
        });
    } else { paymentRows = '<tr><td colspan="5" style="text-align:center">Belum ada riwayat pembayaran</div></tr>'; }
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`<html><head><title>Riwayat Pembayaran Denda</title><style>body{font-family:Arial;padding:20px}.header{text-align:center;margin-bottom:30px;border-bottom:2px solid #333;padding-bottom:10px}.summary{background:#f8f9fa;padding:15px;border-radius:8px;margin-bottom:20px}.summary-item{display:flex;justify-content:space-between;margin-bottom:8px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#f2f2f2}</style></head><body><div class="header"><h2>RIWAYAT PEMBAYARAN DENDA</h2><p>ID Pengembalian: #${String(data.returnId).padStart(4, '0')}</p><p>Tanggal Cetak: ${new Date().toLocaleDateString('id-ID')}</p></div><div class="summary"><h4>Ringkasan Pembayaran</h4><div class="summary-item"><strong>Peminjam:</strong><span>${data.peminjamName}</span></div><div class="summary-item"><strong>Total Denda:</strong><span>Rp ${new Intl.NumberFormat('id-ID').format(data.totalDenda)}</span></div><div class="summary-item"><strong>Sudah Dibayar:</strong><span>Rp ${new Intl.NumberFormat('id-ID').format(data.totalDibayar)}</span></div><div class="summary-item"><strong>Sisa Denda:</strong><span>Rp ${new Intl.NumberFormat('id-ID').format(data.sisaDenda)}</span></div></div><h4>Riwayat Pembayaran</h4><table><thead><tr><th>Tanggal</th><th>Jumlah</th><th>Metode</th><th>Status</th><th>Dibayar Oleh</th></tr></thead><tbody>${paymentRows}</tbody></table><div style="text-align:center;margin-top:30px"><p>Dokumen ini dicetak secara otomatis dari sistem</p></div></body></html>`);
    printWindow.document.close(); printWindow.print();
}

function confirmDelete(returnId, peminjamName) {
    Swal.fire({ title: 'Hapus Pengembalian?', html: `Anda akan menghapus data pengembalian untuk <strong>${peminjamName}</strong>.`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal' }).then(result => { if (result.isConfirmed) window.location.href = `<?= base_url('admin/returns/delete/') ?>${returnId}`; });
}
</script>
</body>
</html>