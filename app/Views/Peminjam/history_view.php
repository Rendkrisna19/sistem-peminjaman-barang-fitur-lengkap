<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Riwayat Peminjaman' ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts: Inter + Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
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

        .stat-card.total::before { background: var(--primary); }
        .stat-card.active::before { background: var(--info); }
        .stat-card.completed::before { background: var(--success); }
        .stat-card.process_return::before { background: var(--warning); }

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

        .stat-card.total .stat-icon { background: rgba(67, 97, 238, 0.15); color: var(--primary); }
        .stat-card.active .stat-icon { background: rgba(59, 130, 246, 0.15); color: var(--info); }
        .stat-card.completed .stat-icon { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .stat-card.process_return .stat-icon { background: rgba(255, 183, 3, 0.15); color: var(--warning); }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 5px;
            line-height: 1.1;
        }

        .stat-card.total .stat-number { color: var(--primary); }
        .stat-card.active .stat-number { color: var(--info); }
        .stat-card.completed .stat-number { color: var(--success); }
        .stat-card.process_return .stat-number { color: var(--warning); }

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
            padding: 3px 10px;
            border-radius: 40px;
            font-size: 0.65rem;
            font-weight: 600;
        }

        .section-badge {
            background: var(--primary-soft);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Status Tabs */
        .status-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            padding: 6px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
        }

        .status-tab {
            flex: 1;
            padding: 10px 16px;
            text-align: center;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            background: transparent;
            color: var(--gray-600);
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .status-tab:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .status-tab.active {
            background: var(--primary-gradient);
            color: white;
            box-shadow: var(--shadow-glow);
        }

        .status-tab-count {
            background: rgba(0, 0, 0, 0.05);
            padding: 2px 8px;
            border-radius: 40px;
            font-size: 0.65rem;
            font-weight: 600;
        }

        .status-tab.active .status-tab-count {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        /* Status Section */
        .status-section {
            display: none;
        }

        .status-section.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* History Grid */
        .history-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 24px;
        }

        .history-card {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            border: 1px solid var(--glass-border);
            padding: 20px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .history-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: rgba(67, 97, 238, 0.3);
        }

        .history-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .history-card.menunggu::before { background: var(--warning); }
        .history-card.disetujui::before { background: var(--primary); }
        .history-card.dipinjam::before { background: var(--info); }
        .history-card.selesai::before { background: var(--success); }
        .history-card.ditolak::before { background: var(--danger); }
        .history-card.proses_pengembalian::before { background: var(--warning); }

        .history-card.overdue {
            border-left: 4px solid var(--danger);
        }

        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .history-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .history-subtitle {
            font-size: 0.75rem;
            color: var(--gray-600);
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .history-details {
            margin-bottom: 16px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: var(--gray-600);
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .detail-value {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.8rem;
            text-align: right;
        }

        /* Action Buttons */
        .history-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 16px;
        }

        .action-btn {
            padding: 8px 14px;
            border-radius: 40px;
            border: none;
            font-weight: 600;
            font-size: 0.75rem;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
            flex: 1;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .btn-detail {
            background: rgba(67, 97, 238, 0.15);
            color: var(--primary);
        }
        .btn-detail:hover { background: var(--primary); color: white; }

        .btn-return {
            background: rgba(59, 130, 246, 0.15);
            color: var(--info);
        }
        .btn-return:hover { background: var(--info); color: white; }

        .btn-cancel {
            background: rgba(239, 71, 111, 0.15);
            color: var(--danger);
        }
        .btn-cancel:hover { background: var(--danger); color: white; }

        .btn-waiting {
            background: rgba(100, 116, 139, 0.15);
            color: var(--gray-600);
            cursor: not-allowed;
        }

        /* Summary Section */
        .summary-section {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            padding: 28px;
            margin-top: 28px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            text-align: center;
        }

        .summary-item {
            padding: 16px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.5);
        }

        .summary-number {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .summary-label {
            font-size: 0.75rem;
            color: var(--gray-600);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }
        .empty-state h4 {
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 8px;
        }
        .empty-state p {
            color: var(--gray-600);
            margin-bottom: 20px;
        }

        /* Filter Section */
        .filter-section {
            background: rgba(255, 255, 255, 0.4);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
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

        /* Footer */
        .footer {
            margin-top: 35px;
            padding-top: 22px;
            border-top: 1px solid rgba(0, 0, 0, 0.06);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.75rem;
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
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .history-grid { grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); }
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
            .stats-grid { grid-template-columns: 1fr; }
            .card-header { flex-direction: column; align-items: flex-start; padding: 18px 20px; }
            .card-body { padding: 20px; }
            .history-grid { grid-template-columns: 1fr; }
            .history-header { flex-direction: column; align-items: flex-start; }
            .history-actions { flex-direction: column; }
            .action-btn { width: 100%; }
            .status-tabs { flex-direction: column; }
            .status-tab { width: 100%; }
            .summary-grid { grid-template-columns: 1fr; }
            .filter-section .row > div { margin-bottom: 12px; }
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
        <!-- <div class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-chevron-left"></i>
        </div> -->
        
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
            <div class="nav-item">
                <a href="<?= base_url('peminjam/dashboard') ?>" class="nav-link" data-tooltip="Dashboard">
                    <i class="fas fa-home"></i><span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('peminjam/tools') ?>" class="nav-link" data-tooltip="Daftar Alat">
                    <i class="fas fa-tools"></i><span>Daftar Alat</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('peminjam/riwayat') ?>" class="nav-link active" data-tooltip="Riwayat Peminjaman">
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
                <h1>Riwayat Peminjaman</h1>
                <p>Riwayat peminjaman alat Anda ✨</p>
            </div>
            <div class="quick-actions">
                <a href="<?= base_url('peminjam/dashboard') ?>" class="btn-outline-primary"><i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard</a>
            </div>
        </div>
        
        <!-- Stats Overview -->
        <div class="stats-grid" data-aos="fade-up">
            <div class="stat-card total"><div class="stat-icon"><i class="fas fa-list"></i></div><div class="stat-number"><?= count($riwayat ?? []) ?></div><div class="stat-label">Total Peminjaman</div></div>
            <div class="stat-card active"><div class="stat-icon"><i class="fas fa-hand-holding"></i></div><div class="stat-number"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (in_array($i['status'] ?? '', ['dipinjam', 'disetujui']) ? 1 : 0); }, 0) ?></div><div class="stat-label">Peminjaman Aktif</div></div>
            <div class="stat-card completed"><div class="stat-icon"><i class="fas fa-check-circle"></i></div><div class="stat-number"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'selesai' ? 1 : 0); }, 0) ?></div><div class="stat-label">Selesai</div></div>
            <div class="stat-card process_return"><div class="stat-icon"><i class="fas fa-sync-alt"></i></div><div class="stat-number"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'proses_pengembalian' ? 1 : 0); }, 0) ?></div><div class="stat-label">Proses Pengembalian</div></div>
        </div>
        
        <!-- Status Navigation Tabs -->
        <div class="content-card" data-aos="fade-up">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-filter"></i> Filter Status</h3></div>
            <div class="card-body">
                <div class="status-tabs">
                    <button class="status-tab active" data-status="all"><i class="fas fa-list"></i> Semua Status <span class="status-tab-count"><?= count($riwayat ?? []) ?></span></button>
                    <button class="status-tab" data-status="waiting"><i class="fas fa-clock"></i> Menunggu <span class="status-tab-count"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'menunggu' ? 1 : 0); }, 0) ?></span></button>
                    <button class="status-tab" data-status="active"><i class="fas fa-hand-holding"></i> Peminjaman Aktif <span class="status-tab-count"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (in_array($i['status'] ?? '', ['dipinjam', 'disetujui']) ? 1 : 0); }, 0) ?></span></button>
                    <button class="status-tab" data-status="proses_pengembalian"><i class="fas fa-sync-alt"></i> Proses Pengembalian <span class="status-tab-count"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'proses_pengembalian' ? 1 : 0); }, 0) ?></span></button>
                    <button class="status-tab" data-status="completed"><i class="fas fa-check-circle"></i> Selesai <span class="status-tab-count"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'selesai' ? 1 : 0); }, 0) ?></span></button>
                    <button class="status-tab" data-status="rejected"><i class="fas fa-times-circle"></i> Ditolak <span class="status-tab-count"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'ditolak' ? 1 : 0); }, 0) ?></span></button>
                </div>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="content-card" data-aos="fade-up">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-filter"></i> Filter Riwayat</h3></div>
            <div class="card-body">
                <form action="<?= base_url('peminjam/riwayat') ?>" method="GET" class="row g-3">
                    <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select" id="filterStatus"><option value="all" <?= ($filter_status ?? '') == 'all' ? 'selected' : '' ?>>Semua Status</option><option value="menunggu" <?= ($filter_status ?? '') == 'menunggu' ? 'selected' : '' ?>>Menunggu</option><option value="disetujui" <?= ($filter_status ?? '') == 'disetujui' ? 'selected' : '' ?>>Disetujui</option><option value="dipinjam" <?= ($filter_status ?? '') == 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option><option value="proses_pengembalian" <?= ($filter_status ?? '') == 'proses_pengembalian' ? 'selected' : '' ?>>Proses Pengembalian</option><option value="selesai" <?= ($filter_status ?? '') == 'selesai' ? 'selected' : '' ?>>Selesai</option><option value="ditolak" <?= ($filter_status ?? '') == 'ditolak' ? 'selected' : '' ?>>Ditolak</option></select></div>
                    <div class="col-md-3"><label class="form-label">Bulan</label><select name="bulan" class="form-select" id="filterBulan"><option value="">Semua Bulan</option><?php for($i = 1; $i <= 12; $i++): ?><option value="<?= sprintf('%02d', $i) ?>" <?= ($filter_bulan ?? '') == sprintf('%02d', $i) ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $i, 1)) ?></option><?php endfor; ?></select></div>
                    <div class="col-md-3"><label class="form-label">Tahun</label><select name="tahun" class="form-select" id="filterTahun"><option value="">Semua Tahun</option><?php for($i = date('Y'); $i >= date('Y') - 5; $i--): ?><option value="<?= $i ?>" <?= ($filter_tahun ?? '') == $i ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></div>
                    <div class="col-md-3 d-flex align-items-end"><div class="d-flex gap-2"><button type="submit" class="btn-primary-custom"><i class="fas fa-search me-2"></i> Filter</button><a href="<?= base_url('peminjam/riwayat') ?>" class="btn-outline-secondary"><i class="fas fa-redo me-2"></i> Reset</a></div></div>
                </form>
            </div>
        </div>
        
        <!-- Semua Riwayat -->
        <div class="status-section active" id="section-all">
            <div class="content-card" data-aos="fade-up">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-list"></i> Semua Riwayat Peminjaman</h3><span class="section-badge"><i class="fas fa-circle me-1"></i> <?= count($riwayat ?? []) ?> peminjaman</span></div>
                <div class="card-body">
                    <?php if (!empty($riwayat)): ?>
                        <div class="history-grid">
                            <?php foreach ($riwayat as $r): 
                                $is_overdue = ($r['status'] == 'dipinjam' && !empty($r['tanggal_kembali']) && strtotime($r['tanggal_kembali']) < time());
                            ?>
                            <div class="history-card <?= $r['status'] ?> <?= $is_overdue ? 'overdue' : '' ?>">
                                <div class="history-header"><div><h4 class="history-title">Peminjaman #<?= str_pad($r['id_peminjaman'], 5, '0', STR_PAD_LEFT) ?></h4><p class="history-subtitle"><i class="fas fa-boxes me-1"></i> <?= $r['total_alat'] ?? 0 ?> alat<?php if ($is_overdue): ?><span class="badge-overdue"><i class="fas fa-exclamation-triangle me-1"></i> Telat</span><?php endif; ?></p></div><span class="status-badge badge-<?= $r['status'] ?>"><i class="fas fa-circle"></i> <?= ucfirst($r['status']) ?></span></div>
                                <div class="history-details"><div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-alt"></i> Tanggal Pinjam</span><span class="detail-value"><?= !empty($r['tanggal_pinjam']) ? date('d/m/Y', strtotime($r['tanggal_pinjam'])) : '-' ?></span></div><div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-check"></i> Tanggal Kembali</span><span class="detail-value"><?= !empty($r['tanggal_kembali']) ? date('d/m/Y', strtotime($r['tanggal_kembali'])) : '-' ?></span></div><div class="detail-item"><span class="detail-label"><i class="fas fa-cubes"></i> Jumlah Alat</span><span class="detail-value"><span class="badge-count"><?= $r['total_alat'] ?? 0 ?></span> alat</span></div>
                                <?php if($r['status'] == 'selesai'): ?>
                                    <div class="detail-item mt-2 pt-2 border-top"><span class="detail-label"><i class="fas fa-money-bill-wave"></i> Total Denda</span><span class="detail-value"><?php if(isset($r['total_denda']) && $r['total_denda'] > 0): ?><span class="text-danger fw-bold">Rp <?= number_format($r['total_denda'], 0, ',', '.') ?></span><?php else: ?><span class="text-success"><i class="fas fa-check-circle me-1"></i>Tidak ada denda</span><?php endif; ?></span></div>
                                <?php endif; ?>
                                <?php if($r['status'] == 'dipinjam' && $is_overdue): ?>
                                    <div class="detail-item mt-2 pt-2 border-top"><span class="detail-label text-danger"><i class="fas fa-exclamation-triangle"></i> Peringatan</span><span class="detail-value text-danger"><small>Terlambat pengembalian</small></span></div>
                                <?php endif; ?>
                                </div>
                                <div class="history-actions">
                                    <a href="<?= base_url('peminjam/riwayat/detail/' . $r['id_peminjaman']) ?>" class="action-btn btn-detail"><i class="fas fa-eye"></i> Detail</a>
                                    <?php if($r['status'] == 'menunggu'): ?><button class="action-btn btn-cancel" onclick="cancelLoan(<?= $r['id_peminjaman'] ?>)"><i class="fas fa-times"></i> Batalkan</button><?php endif; ?>
                                    <?php if($r['status'] == 'dipinjam'): ?><button class="action-btn btn-return <?= $is_overdue ? 'btn-danger' : '' ?>" onclick="ajukanPengembalian(<?= $r['id_peminjaman'] ?>)"><i class="fas fa-undo"></i> <?= $is_overdue ? 'Segera Kembalikan' : 'Ajukan Pengembalian' ?></button><?php endif; ?>
                                    <?php if($r['status'] == 'proses_pengembalian'): ?><button class="action-btn btn-waiting" disabled><i class="fas fa-clock"></i> Menunggu Konfirmasi</button><?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state"><i class="fas fa-inbox"></i><h4>Tidak ada riwayat peminjaman</h4><p>Anda belum pernah melakukan peminjaman alat</p><a href="<?= base_url('peminjam/tools') ?>" class="btn-primary-custom mt-3"><i class="fas fa-tools me-2"></i> Pinjam Alat</a></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Summary -->
        <div class="summary-section" data-aos="fade-up">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-pie"></i> Ringkasan Status Peminjaman</h3></div>
            <div class="summary-grid">
                <div class="summary-item"><div class="summary-number" style="color: var(--info);"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (in_array($i['status'] ?? '', ['dipinjam', 'disetujui']) ? 1 : 0); }, 0) ?></div><div class="summary-label"><span class="status-badge badge-dipinjam">Aktif</span></div><small class="text-muted">Sedang dipinjam</small></div>
                <div class="summary-item"><div class="summary-number" style="color: var(--warning);"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'menunggu' ? 1 : 0); }, 0) ?></div><div class="summary-label"><span class="status-badge badge-menunggu">Menunggu</span></div><small class="text-muted">Tunggu konfirmasi</small></div>
                <div class="summary-item"><div class="summary-number" style="color: var(--warning);"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'proses_pengembalian' ? 1 : 0); }, 0) ?></div><div class="summary-label"><span class="status-badge badge-proses_pengembalian">Proses Pengembalian</span></div><small class="text-muted">Menunggu konfirmasi petugas</small></div>
                <div class="summary-item"><div class="summary-number" style="color: var(--success);"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'selesai' ? 1 : 0); }, 0) ?></div><div class="summary-label"><span class="status-badge badge-selesai">Selesai</span></div><small class="text-muted">Telah dikembalikan</small></div>
                <div class="summary-item"><div class="summary-number" style="color: var(--danger);"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'ditolak' ? 1 : 0); }, 0) ?></div><div class="summary-label"><span class="status-badge badge-ditolak">Ditolak</span></div><small class="text-muted">Pengajuan ditolak</small></div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer"><small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small></div>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay"><div class="spinner"></div></div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
    AOS.init({ duration: 800, once: true, offset: 50 });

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
        
        const savedStatus = localStorage.getItem('activeHistoryTab') || 'all';
        $('.status-tab').click(function() { const status = $(this).data('status'); $('.status-tab').removeClass('active'); $(this).addClass('active'); $('.status-section').removeClass('active'); $(`#section-${status}`).addClass('active'); localStorage.setItem('activeHistoryTab', status); });
        $(`.status-tab[data-status="${savedStatus}"]`).click();
        setTimeout(() => { $('.alert').alert('close'); }, 5000);
    });

    function ajukanPengembalian(loanId) {
        Swal.fire({ title: 'Ajukan Pengembalian?', html: `<div class="text-start mb-3"><p>Anda akan mengajukan pengembalian untuk peminjaman #${loanId.toString().padStart(5, '0')}</p><div class="alert alert-info" role="alert" style="background: rgba(59,130,246,0.15); color: #3b82f6;"><i class="fas fa-info-circle me-2"></i><strong>Perhatian:</strong> Setelah diajukan, status akan berubah menjadi "Proses Pengembalian". Petugas akan memverifikasi kondisi alat.</div></div>`, icon: 'question', showCancelButton: true, confirmButtonColor: '#17a2b8', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Ajukan!', cancelButtonText: 'Batal' }).then((result) => {
            if (result.isConfirmed) { showLoading(); fetch(`<?= base_url('peminjam/riwayat/ajukanPengembalian/') ?>${loanId}`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } }).then(response => response.json()).then(data => { hideLoading(); if (data.status === 'success') { Swal.fire({ icon: 'success', title: 'Berhasil!', html: `<p>${data.message}</p><div class="alert alert-success mt-3" style="background: rgba(6,214,160,0.15); color: #06d6a0;"><i class="fas fa-check-circle me-2"></i>Status peminjaman sekarang: <span class="badge badge-proses_pengembalian" style="background: rgba(255,183,3,0.15); color: #ffb703;">Proses Pengembalian</span></div>`, confirmButtonColor: '#4361ee' }).then(() => { location.reload(); }); } else { Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message, confirmButtonColor: '#4361ee' }); } }).catch(error => { hideLoading(); Swal.fire({ icon: 'error', title: 'Error!', text: 'Terjadi kesalahan pada server', confirmButtonColor: '#4361ee' }); }); }
        });
    }

    function cancelLoan(loanId) {
        Swal.fire({ title: 'Batalkan Peminjaman?', text: 'Apakah Anda yakin ingin membatalkan peminjaman ini?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Batalkan!', cancelButtonText: 'Batal' }).then((result) => {
            if (result.isConfirmed) { showLoading(); fetch(`<?= base_url('peminjam/riwayat/cancel/') ?>${loanId}`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } }).then(response => response.json()).then(data => { hideLoading(); if (data.status === 'success') { Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message, confirmButtonColor: '#4361ee' }).then(() => { location.reload(); }); } else { Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message, confirmButtonColor: '#4361ee' }); } }).catch(error => { hideLoading(); Swal.fire({ icon: 'error', title: 'Error!', text: 'Terjadi kesalahan pada server', confirmButtonColor: '#4361ee' }); }); }
        });
    }

    function showLoading() { $('#loadingOverlay').fadeIn(); }
    function hideLoading() { $('#loadingOverlay').fadeOut(); }
    </script>
</body>
</html>