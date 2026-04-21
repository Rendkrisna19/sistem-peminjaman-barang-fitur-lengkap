<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Detail Peminjaman' ?> - Sistem Peminjaman Alat</title>
    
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

        .btn-success-custom {
            background: var(--success);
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
        }

        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(6, 214, 160, 0.4);
            color: white;
        }

        .btn-warning-custom {
            background: var(--warning);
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
        }

        .btn-warning-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 183, 3, 0.4);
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

        .btn-outline-primary {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid var(--primary);
            color: var(--primary);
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

        /* Loan Header */
        .loan-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 28px;
            padding-bottom: 28px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            flex-wrap: wrap;
            gap: 20px;
        }

        .loan-id {
            font-size: 2rem;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 8px;
        }

        .loan-title {
            font-size: 1rem;
            font-weight: 500;
            color: var(--gray-600);
            margin-bottom: 12px;
        }

        .loan-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .loan-meta span {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: var(--gray-600);
        }

        .loan-meta i {
            color: var(--primary);
            width: 18px;
        }

        /* Status Badge */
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

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 24px;
        }

        .info-card {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid var(--gray-200);
        }

        .info-card h4 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }

        .info-card h4 i {
            color: var(--primary);
            width: 24px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px dashed rgba(0, 0, 0, 0.05);
        }

        .info-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .info-label {
            color: var(--gray-600);
            font-size: 0.85rem;
        }

        .info-value {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.85rem;
        }

        /* Table */
        .table-responsive {
            margin: 0 -28px;
            padding: 0 28px;
            width: calc(100% + 56px);
        }

        .table {
            margin-bottom: 0;
            width: 100%;
        }

        .table > :not(caption) > * > * {
            padding: 14px 12px;
            vertical-align: middle;
            border-bottom-color: rgba(0, 0, 0, 0.05);
        }

        .table thead th {
            background: rgba(0, 0, 0, 0.02);
            color: var(--gray-700);
            font-weight: 700;
            font-size: 0.85rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .table tfoot {
            background: rgba(0, 0, 0, 0.02);
            font-weight: 600;
        }

        /* Badge Kondisi */
        .badge-kondisi {
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .badge-baik { background: rgba(6, 214, 160, 0.15); color: #059669; }
        .badge-rusak-ringan { background: rgba(255, 183, 3, 0.15); color: #d97706; }
        .badge-rusak-berat { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 9px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--primary), var(--primary-light), var(--gray-200));
        }

        .timeline-item {
            position: relative;
            margin-bottom: 28px;
            padding-left: 24px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -6px;
            top: 6px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--primary);
            border: 2px solid var(--white);
            box-shadow: 0 0 0 2px var(--primary);
        }

        .timeline-item.completed::before {
            background: var(--success);
            box-shadow: 0 0 0 2px var(--success);
        }

        .timeline-item.current::before {
            background: var(--warning);
            box-shadow: 0 0 0 2px var(--warning);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(255, 183, 3, 0.7); }
            70% { box-shadow: 0 0 0 6px rgba(255, 183, 3, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 183, 3, 0); }
        }

        .timeline-date {
            font-size: 0.75rem;
            color: var(--gray-600);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .timeline-content {
            background: rgba(255, 255, 255, 0.5);
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            color: var(--dark);
        }

        /* Status Tracking */
        .status-tracking {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-top: 16px;
        }

        .tracking-item {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .tracking-item.completed {
            background: rgba(6, 214, 160, 0.1);
            border-color: var(--success);
        }

        .tracking-item.completed .tracking-icon {
            color: var(--success);
        }

        .tracking-item.active {
            background: var(--primary-soft);
            border-color: var(--primary);
        }

        .tracking-item.active .tracking-icon {
            color: var(--primary);
        }

        .tracking-item.pending {
            opacity: 0.6;
        }

        .tracking-icon {
            font-size: 2rem;
            color: var(--gray-400);
            margin-bottom: 12px;
        }

        .tracking-label {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .tracking-date {
            font-size: 0.7rem;
            color: var(--gray-600);
        }

        /* Keterangan Box */
        .keterangan-box {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid var(--gray-200);
        }

        .keterangan-box p {
            margin-bottom: 0;
            color: var(--gray-700);
            line-height: 1.6;
            font-size: 0.9rem;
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

        .empty-state h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 24px;
        }

        /* Alert */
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

        .alert-warning {
            background: rgba(239, 71, 111, 0.15);
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        .alert-heading {
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 4px;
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
            flex-wrap: wrap;
        }

        /* Responsive */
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
            .status-tracking {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 16px;
            }
            .top-bar {
                margin-top: 65px;
                flex-direction: column;
                align-items: flex-start;
            }
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 18px;
            }
            .card-body {
                padding: 18px;
            }
            .loan-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .loan-actions {
                width: 100%;
            }
            .btn-add, .btn-success-custom, .btn-warning-custom, .btn-outline-secondary, .btn-outline-primary {
                width: 100%;
                justify-content: center;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .status-tracking {
                grid-template-columns: 1fr;
            }
            .table-responsive {
                margin: 0 -18px;
                padding: 0 18px;
                width: calc(100% + 36px);
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            .loan-id {
                font-size: 1.5rem;
            }
            .loan-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            .footer-stats {
                flex-direction: column;
                gap: 6px;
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
                <a href="<?= base_url('admin/reports') ?>" class="nav-link" data-tooltip="Laporan">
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
                <h1>Detail Peminjaman</h1>
                <p>Informasi lengkap tentang peminjaman alat ✨</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/loans') ?>" class="btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
                <button type="button" class="btn-outline-secondary" onclick="window.print()">
                    <i class="fas fa-print me-2"></i> Print
                </button>
            </div>
        </div>
        
        <?php if (isset($loan)): ?>
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fas fa-check-circle me-3 mt-1"></i>
                    <div class="flex-grow-1">
                        <h6 class="alert-heading mb-1">Berhasil!</h6>
                        <p class="mb-0 small"><?= session()->getFlashdata('success') ?></p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-warning alert-custom alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fas fa-exclamation-triangle me-3 mt-1"></i>
                    <div class="flex-grow-1">
                        <h6 class="alert-heading mb-1">Peringatan!</h6>
                        <p class="mb-0 small"><?= session()->getFlashdata('error') ?></p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Loan Header Card -->
        <div class="content-card">
            <div class="card-body">
                <div class="loan-header">
                    <div>
                        <div class="loan-id">#<?= $loan['id_peminjaman'] ?></div>
                        <div class="loan-title"><?= $loan['nama_alat'] ?? 'Peminjaman Alat' ?></div>
                        <div class="loan-meta">
                            <span>
                                <i class="fas fa-user"></i> <?= $loan['nama_peminjam'] ?>
                            </span>
                            <span>
                                <i class="fas fa-tag"></i> <?= $loan['nama_kategori'] ?? 'Tanpa Kategori' ?>
                            </span>
                            <span class="status-badge badge-<?= str_replace(' ', '-', $loan['status']) ?>">
                                <i class="fas fa-circle"></i>
                                <?= ucfirst($loan['status']) ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="loan-actions">
                        <?php if ($loan['status'] == 'menunggu'): ?>
                            <a href="<?= base_url('admin/loans/approve/' . $loan['id_peminjaman']) ?>" class="btn-success-custom" onclick="return confirmAction('Setujui peminjaman ini?')">
                                <i class="fas fa-check me-1"></i> Setujui
                            </a>
                            <a href="<?= base_url('admin/loans/reject/' . $loan['id_peminjaman']) ?>" class="btn-warning-custom" onclick="return confirmAction('Tolak peminjaman ini?')">
                                <i class="fas fa-times me-1"></i> Tolak
                            </a>
                        <?php elseif ($loan['status'] == 'disetujui'): ?>
                            <a href="<?= base_url('admin/loans/process/' . $loan['id_peminjaman']) ?>" class="btn-warning-custom" onclick="return confirmAction('Proses peminjaman ini?')">
                                <i class="fas fa-play me-1"></i> Proses
                            </a>
                        <?php elseif ($loan['status'] == 'dipinjam'): ?>
                            <a href="<?= base_url('admin/loans/return/' . $loan['id_peminjaman']) ?>" class="btn-add">
                                <i class="fas fa-undo-alt me-1"></i> Kembalikan
                            </a>
                        <?php endif; ?>
                        
                        <a href="<?= base_url('admin/loans/edit/' . $loan['id_peminjaman']) ?>" class="btn-outline-primary">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                    </div>
                </div>
                
                <!-- Info Grid -->
                <div class="info-grid">
                    <div class="info-card">
                        <h4><i class="fas fa-info-circle"></i> Informasi Dasar</h4>
                        <div class="info-item">
                            <span class="info-label">Tanggal Pinjam</span>
                            <span class="info-value"><?= date('d/m/Y', strtotime($loan['tanggal_pinjam'])) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Tanggal Kembali</span>
                            <span class="info-value"><?= date('d/m/Y', strtotime($loan['tanggal_kembali'])) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Durasi</span>
                            <span class="info-value">
                                <?php 
                                $durasi = floor((strtotime($loan['tanggal_kembali']) - strtotime($loan['tanggal_pinjam'])) / (60 * 60 * 24));
                                echo $durasi . ' hari';
                                ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Dibuat Pada</span>
                            <span class="info-value"><?= date('d/m/Y H:i', strtotime($loan['created_at'])) ?></span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h4><i class="fas fa-user-graduate"></i> Informasi Peminjam</h4>
                        <div class="info-item">
                            <span class="info-label">Nama</span>
                            <span class="info-value"><?= $loan['nama_peminjam'] ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Kelas</span>
                            <span class="info-value"><?= $loan['kelas_peminjam'] ?? '-' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">No. HP</span>
                            <span class="info-value"><?= $loan['no_hp_peminjam'] ?? '-' ?></span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h4><i class="fas fa-chart-bar"></i> Statistik</h4>
                        <?php 
                        $totalItems = 0;
                        $totalJenis = 0;
                        if (!empty($loan['details'])) {
                            $totalJenis = count($loan['details']);
                            foreach ($loan['details'] as $detail) {
                                $totalItems += $detail['jumlah'];
                            }
                        }
                        ?>
                        <div class="info-item">
                            <span class="info-label">Total Unit</span>
                            <span class="info-value"><?= $totalItems ?> unit</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Jenis Alat</span>
                            <span class="info-value"><?= $totalJenis ?> jenis</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status</span>
                            <span class="info-value">
                                <span class="status-badge badge-<?= str_replace(' ', '-', $loan['status']) ?>">
                                    <?= ucfirst($loan['status']) ?>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Timeline Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-stream"></i>
                    Timeline Peminjaman
                </h3>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php
                    $timelineItems = [
                        [
                            'date' => $loan['created_at'],
                            'label' => 'Peminjaman dibuat',
                            'status' => 'created'
                        ],
                        [
                            'date' => $loan['tanggal_pinjam'],
                            'label' => 'Tanggal pinjam',
                            'status' => 'borrowed'
                        ],
                        [
                            'date' => $loan['tanggal_kembali'],
                            'label' => 'Tanggal kembali',
                            'status' => 'returned'
                        ]
                    ];
                    
                    if ($loan['status'] == 'selesai' && isset($loan['updated_at'])) {
                        $timelineItems[] = [
                            'date' => $loan['updated_at'],
                            'label' => 'Peminjaman selesai',
                            'status' => 'completed'
                        ];
                    }
                    
                    foreach ($timelineItems as $index => $item):
                        $isCompleted = false;
                        $isCurrent = false;
                        
                        if ($item['status'] == 'created' || 
                            ($item['status'] == 'borrowed' && in_array($loan['status'], ['disetujui', 'dipinjam', 'selesai'])) ||
                            ($item['status'] == 'returned' && $loan['status'] == 'selesai') ||
                            ($item['status'] == 'completed')) {
                            $isCompleted = true;
                        }
                        
                        if (($item['status'] == 'borrowed' && $loan['status'] == 'menunggu') ||
                            ($item['status'] == 'returned' && $loan['status'] == 'dipinjam')) {
                            $isCurrent = true;
                        }
                    ?>
                    <div class="timeline-item <?= $isCompleted ? 'completed' : '' ?> <?= $isCurrent ? 'current' : '' ?>">
                        <div class="timeline-date">
                            <i class="far fa-calendar-alt"></i>
                            <?= date('d F Y H:i', strtotime($item['date'])) ?>
                        </div>
                        <div class="timeline-content">
                            <?= $item['label'] ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Alat yang Dipinjam Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tools"></i>
                    Alat yang Dipinjam
                </h3>
                <span class="badge-count"><?= count($loan['details'] ?? []) ?> jenis</span>
            </div>
            <div class="card-body">
                <?php if (!empty($loan['details'])): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="30%">Nama Alat</th>
                                    <th width="20%">Kategori</th>
                                    <th width="20%">Kondisi</th>
                                    <th width="15%" class="text-center">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $totalJumlah = 0; ?>
                                <?php foreach ($loan['details'] as $index => $detail): ?>
                                <?php $totalJumlah += $detail['jumlah']; ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= $detail['nama_alat'] ?></div>
                                        <?php if (isset($detail['stok'])): ?>
                                        <small class="text-muted">Stok: <?= $detail['stok'] ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $detail['nama_kategori'] ?? '-' ?></td>
                                    <td>
                                        <?php 
                                        $kondisiClass = '';
                                        switch($detail['kondisi'] ?? 'baik') {
                                            case 'baik':
                                                $kondisiClass = 'badge-baik';
                                                break;
                                            case 'rusak ringan':
                                                $kondisiClass = 'badge-rusak-ringan';
                                                break;
                                            case 'rusak berat':
                                                $kondisiClass = 'badge-rusak-berat';
                                                break;
                                            default:
                                                $kondisiClass = 'badge-secondary';
                                        }
                                        ?>
                                        <span class="badge-kondisi <?= $kondisiClass ?>">
                                            <?= ucfirst($detail['kondisi'] ?? 'baik') ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span style="background: var(--primary-soft); color: var(--primary); padding: 4px 12px; border-radius: 30px; font-weight: 600; font-size: 0.8rem;">
                                            <?= $detail['jumlah'] ?> unit
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end fw-semibold">Total:</td>
                                    <td class="text-center fw-semibold"><?= $totalJumlah ?> unit</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-box-open"></i>
                        <h5>Tidak Ada Alat</h5>
                        <p>Data detail alat tidak ditemukan untuk peminjaman ini</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Status Tracking Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history"></i>
                    Tracking Status
                </h3>
            </div>
            <div class="card-body">
                <div class="status-tracking">
                    <div class="tracking-item <?= in_array($loan['status'], ['menunggu', 'disetujui', 'dipinjam', 'selesai']) ? 'completed' : ($loan['status'] == 'menunggu' ? 'active' : 'pending') ?>">
                        <div class="tracking-icon">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <div class="tracking-label">Dibuat</div>
                        <div class="tracking-date"><?= date('d/m/Y', strtotime($loan['created_at'])) ?></div>
                    </div>
                    
                    <div class="tracking-item <?= in_array($loan['status'], ['disetujui', 'dipinjam', 'selesai']) ? 'completed' : ($loan['status'] == 'menunggu' ? 'active' : 'pending') ?>">
                        <div class="tracking-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="tracking-label">Disetujui</div>
                        <div class="tracking-date">
                            <?= in_array($loan['status'], ['disetujui', 'dipinjam', 'selesai']) ? 'Ya' : 'Menunggu' ?>
                        </div>
                    </div>
                    
                    <div class="tracking-item <?= in_array($loan['status'], ['dipinjam', 'selesai']) ? 'completed' : ($loan['status'] == 'disetujui' ? 'active' : 'pending') ?>">
                        <div class="tracking-icon">
                            <i class="fas fa-hand-holding"></i>
                        </div>
                        <div class="tracking-label">Diproses</div>
                        <div class="tracking-date">
                            <?= in_array($loan['status'], ['dipinjam', 'selesai']) ? 'Ya' : 'Menunggu' ?>
                        </div>
                    </div>
                    
                    <div class="tracking-item <?= $loan['status'] == 'selesai' ? 'completed' : ($loan['status'] == 'dipinjam' ? 'active' : 'pending') ?>">
                        <div class="tracking-icon">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <div class="tracking-label">Selesai</div>
                        <div class="tracking-date">
                            <?= $loan['status'] == 'selesai' ? 'Ya' : 'Dalam Proses' ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Keterangan Card -->
        <?php if (!empty($loan['keterangan'])): ?>
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-sticky-note"></i>
                    Keterangan
                </h3>
            </div>
            <div class="card-body">
                <div class="keterangan-box">
                    <p><?= nl2br($loan['keterangan']) ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-hand-holding me-1" style="color: var(--primary);"></i> Peminjaman #<?= $loan['id_peminjaman'] ?></span>
                <span><i class="fas fa-user me-1" style="color: var(--success);"></i> <?= $loan['nama_peminjam'] ?></span>
                <span><i class="fas fa-tools me-1" style="color: var(--warning);"></i> <?= $totalItems ?? 0 ?> Unit Dipinjam</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small>
        </div>
        
        <?php else: ?>
        <!-- No Data Found -->
        <div class="content-card">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i>
                    <h3>Peminjaman Tidak Ditemukan</h3>
                    <p>Data peminjaman yang Anda cari tidak ditemukan dalam sistem.</p>
                    <a href="<?= base_url('admin/loans') ?>" class="btn-add">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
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
            
            // Auto-dismiss alerts
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Check for overdue
            <?php if (isset($loan) && $loan['status'] == 'dipinjam'): ?>
            checkOverdue('<?= $loan['tanggal_kembali'] ?>', <?= $loan['id_peminjaman'] ?>);
            <?php endif; ?>
            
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
        });
        
        // Confirm action function
        function confirmAction(message) {
            return confirm(message);
        }
        
        // Check if loan is overdue
        function checkOverdue(returnDate, loanId) {
            const today = new Date();
            const returnDateTime = new Date(returnDate);
            
            if (returnDateTime < today) {
                Swal.fire({
                    title: 'Peminjaman Terlambat!',
                    html: `
                        Peminjaman ini telah melewati tanggal pengembalian.<br>
                        <strong>Jatuh Tempo: ${returnDate}</strong>
                    `,
                    icon: 'warning',
                    confirmButtonText: 'Proses Pengembalian',
                    cancelButtonText: 'Nanti',
                    showCancelButton: true,
                    confirmButtonColor: '#ffb703',
                    cancelButtonColor: '#6b7280',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '<?= base_url('admin/loans/return/') ?>' + loanId;
                    }
                });
            }
        }
        
        // Show loading overlay
        function showLoading() {
            $('#loadingOverlay').fadeIn();
        }
        
        // Hide loading overlay
        function hideLoading() {
            $('#loadingOverlay').fadeOut();
        }
    </script>
</body>
</html>