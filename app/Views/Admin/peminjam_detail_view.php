<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --primary-color: #667eea;
            --primary-light: rgba(102, 126, 234, 0.1);
            --success-color: #10b981;
            --success-light: rgba(16, 185, 129, 0.1);
            --warning-color: #f59e0b;
            --warning-light: rgba(245, 158, 11, 0.1);
            --danger-color: #ef4444;
            --danger-light: rgba(239, 68, 68, 0.1);
            --info-color: #3b82f6;
            --info-light: rgba(59, 130, 246, 0.1);
            --dark-color: #1f2937;
            --gray-100: #f9fafb;
            --gray-200: #f3f4f6;
            --gray-300: #e5e7eb;
            --gray-600: #6b7280;
            --gray-700: #374151;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --card-shadow-hover: 0 8px 30px rgba(0, 0, 0, 0.12);
            --border-radius: 16px;
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            color: var(--dark-color);
            min-height: 100vh;
            line-height: 1.5;
        }
        
        .container-fluid {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Header dengan background gradient */
        .main-header {
            background: var(--primary-gradient);
            padding: 25px 0;
            margin-bottom: 40px;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .main-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            opacity: 0.2;
        }
        
        .header-content {
            position: relative;
            z-index: 1;
            color: white;
        }
        
        .page-title h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .page-title p {
            font-size: 1.05rem;
            opacity: 0.9;
            margin-bottom: 0;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 15px;
        }
        
        /* Main Content Layout */
        .main-content {
            padding: 0 30px 50px;
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }
        
        /* Content Cards */
        .content-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 40px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 30px;
        }
        
        .content-card:hover {
            box-shadow: var(--card-shadow-hover);
        }
        
        .card-header-custom {
            background: transparent;
            border: none;
            padding: 0 0 25px 0;
            margin-bottom: 25px;
            border-bottom: 2px solid var(--gray-200);
        }
        
        .card-header-custom h3 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .card-header-custom h3 i {
            color: var(--primary-color);
            font-size: 1.2rem;
            width: 40px;
            height: 40px;
            background: var(--primary-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Profile Header */
        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px solid var(--gray-200);
        }
        
        .profile-avatar-container {
            position: relative;
            margin-right: 40px;
        }
        
        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: var(--card-shadow);
        }
        
        .avatar-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 3rem;
            box-shadow: var(--card-shadow);
            border: 5px solid white;
        }
        
        .profile-info {
            flex: 1;
        }
        
        .profile-info h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 5px;
            color: var(--dark-color);
        }
        
        .profile-info .username {
            color: var(--gray-600);
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        
        /* Profile Stats */
        .profile-stats {
            display: flex;
            gap: 40px;
            margin-top: 20px;
        }
        
        .stat-item {
            text-align: center;
            padding: 15px;
            border-radius: 12px;
            background: var(--gray-100);
            min-width: 120px;
            transition: var(--transition);
        }
        
        .stat-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--card-shadow);
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: var(--gray-600);
            font-weight: 500;
        }
        
        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: var(--gray-100);
            border-radius: 12px;
            padding: 25px;
            transition: var(--transition);
        }
        
        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--card-shadow);
        }
        
        .info-card h4 {
            font-size: 1.1rem;
            color: var(--dark-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            font-weight: 600;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gray-200);
        }
        
        .info-card h4 i {
            margin-right: 12px;
            width: 30px;
            height: 30px;
            background: var(--primary-light);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 0.9rem;
        }
        
        .info-item {
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        
        .info-label {
            font-weight: 600;
            color: var(--gray-700);
            min-width: 140px;
        }
        
        .info-value {
            color: var(--gray-600);
            text-align: right;
            flex: 1;
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .badge-active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
        }
        
        .badge-inactive {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
        }
        
        .kelas-badge {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            background: rgba(59, 130, 246, 0.1);
            color: var(--info-color);
        }
        
        /* Loan Status Badges */
        .loan-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-disetujui {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
        }
        
        .status-dipinjam {
            background: rgba(59, 130, 246, 0.1);
            color: var(--info-color);
        }
        
        .status-dikembalikan {
            background: rgba(107, 114, 128, 0.1);
            color: var(--gray-600);
        }
        
        .status-ditolak {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
        }
        
        .status-menunggu {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
        }
        
        /* Buttons */
        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .btn-outline-light {
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.1);
        }
        
        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
        }
        
        .btn-outline-secondary {
            border: 2px solid var(--gray-300);
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            color: var(--gray-700);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--transition);
        }
        
        .btn-outline-secondary:hover {
            background-color: var(--gray-100);
            border-color: var(--gray-600);
            color: var(--dark-color);
        }
        
        .btn-outline-primary {
            border: 2px solid var(--primary-color);
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            color: var(--primary-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--transition);
            background: rgba(102, 126, 234, 0.1);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }
        
        .btn-outline-danger {
            border: 2px solid var(--danger-color);
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            color: var(--danger-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--transition);
            background: rgba(239, 68, 68, 0.1);
        }
        
        .btn-outline-danger:hover {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
            color: white;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }
        
        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: all 0.3s;
            font-size: 0.9rem;
            cursor: pointer;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-detail {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
        }
        
        .btn-detail:hover {
            background: var(--success-color);
            color: white;
        }
        
        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
        }
        
        .btn-delete:hover {
            background: var(--danger-color);
            color: white;
        }
        
        /* Alert Messages */
        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 20px 25px;
            margin-bottom: 30px;
            box-shadow: var(--card-shadow);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #f0fff4 0%, #f7fff9 100%);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fee 0%, #fff5f5 100%);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            color: var(--warning-color);
            border-left: 4px solid var(--warning-color);
        }
        
        /* Timeline for Riwayat */
        .timeline {
            position: relative;
            padding-left: 25px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--primary-color), var(--gray-300));
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 25px;
            padding-left: 25px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 8px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--primary-color);
            border: 3px solid white;
            box-shadow: 0 0 0 3px var(--primary-light);
        }
        
        .timeline-date {
            font-size: 0.9rem;
            color: var(--gray-600);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .timeline-content {
            background: var(--gray-100);
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid var(--primary-color);
            transition: var(--transition);
        }
        
        .timeline-content:hover {
            transform: translateX(5px);
            box-shadow: var(--card-shadow);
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
            color: var(--gray-600);
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: var(--gray-600);
            font-size: 0.95rem;
            margin-bottom: 25px;
        }
        
        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid var(--gray-200);
            border-top: 5px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Footer */
        .page-footer {
            text-align: center;
            margin-top: 40px;
            padding: 25px 0;
            color: var(--gray-600);
            font-size: 0.9rem;
            border-top: 2px solid var(--gray-200);
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .main-content {
                padding: 0 20px 40px;
            }
            
            .content-card {
                padding: 30px;
            }
        }
        
        @media (max-width: 992px) {
            .page-title h1 {
                font-size: 1.8rem;
            }
            
            .header-actions {
                justify-content: flex-start;
                margin-top: 20px;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .profile-avatar-container {
                margin-right: 0;
                margin-bottom: 25px;
            }
            
            .profile-stats {
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .stat-item {
                min-width: 100px;
            }
        }
        
        @media (max-width: 768px) {
            .main-header {
                padding: 20px 0;
                margin-bottom: 30px;
            }
            
            .content-card {
                padding: 25px 20px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .profile-stats {
                gap: 15px;
            }
            
            .stat-item {
                padding: 12px;
            }
            
            .stat-value {
                font-size: 1.5rem;
            }
            
            .btn-primary-custom,
            .btn-outline-light {
                padding: 10px 20px;
            }
        }
        
        @media (max-width: 576px) {
            .main-content {
                padding: 0 15px 30px;
            }
            
            .page-title h1 {
                font-size: 1.5rem;
            }
            
            .page-title p {
                font-size: 0.95rem;
            }
            
            .profile-avatar {
                width: 120px;
                height: 120px;
            }
            
            .avatar-placeholder {
                width: 120px;
                height: 120px;
                font-size: 2.5rem;
            }
            
            .profile-info h2 {
                font-size: 1.6rem;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .info-label {
                margin-bottom: 5px;
            }
            
            .info-value {
                text-align: left;
            }
            
            .header-actions {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <!-- Main Header -->
    <header class="main-header">
        <div class="container-fluid">
            <div class="header-content">
                <div class="row align-items-center">
                    <div class="col-lg-8 col-md-6">
                        <div class="page-title">
                            <h1>Detail Peminjam</h1>
                            <p>Informasi lengkap dan riwayat peminjaman</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="header-actions">
                            <a href="<?= base_url('admin/peminjam') ?>" class="btn btn-outline-light">
                                <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
                            </a>
                            <a href="<?= base_url('admin/peminjam/edit/' . $peminjam['id_user']) ?>" class="btn btn-outline-light">
                                <i class="fas fa-edit me-2"></i> Edit Data
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="main-content">
        <div class="container-fluid">
            <div class="content-grid">
                <!-- Alert Messages -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-check-circle me-3 mt-1" style="font-size: 1.3rem;"></i>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading mb-2">Berhasil!</h5>
                                <p class="mb-0"><?= session()->getFlashdata('success') ?></p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-warning alert-custom alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.3rem;"></i>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading mb-2">Peringatan!</h5>
                                <p class="mb-0"><?= session()->getFlashdata('error') ?></p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Profile Header -->
                <div class="content-card">
                    <div class="profile-header">
                        <div class="profile-avatar-container">
                            <?php
                            $fotoPath = ROOTPATH . 'public/uploads/foto_peminjam/' . $peminjam['foto_profil'];
                            $baseFotoUrl = base_url('uploads/foto_peminjam/' . $peminjam['foto_profil']);
                            
                            if (!empty($peminjam['foto_profil']) && file_exists($fotoPath)):
                            ?>
                                <img src="<?= $baseFotoUrl ?>" class="profile-avatar" alt="Foto Profil <?= $peminjam['nama'] ?>">
                            <?php else: ?>
                                <div class="avatar-placeholder">
                                    <?= strtoupper(substr($peminjam['nama'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="profile-info">
                            <h2><?= $peminjam['nama'] ?></h2>
                            <p class="username">
                                <i class="fas fa-at me-1"></i>@<?= $peminjam['username'] ?>
                                <span class="ms-3">
                                    <i class="fas fa-id-card me-1"></i><?= $peminjam['nisn'] ?: '- NISN -' ?>
                                </span>
                                <span class="status-badge ms-3 <?= $peminjam['status'] == 'aktif' ? 'badge-active' : 'badge-inactive' ?>">
                                    <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                                    <?= ucfirst($peminjam['status']) ?>
                                </span>
                            </p>
                            
                            <div class="profile-stats">
                                <div class="stat-item">
                                    <div class="stat-value"><?= $peminjam['total_peminjaman'] ?? 0 ?></div>
                                    <div class="stat-label">Total Pinjam</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value"><?= $peminjam['peminjaman_aktif'] ?? 0 ?></div>
                                    <div class="stat-label">Sedang Dipinjam</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value"><?= $peminjam['total_denda'] > 0 ? 'Rp ' . number_format($peminjam['total_denda'] ?? 0) : 'Rp 0' ?></div>
                                    <div class="stat-label">Total Denda</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Info Grid -->
                    <div class="info-grid">
                        <!-- Informasi Pribadi -->
                        <div class="info-card">
                            <h4><i class="fas fa-id-card"></i> Informasi Pribadi</h4>
                            <div class="info-item">
                                <span class="info-label">NISN:</span>
                                <span class="info-value"><?= $peminjam['nisn'] ?: '-' ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Kelas:</span>
                                <span class="info-value">
                                    <?php if ($peminjam['kelas']): ?>
                                        <span class="kelas-badge"><?= $peminjam['kelas'] ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">No. HP:</span>
                                <span class="info-value"><?= $peminjam['no_hp'] ?: '-' ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Alamat:</span>
                                <span class="info-value"><?= $peminjam['alamat'] ?: '-' ?></span>
                            </div>
                        </div>
                        
                        <!-- Informasi Akun -->
                        <div class="info-card">
                            <h4><i class="fas fa-info-circle"></i> Informasi Akun</h4>
                            <div class="info-item">
                                <span class="info-label">Username:</span>
                                <span class="info-value"><?= $peminjam['username'] ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Role:</span>
                                <span class="info-value"><?= $peminjam['nama_role'] ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Status:</span>
                                <span class="info-value">
                                    <span class="status-badge <?= $peminjam['status'] == 'aktif' ? 'badge-active' : 'badge-inactive' ?>">
                                        <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                                        <?= ucfirst($peminjam['status']) ?>
                                    </span>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Bergabung:</span>
                                <span class="info-value"><?= date('d/m/Y', strtotime($peminjam['created_at'])) ?></span>
                            </div>
                        </div>
                        
                        <!-- Statistik -->
                        <div class="info-card">
                            <h4><i class="fas fa-chart-bar"></i> Statistik</h4>
                            <div class="info-item">
                                <span class="info-label">Total Peminjaman:</span>
                                <span class="info-value"><?= $peminjam['total_peminjaman'] ?? 0 ?> kali</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Peminjaman Aktif:</span>
                                <span class="info-value"><?= $peminjam['peminjaman_aktif'] ?? 0 ?> alat</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Total Denda:</span>
                                <span class="info-value">Rp <?= number_format($peminjam['total_denda'] ?? 0) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Terakhir Update:</span>
                                <span class="info-value"><?= date('d/m/Y H:i', strtotime($peminjam['updated_at'] ?? $peminjam['created_at'])) ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Foto Profil Actions -->
                    <div class="info-card">
                        <h4><i class="fas fa-camera"></i> Foto Profil</h4>
                        <?php if (!empty($peminjam['foto_profil']) && file_exists($fotoPath)): ?>
                            <div class="d-flex align-items-center gap-4">
                                <img src="<?= $baseFotoUrl ?>" 
                                     style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid white; box-shadow: var(--card-shadow);" 
                                     alt="Foto Profil">
                                <div>
                                    <p class="mb-2">Foto profil tersedia</p>
                                    <div class="action-buttons">
                                        <a href="<?= $baseFotoUrl ?>" target="_blank" class="action-btn btn-detail" title="Lihat Foto">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= base_url('admin/peminjam/deletePhoto/' . $peminjam['id_user']) ?>" 
                                           class="action-btn btn-delete" 
                                           title="Hapus Foto"
                                           onclick="return confirmDeletePhoto()">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning alert-custom">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-info-circle me-3" style="font-size: 1.2rem;"></i>
                                    <div>
                                        <strong>Belum ada foto profil</strong>
                                        <p class="mb-0">Tambahkan foto profil melalui menu edit data peminjam</p>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Riwayat Peminjaman -->
                <div class="content-card">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <h3><i class="fas fa-history"></i> Riwayat Peminjaman</h3>
                        <button type="button" class="btn btn-outline-primary" onclick="window.location.reload()" title="Refresh">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                    
                    <?php if (!empty($riwayat)): ?>
                        <div class="timeline">
                            <?php foreach ($riwayat as $r): ?>
                                <div class="timeline-item">
                                    <div class="timeline-date">
                                        <i class="far fa-calendar me-1"></i>
                                        <?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <strong class="text-primary">Peminjaman #<?= $r['id_peminjaman'] ?></strong>
                                            <span class="loan-status status-<?= strtolower($r['status']) ?>">
                                                <?= ucfirst($r['status']) ?>
                                            </span>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <p class="mb-0">
                                                    <i class="fas fa-boxes me-1 text-muted"></i>
                                                    <span class="fw-medium">Jumlah Alat:</span> <?= $r['jumlah_alat'] ?>
                                                </p>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <p class="mb-0">
                                                    <i class="far fa-clock me-1 text-muted"></i>
                                                    <span class="fw-medium">Batas Kembali:</span> <?= date('d/m/Y', strtotime($r['tanggal_kembali'])) ?>
                                                </p>
                                            </div>
                                        </div>
                                        <?php if (!empty($r['keterangan'])): ?>
                                            <div class="mt-2 pt-2 border-top">
                                                <p class="mb-0">
                                                    <i class="fas fa-sticky-note me-1 text-muted"></i>
                                                    <span class="fw-medium">Keterangan:</span> <?= $r['keterangan'] ?>
                                                </p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-history"></i>
                            <h4>Belum ada riwayat peminjaman</h4>
                            <p>Peminjam ini belum pernah melakukan peminjaman alat</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="page-footer">
                <p class="mb-2">
                    Sistem Peminjaman Alat SMK &copy; <?= date('Y') ?>
                </p>
                <p class="mb-0 text-muted">
                    <span class="text-primary fw-bold">ID: <?= $peminjam['id_user'] ?></span> • 
                    <span class="text-success fw-bold"><?= $peminjam['nama'] ?></span> • 
                    <span class="text-info fw-bold"><?= $peminjam['total_peminjaman'] ?? 0 ?> Pinjaman</span>
                </p>
            </div>
        </div>
    </main>
    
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
            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Print functionality
            $('.btn-print').on('click', function() {
                printDetail();
            });
        });
        
        // Show loading overlay
        function showLoading() {
            $('#loadingOverlay').fadeIn();
        }
        
        // Hide loading overlay
        function hideLoading() {
            $('#loadingOverlay').fadeOut();
        }
        
        // Confirm delete photo
        function confirmDeletePhoto() {
            return Swal.fire({
                title: 'Hapus Foto Profil?',
                text: 'Foto profil akan dihapus permanen. Anda dapat mengunggah foto baru nanti.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                return result.isConfirmed;
            });
        }
        
        // Print detail
        function printDetail() {
            showLoading();
            setTimeout(() => {
                hideLoading();
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                    <html>
                    <head>
                        <title>Detail Peminjam - <?= $peminjam['nama'] ?></title>
                        <style>
                            body { font-family: Arial, sans-serif; margin: 20px; }
                            h1 { color: #333; text-align: center; }
                            .profile-section { margin-bottom: 30px; }
                            .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px; }
                            .info-card { border: 1px solid #ddd; padding: 15px; border-radius: 8px; }
                            .info-card h4 { margin-top: 0; color: #555; border-bottom: 1px solid #eee; padding-bottom: 10px; }
                            .info-item { margin-bottom: 8px; display: flex; justify-content: space-between; }
                            .info-label { font-weight: bold; }
                            .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #666; }
                            .print-date { text-align: right; margin-bottom: 20px; font-size: 12px; color: #666; }
                            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                            th { background-color: #f2f2f2; }
                        </style>
                    </head>
                    <body>
                        <div class="print-date">Cetak: ${new Date().toLocaleDateString('id-ID')} ${new Date().toLocaleTimeString('id-ID')}</div>
                        <h1>Detail Peminjam</h1>
                        
                        <div class="profile-section">
                            <h2><?= $peminjam['nama'] ?></h2>
                            <p><strong>Username:</strong> @<?= $peminjam['username'] ?></p>
                        </div>
                        
                        <div class="info-grid">
                            <div class="info-card">
                                <h4>Informasi Pribadi</h4>
                                <div class="info-item">
                                    <span class="info-label">NISN:</span>
                                    <span><?= $peminjam['nisn'] ?: '-' ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Kelas:</span>
                                    <span><?= $peminjam['kelas'] ?: '-' ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">No. HP:</span>
                                    <span><?= $peminjam['no_hp'] ?: '-' ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Alamat:</span>
                                    <span><?= $peminjam['alamat'] ?: '-' ?></span>
                                </div>
                            </div>
                            
                            <div class="info-card">
                                <h4>Informasi Akun</h4>
                                <div class="info-item">
                                    <span class="info-label">Role:</span>
                                    <span><?= $peminjam['nama_role'] ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Status:</span>
                                    <span><?= ucfirst($peminjam['status']) ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Bergabung:</span>
                                    <span><?= date('d/m/Y', strtotime($peminjam['created_at'])) ?></span>
                                </div>
                            </div>
                            
                            <div class="info-card">
                                <h4>Statistik</h4>
                                <div class="info-item">
                                    <span class="info-label">Total Peminjaman:</span>
                                    <span><?= $peminjam['total_peminjaman'] ?? 0 ?> kali</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Peminjaman Aktif:</span>
                                    <span><?= $peminjam['peminjaman_aktif'] ?? 0 ?> alat</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Total Denda:</span>
                                    <span>Rp <?= number_format($peminjam['total_denda'] ?? 0) ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (!empty($riwayat)): ?>
                        <h3>Riwayat Peminjaman</h3>
                        <table border="1">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Batas Kembali</th>
                                    <th>Jumlah Alat</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php foreach ($riwayat as $r): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></td>
                                    <td><?= date('d/m/Y', strtotime($r['tanggal_kembali'])) ?></td>
                                    <td><?= $r['jumlah_alat'] ?></td>
                                    <td><?= ucfirst($r['status']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <p><em>Belum ada riwayat peminjaman</em></p>
                        <?php endif; ?>
                        
                        <div class="footer">
                            Sistem Peminjaman Alat SMK &copy; ${new Date().getFullYear()}<br>
                            ID Peminjam: <?= $peminjam['id_user'] ?>
                        </div>
                    </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.print();
            }, 500);
        }
    </script>
</body>
</html>