<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Notifikasi' ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts: Inter + Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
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
            position: relative;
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

        /* Notification Badge in Sidebar */
        .notification-badge {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--danger);
            color: white;
            border-radius: 40px;
            padding: 2px 8px;
            font-size: 0.65rem;
            min-width: 20px;
            text-align: center;
            font-weight: 700;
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
        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(6, 214, 160, 0.4);
        }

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
        .btn-danger-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 71, 111, 0.4);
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
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(67, 97, 238, 0.3);
        }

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

        .stat-icon.primary { background: rgba(67, 97, 238, 0.15); color: var(--primary); }
        .stat-icon.success { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .stat-icon.warning { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .stat-icon.info { background: rgba(59, 130, 246, 0.15); color: var(--info); }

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

        /* Filter Card */
        .filter-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            padding: 22px 28px;
            margin-bottom: 28px;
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

        /* Filter Buttons */
        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filter-btn {
            padding: 8px 18px;
            border-radius: 40px;
            border: 1px solid var(--gray-200);
            background: white;
            color: var(--gray-600);
            font-size: 0.8rem;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .filter-btn:hover {
            background: var(--primary-soft);
            color: var(--primary);
            border-color: var(--primary);
        }

        .filter-btn.active {
            background: var(--primary-gradient);
            color: white;
            border-color: var(--primary);
        }

        .filter-btn .badge {
            background: rgba(0, 0, 0, 0.1);
            color: inherit;
            padding: 2px 8px;
            border-radius: 40px;
            font-size: 0.65rem;
        }

        /* Search Box */
        .search-box {
            position: relative;
            flex: 1;
        }

        .search-box i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 0.85rem;
        }

        .search-box input {
            width: 100%;
            padding: 10px 16px 10px 42px;
            border: 1px solid var(--gray-200);
            border-radius: 40px;
            font-size: 0.85rem;
            transition: var(--transition);
            background: white;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        /* Notifications List */
        .notifications-list {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
            transition: var(--transition);
            cursor: pointer;
            position: relative;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .notification-item.unread {
            background: rgba(67, 97, 238, 0.08);
        }

        .notification-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid var(--glass-border);
        }

        .notification-icon i {
            font-size: 1.2rem;
        }

        .notification-content {
            flex: 1;
        }

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 8px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .notification-title {
            font-weight: 700;
            color: var(--dark);
            font-size: 0.9rem;
        }

        .notification-time {
            font-size: 0.7rem;
            color: var(--gray-500);
            background: rgba(0, 0, 0, 0.04);
            padding: 4px 10px;
            border-radius: 40px;
        }

        .notification-text {
            color: var(--gray-600);
            font-size: 0.8rem;
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .notification-meta {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .notification-type {
            font-size: 0.7rem;
            padding: 4px 12px;
            border-radius: 40px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .notification-type.peminjaman { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .notification-type.pengembalian { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .notification-type.denda { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .notification-type.peringatan { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .notification-type.info { background: rgba(59, 130, 246, 0.15); color: var(--info); }

        .notification-ref {
            font-size: 0.7rem;
            color: var(--gray-500);
        }

        .notification-actions {
            display: flex;
            gap: 8px;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .notification-item:hover .notification-actions {
            opacity: 1;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.85rem;
        }

        .action-btn.mark-read { background: var(--primary); }
        .action-btn.mark-read:hover { background: var(--primary-dark); transform: translateY(-2px); }
        .action-btn.delete { background: var(--danger); }
        .action-btn.delete:hover { background: #c9184a; transform: translateY(-2px); }

        .notification-dot {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 8px;
            height: 8px;
            background: var(--primary);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(67, 97, 238, 0); }
            100% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0); }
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

        /* Pagination */
        .pagination-custom {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 28px;
        }

        .page-link {
            border: 1px solid var(--gray-200);
            color: var(--gray-600);
            padding: 8px 14px;
            border-radius: 10px;
            transition: var(--transition);
            background: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
        }

        .page-link:hover {
            background: var(--primary-soft);
            color: var(--primary);
            border-color: var(--primary);
        }

        .page-item.active .page-link {
            background: var(--primary-gradient);
            color: white;
            border-color: var(--primary);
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

        /* Footer */
        .dashboard-footer {
            margin-top: 35px;
            padding: 20px;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.75rem;
        }

        /* Responsive */
        @media (max-width: 1200px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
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
            .quick-actions { width: 100%; flex-wrap: wrap; }
            .stats-grid { grid-template-columns: 1fr; }
            .filter-header { flex-direction: column; align-items: flex-start; gap: 12px; }
            .filter-buttons { justify-content: center; }
            .notification-header { flex-direction: column; align-items: flex-start; }
            .notification-time { align-self: flex-start; }
            .notification-actions { opacity: 1; margin-top: 12px; justify-content: flex-end; }
            .notification-item { flex-direction: column; align-items: flex-start; }
            .notification-icon { margin-bottom: 12px; }
            .notification-dot { top: 20px; right: 20px; }
        }
        @media (max-width: 576px) {
            .page-title h1 { font-size: 1.4rem; }
            .filter-card { padding: 16px 20px; }
            .filter-btn { width: 100%; justify-content: center; }
            .notification-item { padding: 16px; }
            .notification-icon { width: 40px; height: 40px; }
            .notification-icon i { font-size: 1rem; }
            .notification-meta { flex-direction: column; align-items: flex-start; gap: 8px; }
            .page-link { padding: 6px 12px; font-size: 0.75rem; }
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
                <?php 
                $namaUser = session()->get('user_nama') ?? ($user['nama'] ?? 'User');
                $fotoProfil = $user['foto_profil'] ?? null;
                if (!empty($fotoProfil) && file_exists(FCPATH . $fotoProfil)): ?>
                    <img src="<?= base_url($fotoProfil) ?>" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover;">
                <?php else: ?>
                    <?= strtoupper(substr($namaUser, 0, 1)) ?>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h3><?= $namaUser ?></h3>
                <p>Peminjam</p>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-item"><a href="<?= base_url('peminjam/dashboard') ?>" class="nav-link" data-tooltip="Dashboard"><i class="fas fa-home"></i><span>Dashboard</span></a></div>
            <div class="nav-item"><a href="<?= base_url('peminjam/tools') ?>" class="nav-link" data-tooltip="Daftar Alat"><i class="fas fa-tools"></i><span>Daftar Alat</span></a></div>
            <div class="nav-item"><a href="<?= base_url('peminjam/riwayat') ?>" class="nav-link" data-tooltip="Riwayat Peminjaman"><i class="fas fa-history"></i><span>Riwayat Peminjaman</span></a></div>
            <div class="nav-item"><a href="<?= base_url('peminjam/notifications') ?>" class="nav-link active" data-tooltip="Notifikasi"><i class="fas fa-bell"></i><span>Notifikasi</span><?php if(isset($stats['unread']) && $stats['unread'] > 0): ?><span class="notification-badge"><?= $stats['unread'] ?></span><?php endif; ?></a></div>
            <div class="nav-item"><a href="<?= base_url('peminjam/profile') ?>" class="nav-link" data-tooltip="Profil"><i class="fas fa-user"></i><span>Profil Saya</span></a></div>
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
                <h1>Notifikasi</h1>
                <p>Kelola semua notifikasi Anda ✨</p>
            </div>
            <div class="quick-actions">
                <a href="<?= base_url('peminjam/dashboard') ?>" class="btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Dashboard</a>
                <button class="btn-outline-secondary" onclick="window.location.reload()"><i class="fas fa-sync-alt"></i></button>
            </div>
        </div>
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon primary"><i class="fas fa-bell"></i></div><div class="stat-number"><?= $stats['total'] ?></div><div class="stat-label">Total Notifikasi</div></div>
            <div class="stat-card"><div class="stat-icon success"><i class="fas fa-envelope-open"></i></div><div class="stat-number"><?= $stats['read'] ?></div><div class="stat-label">Telah Dibaca</div></div>
            <div class="stat-card"><div class="stat-icon warning"><i class="fas fa-envelope"></i></div><div class="stat-number"><?= $stats['unread'] ?></div><div class="stat-label">Belum Dibaca</div></div>
            <div class="stat-card"><div class="stat-icon info"><i class="fas fa-chart-pie"></i></div><div class="stat-number"><?= count($stats['by_type']) ?></div><div class="stat-label">Kategori</div></div>
        </div>
        
        <!-- Filter Card -->
        <div class="filter-card">
            <div class="filter-header">
                <h4 class="filter-title"><i class="fas fa-filter"></i> Filter Notifikasi</h4>
                <div class="d-flex gap-2"><button class="btn-primary-custom btn-sm" onclick="markAllAsRead()" <?= $stats['unread'] == 0 ? 'disabled' : '' ?>><i class="fas fa-check-double me-2"></i> Tandai Semua Dibaca</button><button class="btn-danger-custom btn-sm" onclick="deleteAllNotifications()" <?= $stats['total'] == 0 ? 'disabled' : '' ?>><i class="fas fa-trash me-2"></i> Hapus Semua</button></div>
            </div>
            <div class="row g-3">
                <div class="col-lg-8"><div class="filter-buttons"><button class="filter-btn <?= $current_type == 'all' ? 'active' : '' ?>" onclick="filterNotifications('all')"><i class="fas fa-list"></i> Semua</button><button class="filter-btn <?= $current_type == 'peminjaman' ? 'active' : '' ?>" onclick="filterNotifications('peminjaman')"><i class="fas fa-clipboard-list"></i> Peminjaman <?php if(isset($stats['by_type']['peminjaman'])): ?><span class="badge"><?= $stats['by_type']['peminjaman'] ?></span><?php endif; ?></button><button class="filter-btn <?= $current_type == 'pengembalian' ? 'active' : '' ?>" onclick="filterNotifications('pengembalian')"><i class="fas fa-undo-alt"></i> Pengembalian <?php if(isset($stats['by_type']['pengembalian'])): ?><span class="badge"><?= $stats['by_type']['pengembalian'] ?></span><?php endif; ?></button><button class="filter-btn <?= $current_type == 'denda' ? 'active' : '' ?>" onclick="filterNotifications('denda')"><i class="fas fa-exclamation-circle"></i> Denda <?php if(isset($stats['by_type']['denda'])): ?><span class="badge"><?= $stats['by_type']['denda'] ?></span><?php endif; ?></button><button class="filter-btn <?= $current_type == 'peringatan' ? 'active' : '' ?>" onclick="filterNotifications('peringatan')"><i class="fas fa-exclamation-triangle"></i> Peringatan <?php if(isset($stats['by_type']['peringatan'])): ?><span class="badge"><?= $stats['by_type']['peringatan'] ?></span><?php endif; ?></button><button class="filter-btn <?= $current_type == 'info' ? 'active' : '' ?>" onclick="filterNotifications('info')"><i class="fas fa-info-circle"></i> Info <?php if(isset($stats['by_type']['info'])): ?><span class="badge"><?= $stats['by_type']['info'] ?></span><?php endif; ?></button></div></div>
                <div class="col-lg-4"><div class="d-flex gap-2"><div class="search-box"><i class="fas fa-search"></i><input type="text" id="searchInput" placeholder="Cari notifikasi..." value="<?= $search ?>"></div><button class="btn-outline-secondary" onclick="clearFilters()" title="Reset Filter"><i class="fas fa-undo"></i></button></div></div>
            </div>
            <div class="mt-3"><small class="text-muted"><i class="fas fa-info-circle me-1"></i> Menampilkan <?= count($notifications) ?> dari <?= $pager['total'] ?> notifikasi</small></div>
        </div>
        
        <!-- Notifications List -->
        <?php if (empty($notifications)): ?>
            <div class="empty-state"><i class="fas fa-bell-slash"></i><h4>Tidak Ada Notifikasi</h4><p>Belum ada notifikasi yang tersedia untuk Anda</p><?php if($current_type != 'all' || !empty($search)): ?><button class="btn-primary-custom" onclick="clearFilters()"><i class="fas fa-undo me-2"></i> Reset Filter</button><?php else: ?><a href="<?= base_url('peminjam/tools') ?>" class="btn-primary-custom"><i class="fas fa-tools me-2"></i> Lihat Alat Tersedia</a><?php endif; ?></div>
        <?php else: ?>
            <div class="notifications-list">
                <?php foreach ($notifications as $notif): ?>
                <div class="notification-item <?= empty($notif['is_dibaca']) ? 'unread' : '' ?>" data-id="<?= $notif['id_notifikasi'] ?>" onclick="showNotificationDetail(<?= $notif['id_notifikasi'] ?>)">
                    <div class="notification-icon"><?php $iconClass = 'fa-info-circle'; if(isset($notif['tipe'])) { if($notif['tipe'] == 'peminjaman') $iconClass = 'fa-clipboard-list'; elseif($notif['tipe'] == 'pengembalian') $iconClass = 'fa-undo-alt'; elseif($notif['tipe'] == 'denda') $iconClass = 'fa-exclamation-circle'; elseif($notif['tipe'] == 'peringatan') $iconClass = 'fa-exclamation-triangle'; } ?><i class="fas <?= $iconClass ?>" style="color: var(--primary);"></i></div>
                    <div class="notification-content">
                        <div class="notification-header"><div class="notification-title"><?= $notif['judul'] ?></div><div class="notification-time"><i class="far fa-clock me-1"></i><?= $notif['time_ago'] ?></div></div>
                        <div class="notification-text"><?= $notif['isi'] ?></div>
                        <div class="notification-meta"><span class="notification-type <?= $notif['tipe'] ?>"><i class="fas fa-tag"></i> <?= ucfirst($notif['tipe']) ?></span><?php if(!empty($notif['id_referensi'])): ?><span class="notification-ref"><i class="fas fa-hashtag"></i> ID: <?= $notif['id_referensi'] ?></span><?php endif; ?><span class="notification-ref"><i class="far fa-calendar-alt"></i> <?= $notif['formatted_date'] ?></span></div>
                    </div>
                    <?php if(empty($notif['is_dibaca'])): ?><span class="notification-dot"></span><?php endif; ?>
                    <div class="notification-actions"><?php if(empty($notif['is_dibaca'])): ?><button class="action-btn mark-read" onclick="event.stopPropagation(); markAsRead(<?= $notif['id_notifikasi'] ?>)"><i class="fas fa-check"></i></button><?php endif; ?><button class="action-btn delete" onclick="event.stopPropagation(); deleteNotification(<?= $notif['id_notifikasi'] ?>)"><i class="fas fa-trash"></i></button></div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if ($pager['total_pages'] > 1): ?>
            <div class="pagination-custom">
                <div class="page-item <?= $pager['current_page'] <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= base_url('peminjam/notifications?page=' . ($pager['current_page'] - 1) . '&type=' . $current_type . '&search=' . urlencode($search)) ?>"><i class="fas fa-chevron-left"></i></a></div>
                <?php for($i = 1; $i <= $pager['total_pages']; $i++): ?>
                    <?php if ($i == 1 || $i == $pager['total_pages'] || ($i >= $pager['current_page'] - 2 && $i <= $pager['current_page'] + 2)): ?>
                        <div class="page-item <?= $i == $pager['current_page'] ? 'active' : '' ?>"><a class="page-link" href="<?= base_url('peminjam/notifications?page=' . $i . '&type=' . $current_type . '&search=' . urlencode($search)) ?>"><?= $i ?></a></div>
                    <?php elseif ($i == $pager['current_page'] - 3 || $i == $pager['current_page'] + 3): ?>
                        <div class="page-item disabled"><span class="page-link">...</span></div>
                    <?php endif; ?>
                <?php endfor; ?>
                <div class="page-item <?= $pager['current_page'] >= $pager['total_pages'] ? 'disabled' : '' ?>"><a class="page-link" href="<?= base_url('peminjam/notifications?page=' . ($pager['current_page'] + 1) . '&type=' . $current_type . '&search=' . urlencode($search)) ?>"><i class="fas fa-chevron-right"></i></a></div>
            </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <!-- Footer -->
        <div class="dashboard-footer"><p class="mb-2"><i class="fas fa-bell me-2 text-primary"></i><strong>Sistem Peminjaman Alat</strong> &copy; <?= date('Y') ?></p><p class="mb-0 text-muted"><span class="text-primary fw-bold">Total: <?= $stats['total'] ?></span> • <span class="text-success fw-bold">Dibaca: <?= $stats['read'] ?></span> • <span class="text-warning fw-bold">Belum Dibaca: <?= $stats['unread'] ?></span></p></div>
    </div>
    
    <!-- Modal Detail Notifikasi -->
    <div class="modal fade" id="notificationModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title"><i class="fas fa-bell me-2 text-primary"></i> Detail Notifikasi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body" id="notificationModalBody"><div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div></div>
                <div class="modal-footer"><button type="button" class="btn-outline-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-2"></i>Tutup</button><button type="button" class="btn-primary-custom" id="modalMarkReadBtn" onclick="markAsReadFromModal()"><i class="fas fa-check me-2"></i>Tandai Dibaca</button></div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
    AOS.init({ duration: 800, once: true, offset: 100 });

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
        toggleBtn.click(function() { if (window.innerWidth >= 992) { sidebar.toggleClass('collapsed'); mainContent.toggleClass('expanded'); localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed')); const icon = toggleBtn.find('i'); if (sidebar.hasClass('collapsed')) icon.removeClass('fa-chevron-left').addClass('fa-chevron-right'); else icon.removeClass('fa-chevron-right').addClass('fa-chevron-left'); toggleBtn.css('transform', 'rotate(180deg)'); setTimeout(() => toggleBtn.css('transform', ''), 300); } });
        mobileToggle.click(function() { if (window.innerWidth < 992) { sidebar.toggleClass('show'); overlay.toggleClass('show'); mobileToggle.find('i').toggleClass('fa-bars fa-times'); $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto'); } });
        overlay.click(function() { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); });
        $('.nav-link').click(function() { if (window.innerWidth < 992) { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); } });
        
        let searchTimeout;
        $('#searchInput').on('input', function() { clearTimeout(searchTimeout); const val = $(this).val(); searchTimeout = setTimeout(() => { window.location.href = '<?= base_url("peminjam/notifications") ?>?type=<?= $current_type ?>&search=' + encodeURIComponent(val); }, 500); });
        
        $('#btnLogout').click(function(e) { e.preventDefault(); const href = $(this).attr('href'); Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) window.location.href = href; }); });
    });

    function filterNotifications(type) { const search = $('#searchInput').val(); window.location.href = '<?= base_url("peminjam/notifications") ?>?type=' + type + '&search=' + encodeURIComponent(search); }
    function clearFilters() { window.location.href = '<?= base_url("peminjam/notifications") ?>'; }
    
    function markAsRead(id) {
        $.ajax({ url: '<?= base_url("peminjam/notifications/mark-read/") ?>' + id, type: 'POST', dataType: 'json', success: function(response) {
            if (response.status === 'success') { const item = $(`.notification-item[data-id="${id}"]`); item.removeClass('unread'); item.find('.notification-dot').remove(); updateNotificationBadge(response.unread_count); Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Notifikasi telah ditandai dibaca', timer: 1500, showConfirmButton: false, confirmButtonColor: '#4361ee' }); }
        } });
    }
    
    function markAllAsRead() {
        Swal.fire({ title: 'Tandai Semua Dibaca?', text: 'Semua notifikasi akan ditandai telah dibaca', icon: 'question', showCancelButton: true, confirmButtonColor: '#4361ee', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Tandai', cancelButtonText: 'Batal' }).then((result) => {
            if (result.isConfirmed) { $.ajax({ url: '<?= base_url("peminjam/notifications/mark-read") ?>', type: 'POST', dataType: 'json', success: function(response) { if (response.status === 'success') { $('.notification-item').removeClass('unread'); $('.notification-dot').remove(); updateNotificationBadge(response.unread_count); Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Semua notifikasi telah ditandai dibaca', confirmButtonColor: '#4361ee' }).then(() => { location.reload(); }); } } }); }
        });
    }
    
    function deleteNotification(id) {
        Swal.fire({ title: 'Hapus Notifikasi?', text: 'Notifikasi yang dihapus tidak dapat dikembalikan', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal' }).then((result) => {
            if (result.isConfirmed) { $.ajax({ url: '<?= base_url("peminjam/notifications/delete/") ?>' + id, type: 'POST', dataType: 'json', success: function(response) { if (response.status === 'success') { $(`.notification-item[data-id="${id}"]`).fadeOut(300, function() { $(this).remove(); updateNotificationBadge(response.unread_count); if ($('.notification-item').length === 0) location.reload(); }); Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, timer: 1500, showConfirmButton: false, confirmButtonColor: '#4361ee' }); } } }); }
        });
    }
    
    function deleteAllNotifications() {
        Swal.fire({ title: 'Hapus Semua Notifikasi?', text: 'Semua notifikasi akan dihapus permanen', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Hapus Semua', cancelButtonText: 'Batal' }).then((result) => {
            if (result.isConfirmed) { $.ajax({ url: '<?= base_url("peminjam/notifications/delete-all") ?>', type: 'POST', dataType: 'json', success: function(response) { if (response.status === 'success') { Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, confirmButtonColor: '#4361ee' }).then(() => { location.reload(); }); } } }); }
        });
    }
    
    let currentNotificationId = null;
    
    function showNotificationDetail(id) {
        currentNotificationId = id;
        $('#notificationModalBody').html(`<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>`);
        $('#notificationModal').modal('show');
        $.ajax({ url: '<?= base_url("peminjam/notifications/detail/") ?>' + id, type: 'POST', dataType: 'json', success: function(response) {
            if (response.status === 'success') {
                const notif = response.notification;
                let iconClass = 'fa-info-circle', iconColor = 'var(--primary)', bgClass = 'primary-soft';
                if (notif.tipe === 'peminjaman') { iconClass = 'fa-clipboard-list'; iconColor = 'var(--success)'; bgClass = 'success-soft'; }
                else if (notif.tipe === 'pengembalian') { iconClass = 'fa-undo-alt'; iconColor = 'var(--warning)'; bgClass = 'warning-soft'; }
                else if (notif.tipe === 'denda') { iconClass = 'fa-exclamation-circle'; iconColor = 'var(--danger)'; bgClass = 'danger-soft'; }
                else if (notif.tipe === 'peringatan') { iconClass = 'fa-exclamation-triangle'; iconColor = 'var(--warning)'; bgClass = 'warning-soft'; }
                $('#notificationModalBody').html(`<div class="text-center mb-4"><div class="d-inline-block p-3 rounded-circle" style="background: rgba(67,97,238,0.1);"><i class="fas ${iconClass} fa-3x" style="color: ${iconColor}"></i></div></div><h5 class="text-center mb-3 fw-bold">${notif.judul}</h5><div class="mb-4 p-3" style="background: rgba(0,0,0,0.02); border-radius: 20px;"><p class="mb-0" style="font-size: 0.9rem; line-height: 1.6;">${notif.isi}</p></div><div class="row mb-3"><div class="col-6"><small class="text-muted d-block">Tipe</small><span class="badge" style="background: rgba(67,97,238,0.15); color: ${iconColor};">${notif.tipe}</span></div><div class="col-6"><small class="text-muted d-block">Tanggal</small><span class="fw-bold">${notif.formatted_date || notif.created_at}</span></div></div><div class="row mb-3"><div class="col-6"><small class="text-muted d-block">Status</small>${notif.is_dibaca ? '<span class="badge" style="background: rgba(6,214,160,0.15); color: var(--success);"><i class="fas fa-check-circle me-1"></i>Sudah Dibaca</span>' : '<span class="badge" style="background: rgba(255,183,3,0.15); color: var(--warning);"><i class="fas fa-clock me-1"></i>Belum Dibaca</span>'}</div>${notif.id_referensi ? `<div class="col-6"><small class="text-muted d-block">ID Referensi</small><span class="badge" style="background: rgba(59,130,246,0.15); color: var(--info);"><i class="fas fa-hashtag me-1"></i>${notif.id_referensi}</span></div>` : ''}</div>`);
                if (notif.is_dibaca) $('#modalMarkReadBtn').hide(); else $('#modalMarkReadBtn').show();
                $(`.notification-item[data-id="${id}"]`).removeClass('unread'); $(`.notification-item[data-id="${id}"] .notification-dot`).remove();
                updateNotificationBadge(response.unread_count);
            } else { $('#notificationModalBody').html(`<div class="text-center text-danger"><i class="fas fa-exclamation-circle fa-3x mb-3"></i><p>Gagal memuat detail notifikasi</p></div>`); }
        }, error: function() { $('#notificationModalBody').html(`<div class="text-center text-danger"><i class="fas fa-exclamation-circle fa-3x mb-3"></i><p>Terjadi kesalahan saat memuat data</p></div>`); } });
    }
    
    function markAsReadFromModal() { if (currentNotificationId) { markAsRead(currentNotificationId); $('#modalMarkReadBtn').hide(); } }
    
    function updateNotificationBadge(count) { const sidebarBadge = $('.nav-link.active .notification-badge'); if (count > 0) { if (sidebarBadge.length) { sidebarBadge.text(count); sidebarBadge.show(); } else { $('.nav-link.active').append(`<span class="notification-badge">${count}</span>`); } } else { sidebarBadge.remove(); } }
    
    setInterval(function() { $.ajax({ url: '<?= base_url("peminjam/get-latest-notifications") ?>', type: 'POST', data: { last_id: 0 }, dataType: 'json', success: function(response) { if (response.status === 'success') updateNotificationBadge(response.unread_count); } }); }, 30000);
    </script>
</body>
</html>