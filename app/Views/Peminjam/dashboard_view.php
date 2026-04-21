<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Dashboard Peminjam' ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* ========== VARIABLES ========== */
        :root {
            --primary: #4361ee;
            --primary-dark: #3a0ca3;
            --primary-light: #4cc9f0;
            --primary-gradient: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            --primary-soft: #e0e7ff;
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

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Poppins', sans-serif;
            background: linear-gradient(145deg, #eef2ff 0%, #ddd6fe 50%, #c7daf5 100%);
            min-height: 100vh;
            color: var(--gray-700);
            overflow-x: hidden;
            position: relative;
        }

        /* Background Orbs */
        .bg-orb { position: fixed; width: 100%; height: 100%; top: 0; left: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .orb { position: absolute; background: radial-gradient(circle, rgba(67,97,238,0.12) 0%, rgba(67,97,238,0.02) 70%); border-radius: 50%; animation: floatOrb 25s infinite ease-in-out; filter: blur(40px); }
        .orb-1 { width: 600px; height: 600px; top: -250px; right: -200px; animation-duration: 28s; }
        .orb-2 { width: 500px; height: 500px; bottom: -200px; left: -150px; animation-duration: 22s; animation-delay: -5s; }
        .orb-3 { width: 350px; height: 350px; top: 50%; left: -100px; animation-duration: 18s; animation-delay: -2s; opacity: 0.6; }
        .orb-4 { width: 280px; height: 280px; bottom: 30%; right: -80px; animation-duration: 24s; animation-delay: -8s; }
        
        @keyframes floatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(25px, -35px) scale(1.08); }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--gray-100); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }

        /* Mobile Menu */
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

        /* Sidebar */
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
            overflow: hidden;
        }
        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .user-info { overflow: hidden; transition: var(--transition); }
        .sidebar.collapsed .user-info { display: none; }
        .user-info h3 { font-size: 0.95rem; font-weight: 700; color: var(--dark); margin-bottom: 3px; white-space: nowrap; }
        .user-info p { font-size: 0.7rem; color: var(--primary); margin: 0; white-space: nowrap; font-weight: 600; }

        /* Navigation */
        .sidebar-nav { padding: 24px 14px; flex: 1; overflow-y: auto; }
        .nav-item { margin-bottom: 6px; position: relative; }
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
        .notification-badge {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--danger);
            color: white;
            font-size: 0.7rem;
            min-width: 20px;
            height: 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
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

        /* Top Bar */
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
        .page-title p { color: var(--gray-600); font-size: 0.85rem; margin: 0; }

        /* Buttons */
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
        .btn-add:hover { transform: translateY(-2px); box-shadow: var(--shadow-glow); color: white; }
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
        .btn-outline-secondary:hover { background: var(--primary); border-color: var(--primary); color: white; }
        .btn-sm { padding: 6px 14px; font-size: 0.75rem; }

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
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); border-color: rgba(67, 97, 238, 0.3); }
        .stat-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .stat-icon.primary { background: var(--primary-soft); color: var(--primary); }
        .stat-icon.success { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .stat-icon.warning { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .stat-icon.danger { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .stat-number { font-size: 2.2rem; font-weight: 800; margin-bottom: 5px; line-height: 1.1; }
        .stat-card.primary .stat-number { color: var(--primary); }
        .stat-card.success .stat-number { color: var(--success); }
        .stat-card.warning .stat-number { color: var(--warning); }
        .stat-card.danger .stat-number { color: var(--danger); }
        .stat-label { color: var(--gray-600); font-size: 0.85rem; margin: 0; font-weight: 500; }
        .stat-trend {
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 30px;
            font-weight: 600;
        }
        .trend-up { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .trend-down { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .trend-neutral { background: var(--gray-100); color: var(--gray-600); }

        /* Dashboard Content */
        .dashboard-content {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
        }
        .section-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }
        .section-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
        .section-header {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i { color: var(--primary); }

        /* Table */
        .table-responsive { overflow-x: auto; flex: 1; padding: 0 24px 24px 24px; }
        .table { width: 100%; border-collapse: collapse; }
        .table thead th {
            background: rgba(0, 0, 0, 0.02);
            padding: 12px;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--gray-700);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        .table tbody td {
            padding: 12px;
            font-size: 0.85rem;
            color: var(--gray-700);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            vertical-align: middle;
        }
        .table tbody tr:hover { background: rgba(255, 255, 255, 0.5); }
        .table tbody tr:last-child td { border-bottom: none; }

        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
            min-width: 95px;
            text-align: center;
        }
        .status-menunggu { background: rgba(255, 183, 3, 0.15); color: #d97706; }
        .status-disetujui { background: rgba(67, 97, 238, 0.15); color: var(--primary); }
        .status-ditolak { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .status-dipinjam { background: rgba(6, 214, 160, 0.15); color: #059669; }
        .status-selesai { background: rgba(100, 116, 139, 0.15); color: var(--gray-600); }

        /* Popular List */
        .popular-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 20px 24px;
            max-height: 380px;
            overflow-y: auto;
        }
        .popular-list::-webkit-scrollbar { width: 6px; }
        .popular-list::-webkit-scrollbar-track { background: var(--gray-100); border-radius: 10px; }
        .popular-list::-webkit-scrollbar-thumb { background: var(--gray-300); border-radius: 10px; }
        .popular-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 18px;
            transition: var(--transition);
            border-left: 3px solid var(--primary);
        }
        .popular-item:hover { background: white; box-shadow: var(--shadow-sm); transform: translateX(5px); }
        .popular-rank {
            width: 36px;
            height: 36px;
            background: var(--primary-soft);
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        .popular-info { flex: 1; }
        .popular-info .name { font-weight: 700; color: var(--dark); margin-bottom: 3px; font-size: 0.9rem; }
        .popular-info .category { font-size: 0.75rem; color: var(--gray-600); }
        .popular-count {
            background: rgba(6, 214, 160, 0.15);
            color: var(--success);
            padding: 5px 12px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.8rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 24px;
        }
        .empty-state i { font-size: 3rem; color: var(--gray-300); margin-bottom: 16px; }
        .empty-state h4 { font-size: 1rem; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
        .empty-state p { color: var(--gray-600); font-size: 0.85rem; margin-bottom: 20px; }

        /* Notification */
        .notification-icon-top {
            position: relative;
            width: 44px;
            height: 44px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-600);
            font-size: 1.1rem;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid var(--glass-border);
        }
        .notification-icon-top:hover { background: var(--white); color: var(--primary); transform: scale(1.02); }
        .notification-badge-top {
            position: absolute;
            top: -6px;
            right: -6px;
            background: var(--danger);
            color: white;
            font-size: 0.65rem;
            min-width: 20px;
            height: 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            border: 2px solid white;
        }
        .notification-dropdown {
            position: absolute;
            top: 60px;
            right: 0;
            width: 360px;
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--glass-border);
            z-index: 1050;
            display: none;
            overflow: hidden;
        }
        .notification-dropdown.show {
            display: block;
            animation: fadeInDown 0.2s ease;
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .notification-header {
            padding: 14px 18px;
            background: rgba(0, 0, 0, 0.03);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .notification-header h6 { font-size: 0.85rem; font-weight: 700; color: var(--dark); margin: 0; }
        .notification-header .btn-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0;
            background: none;
            border: none;
            cursor: pointer;
        }
        .notification-list { max-height: 380px; overflow-y: auto; }
        .notification-item {
            display: flex;
            padding: 14px 18px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }
        .notification-item:hover { background: rgba(255, 255, 255, 0.5); }
        .notification-item.unread { background: rgba(67, 97, 238, 0.08); }
        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 14px;
            flex-shrink: 0;
        }
        .notification-icon i { font-size: 1rem; }
        .notification-content { flex: 1; }
        .notification-title { font-weight: 700; font-size: 0.85rem; color: var(--dark); margin-bottom: 4px; }
        .notification-text { font-size: 0.75rem; color: var(--gray-600); margin-bottom: 4px; line-height: 1.4; }
        .notification-time { font-size: 0.65rem; color: var(--gray-500); }
        .notification-dot {
            position: absolute;
            top: 18px;
            right: 18px;
            width: 8px;
            height: 8px;
            background: var(--primary);
            border-radius: 50%;
        }
        .notification-empty { text-align: center; padding: 40px 20px; }
        .notification-empty i { font-size: 2.5rem; color: var(--gray-300); margin-bottom: 12px; }
        .notification-empty p { font-size: 0.85rem; color: var(--gray-600); margin-bottom: 4px; }
        .notification-footer {
            padding: 12px 18px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        .notification-footer .btn-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 600;
            background: none;
            border: none;
            cursor: pointer;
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
        .footer-stats {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-bottom: 8px;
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
            backdrop-filter: blur(4px);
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

        /* Responsive */
        @media (max-width: 1200px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .sidebar.collapsed { width: var(--sidebar-width); transform: translateX(-100%); }
            .sidebar.collapsed.show { transform: translateX(0); }
            .main-content, .main-content.expanded { margin-left: 0; padding: 20px; }
            .mobile-menu-toggle { display: flex; }
            .sidebar-toggle { display: none; }
            .dashboard-content { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .main-content { padding: 16px; }
            .top-bar { margin-top: 65px; flex-direction: column; align-items: flex-start; }
            .stats-grid { grid-template-columns: 1fr; }
            .section-header { flex-direction: column; align-items: flex-start; }
            .notification-dropdown { width: 320px; right: -20px; }
            .table-responsive { padding: 0 16px 16px 16px; }
            .popular-list { padding: 16px; }
        }
        @media (max-width: 576px) {
            .page-title h1 { font-size: 1.3rem; }
            .notification-dropdown { width: 300px; right: -30px; }
            .footer-stats { flex-direction: column; gap: 6px; }
        }
    </style>
</head>
<body>
    <div class="bg-orb">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        <div class="orb orb-4"></div>
    </div>

    <div class="mobile-menu-toggle" id="mobileMenuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="sidebar" id="sidebar">
        <!-- <div class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-chevron-left"></i>
        </div> -->
        
        <div class="sidebar-header">
            <div class="user-avatar" id="userAvatarContainer">
                <?php 
                $namaPeminjam = session()->get('peminjam_nama') ?? ($user['nama'] ?? 'User');
                $fotoProfil = $user['foto_profil'] ?? null;
                $fotoPath = !empty($fotoProfil) ? FCPATH . $fotoProfil : null;
                
                if (!empty($fotoProfil) && file_exists($fotoPath)): 
                ?>
                    <img src="<?= base_url($fotoProfil) ?>" alt="Foto Profil" id="userAvatarImg">
                <?php else: ?>
                    <span id="userAvatarText"><?= strtoupper(substr($namaPeminjam, 0, 1)) ?></span>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h3><?= $namaPeminjam ?></h3>
                <p>Peminjam</p>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-item">
                <a href="<?= base_url('peminjam/dashboard') ?>" class="nav-link active" data-tooltip="Dashboard">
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
                <a href="<?= base_url('peminjam/profile') ?>" class="nav-link" data-tooltip="Profil">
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
                <h1>Dashboard Peminjam</h1>
                <p>Selamat datang, <?= explode(' ', $namaPeminjam)[0] ?>! ✨ <?= date('l, d F Y') ?></p>
            </div>
            
            <div class="quick-actions">
                <div class="notification-icon-top" id="notificationIcon">
                    <i class="fas fa-bell"></i>
                    <?php if(isset($unread_count) && $unread_count > 0): ?>
                        <span class="notification-badge-top" id="notificationCount"><?= $unread_count ?></span>
                    <?php endif; ?>
                </div>
                
                <!-- Notification Dropdown -->
                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-header">
                        <h6>Notifikasi</h6>
                        <?php if(isset($unread_count) && $unread_count > 0): ?>
                            <button class="btn-link" onclick="markAllAsRead()">Tandai semua dibaca</button>
                        <?php endif; ?>
                    </div>
                    <div class="notification-list" id="notificationList">
                        <?php if(!empty($notifications)): ?>
                            <?php foreach($notifications as $notif): ?>
                                <div class="notification-item <?= empty($notif['is_dibaca']) ? 'unread' : '' ?>" 
                                     data-id="<?= $notif['id_notifikasi'] ?? '' ?>"
                                     onclick="markNotificationRead(<?= $notif['id_notifikasi'] ?? 0 ?>)">
                                    <div class="notification-icon">
                                        <?php 
                                        $iconMap = [
                                            'peminjaman' => ['fa-clipboard-list', 'var(--success)'],
                                            'pengembalian' => ['fa-undo-alt', 'var(--warning)'],
                                            'denda' => ['fa-exclamation-circle', 'var(--danger)'],
                                            'peringatan' => ['fa-exclamation-triangle', 'var(--warning)'],
                                            'default' => ['fa-info-circle', 'var(--primary)']
                                        ];
                                        $type = $notif['tipe'] ?? 'default';
                                        $icon = $iconMap[$type] ?? $iconMap['default'];
                                        ?>
                                        <i class="fas <?= $icon[0] ?>" style="color: <?= $icon[1] ?>"></i>
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-title"><?= $notif['judul'] ?? 'Notifikasi' ?></div>
                                        <div class="notification-text"><?= $notif['isi'] ?? '' ?></div>
                                        <div class="notification-time"><?= date('d/m/Y H:i', strtotime($notif['created_at'] ?? date('Y-m-d H:i:s'))) ?></div>
                                    </div>
                                    <?php if(empty($notif['is_dibaca'])): ?>
                                        <span class="notification-dot"></span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="notification-empty">
                                <i class="fas fa-bell-slash"></i>
                                <p>Tidak ada notifikasi</p>
                                <small>Belum ada notifikasi untuk Anda</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="notification-footer">
                        <a href="<?= base_url('peminjam/notifications') ?>" class="btn-link">Lihat Semua Notifikasi</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stats Overview -->
        <div class="stats-grid">
            <div class="stat-card primary">
                <div class="stat-header">
                    <div class="stat-icon primary"><i class="fas fa-tools"></i></div>
                    <?php if(isset($stats['trend_total_alat'])): ?>
                        <span class="stat-trend <?= $stats['trend_total_alat'] > 0 ? 'trend-up' : ($stats['trend_total_alat'] < 0 ? 'trend-down' : 'trend-neutral') ?>">
                            <?= $stats['trend_total_alat'] > 0 ? '+' : '' ?><?= $stats['trend_total_alat'] ?>%
                        </span>
                    <?php endif; ?>
                </div>
                <div class="stat-number"><?= $stats['total_alat'] ?? 0 ?></div>
                <div class="stat-label">Alat Tersedia</div>
            </div>
            
            <div class="stat-card success">
                <div class="stat-header">
                    <div class="stat-icon success"><i class="fas fa-clipboard-check"></i></div>
                    <?php if(isset($stats['trend_pinjaman_aktif'])): ?>
                        <span class="stat-trend <?= $stats['trend_pinjaman_aktif'] > 0 ? 'trend-up' : ($stats['trend_pinjaman_aktif'] < 0 ? 'trend-down' : 'trend-neutral') ?>">
                            <?= $stats['trend_pinjaman_aktif'] > 0 ? '+' : '' ?><?= $stats['trend_pinjaman_aktif'] ?>%
                        </span>
                    <?php endif; ?>
                </div>
                <div class="stat-number"><?= $stats['pinjaman_aktif'] ?? 0 ?></div>
                <div class="stat-label">Pinjaman Aktif</div>
            </div>
            
            <div class="stat-card warning">
                <div class="stat-header">
                    <div class="stat-icon warning"><i class="fas fa-clock"></i></div>
                    <?php if(isset($stats['trend_menunggu'])): ?>
                        <span class="stat-trend <?= $stats['trend_menunggu'] > 0 ? 'trend-up' : ($stats['trend_menunggu'] < 0 ? 'trend-down' : 'trend-neutral') ?>">
                            <?= $stats['trend_menunggu'] > 0 ? '+' : '' ?><?= $stats['trend_menunggu'] ?>%
                        </span>
                    <?php endif; ?>
                </div>
                <div class="stat-number"><?= $stats['menunggu'] ?? 0 ?></div>
                <div class="stat-label">Menunggu Persetujuan</div>
            </div>
            
            <div class="stat-card danger">
                <div class="stat-header">
                    <div class="stat-icon danger"><i class="fas fa-exclamation-triangle"></i></div>
                    <?php if(isset($stats['trend_telat'])): ?>
                        <span class="stat-trend <?= $stats['trend_telat'] > 0 ? 'trend-up' : ($stats['trend_telat'] < 0 ? 'trend-down' : 'trend-neutral') ?>">
                            <?= $stats['trend_telat'] > 0 ? '+' : '' ?><?= $stats['trend_telat'] ?>%
                        </span>
                    <?php endif; ?>
                </div>
                <div class="stat-number"><?= $stats['telat'] ?? 0 ?></div>
                <div class="stat-label">Keterlambatan</div>
            </div>
        </div>
        
        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Pinjaman Aktif -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="fas fa-list"></i> Pinjaman Aktif</h3>
                    <a href="<?= base_url('peminjam/dashboard/pinjaman') ?>" class="btn-outline-secondary btn-sm">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                
                <?php if (empty($pinjaman_aktif)): ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h4>Tidak ada pinjaman aktif</h4>
                        <p>Anda belum memiliki pinjaman alat yang sedang aktif</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr><th>Alat</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pinjaman_aktif as $p): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark"><?= $p['nama_alat'] ?? '' ?></div>
                                        <small class="text-muted"><?= $p['nama_kategori'] ?? '' ?></small>
                                    </td>
                                    <td>
                                        <div><small>Pinjam:</small> <?= !empty($p['tanggal_pinjam']) ? date('d/m/Y', strtotime($p['tanggal_pinjam'])) : '' ?></div>
                                        <div><small>Kembali:</small> <?= !empty($p['tanggal_kembali']) ? date('d/m/Y', strtotime($p['tanggal_kembali'])) : '' ?></div>
                                    </td>
                                    <td>
                                        <?php 
                                        $status_map = [
                                            'menunggu' => 'menunggu', 'disetujui' => 'disetujui',
                                            'ditolak' => 'ditolak', 'dipinjam' => 'dipinjam', 'selesai' => 'selesai'
                                        ];
                                        $class = $status_map[$p['status']] ?? 'menunggu';
                                        ?>
                                        <span class="status-badge status-<?= $class ?>"><?= ucfirst($p['status']) ?></span>
                                    </td>
                                    <td>
                                        <?php if(isset($p['status']) && $p['status'] == 'dipinjam'): ?>
                                            <button class="btn-add btn-sm" onclick="kembalikanAlat(<?= $p['id_peminjaman'] ?? 0 ?>, '<?= addslashes($p['nama_alat'] ?? '') ?>')">
                                                <i class="fas fa-undo-alt me-1"></i> Kembalikan
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Alat Populer -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="fas fa-chart-line"></i> Alat Populer</h3>
                    <a href="<?= base_url('peminjam/tools') ?>" class="btn-outline-secondary btn-sm">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                
                <?php if (empty($alat_populer)): ?>
                    <div class="empty-state">
                        <i class="fas fa-chart-bar"></i>
                        <h4>Belum ada data</h4>
                        <p>Belum ada alat yang sering dipinjam</p>
                    </div>
                <?php else: ?>
                    <div class="popular-list">
                        <?php foreach ($alat_populer as $index => $a): ?>
                        <div class="popular-item">
                            <div class="popular-rank"><?= $index + 1 ?></div>
                            <div class="popular-info">
                                <div class="name"><?= $a['nama_alat'] ?? '' ?></div>
                                <div class="category"><?= $a['nama_kategori'] ?? '' ?></div>
                            </div>
                            <div class="popular-count"><?= $a['jumlah_pinjam'] ?? 0 ?>x</div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="dashboard-footer">
            <div class="footer-stats">
                <span><i class="fas fa-tools me-1" style="color: var(--primary);"></i> <?= $stats['total_alat'] ?? 0 ?> Alat Tersedia</span>
                <span><i class="fas fa-clipboard-check me-1" style="color: var(--success);"></i> <?= $stats['pinjaman_aktif'] ?? 0 ?> Pinjaman Aktif</span>
                <span><i class="fas fa-clock me-1" style="color: var(--warning);"></i> <?= $stats['menunggu'] ?? 0 ?> Menunggu</span>
                <span><i class="fas fa-exclamation-triangle me-1" style="color: var(--danger);"></i> <?= $stats['telat'] ?? 0 ?> Terlambat</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay"><div class="spinner"></div></div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Initialize AOS
        AOS.init({ duration: 800, once: true, offset: 100 });
        
        // Fix avatar image error
        document.addEventListener('DOMContentLoaded', function() {
            const avatarImg = document.getElementById('userAvatarImg');
            if (avatarImg) {
                avatarImg.onerror = function() {
                    const container = document.getElementById('userAvatarContainer');
                    const text = document.getElementById('userAvatarText');
                    if (container && text) {
                        container.removeChild(avatarImg);
                        text.style.display = 'flex';
                    }
                };
            }
        });
        
        $(document).ready(function() {
            // ========== SIDEBAR FUNCTIONALITY ==========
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
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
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
                    toggleBtn.css('transform', 'rotate(180deg)');
                    setTimeout(() => toggleBtn.css('transform', ''), 300);
                }
            });
            
            mobileMenuToggle.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.toggleClass('show');
                    sidebarOverlay.toggleClass('show');
                    mobileMenuToggle.find('i').toggleClass('fa-bars fa-times');
                }
            });
            
            sidebarOverlay.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                }
            });
            
            $('.nav-link').click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                }
            });
            
            let resizeTimer;
            $(window).resize(function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(handleResponsive, 150);
            });
            
            // ========== NOTIFICATION HANDLING ==========
            const notificationIcon = $('#notificationIcon');
            const notificationDropdown = $('#notificationDropdown');
            
            notificationIcon.click(function(e) {
                e.stopPropagation();
                notificationDropdown.toggleClass('show');
                if(notificationDropdown.hasClass('show') && $('#notificationCount').length) {
                    $.ajax({
                        url: '<?= base_url("peminjam/dashboard/mark-notifications-read") ?>',
                        type: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        success: function(response) {
                            if(response.status === 'success') {
                                $('#notificationCount').remove();
                                $('.notification-item.unread').removeClass('unread');
                                $('.notification-dot').remove();
                            }
                        }
                    });
                }
            });
            
            $(document).click(function(event) {
                if (!notificationIcon.is(event.target) && !notificationDropdown.is(event.target) && notificationDropdown.has(event.target).length === 0) {
                    notificationDropdown.removeClass('show');
                }
            });
            
            // ========== HOVER EFFECTS ==========
            $('.stat-card, .section-card').hover(
                function() { $(this).css('transform', 'translateY(-3px)'); },
                function() { $(this).css('transform', 'translateY(0)'); }
            );
            $('.popular-item').hover(
                function() { $(this).css('transform', 'translateX(5px)'); },
                function() { $(this).css('transform', 'translateX(0)'); }
            );
            
            // ========== LOGOUT ==========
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
                    reverseButtons: true
                }).then((result) => { if (result.isConfirmed) window.location.href = href; });
            });
        });
        
        // ========== FUNGSI KEMBALIKAN ALAT ==========
        function kembalikanAlat(id, namaAlat) {
            if (!id || id === 0) {
                Swal.fire({ icon: 'error', title: 'Error!', text: 'ID peminjaman tidak valid', confirmButtonColor: '#4361ee' });
                return;
            }
            
            Swal.fire({
                title: 'Konfirmasi Pengembalian',
                html: `Apakah Anda yakin ingin mengembalikan <strong>${escapeHtml(namaAlat)}</strong>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4361ee',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Kembalikan',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#loadingOverlay').fadeIn();
                    $.ajax({
                        url: '<?= base_url("peminjam/dashboard/kembalikan-alat") ?>/' + id,
                        type: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        dataType: 'json',
                        success: function(response) {
                            $('#loadingOverlay').fadeOut();
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    html: response.message,
                                    confirmButtonColor: '#4361ee',
                                    confirmButtonText: 'OK'
                                }).then(() => location.reload());
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    html: response.message || 'Terjadi kesalahan saat mengembalikan alat',
                                    confirmButtonColor: '#4361ee'
                                });
                            }
                        },
                        error: function() {
                            $('#loadingOverlay').fadeOut();
                            Swal.fire({ icon: 'error', title: 'Error!', text: 'Terjadi kesalahan pada server. Silakan coba lagi.', confirmButtonColor: '#4361ee' });
                        }
                    });
                }
            });
        }
        
        // ========== FUNGSI NOTIFIKASI ==========
        function markNotificationRead(notificationId) {
            if (!notificationId) return;
            $.ajax({
                url: '<?= base_url("peminjam/mark-notification-read") ?>',
                type: 'POST',
                data: { notification_id: notificationId },
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        const item = $(`.notification-item[data-id="${notificationId}"]`);
                        item.removeClass('unread');
                        item.find('.notification-dot').remove();
                        if (response.unread_count === 0) $('#notificationCount').remove();
                        else if ($('#notificationCount').length) $('#notificationCount').text(response.unread_count);
                    }
                }
            });
        }
        
        function markAllAsRead() {
            Swal.fire({
                title: 'Tandai Semua Dibaca?',
                text: 'Semua notifikasi akan ditandai telah dibaca',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4361ee',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Tandai',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url("peminjam/notifications/mark-read") ?>',
                        type: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                $('.notification-item').removeClass('unread');
                                $('.notification-dot').remove();
                                $('#notificationCount').remove();
                                Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Semua notifikasi telah ditandai dibaca', confirmButtonColor: '#4361ee' });
                            }
                        }
                    });
                }
            });
        }
        
        function escapeHtml(text) {
            if (!text) return text;
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>