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

        .quick-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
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

        /* Return Header */
        .return-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 28px;
            padding-bottom: 28px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            flex-wrap: wrap;
            gap: 20px;
        }

        .return-id {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .return-title {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray-600);
            margin-bottom: 12px;
        }

        .return-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .return-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: var(--gray-600);
        }

        .return-meta i {
            color: var(--primary);
        }

        .return-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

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

        .badge-selesai {
            background: rgba(6, 214, 160, 0.15);
            color: var(--success);
        }

        .badge-denda {
            background: rgba(255, 183, 3, 0.15);
            color: var(--warning);
        }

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
            border: 1px solid var(--glass-border);
        }

        .info-card h4 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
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
            padding-bottom: 12px;
            border-bottom: 1px dashed rgba(0, 0, 0, 0.05);
        }

        .info-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .info-label {
            color: var(--gray-600);
            font-size: 0.8rem;
        }

        .info-value {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.85rem;
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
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
            font-size: 0.8rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .table tfoot {
            background: rgba(0, 0, 0, 0.02);
            font-weight: 600;
        }

        /* Condition Badges */
        .badge-kondisi {
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-block;
        }

        .badge-baik { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .badge-rusak-ringan { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .badge-rusak-berat { background: rgba(239, 71, 111, 0.15); color: var(--danger); }
        .badge-hilang { background: rgba(100, 116, 139, 0.15); color: var(--gray-600); }

        /* Condition Summary */
        .condition-summary {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 4px;
        }

        .condition-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
        }

        .condition-count {
            font-weight: 600;
            font-size: 0.8rem;
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 28px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: rgba(0, 0, 0, 0.05);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 24px;
            padding-left: 20px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -4px;
            top: 4px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary);
            border: 2px solid var(--white);
            box-shadow: 0 0 0 1px var(--primary);
        }

        .timeline-item.completed::before {
            background: var(--success);
            box-shadow: 0 0 0 1px var(--success);
        }

        .timeline-date {
            font-size: 0.75rem;
            color: var(--gray-600);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .timeline-content {
            background: rgba(255, 255, 255, 0.5);
            padding: 12px 16px;
            border-radius: 16px;
            font-size: 0.85rem;
            color: var(--dark);
        }

        /* Denda Card */
        .denda-card {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 24px;
            border: 1px solid var(--glass-border);
            margin-top: 16px;
        }

        .denda-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .denda-amount {
            font-size: 2rem;
            font-weight: 800;
            color: var(--danger);
            margin-bottom: 5px;
        }

        .denda-amount.text-success {
            color: var(--success);
        }

        .denda-label {
            color: var(--gray-600);
            font-size: 0.8rem;
        }

        .denda-breakdown {
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding-top: 20px;
            margin-top: 20px;
        }

        .denda-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed rgba(0, 0, 0, 0.05);
        }

        .denda-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .denda-item-total {
            display: flex;
            justify-content: space-between;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 2px solid rgba(0, 0, 0, 0.05);
            font-weight: 700;
            color: var(--danger);
        }

        .badge-count {
            background: var(--primary-soft);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Alert */
        .alert-custom {
            border-radius: 20px;
            border: none;
            padding: 16px 22px;
            margin-bottom: 28px;
        }
        .alert-success { background: rgba(6, 214, 160, 0.15); color: var(--success); border-left: 4px solid var(--success); }
        .alert-danger { background: rgba(239, 71, 111, 0.15); color: var(--danger); border-left: 4px solid var(--danger); }
        .alert-warning { background: rgba(255, 183, 3, 0.15); color: var(--warning); border-left: 4px solid var(--warning); }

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
        .empty-state h3 {
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 8px;
        }
        .empty-state p {
            color: var(--gray-600);
            margin-bottom: 24px;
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
            .return-header { flex-direction: column; align-items: flex-start; }
            .return-actions { width: 100%; }
            .btn-primary-custom, .btn-outline-secondary, .btn-outline-primary, .btn-danger-custom { width: 100%; justify-content: center; }
            .info-grid { grid-template-columns: 1fr; }
            .table-responsive { margin: 0 -16px; padding: 0 16px; width: calc(100% + 32px); }
        }
        @media (max-width: 576px) {
            .page-title h1 { font-size: 1.4rem; }
            .return-id { font-size: 1.5rem; }
            .return-meta { flex-direction: column; align-items: flex-start; gap: 8px; }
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
            <div class="nav-item"><a href="<?= base_url('admin/home') ?>" class="nav-link" data-tooltip="Dashboard"><i class="fas fa-home"></i><span>Dashboard</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/users') ?>" class="nav-link" data-tooltip="Manajemen User"><i class="fas fa-users"></i><span>Manajemen User</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/tools') ?>" class="nav-link" data-tooltip="Data Alat"><i class="fas fa-tools"></i><span>Data Alat</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/loans') ?>" class="nav-link" data-tooltip="Peminjaman"><i class="fas fa-hand-holding"></i><span>Peminjaman</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/returns') ?>" class="nav-link active" data-tooltip="Pengembalian"><i class="fas fa-undo-alt"></i><span>Pengembalian</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/activities') ?>" class="nav-link" data-tooltip="Log Aktivitas"><i class="fas fa-history"></i><span>Log Aktivitas</span></a></div>
            <div class="nav-item"><a href="<?= base_url('admin/reports') ?>" class="nav-link" data-tooltip="Laporan"><i class="fas fa-chart-bar"></i><span>Laporan</span></a></div>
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
                <h1>Detail Pengembalian</h1>
                <p>Informasi lengkap tentang pengembalian alat ✨</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/returns') ?>" class="btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
            </div>
        </div>
        
        <?php if (isset($return) && $return): ?>
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show"><div class="d-flex align-items-start"><i class="fas fa-check-circle me-3 mt-1"></i><div class="flex-grow-1"><h6 class="alert-heading mb-1">Berhasil!</h6><p class="mb-0 small"><?= session()->getFlashdata('success') ?></p></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show"><div class="d-flex align-items-start"><i class="fas fa-exclamation-triangle me-3 mt-1"></i><div class="flex-grow-1"><h6 class="alert-heading mb-1">Error!</h6><p class="mb-0 small"><?= session()->getFlashdata('error') ?></p></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div>
        <?php endif; ?>
        
        <!-- Return Header Card -->
        <div class="content-card">
            <div class="card-body">
                <div class="return-header">
                    <div>
                        <div class="return-id">#<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?></div>
                        <div class="return-title">Pengembalian dari Peminjaman #<?= str_pad($return['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?></div>
                        <div class="return-meta">
                            <span><i class="fas fa-user"></i> <?= $return['nama_peminjam'] ?? 'Tidak diketahui' ?></span>
                            <span><i class="fas fa-calendar"></i> <?= date('d/m/Y', strtotime($return['tanggal_dikembalikan'])) ?></span>
                            <span class="status-badge badge-selesai"><i class="fas fa-check-circle"></i> Selesai</span>
                            <?php if (($return['total_denda'] ?? 0) > 0): ?>
                                <span class="status-badge badge-denda"><i class="fas fa-money-bill-wave"></i> Ada Denda</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="return-actions">
                        <a href="<?= base_url('admin/returns/printReceipt/' . $return['id_pengembalian']) ?>" class="btn-primary-custom" target="_blank"><i class="fas fa-print me-1"></i> Cetak Struk</a>
                        <a href="<?= base_url('admin/returns/edit/' . $return['id_pengembalian']) ?>" class="btn-outline-primary"><i class="fas fa-edit me-1"></i> Edit</a>
                        <button onclick="confirmDelete(<?= $return['id_pengembalian'] ?>)" class="btn-danger-custom"><i class="fas fa-trash me-1"></i> Hapus</button>
                    </div>
                </div>
                
                <!-- Info Grid -->
                <div class="info-grid">
                    <div class="info-card">
                        <h4><i class="fas fa-info-circle"></i> Informasi Pengembalian</h4>
                        <div class="info-item"><span class="info-label">ID Peminjaman</span><span class="info-value">#<?= str_pad($return['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?></span></div>
                        <div class="info-item"><span class="info-label">Tanggal Pinjam</span><span class="info-value"><?= isset($return['tanggal_pinjam']) ? date('d/m/Y', strtotime($return['tanggal_pinjam'])) : '-' ?></span></div>
                        <div class="info-item"><span class="info-label">Jatuh Tempo</span><span class="info-value"><?= isset($return['tanggal_kembali']) ? date('d/m/Y', strtotime($return['tanggal_kembali'])) : '-' ?></span></div>
                        <div class="info-item"><span class="info-label">Tanggal Dikembalikan</span><span class="info-value"><?= date('d/m/Y', strtotime($return['tanggal_dikembalikan'])) ?></span></div>
                        <div class="info-item"><span class="info-label">Status</span><span class="info-value"><span class="status-badge badge-selesai">Selesai</span></span></div>
                    </div>
                    
                    <div class="info-card">
                        <h4><i class="fas fa-user-graduate"></i> Informasi Peminjam</h4>
                        <div class="info-item"><span class="info-label">Nama</span><span class="info-value"><?= $return['nama_peminjam'] ?? 'Tidak diketahui' ?></span></div>
                        <div class="info-item"><span class="info-label">Username</span><span class="info-value"><?= $return['username'] ?? '-' ?></span></div>
                        <div class="info-item"><span class="info-label">Kelas</span><span class="info-value"><?= $return['kelas'] ?? '-' ?></span></div>
                        <div class="info-item"><span class="info-label">NISN</span><span class="info-value"><?= $return['nisn'] ?? '-' ?></span></div>
                        <div class="info-item"><span class="info-label">No. HP</span><span class="info-value"><?= $return['no_hp'] ?? '-' ?></span></div>
                    </div>
                    
                    <div class="info-card">
                        <h4><i class="fas fa-clipboard-list"></i> Ringkasan Pengembalian</h4>
                        <div class="info-item"><span class="info-label">Total Alat</span><span class="info-value"><?= count($alat_details ?? []) ?> jenis</span></div>
                        <div class="info-item"><span class="info-label">Total Unit</span><span class="info-value"><?php $totalUnit = 0; foreach ($alat_details as $alat) { $totalUnit += $alat['jumlah']; } echo $totalUnit . ' unit'; ?></span></div>
                        <div class="info-item"><span class="info-label">Keterangan</span><span class="info-value"><?= $return['keterangan'] ?: 'Tidak ada keterangan' ?></span></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Timeline Card -->
        <div class="content-card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-stream"></i> Timeline Peminjaman & Pengembalian</h3></div>
            <div class="card-body">
                <div class="timeline">
                    <?php
                    $timelineItems = [['date' => $return['tanggal_pinjam'] ?? '', 'label' => 'Tanggal Pinjam', 'desc' => 'Peminjaman dimulai'],['date' => $return['tanggal_kembali'] ?? '', 'label' => 'Jatuh Tempo', 'desc' => 'Batas waktu pengembalian'],['date' => $return['tanggal_dikembalikan'], 'label' => 'Tanggal Dikembalikan', 'desc' => 'Alat dikembalikan']];
                    foreach ($timelineItems as $item): if (empty($item['date'])) continue; ?>
                    <div class="timeline-item completed">
                        <div class="timeline-date"><i class="far fa-calendar-alt"></i> <?= date('d F Y', strtotime($item['date'])) ?></div>
                        <div class="timeline-content"><strong><?= $item['label'] ?></strong><br><small class="text-muted"><?= $item['desc'] ?></small>
                        <?php if ($item['label'] == 'Tanggal Dikembalikan' && isset($return['tanggal_kembali'])): $telat_hari = floor((strtotime($return['tanggal_dikembalikan']) - strtotime($return['tanggal_kembali'])) / (60 * 60 * 24)); $telat_hari = max(0, $telat_hari); if ($telat_hari > 0): ?><br><small class="text-danger">Terlambat <?= $telat_hari ?> hari</small><?php else: ?><br><small class="text-success">Tepat waktu</small><?php endif; endif; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Alat yang Dikembalikan Card -->
        <div class="content-card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-tools"></i> Alat yang Dikembalikan</h3><span class="badge-count"><?= count($alat_details ?? []) ?> jenis</span></div>
            <div class="card-body">
                <?php if (!empty($alat_details)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead><tr><th width="5%">No</th><th width="25%">Nama Alat</th><th width="15%">Kategori</th><th width="10%" class="text-center">Jumlah Dipinjam</th><th width="35%">Kondisi Saat Dikembalikan</th><th width="10%" class="text-center">Denda Kerusakan</th></tr></thead>
                            <tbody>
                                <?php $totalJumlah = $totalBaik = $totalRusakRingan = $totalRusakBerat = $totalHilang = $totalDendaKerusakan = 0; ?>
                                <?php foreach ($alat_details as $index => $alat): 
                                    $totalJumlah += $alat['jumlah']; $totalBaik += $alat['kondisi_baik'] ?? 0; $totalRusakRingan += $alat['kondisi_rusak_ringan'] ?? 0; $totalRusakBerat += $alat['kondisi_rusak_berat'] ?? 0; $totalHilang += $alat['kondisi_hilang'] ?? 0; $totalDendaKerusakan += $alat['denda_kerusakan'] ?? 0;
                                ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td><td><strong><?= htmlspecialchars($alat['nama_alat']) ?></strong><?php if (isset($alat['kondisi_awal']) && $alat['kondisi_awal'] != 'baik'): ?><br><small class="text-muted">Kondisi awal: <span class="badge-kondisi <?= $alat['kondisi_awal'] == 'rusak_ringan' ? 'badge-rusak-ringan' : ($alat['kondisi_awal'] == 'rusak_berat' ? 'badge-rusak-berat' : 'badge-hilang') ?>"><?= $alat['kondisi_awal'] == 'rusak_ringan' ? 'Rusak Ringan' : ($alat['kondisi_awal'] == 'rusak_berat' ? 'Rusak Berat' : 'Hilang') ?></span></small><?php endif; ?></td><td><?= $alat['nama_kategori'] ?? 'Tanpa Kategori' ?></td><td class="text-center"><span class="badge" style="background: var(--primary-soft); color: var(--primary); padding: 6px 12px;"><?= $alat['jumlah'] ?> unit</span></td>
                                    <td><div class="condition-summary"><?php if (($alat['kondisi_baik'] ?? 0) > 0): ?><span class="condition-item"><span class="badge-kondisi badge-baik">Baik</span><span class="condition-count"><?= $alat['kondisi_baik'] ?> unit</span></span><?php endif; ?><?php if (($alat['kondisi_rusak_ringan'] ?? 0) > 0): ?><span class="condition-item"><span class="badge-kondisi badge-rusak-ringan">Rusak Ringan</span><span class="condition-count"><?= $alat['kondisi_rusak_ringan'] ?> unit</span></span><?php endif; ?><?php if (($alat['kondisi_rusak_berat'] ?? 0) > 0): ?><span class="condition-item"><span class="badge-kondisi badge-rusak-berat">Rusak Berat</span><span class="condition-count"><?= $alat['kondisi_rusak_berat'] ?> unit</span></span><?php endif; ?><?php if (($alat['kondisi_hilang'] ?? 0) > 0): ?><span class="condition-item"><span class="badge-kondisi badge-hilang">Hilang</span><span class="condition-count"><?= $alat['kondisi_hilang'] ?> unit</span></span><?php endif; ?></div></div>
                                    <td class="text-center"><?php if (($alat['denda_kerusakan'] ?? 0) > 0): ?><span class="text-danger fw-bold">Rp <?= number_format($alat['denda_kerusakan'], 0, ',', '.') ?></span><?php else: ?><span class="text-success">-</span><?php endif; ?></div>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr style="background: var(--gray-100);"><td colspan="3" class="text-end fw-bold">Total Keseluruhan:</div><td class="text-center fw-bold"><?= $totalJumlah ?> unit</div>
                                <td><div class="condition-summary"><?php if ($totalBaik > 0): ?><span class="condition-item"><span class="badge-kondisi badge-baik">Baik</span><span class="condition-count"><?= $totalBaik ?> unit</span></span><?php endif; ?><?php if ($totalRusakRingan > 0): ?><span class="condition-item"><span class="badge-kondisi badge-rusak-ringan">Rusak Ringan</span><span class="condition-count"><?= $totalRusakRingan ?> unit</span></span><?php endif; ?><?php if ($totalRusakBerat > 0): ?><span class="condition-item"><span class="badge-kondisi badge-rusak-berat">Rusak Berat</span><span class="condition-count"><?= $totalRusakBerat ?> unit</span></span><?php endif; ?><?php if ($totalHilang > 0): ?><span class="condition-item"><span class="badge-kondisi badge-hilang">Hilang</span><span class="condition-count"><?= $totalHilang ?> unit</span></span><?php endif; ?></div></div>
                                <td class="text-center fw-bold text-danger">Rp <?= number_format($totalDendaKerusakan, 0, ',', '.') ?></div>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state"><i class="fas fa-box-open"></i><h5>Tidak Ada Alat</h5><p>Data detail alat tidak ditemukan untuk pengembalian ini</p></div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Informasi Denda Card -->
        <div class="content-card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-money-bill-wave"></i> Informasi Denda</h3></div>
            <div class="card-body">
                <?php 
                $hasPenalty = ($return['total_denda'] ?? 0) > 0;
                $telat_hari = 0; $denda_telat = $return['denda_telat'] ?? 0; $denda_kerusakan = $return['total_denda_kerusakan'] ?? 0;
                if (isset($return['tanggal_kembali'])) { $telat_hari = floor((strtotime($return['tanggal_dikembalikan']) - strtotime($return['tanggal_kembali'])) / (60 * 60 * 24)); $telat_hari = max(0, $telat_hari); }
                ?>
                <div class="denda-card">
                    <?php if ($hasPenalty): ?>
                        <div class="denda-header"><div class="denda-amount">Rp <?= number_format($return['total_denda'] ?? 0, 0, ',', '.') ?></div><div class="denda-label">Total Denda yang Harus Dibayar</div></div>
                        <div class="denda-breakdown">
                            <div class="denda-item"><span>Denda Keterlambatan</span><span><?php if ($denda_telat > 0): ?><strong class="text-danger">Rp <?= number_format($denda_telat, 0, ',', '.') ?></strong><small class="text-muted d-block">(<?= $telat_hari ?> hari × Rp 5.000)</small><?php else: ?><span class="text-success">Rp 0</span><small class="text-muted d-block">(Tepat waktu)</small><?php endif; ?></span></div>
                            <div class="denda-item"><span>Denda Kerusakan/Kehilangan</span><span><?php if ($denda_kerusakan > 0): ?><strong class="text-danger">Rp <?= number_format($denda_kerusakan, 0, ',', '.') ?></strong><small class="text-muted d-block">(<?= $totalRusakRingan ?> rusak ringan, <?= $totalRusakBerat ?> rusak berat, <?= $totalHilang ?> hilang)</small><?php else: ?><span class="text-success">Rp 0</span><small class="text-muted d-block">(Semua alat dalam kondisi baik)</small><?php endif; ?></span></div>
                            <div class="denda-item-total"><span>Total Denda</span><span class="fw-bold">Rp <?= number_format($return['total_denda'] ?? 0, 0, ',', '.') ?></span></div>
                        </div>
                        <div class="mt-3 pt-3 border-top"><div class="denda-item"><span>Status Pembayaran</span><span><?php $status_payment = $return['status_pembayaran'] ?? 'belum_dibayar'; switch($status_payment): case 'lunas': echo '<span class="badge-kondisi badge-baik"><i class="fas fa-check-circle me-1"></i> LUNAS</span>'; break; case 'sebagian': echo '<span class="badge-kondisi badge-rusak-ringan"><i class="fas fa-clock me-1"></i> SEBAGIAN</span>'; break; default: echo '<span class="badge-kondisi badge-hilang"><i class="fas fa-hourglass me-1"></i> BELUM DIBAYAR</span>'; endswitch; ?></span></div></div>
                    <?php else: ?>
                        <div class="denda-header"><div class="denda-amount text-success">Rp 0</div><div class="denda-label">Tidak ada denda</div><p class="mt-3 text-muted mb-0"><i class="fas fa-check-circle text-success me-2"></i> Pengembalian dilakukan tepat waktu dan semua alat dalam kondisi baik</p></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <?php else: ?>
        <!-- No Data Found -->
        <div class="content-card"><div class="card-body"><div class="empty-state"><i class="fas fa-exclamation-triangle" style="color: var(--warning-color);"></i><h3>Pengembalian Tidak Ditemukan</h3><p>Data pengembalian yang Anda cari tidak ditemukan dalam sistem.</p><a href="<?= base_url('admin/returns') ?>" class="btn-primary-custom"><i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar</a></div></div></div>
        <?php endif; ?>
        
        <!-- Footer -->
        <div class="footer"><small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small></div>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay"><div class="spinner"></div></div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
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
            $('.nav-link').click(function() { if (window.innerWidth < 992) { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); } });
            setTimeout(() => { $('.alert').alert('close'); }, 5000);
            $('#btnLogout').click(function(e) { e.preventDefault(); const href = $(this).attr('href'); Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) window.location.href = href; }); });
        });
        
        function confirmDelete(returnId) {
            Swal.fire({ title: 'Hapus Data Pengembalian?', html: `Anda akan menghapus data pengembalian ini.<br><strong>Tindakan ini akan:</strong><br>• Menghapus data pengembalian<br>• Mengembalikan status peminjaman menjadi "dipinjam"<br>• Mengurangi stok alat kembali`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal', reverseButtons: true }).then((result) => { if (result.isConfirmed) { showLoading(); window.location.href = `<?= base_url('admin/returns/delete/') ?>${returnId}`; } });
        }
        
        function showLoading() { $('#loadingOverlay').fadeIn(); }
        function hideLoading() { $('#loadingOverlay').fadeOut(); }
    </script>
</body>
</html>