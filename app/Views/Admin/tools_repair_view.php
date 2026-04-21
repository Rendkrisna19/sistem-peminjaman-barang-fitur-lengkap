<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Perbaikan Alat Rusak' ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts: Inter + Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- SweetAlert2 -->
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

        .btn-outline-primary {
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

        .btn-outline-primary:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .btn-success-custom {
            background: var(--success);
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(6, 214, 160, 0.4);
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

        .stat-card:nth-child(1)::before { background: var(--warning); }
        .stat-card:nth-child(2)::before { background: var(--danger); }
        .stat-card:nth-child(3)::before { background: var(--gray-600); }
        .stat-card:nth-child(4)::before { background: var(--primary); }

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

        .stat-card:nth-child(1) .stat-icon { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .stat-card:nth-child(2) .stat-icon { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .stat-card:nth-child(3) .stat-icon { background: rgba(100, 116, 139, 0.15); color: var(--gray-600); }
        .stat-card:nth-child(4) .stat-icon { background: var(--primary-soft); color: var(--primary); }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 5px;
            line-height: 1.1;
        }

        .stat-card:nth-child(1) .stat-number { color: var(--warning); }
        .stat-card:nth-child(2) .stat-number { color: var(--danger); }
        .stat-card:nth-child(3) .stat-number { color: var(--gray-600); }
        .stat-card:nth-child(4) .stat-number { color: var(--primary); }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.85rem;
            margin: 0;
            font-weight: 500;
        }

        /* Section Card */
        .section-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            margin-bottom: 32px;
        }

        .section-header {
            padding: 22px 28px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary);
        }

        .section-badge {
            background: var(--primary-soft);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .card-body {
            padding: 28px;
        }

        /* Damage Grid */
        .damage-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 24px;
        }

        .damage-card {
            background: var(--white);
            border-radius: 24px;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
            overflow: hidden;
        }

        .damage-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(67, 97, 238, 0.3);
        }

        .damage-header {
            padding: 18px 22px;
            background: var(--primary-soft);
            border-bottom: 1px solid var(--gray-200);
        }

        .damage-header h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .damage-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.8);
            color: var(--primary);
        }

        .damage-body {
            padding: 20px 22px;
        }

        .damage-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .damage-stat {
            text-align: center;
            padding: 12px;
            border-radius: 16px;
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
        }

        .damage-stat .label {
            font-size: 0.7rem;
            color: var(--gray-600);
            margin-bottom: 5px;
        }

        .damage-stat .value {
            font-size: 1.3rem;
            font-weight: 700;
        }

        .damage-stat.ringan .value { color: var(--warning); }
        .damage-stat.berat .value { color: var(--danger); }
        .damage-stat.hilang .value { color: var(--gray-600); }

        .tool-info {
            margin-bottom: 20px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid var(--gray-200);
            font-size: 0.85rem;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-item .text-muted {
            color: var(--gray-600);
        }

        .btn-repair {
            width: 100%;
            padding: 12px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            background: var(--primary-gradient);
            border: none;
            color: white;
            transition: var(--transition);
        }

        .btn-repair:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-glow);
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

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 3.5rem;
            color: var(--gray-300);
            margin-bottom: 20px;
        }

        .empty-state h4 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        /* Modal Styling */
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
            font-weight: 700;
            color: var(--dark);
            font-size: 1.1rem;
        }

        .modal-header .modal-title i {
            color: var(--primary);
        }

        .modal-body {
            padding: 26px;
        }

        .modal-footer {
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 20px 26px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--gray-700);
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 40px;
            border: 1px solid var(--gray-200);
            padding: 10px 16px;
            font-size: 0.85rem;
            transition: var(--transition);
            background: white;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            outline: none;
        }

        .form-control[readonly] {
            background: rgba(0, 0, 0, 0.03);
        }

        textarea.form-control {
            border-radius: 20px;
        }

        .form-text {
            font-size: 0.7rem;
            color: var(--gray-600);
            margin-top: 6px;
        }

        .alert-info {
            background: rgba(59, 130, 246, 0.1);
            color: var(--primary);
            border: none;
            border-radius: 16px;
            padding: 14px;
            font-size: 0.85rem;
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

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Animation */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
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
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .damage-grid {
                grid-template-columns: 1fr;
            }
            .main-content {
                padding: 16px;
            }
            .quick-actions {
                width: 100%;
                flex-wrap: wrap;
            }
            .quick-actions a {
                flex: 1;
                text-align: center;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            .stats-grid {
                gap: 16px;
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
                <a href="<?= base_url('admin/tools/repair') ?>" class="nav-link active" data-tooltip="Perbaikan Alat">
                    <i class="fas fa-wrench"></i>
                    <span>Perbaikan Alat</span>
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
        </div>
        
        <div class="sidebar-footer">
            <a href="<?= base_url('logout') ?>" class="logout-btn" id="btnLogout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1><i class="fas fa-wrench me-2"></i> Perbaikan Alat Rusak</h1>
                <p>Kembalikan alat yang telah diperbaiki ke stok normal ✨</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/tools/repair/history') ?>" class="btn-outline-primary">
                    <i class="fas fa-history me-2"></i> Riwayat Perbaikan
                </a>
                <a href="<?= base_url('admin/tools') ?>" class="btn-add">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Alat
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
        
        <!-- Stats Overview -->
        <div class="stats-grid">
            <div class="stat-card" data-aos="fade-up">
                <div class="stat-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="stat-number"><?= $damageStats['rusak_ringan'] ?? 0 ?></div>
                <p class="stat-label">Alat Rusak Ringan</p>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-number"><?= $damageStats['rusak_berat'] ?? 0 ?></div>
                <p class="stat-label">Alat Rusak Berat</p>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-icon">
                    <i class="fas fa-question-circle"></i>
                </div>
                <div class="stat-number"><?= $damageStats['hilang'] ?? 0 ?></div>
                <p class="stat-label">Alat Hilang</p>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number"><?= ($damageStats['rusak_ringan'] ?? 0) + ($damageStats['rusak_berat'] ?? 0) + ($damageStats['hilang'] ?? 0) ?></div>
                <p class="stat-label">Total Bermasalah</p>
            </div>
        </div>
        
        <!-- Damage Tools List -->
        <div class="section-card" data-aos="fade-up">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-tools"></i>
                    Daftar Alat Rusak
                </h3>
                <span class="section-badge">
                    <i class="fas fa-box me-1"></i> <?= count($damagedTools) ?> Jenis Alat
                </span>
            </div>
            
            <div class="card-body">
                <?php if (!empty($damagedTools)): ?>
                    <div class="damage-grid">
                        <?php foreach ($damagedTools as $tool): 
                            $ringan = $tool['stok_rusak_ringan'] ?? 0;
                            $berat = $tool['stok_rusak_berat'] ?? 0;
                            $hilang = $tool['stok_hilang'] ?? 0;
                        ?>
                            <div class="damage-card">
                                <div class="damage-header">
                                    <h4><?= $tool['nama_alat'] ?></h4>
                                    <span class="damage-badge">
                                        <i class="fas fa-tag me-1"></i> <?= $tool['nama_kategori'] ?? 'Tanpa Kategori' ?>
                                    </span>
                                </div>
                                <div class="damage-body">
                                    <div class="damage-stats">
                                        <div class="damage-stat ringan">
                                            <div class="label">Rusak Ringan</div>
                                            <div class="value"><?= $ringan ?> unit</div>
                                        </div>
                                        <div class="damage-stat berat">
                                            <div class="label">Rusak Berat</div>
                                            <div class="value"><?= $berat ?> unit</div>
                                        </div>
                                        <div class="damage-stat hilang">
                                            <div class="label">Hilang</div>
                                            <div class="value"><?= $hilang ?> unit</div>
                                        </div>
                                    </div>
                                    
                                    <div class="tool-info">
                                        <div class="info-item">
                                            <span class="text-muted">Stok Baik</span>
                                            <strong><?= $tool['stok'] ?> unit</strong>
                                        </div>
                                        <div class="info-item">
                                            <span class="text-muted">Harga Beli</span>
                                            <strong>Rp <?= number_format($tool['harga_beli'], 0, ',', '.') ?></strong>
                                        </div>
                                    </div>
                                    
                                    <?php if ($ringan > 0 || $berat > 0 || $hilang > 0): ?>
                                        <button class="btn-repair" onclick="showRepairModal(<?= $tool['id_alat'] ?>, '<?= addslashes($tool['nama_alat']) ?>', <?= $ringan ?>, <?= $berat ?>, <?= $hilang ?>)">
                                            <i class="fas fa-wrench me-2"></i> Perbaiki Alat
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-check-circle"></i>
                        <h4>Tidak Ada Alat Rusak</h4>
                        <p>Semua alat dalam kondisi baik. Tidak ada alat yang perlu diperbaiki.</p>
                        <a href="<?= base_url('admin/tools') ?>" class="btn-add">
                            <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Alat
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-tools me-1" style="color: var(--warning);"></i> <?= $damageStats['rusak_ringan'] ?? 0 ?> Rusak Ringan</span>
                <span><i class="fas fa-exclamation-triangle me-1" style="color: var(--danger);"></i> <?= $damageStats['rusak_berat'] ?? 0 ?> Rusak Berat</span>
                <span><i class="fas fa-question-circle me-1" style="color: var(--gray-600);"></i> <?= $damageStats['hilang'] ?? 0 ?> Hilang</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small>
        </div>
    </div>
    
    <!-- Repair Modal -->
    <div class="modal fade" id="repairModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-wrench me-2"></i> Perbaiki Alat
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="repairForm" method="post">
                    <div class="modal-body">
                        <?= csrf_field() ?>
                        <input type="hidden" id="repairToolId" name="tool_id">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Alat</label>
                            <input type="text" class="form-control" id="repairToolName" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Kerusakan</label>
                            <select class="form-select" id="repairDamageType" name="jenis_kerusakan" required>
                                <option value="">Pilih jenis kerusakan</option>
                                <option value="rusak_ringan">Rusak Ringan</option>
                                <option value="rusak_berat">Rusak Berat</option>
                                <option value="hilang">Hilang</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah yang Diperbaiki</label>
                            <input type="number" class="form-control" id="repairAmount" name="jumlah" min="1" required>
                            <div class="form-text" id="repairAmountHint">Masukkan jumlah alat yang akan dikembalikan ke stok</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan (Opsional)</label>
                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Catatan tentang perbaikan alat..."></textarea>
                        </div>
                        
                        <div class="alert alert-info" id="repairInfoAlert" style="display: none;">
                            <i class="fas fa-info-circle me-2"></i>
                            <span id="repairInfoText"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-outline-primary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Batal
                        </button>
                        <button type="submit" class="btn-add" id="repairSubmitBtn">
                            <i class="fas fa-check me-2"></i> Proses Perbaikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        let currentToolData = {
            id: null,
            name: '',
            ringan: 0,
            berat: 0,
            hilang: 0
        };
        
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({
                duration: 800,
                once: true,
                offset: 50
            });
            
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
            
            // Logout confirmation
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
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                });
            });
            
            // Auto-dismiss alerts
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Repair modal validation
            $('#repairDamageType').change(function() {
                const damageType = $(this).val();
                let maxAmount = 0;
                let infoText = '';
                
                switch(damageType) {
                    case 'rusak_ringan':
                        maxAmount = currentToolData.ringan;
                        infoText = `Stok rusak ringan tersedia: ${maxAmount} unit. Alat akan dipindahkan ke stok baik.`;
                        break;
                    case 'rusak_berat':
                        maxAmount = currentToolData.berat;
                        infoText = `Stok rusak berat tersedia: ${maxAmount} unit. Alat akan dipindahkan ke stok baik.`;
                        break;
                    case 'hilang':
                        maxAmount = currentToolData.hilang;
                        infoText = `Stok hilang tersedia: ${maxAmount} unit. Alat akan dikembalikan ke stok baik.`;
                        break;
                    default:
                        maxAmount = 0;
                        infoText = '';
                }
                
                $('#repairAmount').attr('max', maxAmount);
                $('#repairAmountHint').html(`Maksimal: ${maxAmount} unit`);
                $('#repairInfoText').html(infoText);
                
                if (maxAmount > 0) {
                    $('#repairInfoAlert').show();
                    $('#repairAmount').val(1);
                    $('#repairSubmitBtn').prop('disabled', false);
                } else {
                    $('#repairInfoAlert').hide();
                    $('#repairAmount').val('');
                    $('#repairSubmitBtn').prop('disabled', true);
                }
            });
            
            $('#repairAmount').on('input', function() {
                const amount = parseInt($(this).val());
                const maxAmount = parseInt($(this).attr('max'));
                
                if (amount > maxAmount) {
                    $(this).val(maxAmount);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Jumlah Melebihi Stok',
                        text: `Jumlah tidak boleh melebihi stok tersedia (${maxAmount} unit)`,
                        toast: true,
                        timer: 3000,
                        showConfirmButton: false,
                        position: 'top-end'
                    });
                }
            });
            
            // Form submission
            $('#repairForm').submit(function(e) {
                e.preventDefault();
                
                const damageType = $('#repairDamageType').val();
                const amount = parseInt($('#repairAmount').val());
                let maxAmount = 0;
                let damageName = '';
                
                switch(damageType) {
                    case 'rusak_ringan':
                        maxAmount = currentToolData.ringan;
                        damageName = 'Rusak Ringan';
                        break;
                    case 'rusak_berat':
                        maxAmount = currentToolData.berat;
                        damageName = 'Rusak Berat';
                        break;
                    case 'hilang':
                        maxAmount = currentToolData.hilang;
                        damageName = 'Hilang';
                        break;
                }
                
                if (!damageType) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Silakan pilih jenis kerusakan!',
                        confirmButtonColor: '#4361ee'
                    });
                    return;
                }
                
                if (amount > maxAmount) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Jumlah Melebihi Stok',
                        text: `Jumlah tidak boleh melebihi stok ${damageName} yang tersedia (${maxAmount} unit)`,
                        confirmButtonColor: '#4361ee'
                    });
                    return;
                }
                
                if (amount <= 0 || isNaN(amount)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Jumlah harus lebih dari 0!',
                        confirmButtonColor: '#4361ee'
                    });
                    return;
                }
                
                // Confirm
                Swal.fire({
                    title: 'Konfirmasi Perbaikan',
                    html: `Anda akan memperbaiki <strong>${amount}</strong> unit alat <strong>${escapeHtml(currentToolData.name)}</strong> dengan status <strong>${damageName}</strong>.<br><br>Alat akan dipindahkan ke stok baik.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#06d6a0',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Perbaiki!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingOverlay').show();
                        this.submit();
                    }
                });
            });
        });
        
        function showRepairModal(toolId, toolName, ringan, berat, hilang) {
            currentToolData = {
                id: toolId,
                name: toolName,
                ringan: ringan,
                berat: berat,
                hilang: hilang
            };
            
            $('#repairToolId').val(toolId);
            $('#repairToolName').val(toolName);
            $('#repairDamageType').val('');
            $('#repairAmount').val('');
            $('#repairAmount').attr('max', 0);
            $('#repairAmountHint').html('Masukkan jumlah alat yang akan dikembalikan ke stok');
            $('#repairInfoAlert').hide();
            $('#repairSubmitBtn').prop('disabled', true);
            
            $('#repairForm').attr('action', `<?= base_url('admin/tools/repair/') ?>${toolId}`);
            
            const repairModal = new bootstrap.Modal(document.getElementById('repairModal'));
            repairModal.show();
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