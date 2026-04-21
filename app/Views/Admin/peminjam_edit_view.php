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
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --primary-color: #667eea;
            --primary-light: rgba(102, 126, 234, 0.1);
            --danger-color: #ef4444;
            --danger-light: rgba(239, 68, 68, 0.1);
            --success-color: #10b981;
            --warning-color: #f59e0b;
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
        
        /* Form Card */
        .form-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 40px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .form-card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-2px);
        }
        
        /* Form Styling */
        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 10px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .form-label .required {
            color: var(--danger-color);
            font-size: 1.2em;
        }
        
        .input-group {
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid var(--gray-200);
            transition: var(--transition);
        }
        
        .input-group:focus-within {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-light);
        }
        
        .input-group-text {
            background-color: var(--gray-100);
            border: none;
            color: var(--gray-600);
            padding: 0 20px;
        }
        
        .form-control, .form-select {
            border: none;
            padding: 14px 20px;
            font-size: 1rem;
            transition: var(--transition);
            height: 52px;
        }
        
        .form-control:focus, .form-select:focus {
            box-shadow: none;
        }
        
        .form-control.is-invalid, .form-select.is-invalid {
            border: none;
        }
        
        .is-invalid .input-group {
            border-color: var(--danger-color) !important;
            box-shadow: 0 0 0 3px var(--danger-light) !important;
        }
        
        .invalid-feedback {
            font-size: 0.85rem;
            margin-top: 8px;
            padding-left: 5px;
            display: block;
        }
        
        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gray-600);
            background: none;
            border: none;
            padding: 5px;
            z-index: 10;
            transition: var(--transition);
        }
        
        .password-toggle:hover {
            color: var(--primary-color);
        }
        
        .form-group {
            position: relative;
        }
        
        .form-group .form-control {
            padding-right: 50px;
        }
        
        /* Form Sections */
        .form-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px solid var(--gray-200);
        }
        
        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .form-section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .form-section-title i {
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
        
        /* Photo Preview */
        .photo-preview-container {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid var(--primary-color);
            background: var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            position: relative;
        }
        
        .photo-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .photo-placeholder {
            font-size: 3rem;
            color: var(--gray-600);
        }
        
        .photo-actions {
            text-align: center;
            margin-bottom: 20px;
        }
        
        /* User Info Box */
        .user-info-box {
            background: linear-gradient(135deg, var(--info-light) 0%, #ffffff 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info-icon {
            width: 60px;
            height: 60px;
            background: var(--info-light);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--info-color);
        }
        
        .user-info-content h4 {
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }
        
        .user-info-content p {
            color: var(--gray-600);
            margin-bottom: 0;
        }
        
        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            margin-left: 10px;
        }
        
        .status-aktif {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
        }
        
        .status-nonaktif {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
        }
        
        /* Buttons */
        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 15px 35px;
            border-radius: 12px;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 1rem;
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
            padding: 15px 35px;
            font-weight: 600;
            color: var(--gray-700);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: var(--transition);
            font-size: 1rem;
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
        
        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 40px;
            margin-top: 40px;
            border-top: 2px solid var(--gray-200);
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .form-actions .btn {
            min-width: 160px;
        }
        
        /* Alert */
        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 20px 25px;
            margin-bottom: 30px;
            box-shadow: var(--card-shadow);
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fee 0%, #fff5f5 100%);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #f0fff4 0%, #f7fff9 100%);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            color: var(--warning-color);
            border-left: 4px solid var(--warning-color);
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .main-content {
                padding: 0 20px 40px;
            }
            
            .form-card {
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
            
            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .form-actions .btn {
                width: 100%;
            }
        }
        
        @media (max-width: 768px) {
            .main-header {
                padding: 20px 0;
                margin-bottom: 30px;
            }
            
            .form-card {
                padding: 25px 20px;
            }
            
            .form-section-title {
                font-size: 1.1rem;
            }
            
            .form-section-title i {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }
            
            .btn-primary-custom,
            .btn-outline-secondary {
                padding: 12px 25px;
            }
            
            .photo-preview-container {
                width: 120px;
                height: 120px;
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
            
            .form-section {
                margin-bottom: 30px;
                padding-bottom: 20px;
            }
            
            .form-actions {
                padding-top: 30px;
                margin-top: 30px;
            }
            
            .user-info-icon {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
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
                            <h1>Edit Peminjam</h1>
                            <p>Ubah data peminjam alat</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="header-actions">
                            <a href="<?= base_url('admin/peminjam') ?>" class="btn btn-outline-light">
                                <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
                            </a>
                            <a href="<?= base_url('admin/peminjam/detail/' . $peminjam['id_user']) ?>" class="btn btn-outline-light">
                                <i class="fas fa-eye me-2"></i> Lihat Detail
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
                <!-- Form Card -->
                <div class="form-card">
                    <!-- Alert Messages -->
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-exclamation-circle me-3 mt-1" style="font-size: 1.3rem;"></i>
                                <div class="flex-grow-1">
                                    <h5 class="alert-heading mb-2">Perhatian!</h5>
                                    <p class="mb-0">Terdapat kesalahan dalam pengisian form. Silakan periksa kembali data yang Anda masukkan.</p>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        </div>
                    <?php endif; ?>
                    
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
                    
                    <!-- User Info Box -->
                    <div class="user-info-box">
                        <div class="user-info-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="user-info-content">
                            <h4>
                                <?= esc($peminjam['nama']) ?>
                                <span class="status-badge status-<?= $peminjam['status'] ?>">
                                    <?= ucfirst($peminjam['status']) ?>
                                </span>
                            </h4>
                            <p>ID: <?= $peminjam['id_user'] ?> | Username: <?= esc($peminjam['username']) ?> | NISN: <?= esc($peminjam['nisn'] ?? '-') ?></p>
                        </div>
                    </div>
                    
                    <form action="<?= base_url('admin/peminjam/update/' . $peminjam['id_user']) ?>" method="post" id="peminjamForm" enctype="multipart/form-data" novalidate>
                        <?= csrf_field() ?>
                        
                        <!-- Foto Profil Section -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-camera"></i>
                                <span>Foto Profil</span>
                            </div>
                            
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="photo-preview-container">
                                        <?php if (!empty($peminjam['foto_profil']) && file_exists(ROOTPATH . 'public/uploads/foto_peminjam/' . $peminjam['foto_profil'])): ?>
                                            <img src="<?= base_url('uploads/foto_peminjam/' . $peminjam['foto_profil']) ?>" 
                                                 alt="Foto Profil" class="photo-preview" id="photoPreview">
                                            <?php else: ?>
                                            <div class="photo-placeholder" id="photoPlaceholder">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="photo-actions">
                                        <label for="foto_profil" class="btn btn-outline-primary me-2">
                                            <i class="fas fa-camera me-1"></i> Pilih Foto Baru
                                        </label>
                                        <input type="file" class="d-none" id="foto_profil" name="foto_profil" 
                                               accept="image/*" onchange="previewPhoto(event)">
                                        
                                        <?php if (!empty($peminjam['foto_profil'])): ?>
                                            <button type="button" class="btn btn-outline-danger ms-2" 
                                                    onclick="confirmRemovePhoto()">
                                                <i class="fas fa-trash me-1"></i> Hapus Foto
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="form-check d-none" id="removePhotoCheck">
                                        <input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="remove_photo">
                                        <label class="form-check-label text-danger" for="remove_photo">
                                            Hapus foto saat disimpan
                                        </label>
                                    </div>
                                    
                                    <p class="text-center text-muted mt-2">
                                        <small>Ukuran maksimal 2MB. Format: JPG, PNG, GIF</small>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Informasi Pribadi Section -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-user-circle"></i>
                                <span>Informasi Pribadi</span>
                            </div>
                            
                            <div class="row g-4">
                                <!-- Nama Lengkap -->
                                <div class="col-lg-6 col-md-12">
                                    <label for="nama" class="form-label">
                                        <span>Nama Lengkap</span>
                                        <span class="required">*</span>
                                    </label>
                                    <div class="<?= (session()->getFlashdata('errors.nama')) ? 'is-invalid' : '' ?>">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-user"></i>
                                            </span>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="nama" 
                                                   name="nama" 
                                                   value="<?= old('nama', $peminjam['nama']) ?>"
                                                   placeholder="Masukkan nama lengkap peminjam"
                                                   required>
                                        </div>
                                        <?php if (session()->getFlashdata('errors.nama')): ?>
                                            <div class="invalid-feedback">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                <?= session()->getFlashdata('errors.nama') ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Username -->
                                <div class="col-lg-6 col-md-12">
                                    <label for="username" class="form-label">
                                        <span>Username</span>
                                    </label>
                                    <div class="<?= (session()->getFlashdata('errors.username')) ? 'is-invalid' : '' ?>">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-at"></i>
                                            </span>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="username" 
                                                   name="username" 
                                                   value="<?= old('username', $peminjam['username']) ?>"
                                                   placeholder="Username untuk login"
                                                   readonly
                                                   style="background-color: #f8f9fa;">
                                        </div>
                                        <small class="text-warning mt-1 d-block">
                                            <i class="fas fa-info-circle me-1"></i>Username tidak dapat diubah
                                        </small>
                                        <?php if (session()->getFlashdata('errors.username')): ?>
                                            <div class="invalid-feedback">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                <?= session()->getFlashdata('errors.username') ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- NISN -->
                                <div class="col-lg-6 col-md-12">
                                    <label for="nisn" class="form-label">
                                        <span>NISN</span>
                                    </label>
                                    <div class="<?= (session()->getFlashdata('errors.nisn')) ? 'is-invalid' : '' ?>">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-id-card"></i>
                                            </span>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="nisn" 
                                                   name="nisn" 
                                                   value="<?= old('nisn', $peminjam['nisn']) ?>"
                                                   placeholder="Nomor Induk Siswa Nasional">
                                        </div>
                                        <?php if (session()->getFlashdata('errors.nisn')): ?>
                                            <div class="invalid-feedback">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                <?= session()->getFlashdata('errors.nisn') ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Kelas -->
                                <div class="col-lg-6 col-md-12">
                                    <label for="kelas" class="form-label">
                                        <span>Kelas</span>
                                    </label>
                                    <div class="<?= (session()->getFlashdata('errors.kelas')) ? 'is-invalid' : '' ?>">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-graduation-cap"></i>
                                            </span>
                                            <select class="form-select" 
                                                    id="kelas" 
                                                    name="kelas">
                                                <option value="">Pilih Kelas</option>
                                                <option value="X" <?= (old('kelas', $peminjam['kelas']) == 'X') ? 'selected' : '' ?>>X</option>
                                                <option value="XI" <?= (old('kelas', $peminjam['kelas']) == 'XI') ? 'selected' : '' ?>>XI</option>
                                                <option value="XII" <?= (old('kelas', $peminjam['kelas']) == 'XII') ? 'selected' : '' ?>>XII</option>
                                                <option value="XIII" <?= (old('kelas', $peminjam['kelas']) == 'XIII') ? 'selected' : '' ?>>XIII</option>
                                            </select>
                                        </div>
                                        <?php if (session()->getFlashdata('errors.kelas')): ?>
                                            <div class="invalid-feedback">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                <?= session()->getFlashdata('errors.kelas') ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Kontak & Keamanan Section -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-phone-alt"></i>
                                <span>Kontak & Keamanan</span>
                            </div>
                            
                            <div class="row g-4">
                                <!-- No. Handphone -->
                                <div class="col-lg-6 col-md-12">
                                    <label for="no_hp" class="form-label">
                                        <span>No. Handphone</span>
                                        <span class="required">*</span>
                                    </label>
                                    <div class="<?= (session()->getFlashdata('errors.no_hp')) ? 'is-invalid' : '' ?>">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-phone"></i>
                                            </span>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="no_hp" 
                                                   name="no_hp" 
                                                   value="<?= old('no_hp', $peminjam['no_hp']) ?>"
                                                   placeholder="08xxxxxxxxxx"
                                                   required>
                                        </div>
                                        <?php if (session()->getFlashdata('errors.no_hp')): ?>
                                            <div class="invalid-feedback">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                <?= session()->getFlashdata('errors.no_hp') ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Status -->
                                <div class="col-lg-6 col-md-12">
                                    <label for="status" class="form-label">
                                        <span>Status</span>
                                        <span class="required">*</span>
                                    </label>
                                    <div class="<?= (session()->getFlashdata('errors.status')) ? 'is-invalid' : '' ?>">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-circle"></i>
                                            </span>
                                            <select class="form-select" 
                                                    id="status" 
                                                    name="status" 
                                                    required>
                                                <option value="">Pilih Status Akun</option>
                                                <option value="aktif" <?= (old('status', $peminjam['status']) == 'aktif') ? 'selected' : '' ?>>Aktif</option>
                                                <option value="nonaktif" <?= (old('status', $peminjam['status']) == 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                                            </select>
                                        </div>
                                        <?php if (session()->getFlashdata('errors.status')): ?>
                                            <div class="invalid-feedback">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                <?= session()->getFlashdata('errors.status') ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Password Baru -->
                                <div class="col-lg-6 col-md-12">
                                    <label for="password" class="form-label">
                                        <span>Password Baru</span>
                                        <small class="text-muted ms-2">(opsional)</small>
                                    </label>
                                    <div class="form-group <?= (session()->getFlashdata('errors.password')) ? 'is-invalid' : '' ?>">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-key"></i>
                                            </span>
                                            <input type="password" 
                                                   class="form-control" 
                                                   id="password" 
                                                   name="password" 
                                                   placeholder="Kosongkan jika tidak ingin mengubah"
                                                   minlength="6">
                                        </div>
                                        <button type="button" class="password-toggle" onclick="togglePassword('password')" 
                                                aria-label="Toggle password visibility">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if (session()->getFlashdata('errors.password')): ?>
                                            <div class="invalid-feedback">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                <?= session()->getFlashdata('errors.password') ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Konfirmasi Password -->
                                <div class="col-lg-6 col-md-12">
                                    <label for="confirm_password" class="form-label">
                                        <span>Konfirmasi Password Baru</span>
                                    </label>
                                    <div class="form-group <?= (session()->getFlashdata('errors.confirm_password')) ? 'is-invalid' : '' ?>">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-key"></i>
                                            </span>
                                            <input type="password" 
                                                   class="form-control" 
                                                   id="confirm_password" 
                                                   name="confirm_password" 
                                                   placeholder="Ulangi password baru"
                                                   minlength="6">
                                        </div>
                                        <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')" 
                                                aria-label="Toggle password visibility">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if (session()->getFlashdata('errors.confirm_password')): ?>
                                            <div class="invalid-feedback">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                <?= session()->getFlashdata('errors.confirm_password') ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Alamat Section -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Alamat</span>
                            </div>
                            
                            <div class="row g-4">
                                <div class="col-12">
                                    <label for="alamat" class="form-label">
                                        <span>Alamat Lengkap</span>
                                        <span class="required">*</span>
                                    </label>
                                    <div class="<?= (session()->getFlashdata('errors.alamat')) ? 'is-invalid' : '' ?>">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-home"></i>
                                            </span>
                                            <textarea class="form-control" 
                                                      id="alamat" 
                                                      name="alamat" 
                                                      rows="4" 
                                                      placeholder="Masukkan alamat lengkap peminjam"
                                                      required><?= old('alamat', $peminjam['alamat']) ?></textarea>
                                        </div>
                                        <?php if (session()->getFlashdata('errors.alamat')): ?>
                                            <div class="invalid-feedback">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                <?= session()->getFlashdata('errors.alamat') ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="form-actions">
                            <div class="d-flex flex-wrap gap-3">
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo me-2"></i> Reset Perubahan
                                </button>
                                <a href="<?= base_url('admin/peminjam') ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i> Batal
                                </a>
                            </div>
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
            // Password validation real-time
            function validatePassword() {
                const password = $('#password').val();
                const confirmPassword = $('#confirm_password').val();
                
                if (password && password.length < 6) {
                    $('#password').closest('.input-group').parent().addClass('is-invalid');
                    return false;
                } else {
                    $('#password').closest('.input-group').parent().removeClass('is-invalid');
                }
                
                if (password && confirmPassword && password !== confirmPassword) {
                    $('#confirm_password').closest('.input-group').parent().addClass('is-invalid');
                    return false;
                } else {
                    $('#confirm_password').closest('.input-group').parent().removeClass('is-invalid');
                }
                
                return true;
            }
            
            $('#password, #confirm_password').on('input', validatePassword);
            
            // Form submission validation
            $('#peminjamForm').submit(function(e) {
                const password = $('#password').val();
                const confirmPassword = $('#confirm_password').val();
                let hasError = false;
                
                // Password validation
                if (password && password.length < 6) {
                    showAlert('error', 'Password baru harus minimal 6 karakter!');
                    $('#password').focus();
                    hasError = true;
                }
                
                if (password && password !== confirmPassword) {
                    showAlert('error', 'Password baru dan konfirmasi password tidak cocok!');
                    $('#confirm_password').focus();
                    hasError = true;
                }
                
                // File validation
                const fileInput = document.getElementById('foto_profil');
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    const maxSize = 2 * 1024 * 1024; // 2MB
                    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                    
                    if (file.size > maxSize) {
                        e.preventDefault();
                        showAlert('error', 'Ukuran file maksimal 2MB!');
                        return false;
                    }
                    
                    if (!allowedTypes.includes(file.type)) {
                        e.preventDefault();
                        showAlert('error', 'Format file harus JPG, PNG, atau GIF!');
                        return false;
                    }
                }
                
                // Check required fields
                $('#peminjamForm [required]').each(function() {
                    if (!$(this).val().trim()) {
                        $(this).closest('.input-group').parent().addClass('is-invalid');
                        hasError = true;
                    }
                });
                
                if (hasError) {
                    e.preventDefault();
                    showAlert('error', 'Harap lengkapi semua field yang wajib diisi!');
                    return false;
                }
                
                // Show loading
                Swal.fire({
                    title: 'Menyimpan...',
                    text: 'Sedang menyimpan data peminjam',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                return true;
            });
            
            // Show alert function
            function showAlert(type, message) {
                // Remove existing alerts
                $('.alert-dismissible').remove();
                
                const alertClass = type === 'error' ? 'danger' : type;
                const icon = type === 'error' ? 'exclamation-circle' : 'check-circle';
                const title = type === 'error' ? 'Perhatian!' : 'Berhasil!';
                
                const alertHtml = `
                    <div class="alert alert-${alertClass} alert-custom alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-${icon} me-3 mt-1" style="font-size: 1.3rem;"></i>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading mb-2">${title}</h5>
                                <p class="mb-0">${message}</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                `;
                
                $('.form-card').prepend(alertHtml);
                
                // Auto dismiss after 5 seconds
                setTimeout(() => {
                    $('.alert-dismissible').alert('close');
                }, 5000);
            }
            
            // Clear validation on focus
            $('input, select, textarea').on('focus', function() {
                $(this).closest('.input-group').parent().removeClass('is-invalid');
            });
            
            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Reset form handler
            $('button[type="reset"]').on('click', function() {
                // Reset form values to original
                $('#nama').val('<?= esc($peminjam["nama"]) ?>');
                $('#nisn').val('<?= esc($peminjam["nisn"]) ?>');
                $('#kelas').val('<?= $peminjam["kelas"] ?>');
                $('#no_hp').val('<?= esc($peminjam["no_hp"]) ?>');
                $('#status').val('<?= $peminjam["status"] ?>');
                $('#alamat').val('<?= esc($peminjam["alamat"]) ?>');
                
                // Reset password fields
                $('#password').val('');
                $('#confirm_password').val('');
                
                // Reset photo preview
                <?php if (!empty($peminjam['foto_profil'])): ?>
                    const previewImg = document.getElementById('photoPreview');
                    if (previewImg) {
                        previewImg.src = '<?= base_url('uploads/foto_peminjam/' . $peminjam['foto_profil']) ?>';
                        previewImg.style.display = 'block';
                    }
                    
                    const placeholder = document.getElementById('photoPlaceholder');
                    if (placeholder) {
                        placeholder.style.display = 'none';
                    }
                <?php else: ?>
                    const previewImg = document.getElementById('photoPreview');
                    if (previewImg) {
                        previewImg.style.display = 'none';
                    }
                    
                    const placeholder = document.getElementById('photoPlaceholder');
                    if (placeholder) {
                        placeholder.style.display = 'flex';
                    }
                <?php endif; ?>
                
                // Hide remove photo checkbox
                document.getElementById('removePhotoCheck').classList.add('d-none');
                document.getElementById('remove_photo').checked = false;
                
                // Clear file input
                document.getElementById('foto_profil').value = '';
                
                // Reset validation states
                $('.is-invalid, .is-valid').removeClass('is-invalid is-valid');
                
                showAlert('info', 'Form telah direset ke data asli.');
            });
        });
        
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.parentNode.querySelector('.password-toggle i');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
                field.parentNode.querySelector('.password-toggle').setAttribute('aria-label', 'Sembunyikan password');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
                field.parentNode.querySelector('.password-toggle').setAttribute('aria-label', 'Tampilkan password');
            }
            
            // Focus back to the field
            field.focus();
        }
        
        // Preview photo before upload
        function previewPhoto(event) {
            const input = event.target;
            const previewContainer = document.querySelector('.photo-preview-container');
            const placeholder = document.getElementById('photoPlaceholder');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    // Remove placeholder if exists
                    if (placeholder) {
                        placeholder.style.display = 'none';
                    }
                    
                    // Create or update preview image
                    let previewImg = document.getElementById('photoPreview');
                    if (!previewImg) {
                        previewImg = document.createElement('img');
                        previewImg.id = 'photoPreview';
                        previewImg.className = 'photo-preview';
                        previewContainer.appendChild(previewImg);
                    }
                    
                    previewImg.src = e.target.result;
                    previewImg.style.display = 'block';
                    
                    // Hide remove photo checkbox
                    document.getElementById('removePhotoCheck').classList.add('d-none');
                    document.getElementById('remove_photo').checked = false;
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Confirm remove photo
        function confirmRemovePhoto() {
            Swal.fire({
                title: 'Hapus Foto?',
                text: 'Foto profil akan dihapus permanen',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Hide preview
                    const previewImg = document.getElementById('photoPreview');
                    if (previewImg) {
                        previewImg.style.display = 'none';
                    }
                    
                    // Show placeholder
                    const placeholder = document.getElementById('photoPlaceholder');
                    if (placeholder) {
                        placeholder.style.display = 'flex';
                    } else {
                        // Create placeholder if doesn't exist
                        const previewContainer = document.querySelector('.photo-preview-container');
                        const newPlaceholder = document.createElement('div');
                        newPlaceholder.id = 'photoPlaceholder';
                        newPlaceholder.className = 'photo-placeholder';
                        newPlaceholder.innerHTML = '<i class="fas fa-user"></i>';
                        previewContainer.appendChild(newPlaceholder);
                    }
                    
                    // Show remove photo checkbox
                    document.getElementById('removePhotoCheck').classList.remove('d-none');
                    document.getElementById('remove_photo').checked = true;
                    
                    // Clear file input
                    document.getElementById('foto_profil').value = '';
                }
            });
        }
    </script>
</body>
</html>