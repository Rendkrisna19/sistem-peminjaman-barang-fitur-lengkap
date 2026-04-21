<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'Manajemen Alat & Kategori' ?> - Sistem Peminjaman Alat</title>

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

        .quick-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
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
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(67, 97, 238, 0.3);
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

        .stat-icon.tools { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: var(--primary); }
        .stat-icon.categories { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: var(--success); }
        .stat-icon.stock { background: linear-gradient(135deg, #fef3c7, #fde68a); color: var(--warning); }
        .stat-icon.good { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: var(--primary); }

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

        /* Tabs Custom */
        .nav-tabs-custom {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-radius: 60px;
            padding: 6px;
            display: inline-flex;
            gap: 8px;
            margin-bottom: 28px;
            border: 1px solid var(--glass-border);
        }

        .nav-tab {
            padding: 12px 28px;
            cursor: pointer;
            transition: var(--transition);
            color: var(--gray-600);
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: 40px;
            background: transparent;
        }

        .nav-tab:hover {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.1);
        }

        .nav-tab.active {
            background: var(--primary-gradient);
            color: white;
            box-shadow: var(--shadow-sm);
        }

        .nav-tab i {
            margin-right: 8px;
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
            margin: 20px 0 0 0;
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

        /* Badges */
        .stock-badge, .condition-badge {
            padding: 5px 14px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-block;
        }

        .stock-high { background: rgba(6, 214, 160, 0.15); color: #059669; }
        .stock-medium { background: rgba(255, 183, 3, 0.15); color: #d97706; }
        .stock-low { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        .condition-baik { background: rgba(6, 214, 160, 0.15); color: #059669; }
        .condition-rusak-ringan { background: rgba(255, 183, 3, 0.15); color: #d97706; }
        .condition-rusak-berat { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        /* Category Icon */
        .category-icon-small {
            width: 44px;
            height: 44px;
            background: var(--primary-soft);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.2rem;
        }

        /* Progress Bar */
        .progress {
            height: 6px;
            border-radius: 10px;
            background-color: var(--gray-200);
        }

        .progress-bar {
            background: var(--primary-gradient);
            border-radius: 10px;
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
            text-decoration: none;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-view { background: var(--primary); }
        .btn-edit { background: var(--warning); }
        .btn-delete { background: var(--danger); }
        .btn-stock { background: var(--success); }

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
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--gray-600);
            margin-bottom: 20px;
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
            max-height: 70vh;
            overflow-y: auto;
        }

        .modal-footer {
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding: 20px 26px;
        }

        /* Detail Modal Styles */
        .detail-image {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 20px;
        }

        .detail-info-group {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 18px;
            margin-bottom: 18px;
        }

        .detail-info-group h6 {
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 14px;
            font-size: 0.9rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: var(--gray-600);
            font-size: 0.85rem;
        }

        .detail-value {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.85rem;
        }

        .stock-detail {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        .stock-item {
            flex: 1;
            text-align: center;
            padding: 12px;
            border-radius: 16px;
        }

        .stock-item.good { background: rgba(6, 214, 160, 0.15); }
        .stock-item.light-damage { background: rgba(255, 183, 3, 0.15); }
        .stock-item.heavy-damage { background: rgba(239, 71, 111, 0.15); }
        .stock-item.lost { background: rgba(100, 116, 139, 0.15); }

        .stock-item .stock-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
        }

        .stock-item .stock-label {
            font-size: 0.7rem;
            color: var(--gray-600);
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
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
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
            .quick-actions { width: 100%; }
            .btn-add, .btn-outline-secondary { flex: 1; justify-content: center; }
            .nav-tabs-custom { width: 100%; justify-content: center; }
            .nav-tab { padding: 8px 16px; font-size: 0.8rem; }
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
                <a href="<?= base_url('admin/users') ?>" class="nav-link" data-tooltip="Manajemen User">
                    <i class="fas fa-users"></i>
                    <span>Manajemen User</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/tools') ?>" class="nav-link active" data-tooltip="Data Alat">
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
                <h1>Manajemen Alat & Kategori</h1>
                <p>Kelola semua alat dan kategori dalam sistem peminjaman ✨</p>
            </div>
            <div class="quick-actions">
                <a href="<?= base_url('admin/categories/create') ?>" class="btn-outline-secondary">
                    <i class="fas fa-tags"></i> Tambah Kategori
                </a>
                <a href="<?= base_url('admin/tools/create') ?>" class="btn-add">
                    <i class="fas fa-plus"></i> Tambah Alat
                </a>
                <a href="<?= base_url('admin/tools/repair') ?>" class="btn-add">
                    <i class="fas fa-wrench"></i> Perbaiki Alat
                </a>
            </div>
        </div>
        
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Stats Overview -->
        <?php
        $totalCategories = isset($categories) && is_array($categories) ? count($categories) : 0;
        $totalAlat = isset($tools) && is_array($tools) ? count($tools) : 0;
        $totalStok = 0;
        $baikCount = 0;

        if (isset($tools) && is_array($tools)) {
            foreach ($tools as $tool) {
                $totalStok += $tool['stok'] ?? 0;
                if (isset($tool['kondisi']) && $tool['kondisi'] == 'baik') $baikCount++;
            }
        }
        ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon categories">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="stat-number"><?= $totalCategories ?></div>
                <div class="stat-label">Total Kategori</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon tools">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="stat-number"><?= $totalAlat ?></div>
                <div class="stat-label">Total Jenis Alat</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stock">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="stat-number"><?= $totalStok ?></div>
                <div class="stat-label">Total Stok</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon good">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number"><?= $baikCount ?></div>
                <div class="stat-label">Alat Kondisi Baik</div>
            </div>
        </div>
        
        <!-- Tabs -->
        <div class="nav-tabs-custom">
            <div class="nav-tab active" data-tab="tools" onclick="switchTab('tools')">
                <i class="fas fa-tools"></i> Data Alat
            </div>
            <div class="nav-tab" data-tab="categories" onclick="switchTab('categories')">
                <i class="fas fa-tags"></i> Kategori Alat
            </div>
        </div>
        
        <!-- Tools Tab -->
        <div id="tools-tab-content">
            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-title">
                    <i class="fas fa-filter"></i>
                    <span>Filter Alat</span>
                </div>
                <div class="filter-group">
                    <div class="filter-item">
                        <label><i class="fas fa-tag me-1"></i> Kategori</label>
                        <select class="form-select" id="categoryFilter">
                            <option value="">Semua Kategori</option>
                            <?php if (isset($categories) && is_array($categories)): ?>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id_kategori'] ?>"><?= $category['nama_kategori'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="filter-item">
                        <label><i class="fas fa-chart-line me-1"></i> Kondisi</label>
                        <select class="form-select" id="conditionFilter">
                            <option value="">Semua Kondisi</option>
                            <option value="baik">Baik</option>
                            <option value="rusak ringan">Rusak Ringan</option>
                            <option value="rusak berat">Rusak Berat</option>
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
            
            <!-- Tools Table Card -->
            <div class="table-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tools"></i>
                        Daftar Alat
                    </h3>
                    <span class="badge-count" id="toolsCount"><?= $totalAlat ?> alat</span>
                </div>
                
                <?php if (isset($tools) && is_array($tools) && !empty($tools)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover" id="toolsTable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="8%">Foto</th>
                                    <th width="20%">Nama Alat</th>
                                    <th width="15%">Kategori</th>
                                    <th width="10%">Stok</th>
                                    <th width="15%">Harga Beli</th>
                                    <th width="12%">Kondisi</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($tools as $tool): 
                                    if (!isset($tool['id_alat'], $tool['nama_alat'])) continue;
                                    $stockClass = ($tool['stok'] ?? 0) >= 10 ? 'stock-high' : (($tool['stok'] ?? 0) >= 5 ? 'stock-medium' : 'stock-low');
                                    $conditionClass = 'condition-' . str_replace(' ', '-', $tool['kondisi'] ?? 'baik');
                                ?>
                                    <tr data-category="<?= $tool['id_kategori'] ?? '' ?>" data-condition="<?= $tool['kondisi'] ?? 'baik' ?>">
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <?php if (!empty($tool['foto_alat']) && file_exists(FCPATH . 'uploads/foto_alat/' . $tool['foto_alat'])): ?>
                                                <img src="<?= base_url('uploads/foto_alat/' . $tool['foto_alat']) ?>" style="width: 44px; height: 44px; object-fit: cover; border-radius: 14px; box-shadow: var(--shadow-sm);">
                                            <?php else: ?>
                                                <div class="category-icon-small" style="width: 44px; height: 44px;">
                                                    <i class="fas fa-toolbox"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= $tool['nama_alat'] ?></div>
                                            <small class="text-muted">ID: #<?= $tool['id_alat'] ?></small>
                                        </td>
                                        <td><?= $tool['nama_kategori'] ?? 'Tanpa Kategori' ?></td>
                                        <td><span class="stock-badge <?= $stockClass ?>"><?= $tool['stok'] ?? 0 ?> Unit</span></td>
                                        <td>Rp <?= number_format($tool['harga_beli'] ?? 0, 0, ',', '.') ?></td>
                                        <td><span class="condition-badge <?= $conditionClass ?>"><?= ucfirst($tool['kondisi'] ?? 'Baik') ?></span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="action-btn btn-view" onclick="showToolDetail(<?= htmlspecialchars(json_encode($tool), ENT_QUOTES) ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="action-btn btn-stock" onclick="showStockModal(<?= $tool['id_alat'] ?>, '<?= addslashes($tool['nama_alat']) ?>', <?= $tool['stok'] ?? 0 ?>)">
                                                    <i class="fas fa-boxes"></i>
                                                </button>
                                                <a href="<?= base_url('admin/tools/edit/' . $tool['id_alat']) ?>" class="action-btn btn-edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button onclick="confirmDelete(<?= $tool['id_alat'] ?>, '<?= addslashes($tool['nama_alat']) ?>')" class="action-btn btn-delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-tools"></i>
                        <h4>Belum ada alat</h4>
                        <p>Tambahkan alat pertama ke dalam sistem</p>
                        <a href="<?= base_url('admin/tools/create') ?>" class="btn-add">
                            <i class="fas fa-plus"></i> Tambah Alat
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Categories Tab -->
        <div id="categories-tab-content" style="display: none;">
            <div class="table-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tags"></i>
                        Daftar Kategori
                    </h3>
                    <span class="badge-count" id="categoriesCount"><?= $totalCategories ?> kategori</span>
                </div>
                
                <?php if (isset($categories) && is_array($categories) && !empty($categories)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover" id="categoriesTable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="35%">Kategori</th>
                                    <th width="20%">Jumlah Alat</th>
                                    <th width="25%">Persentase</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                $totalAlatKategori = array_sum(array_column($categories, 'jumlah_alat'));
                                foreach ($categories as $category):
                                    $percentage = $totalAlatKategori > 0 ? round(($category['jumlah_alat'] / $totalAlatKategori) * 100, 1) : 0;
                                ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="category-icon-small">
                                                    <i class="fas fa-tag"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark"><?= $category['nama_kategori'] ?></div>
                                                    <small class="text-muted">ID: #<?= $category['id_kategori'] ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= $category['jumlah_alat'] ?> alat</td>
                                        <td style="min-width: 180px;">
                                            <div class="progress mb-2">
                                                <div class="progress-bar" style="width: <?= $percentage ?>%"></div>
                                            </div>
                                            <small class="text-muted"><?= $percentage ?>% dari total alat</small>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="javascript:void(0)" onclick="filterByCategoryId(<?= $category['id_kategori'] ?>)" class="action-btn btn-view">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= base_url('admin/categories/edit/' . $category['id_kategori']) ?>" class="action-btn btn-edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button onclick="confirmDeleteCategory(<?= $category['id_kategori'] ?>, '<?= addslashes($category['nama_kategori']) ?>', <?= $category['jumlah_alat'] ?>)" class="action-btn btn-delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-tags"></i>
                        <h4>Belum ada kategori</h4>
                        <p>Tambahkan kategori pertama untuk mengorganisir alat</p>
                        <a href="<?= base_url('admin/categories/create') ?>" class="btn-add">
                            <i class="fas fa-plus"></i> Tambah Kategori
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-tags me-1" style="color: var(--primary);"></i> <?= $totalCategories ?> Kategori</span>
                <span><i class="fas fa-tools me-1" style="color: var(--success);"></i> <?= $totalAlat ?> Jenis Alat</span>
                <span><i class="fas fa-boxes me-1" style="color: var(--warning);"></i> <?= $totalStok ?> Total Stok</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small>
        </div>
    </div>
    
    <!-- Tool Detail Modal -->
    <div class="modal fade" id="toolDetailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-info-circle me-2"></i>Detail Alat
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="toolDetailBody"></div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stock Update Modal -->
    <div class="modal fade" id="stockModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-boxes me-2"></i>Update Stok
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="stockForm" method="post">
                    <div class="modal-body">
                        <?= csrf_field() ?>
                        <input type="hidden" id="toolId" name="tool_id">
                        <div class="mb-3">
                            <label class="form-label">Nama Alat</label>
                            <input type="text" class="form-control" id="toolName" readonly style="background: rgba(0,0,0,0.03); border-radius: 40px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok Saat Ini</label>
                            <input type="text" class="form-control" id="currentStock" readonly style="background: rgba(0,0,0,0.03); border-radius: 40px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Aksi</label>
                            <select class="form-select" id="stockAction" name="aksi" required style="border-radius: 40px;">
                                <option value="">Pilih Aksi</option>
                                <option value="tambah">Tambah Stok</option>
                                <option value="kurang">Kurangi Stok</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number" class="form-control" id="stockAmount" name="jumlah" min="1" required style="border-radius: 40px;">
                            <div class="form-text text-muted mt-2" id="stockPreview"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Batal
                        </button>
                        <button type="submit" class="btn-add">
                            <i class="fas fa-save me-2"></i>Update Stok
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
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        let toolsTable, categoriesTable;
        
        $(document).ready(function() {
            // Initialize DataTables
            if ($('#toolsTable tbody tr').length) {
                toolsTable = $('#toolsTable').DataTable({
                    responsive: false,
                    language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
                    pageLength: 10,
                    lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
                    order: [[0, 'asc']],
                    columnDefs: [{ targets: [0, 1, 7], orderable: false }]
                });
            }
            
            if ($('#categoriesTable tbody tr').length) {
                categoriesTable = $('#categoriesTable').DataTable({
                    responsive: false,
                    language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
                    pageLength: 10,
                    lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
                    order: [[0, 'asc']],
                    columnDefs: [{ targets: [0, 4], orderable: false }]
                });
            }
            
            // Filter functions
            function applyFilters() {
                const category = $('#categoryFilter').val();
                const condition = $('#conditionFilter').val().toLowerCase();
                
                if (toolsTable) {
                    toolsTable.rows().every(function() {
                        const row = this.node();
                        const rowCategory = $(row).data('category');
                        const rowCondition = $(row).data('condition');
                        let show = true;
                        
                        if (category && rowCategory != category) show = false;
                        if (condition && rowCondition !== condition) show = false;
                        
                        $(row).toggle(show);
                    });
                    toolsTable.draw(false);
                    $('#toolsCount').text(`${toolsTable.rows({ search: 'applied' }).count()} alat`);
                }
            }
            
            $('#applyFilterBtn').click(applyFilters);
            $('#resetFilterBtn').click(function() {
                $('#categoryFilter').val('');
                $('#conditionFilter').val('');
                applyFilters();
            });
            
            // Alert auto dismiss
            setTimeout(() => { $('.alert').alert('close'); }, 5000);
            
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
            
            // Stock preview
            $('#stockAction, #stockAmount').on('change keyup', function() {
                const action = $('#stockAction').val();
                const amount = parseInt($('#stockAmount').val()) || 0;
                const current = parseInt($('#currentStock').val()) || 0;
                if (action && amount > 0) {
                    $('#stockPreview').text(`Stok akan menjadi: ${action === 'tambah' ? current + amount : current - amount} unit`);
                } else {
                    $('#stockPreview').text('Masukkan jumlah stok yang akan ditambah/dikurangi');
                }
            });
            
            $('#stockForm').submit(function(e) {
                const action = $('#stockAction').val();
                const amount = parseInt($('#stockAmount').val());
                const current = parseInt($('#currentStock').val());
                
                if (!action) {
                    e.preventDefault();
                    Swal.fire({ icon: 'error', title: 'Perhatian!', text: 'Silakan pilih aksi', confirmButtonColor: '#4361ee' });
                    return;
                }
                if (!amount || amount <= 0) {
                    e.preventDefault();
                    Swal.fire({ icon: 'error', title: 'Perhatian!', text: 'Jumlah harus lebih dari 0', confirmButtonColor: '#4361ee' });
                    return;
                }
                if (action === 'kurang' && amount > current) {
                    e.preventDefault();
                    Swal.fire({ icon: 'error', title: 'Perhatian!', text: 'Jumlah pengurangan tidak boleh melebihi stok saat ini', confirmButtonColor: '#4361ee' });
                    return;
                }
            });
            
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
                }).then(result => {
                    if (result.isConfirmed) window.location.href = href;
                });
            });
        });
        
        function switchTab(tab) {
            $('.nav-tab').removeClass('active');
            $(`.nav-tab[data-tab="${tab}"]`).addClass('active');
            $('#tools-tab-content, #categories-tab-content').hide();
            $(`#${tab}-tab-content`).show();
            localStorage.setItem('activeToolsTab', tab);
            setTimeout(() => {
                if (tab === 'tools' && toolsTable) toolsTable.columns.adjust();
                else if (tab === 'categories' && categoriesTable) categoriesTable.columns.adjust();
            }, 100);
        }
        
        function filterByCategoryId(categoryId) {
            switchTab('tools');
            $('#categoryFilter').val(categoryId);
            $('#applyFilterBtn').click();
        }
        
        function showToolDetail(tool) {
            const stock = tool.stok || 0;
            const html = `
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        ${tool.foto_alat ? `<img src="<?= base_url('uploads/foto_alat/') ?>${tool.foto_alat}" class="detail-image">` : 
                            `<div style="height: 180px; background: var(--primary-soft); border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-toolbox" style="font-size: 4rem; color: var(--primary);"></i>
                            </div>`}
                    </div>
                    <div class="col-md-8">
                        <div class="detail-info-group">
                            <h6><i class="fas fa-info-circle"></i> Informasi Dasar</h6>
                            <div class="detail-row">
                                <span class="detail-label">Nama Alat</span>
                                <span class="detail-value"><strong>${tool.nama_alat}</strong></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">ID Alat</span>
                                <span class="detail-value">#${tool.id_alat}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Kategori</span>
                                <span class="detail-value">${tool.nama_kategori || 'Tanpa Kategori'}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Harga Beli</span>
                                <span class="detail-value">Rp ${new Intl.NumberFormat('id-ID').format(tool.harga_beli || 0)}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Kondisi</span>
                                <span class="detail-value">
                                    <span class="condition-badge condition-${(tool.kondisi || 'baik').replace(' ', '-')}">
                                        ${(tool.kondisi || 'Baik').charAt(0).toUpperCase() + (tool.kondisi || 'baik').slice(1)}
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                </div>
                ${tool.deskripsi ? `<div class="detail-info-group">
                    <h6><i class="fas fa-align-left"></i> Deskripsi</h6>
                    <p class="mb-0">${tool.deskripsi}</p>
                </div>` : ''}
            `;
            $('#toolDetailBody').html(html);
            new bootstrap.Modal(document.getElementById('toolDetailModal')).show();
        }
        
        function showStockModal(id, name, stock) {
            $('#toolId').val(id);
            $('#toolName').val(name);
            $('#currentStock').val(stock);
            $('#stockAction').val('');
            $('#stockAmount').val('');
            $('#stockPreview').text('Masukkan jumlah stok yang akan ditambah/dikurangi');
            $('#stockForm').attr('action', `<?= base_url('admin/tools/updateStock/') ?>${id}`);
            new bootstrap.Modal(document.getElementById('stockModal')).show();
        }
        
        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Hapus Alat?',
                html: `Anda akan menghapus <strong>${escapeHtml(name)}</strong>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef476f',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(result => {
                if (result.isConfirmed) window.location.href = `<?= base_url('admin/tools/delete/') ?>${id}`;
            });
        }
        
        function confirmDeleteCategory(id, name, count) {
            if (count > 0) {
                Swal.fire({
                    title: 'Tidak Dapat Dihapus',
                    html: `Kategori <strong>${escapeHtml(name)}</strong> masih digunakan oleh ${count} alat`,
                    icon: 'warning',
                    confirmButtonColor: '#4361ee',
                    confirmButtonText: 'OK'
                });
            } else {
                Swal.fire({
                    title: 'Hapus Kategori?',
                    html: `Anda akan menghapus <strong>${escapeHtml(name)}</strong>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef476f',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then(result => {
                    if (result.isConfirmed) window.location.href = `<?= base_url('admin/categories/delete/') ?>${id}`;
                });
            }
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