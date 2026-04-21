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
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    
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

        /* Form Styling */
        .form-section {
            margin-bottom: 32px;
            padding-bottom: 32px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .form-section-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-section-title i {
            color: var(--primary);
            font-size: 0.9rem;
            width: 32px;
            height: 32px;
            background: var(--primary-soft);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .form-label .required {
            color: var(--danger);
            font-size: 0.9rem;
        }

        .input-group {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
            background: white;
        }

        .input-group:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .input-group-text {
            background-color: var(--gray-50);
            border: none;
            color: var(--gray-600);
            padding: 0 16px;
            min-width: 46px;
            justify-content: center;
        }

        .form-control, .form-select {
            border: none;
            padding: 12px 16px;
            font-size: 0.9rem;
            transition: var(--transition);
            height: 48px;
            background: white;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: none;
        }

        textarea.form-control {
            height: auto;
            min-height: 100px;
        }

        .form-text {
            font-size: 0.7rem;
            color: var(--gray-600);
            margin-top: 6px;
            display: block;
        }

        .form-text i {
            color: var(--primary);
        }

        /* Select2 Customization */
        .select2-container--bootstrap-5 {
            width: 100% !important;
        }

        .select2-container--bootstrap-5 .select2-selection {
            border: 1px solid var(--gray-200) !important;
            border-radius: 16px !important;
            min-height: 48px !important;
            padding: 8px 12px !important;
            background-color: var(--white) !important;
        }

        .select2-container--bootstrap-5.select2-container--focus .select2-selection {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2) !important;
        }

        .select2-container--bootstrap-5 .select2-selection__arrow {
            height: 46px !important;
            right: 12px !important;
        }

        /* Filter Section */
        .filter-section {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 24px;
            border: 1px solid var(--glass-border);
        }

        /* Tool Cards */
        .scrollable-container {
            max-height: 500px;
            overflow-y: auto;
            padding-right: 8px;
        }

        .scrollable-container::-webkit-scrollbar {
            width: 6px;
        }

        .scrollable-container::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 4px;
        }

        .scrollable-container::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 4px;
        }

        .tool-card {
            background: white;
            border-radius: 20px;
            border: 1px solid var(--gray-200);
            padding: 18px;
            margin-bottom: 16px;
            transition: var(--transition);
            cursor: pointer;
        }

        .tool-card:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow-md);
            transform: translateY(-3px);
        }

        .tool-card.selected {
            border-color: var(--success);
            background: rgba(6, 214, 160, 0.1);
        }

        .tool-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .tool-info h6 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .tool-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 6px;
        }

        .tool-meta span {
            font-size: 0.75rem;
            color: var(--gray-600);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .stock-badge {
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .stock-available { background: rgba(6, 214, 160, 0.15); color: var(--success); }
        .stock-low { background: rgba(255, 183, 3, 0.15); color: var(--warning); }
        .stock-none { background: rgba(239, 71, 111, 0.15); color: var(--danger); }

        .tool-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-top: 16px;
            gap: 12px;
        }

        .quantity-input {
            width: 80px;
            text-align: center;
            height: 38px;
            font-size: 0.85rem;
            border: 1px solid var(--gray-200);
            border-radius: 40px;
            padding: 0 12px;
        }

        .btn-sm-custom {
            padding: 8px 20px;
            font-size: 0.8rem;
            border-radius: 40px;
            font-weight: 600;
            border: none;
            transition: var(--transition);
            cursor: pointer;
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
            background: var(--success);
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

        .btn-warning-custom {
            background: var(--warning);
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
        .btn-warning-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 183, 3, 0.4);
        }

        .btn-outline-danger {
            border: 1px solid var(--danger);
            background: transparent;
            color: var(--danger);
            padding: 8px 16px;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.8rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-outline-danger:hover {
            background: var(--danger);
            color: white;
        }

        /* Cart Items */
        .cart-badge {
            background: var(--primary-soft);
            color: var(--primary);
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-left: 12px;
        }

        .cart-item {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 18px;
            margin-bottom: 12px;
            border: 1px solid var(--glass-border);
            transition: var(--transition);
        }

        .cart-item:hover {
            border-color: var(--primary);
        }

        .cart-item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
        }

        .cart-item-info h6 {
            font-size: 0.95rem;
            font-weight: 700;
            margin-bottom: 6px;
            color: var(--dark);
        }

        .cart-item-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .cart-item-meta span {
            font-size: 0.7rem;
            color: var(--gray-600);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .quantity-control .btn {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 10px;
            border: 1px solid var(--gray-200);
            background: white;
            color: var(--gray-700);
        }

        .quantity-control .btn:hover {
            background: var(--primary-soft);
            border-color: var(--primary);
            color: var(--primary);
        }

        .quantity-display {
            width: 60px;
            text-align: center;
            height: 34px;
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 0 8px;
            font-weight: 500;
        }

        .empty-cart {
            text-align: center;
            padding: 50px 20px;
            color: var(--gray-600);
        }

        .empty-cart i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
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
        .alert-info { background: rgba(59, 130, 246, 0.15); color: var(--info); border-left: 4px solid var(--info); }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 28px;
            margin-top: 28px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            flex-wrap: wrap;
            gap: 16px;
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

        .table th {
            font-weight: 700;
            color: var(--gray-700);
            font-size: 0.8rem;
        }

        .table td {
            color: var(--gray-600);
            font-size: 0.85rem;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.7rem;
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
            .sidebar.show { transform: translateX(0); }
            .main-content, .main-content.expanded { margin-left: 0; padding: 20px; }
            .mobile-menu-toggle { display: flex; }
            .sidebar-toggle { display: none; }
        }
        @media (max-width: 768px) {
            .main-content { padding: 16px; }
            .top-bar { margin-top: 65px; flex-direction: column; align-items: flex-start; padding: 16px 20px; }
            .card-header { flex-direction: column; align-items: flex-start; padding: 18px 20px; }
            .card-body { padding: 20px; }
            .form-section { margin-bottom: 24px; padding-bottom: 24px; }
            .form-actions { flex-direction: column; align-items: stretch; }
            .form-actions .btn { width: 100%; justify-content: center; }
            .tool-actions { flex-direction: column; }
            .quantity-input { width: 100%; }
            .btn-sm-custom { width: 100%; }
            .cart-item-header { flex-direction: column; }
            .cart-item-controls { width: 100%; justify-content: space-between; }
        }
        @media (max-width: 576px) {
            .page-title h1 { font-size: 1.4rem; }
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
                    <i class="fas fa-home"></i><span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/users') ?>" class="nav-link" data-tooltip="Manajemen User">
                    <i class="fas fa-users"></i><span>Manajemen User</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/tools') ?>" class="nav-link" data-tooltip="Data Alat">
                    <i class="fas fa-tools"></i><span>Data Alat</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/loans') ?>" class="nav-link active" data-tooltip="Peminjaman">
                    <i class="fas fa-hand-holding"></i><span>Peminjaman</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/returns') ?>" class="nav-link" data-tooltip="Pengembalian">
                    <i class="fas fa-undo-alt"></i><span>Pengembalian</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/activities') ?>" class="nav-link" data-tooltip="Log Aktivitas">
                    <i class="fas fa-history"></i><span>Log Aktivitas</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/reports') ?>" class="nav-link" data-tooltip="Laporan">
                    <i class="fas fa-chart-bar"></i><span>Laporan</span>
                </a>
            </div>
        </div>
        
        <div class="sidebar-footer">
            <a href="<?= base_url('logout') ?>" class="logout-btn" id="btnLogout">
                <i class="fas fa-sign-out-alt"></i><span>Logout</span>
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1>Tambah Peminjaman Baru</h1>
                <p>Buat peminjaman baru untuk alat dalam sistem ✨</p>
            </div>
            
            <a href="<?= base_url('admin/loans') ?>" class="btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
            </a>
        </div>
        
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show">
                <div class="d-flex align-items-start">
                    <i class="fas fa-check-circle me-3 mt-1" style="font-size: 1.1rem;"></i>
                    <div class="flex-grow-1">
                        <h6 class="alert-heading mb-1">Berhasil!</h6>
                        <p class="mb-0 small"><?= session()->getFlashdata('success') ?></p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show">
                <div class="d-flex align-items-start">
                    <i class="fas fa-exclamation-circle me-3 mt-1" style="font-size: 1.1rem;"></i>
                    <div class="flex-grow-1">
                        <h6 class="alert-heading mb-1">Error!</h6>
                        <p class="mb-0 small"><?= session()->getFlashdata('error') ?></p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($validation) && $validation->getErrors()): ?>
            <div class="alert alert-warning alert-custom alert-dismissible fade show">
                <div class="d-flex align-items-start">
                    <i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.1rem;"></i>
                    <div class="flex-grow-1">
                        <h6 class="alert-heading mb-1">Perhatian!</h6>
                        <ul class="mb-0 ps-3 small">
                            <?php foreach ($validation->getErrors() as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Form Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-hand-holding"></i>
                    Formulir Peminjaman
                </h3>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/loans/store') ?>" method="POST" id="loanForm">
                    <?= csrf_field() ?>
                    
                    <!-- Informasi Peminjaman Section -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-user-circle"></i>
                            <span>Informasi Peminjaman</span>
                        </div>
                        
                        <div class="row g-4">
                            <!-- Pilih Peminjam -->
                            <div class="col-md-6 form-group">
                                <label for="id_user" class="form-label">
                                    <span>Nama Peminjam</span>
                                    <span class="required">*</span>
                                </label>
                                <select class="form-select select2" id="id_user" name="id_user" required>
                                    <option value="">Pilih Peminjam...</option>
                                    <?php foreach ($users as $userItem): ?>
                                        <?php if ($userItem['nama_role'] == 'peminjam'): ?>
                                            <option value="<?= $userItem['id_user'] ?>" <?= (old('id_user') == $userItem['id_user']) ? 'selected' : '' ?>>
                                                <?= $userItem['nama'] ?> (<?= $userItem['username'] ?>)
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                                <span class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Pilih nama peminjam dari daftar
                                </span>
                            </div>
                            
                            <!-- Status -->
                            <div class="col-md-6 form-group">
                                <label for="status" class="form-label">
                                    <span>Status Peminjaman</span>
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="menunggu" selected>Menunggu Persetujuan</option>
                                        <option value="disetujui">Disetujui</option>
                                        <option value="dipinjam">Dipinjam</option>
                                        <option value="selesai">Selesai</option>
                                    </select>
                                </div>
                                <span class="form-text">Status awal peminjaman</span>
                            </div>
                            
                            <!-- Tanggal Pinjam -->
                            <div class="col-md-6 form-group">
                                <label for="tanggal_pinjam" class="form-label">
                                    <span>Tanggal Pinjam</span>
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar-plus"></i></span>
                                    <input type="date" class="form-control" id="tanggal_pinjam" name="tanggal_pinjam" 
                                           value="<?= old('tanggal_pinjam', date('Y-m-d')) ?>" required>
                                </div>
                                <span class="form-text">Tanggal mulai peminjaman</span>
                            </div>
                            
                            <!-- Tanggal Kembali -->
                            <div class="col-md-6 form-group">
                                <label for="tanggal_kembali" class="form-label">
                                    <span>Tanggal Kembali</span>
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar-minus"></i></span>
                                    <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" 
                                           value="<?= old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) ?>" required>
                                </div>
                                <span class="form-text">Tanggal pengembalian alat</span>
                            </div>
                            
                            <!-- Keterangan -->
                            <div class="col-12 form-group">
                                <label for="keterangan" class="form-label">
                                    <span>Keterangan (Opsional)</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-sticky-note"></i></span>
                                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3" 
                                              placeholder="Catatan atau keterangan peminjaman..."><?= old('keterangan') ?></textarea>
                                </div>
                                <span class="form-text">Tambahkan catatan jika diperlukan</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pilih Alat Section -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-tools"></i>
                            <span>Pilih Alat</span>
                            <span class="cart-badge" id="cart-count">0 item</span>
                        </div>
                        
                        <!-- Filter Alat -->
                        <div class="filter-section">
                            <div class="row g-3">
                                <div class="col-md-6 form-group mb-0">
                                    <label class="form-label">Cari Alat</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        <input type="text" class="form-control" id="search-tool" placeholder="Cari berdasarkan nama alat...">
                                    </div>
                                </div>
                                <div class="col-md-6 form-group mb-0">
                                    <label class="form-label">Filter Kategori</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-filter"></i></span>
                                        <select class="form-select" id="filter-kategori">
                                            <option value="">Semua Kategori</option>
                                            <?php foreach ($kategoris as $kategori): ?>
                                                <option value="<?= $kategori['id_kategori'] ?>"><?= $kategori['nama_kategori'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Daftar Alat -->
                        <div class="scrollable-container" id="tools-container">
                            <?php if (!empty($tools)): ?>
                                <div class="row g-3">
                                    <?php foreach ($tools as $tool): ?>
                                        <?php 
                                        $stockClass = 'stock-available';
                                        $stockText = $tool['stok'] . ' Tersedia';
                                        if ($tool['stok'] <= 3 && $tool['stok'] > 0) {
                                            $stockClass = 'stock-low';
                                            $stockText = $tool['stok'] . ' Tersedia (Stok Menipis)';
                                        } elseif ($tool['stok'] == 0) {
                                            $stockClass = 'stock-none';
                                            $stockText = 'Stok Habis';
                                        }
                                        ?>
                                        <div class="col-lg-6">
                                            <div class="tool-card" data-id="<?= $tool['id_alat'] ?>" 
                                                 data-kategori="<?= $tool['id_kategori'] ?>"
                                                 data-nama="<?= htmlspecialchars($tool['nama_alat']) ?>"
                                                 data-stok="<?= $tool['stok'] ?>" 
                                                 data-kategori-nama="<?= htmlspecialchars($tool['nama_kategori']) ?>">
                                                <div class="tool-header">
                                                    <div class="tool-info">
                                                        <h6><?= $tool['nama_alat'] ?></h6>
                                                        <div class="tool-meta">
                                                            <span><i class="fas fa-tag"></i> <?= $tool['nama_kategori'] ?></span>
                                                            <span><i class="fas fa-box"></i> Stok: <?= $tool['stok'] ?></span>
                                                        </div>
                                                    </div>
                                                    <span class="stock-badge <?= $stockClass ?>"><?= $stockText ?></span>
                                                </div>
                                                <div class="tool-actions">
                                                    <div class="quantity-container">
                                                        <input type="number" class="form-control quantity-input" 
                                                               style="display: none;" 
                                                               min="1" max="<?= $tool['stok'] ?>" value="1"
                                                               placeholder="Jumlah">
                                                    </div>
                                                    <button type="button" class="btn-primary-custom btn-sm-custom add-to-cart-btn">
                                                        <i class="fas fa-cart-plus me-1"></i> Tambah
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-cart">
                                    <i class="fas fa-tools"></i>
                                    <p class="mb-0 mt-3">Tidak ada alat tersedia</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Keranjang Peminjaman Section -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Keranjang Peminjaman</span>
                            <button type="button" class="btn-outline-danger btn-sm" id="clear-cart">
                                <i class="fas fa-trash me-1"></i> Kosongkan
                            </button>
                        </div>
                        
                        <div id="cart-items">
                            <div class="empty-cart">
                                <i class="fas fa-shopping-cart"></i>
                                <p class="mb-0 mt-3">Keranjang kosong. Tambahkan alat terlebih dahulu.</p>
                            </div>
                        </div>
                        
                        <!-- Hidden input untuk data alat -->
                        <input type="hidden" name="alat_data" id="alat_data" required>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <div class="d-flex flex-wrap gap-3">
                            <a href="<?= base_url('admin/loans') ?>" class="btn-outline-secondary">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                        </div>
                        <div class="d-flex flex-wrap gap-3">
                            <button type="button" class="btn-warning-custom" id="preview-btn">
                                <i class="fas fa-eye me-2"></i> Preview
                            </button>
                            <button type="submit" class="btn-primary-custom" id="submit-btn">
                                <i class="fas fa-save me-2"></i> Simpan Peminjaman
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | <i class="fas fa-heart" style="color: var(--danger);"></i> Terpercaya & Aman</small>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>
    
    <!-- Modal Preview -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-eye me-2"></i> Preview Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="previewContent"></div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" form="loanForm" class="btn-primary-custom">
                        <i class="fas fa-check me-2"></i> Konfirmasi & Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
            // Sidebar functionality
            const sidebar = $('#sidebar'), mainContent = $('#mainContent'), toggleBtn = $('#sidebarToggle');
            const mobileToggle = $('#mobileMenuToggle'), overlay = $('#sidebarOverlay');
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
            toggleBtn.click(function() {
                if (window.innerWidth >= 992) {
                    sidebar.toggleClass('collapsed'); mainContent.toggleClass('expanded');
                    localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed'));
                    const icon = toggleBtn.find('i');
                    if (sidebar.hasClass('collapsed')) icon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
                    else icon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
                    toggleBtn.css('transform', 'rotate(180deg)'); setTimeout(() => toggleBtn.css('transform', ''), 300);
                }
            });
            mobileToggle.click(function() {
                if (window.innerWidth < 992) { sidebar.toggleClass('show'); overlay.toggleClass('show'); mobileToggle.find('i').toggleClass('fa-bars fa-times'); $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto'); }
            });
            overlay.click(function() { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); });
            $('.nav-link').click(function() { if (window.innerWidth < 992) { sidebar.removeClass('show'); overlay.removeClass('show'); mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars'); $('body').css('overflow', 'auto'); } });
            
            // Initialize Select2
            $('#id_user').select2({ theme: 'bootstrap-5', placeholder: 'Pilih Peminjam...', allowClear: true, width: '100%' });
            
            // Cart data
            let cart = [];
            
            // Validate dates
            $('#tanggal_pinjam, #tanggal_kembali').on('change', function() {
                const start = new Date($('#tanggal_pinjam').val());
                const end = new Date($('#tanggal_kembali').val());
                if (end < start) {
                    Swal.fire({ icon: 'warning', title: 'Tanggal tidak valid', text: 'Tanggal kembali harus setelah tanggal pinjam', confirmButtonColor: '#4361ee' });
                    $('#tanggal_kembali').val($('#tanggal_pinjam').val());
                }
            });
            
            // Tool search and filter
            function filterTools() {
                const searchTerm = $('#search-tool').val().toLowerCase();
                const kategori = $('#filter-kategori').val();
                $('.tool-card').each(function() {
                    const toolName = $(this).data('nama').toLowerCase();
                    const toolKategori = $(this).data('kategori').toString();
                    const inCart = cart.some(item => item.id_alat === $(this).data('id'));
                    let show = true;
                    if (searchTerm && !toolName.includes(searchTerm)) show = false;
                    if (kategori && toolKategori !== kategori) show = false;
                    $(this).closest('.col-lg-6').toggle(show);
                    const btn = $(this).find('.add-to-cart-btn');
                    const quantityInput = $(this).find('.quantity-input');
                    if (inCart) {
                        btn.removeClass('btn-primary-custom').addClass('btn-success-custom')
                           .html('<i class="fas fa-check me-1"></i> Sudah di Keranjang')
                           .prop('disabled', true);
                        $(this).addClass('selected');
                        quantityInput.hide();
                    } else {
                        btn.removeClass('btn-success-custom').addClass('btn-primary-custom')
                           .html('<i class="fas fa-cart-plus me-1"></i> Tambah')
                           .prop('disabled', false);
                        $(this).removeClass('selected');
                    }
                });
            }
            
            $('#search-tool').on('keyup', filterTools);
            $('#filter-kategori').on('change', filterTools);
            
            // Add to cart
            $('.tool-card').on('click', '.add-to-cart-btn', function(e) {
                e.stopPropagation();
                const card = $(this).closest('.tool-card');
                const id_alat = card.data('id');
                const nama_alat = card.data('nama');
                const stok = card.data('stok');
                const nama_kategori = card.data('kategori-nama');
                
                if (cart.some(item => item.id_alat === id_alat)) {
                    Swal.fire({ icon: 'info', title: 'Alat sudah ditambahkan', text: `${nama_alat} sudah ada dalam keranjang`, confirmButtonColor: '#4361ee' });
                    return;
                }
                if (stok <= 0) {
                    Swal.fire({ icon: 'error', title: 'Stok habis', text: `${nama_alat} tidak tersedia`, confirmButtonColor: '#4361ee' });
                    return;
                }
                
                const quantityInput = card.find('.quantity-input');
                quantityInput.show().focus();
                const btn = $(this);
                btn.html('<i class="fas fa-check me-1"></i> Simpan').removeClass('btn-primary-custom').addClass('btn-success-custom');
                
                btn.off('click').on('click', function(e) {
                    e.stopPropagation();
                    const jumlah = parseInt(quantityInput.val());
                    if (!jumlah || jumlah < 1) {
                        Swal.fire({ icon: 'warning', title: 'Jumlah tidak valid', text: 'Jumlah harus minimal 1', confirmButtonColor: '#4361ee' });
                        return;
                    }
                    if (jumlah > stok) {
                        Swal.fire({ icon: 'error', title: 'Stok tidak cukup', text: `Stok ${nama_alat} hanya ${stok} unit`, confirmButtonColor: '#4361ee' });
                        return;
                    }
                    cart.push({ id_alat, nama_alat, jumlah, stok, nama_kategori });
                    updateCart();
                    filterTools();
                    quantityInput.hide().val(1);
                    const parentCard = quantityInput.closest('.tool-card');
                    parentCard.find('.add-to-cart-btn').html('<i class="fas fa-check me-1"></i> Sudah di Keranjang').removeClass('btn-primary-custom').addClass('btn-success-custom').prop('disabled', true);
                    parentCard.addClass('selected');
                });
            });
            
            function updateCart() {
                const cartContainer = $('#cart-items');
                const cartCount = $('#cart-count');
                if (cart.length === 0) {
                    cartContainer.html(`<div class="empty-cart"><i class="fas fa-shopping-cart"></i><p class="mb-0 mt-3">Keranjang kosong. Tambahkan alat terlebih dahulu.</p></div>`);
                    cartCount.text('0 item');
                    $('#alat_data').val('');
                    return;
                }
                let html = '', totalItems = 0;
                cart.forEach((item, index) => {
                    totalItems += item.jumlah;
                    html += `
                        <div class="cart-item">
                            <div class="cart-item-header">
                                <div class="cart-item-info">
                                    <h6>${item.nama_alat}</h6>
                                    <div class="cart-item-meta">
                                        <span><i class="fas fa-tag"></i> ${item.nama_kategori}</span>
                                        <span><i class="fas fa-box"></i> Stok: ${item.stok} unit</span>
                                    </div>
                                </div>
                                <div class="cart-item-controls">
                                    <div class="quantity-control">
                                        <button class="btn btn-outline-secondary decrease-qty" type="button" data-index="${index}"><i class="fas fa-minus"></i></button>
                                        <input type="number" class="form-control quantity-display" value="${item.jumlah}" min="1" max="${item.stok}" data-index="${index}">
                                        <button class="btn btn-outline-secondary increase-qty" type="button" data-index="${index}"><i class="fas fa-plus"></i></button>
                                    </div>
                                    <button class="btn-outline-danger btn-sm remove-item" data-index="${index}"><i class="fas fa-trash"></i> Hapus</button>
                                </div>
                            </div>
                        </div>
                    `;
                });
                cartContainer.html(html);
                cartCount.text(`${cart.length} item (${totalItems} unit)`);
                $('#alat_data').val(JSON.stringify(cart.map(item => ({ id_alat: item.id_alat, jumlah: item.jumlah }))));
                
                $('.remove-item').on('click', function() { cart.splice($(this).data('index'), 1); updateCart(); filterTools(); });
                $('.decrease-qty').on('click', function() { const idx = $(this).data('index'); if (cart[idx].jumlah > 1) { cart[idx].jumlah--; updateCart(); } });
                $('.increase-qty').on('click', function() { const idx = $(this).data('index'); if (cart[idx].jumlah < cart[idx].stok) { cart[idx].jumlah++; updateCart(); } else { Swal.fire({ icon: 'error', title: 'Stok tidak cukup', text: `Maksimal ${cart[idx].stok} unit untuk ${cart[idx].nama_alat}`, confirmButtonColor: '#4361ee' }); } });
                $('.quantity-display').on('change', function() { const idx = $(this).data('index'); let val = parseInt($(this).val()); if (!val || val < 1) val = 1; if (val > cart[idx].stok) val = cart[idx].stok; cart[idx].jumlah = val; updateCart(); });
            }
            
            $('#clear-cart').on('click', function() {
                if (cart.length === 0) return;
                Swal.fire({ title: 'Kosongkan Keranjang?', text: 'Semua alat dalam keranjang akan dihapus', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Kosongkan!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) { cart = []; updateCart(); filterTools(); } });
            });
            
            $('#preview-btn').on('click', function() {
                if (cart.length === 0) { Swal.fire({ icon: 'warning', title: 'Keranjang kosong', text: 'Tambahkan alat terlebih dahulu', confirmButtonColor: '#4361ee' }); return; }
                if (!$('#id_user').val()) { Swal.fire({ icon: 'warning', title: 'Peminjam belum dipilih', text: 'Pilih peminjam terlebih dahulu', confirmButtonColor: '#4361ee' }); return; }
                const peminjam = $('#id_user option:selected').text(), tglPinjam = $('#tanggal_pinjam').val(), tglKembali = $('#tanggal_kembali').val(), status = $('#status option:selected').text(), keterangan = $('#keterangan').val() || '-';
                const start = new Date(tglPinjam), end = new Date(tglKembali), duration = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
                let previewHtml = `<div class="alert alert-info alert-custom mb-4"><div class="d-flex align-items-start"><i class="fas fa-info-circle me-3 mt-1" style="font-size: 1.1rem;"></i><div class="flex-grow-1"><h6 class="alert-heading mb-1">Preview Peminjaman</h6><p class="mb-0 small">Pastikan semua data sudah benar sebelum disimpan.</p></div></div></div>
                    <div class="row mb-4"><div class="col-md-6 mb-3"><div class="card border"><div class="card-body"><h6 class="fw-semibold mb-2"><i class="fas fa-user me-2 text-primary"></i> Peminjam</h6><p class="mb-0">${peminjam}</p></div></div></div>
                    <div class="col-md-6"><div class="card border"><div class="card-body"><h6 class="fw-semibold mb-2"><i class="fas fa-calendar me-2 text-primary"></i> Periode</h6><p class="mb-0">${tglPinjam} - ${tglKembali}</p><p class="mb-0 text-muted small mt-1">(${duration} hari)</p></div></div></div></div>
                    <div class="card border"><div class="card-body"><h6 class="fw-semibold mb-3"><i class="fas fa-tools me-2 text-primary"></i> Alat yang Dipinjam</h6><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>No</th><th>Alat</th><th>Kategori</th><th class="text-center">Jumlah</th></tr></thead><tbody>`;
                let totalUnit = 0;
                cart.forEach((item, idx) => { totalUnit += item.jumlah; previewHtml += `<tr><td>${idx+1}</td><td>${item.nama_alat}</td><td>${item.nama_kategori}</td><td class="text-center">${item.jumlah} unit</td></tr>`; });
                previewHtml += `</tbody><tfoot class="table-light"><tr><td colspan="3" class="text-end fw-semibold">Total:</td><td class="text-center fw-semibold">${totalUnit} unit</td></tr></tfoot></table></div></div></div>`;
                $('#previewContent').html(previewHtml);
                $('#previewModal').modal('show');
            });
            
            $('#loanForm').on('submit', function(e) {
                if (cart.length === 0) { e.preventDefault(); Swal.fire({ icon: 'error', title: 'Keranjang kosong', text: 'Tambahkan minimal 1 alat untuk membuat peminjaman', confirmButtonColor: '#4361ee' }); return false; }
                const start = new Date($('#tanggal_pinjam').val()), end = new Date($('#tanggal_kembali').val());
                if (end <= start) { e.preventDefault(); Swal.fire({ icon: 'error', title: 'Tanggal tidak valid', text: 'Tanggal kembali harus setelah tanggal pinjam', confirmButtonColor: '#4361ee' }); return false; }
                $('#loadingOverlay').fadeIn();
            });
            
            $('#btnLogout').click(function(e) { e.preventDefault(); const href = $(this).attr('href'); Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef476f', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal', reverseButtons: true }).then(result => { if (result.isConfirmed) window.location.href = href; }); });
            
            setTimeout(() => { $('.alert').alert('close'); }, 5000);
        });
    </script>
</body>
</html>