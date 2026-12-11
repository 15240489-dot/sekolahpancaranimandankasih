<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pengguna - Admin</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.4.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts for Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f5f6f9;
            color: #1a202c;
            min-height: 100vh;
            margin: 0;
            display: flex;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 280px;
            background-color: #071530;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 30px 24px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-logo {
            width: 100px;
            height: 100px;
            object-fit: contain;
            margin: 0 auto 15px;
            display: block;
        }

        .sidebar-brand h2 {
            font-size: 15px;
            font-weight: 800;
            margin: 0;
            letter-spacing: 0.8px;
            color: #ffffff;
            text-transform: uppercase;
        }

        .sidebar-brand p {
            font-size: 9px;
            font-weight: 600;
            margin: 5px 0 0 0;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sidebar-nav {
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
            flex-grow: 1;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 24px;
            color: rgba(255, 255, 255, 0.85);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .sidebar-link i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .sidebar-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.05);
        }

        .sidebar-link.active {
            color: #ffffff;
            background-color: #cc0000;
            font-weight: 800;
        }

        /* Main Content Container */
        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 50px 80px;
            background-color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Form Inputs Grid */
        .inputs-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            column-gap: 50px;
            row-gap: 35px;
            margin-bottom: 50px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .form-label {
            font-size: 18px;
            font-weight: 750;
            color: #1a202c;
            margin: 0;
        }

        .form-control-custom {
            width: 100%;
            padding: 12px 18px;
            border-radius: 8px;
            border: 1.5px solid #cbd5e1;
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            outline: none;
            transition: border-color 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: #0b5bd4;
        }

        /* Buttons Container */
        .buttons-row {
            display: flex;
            justify-content: flex-end;
            gap: 20px;
        }

        .btn-custom {
            padding: 12px 40px;
            font-size: 18px;
            font-weight: 750;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-cancel {
            background-color: #ffffff;
            color: #1a202c;
            border: 1.5px solid #cbd5e1;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cancel:hover {
            background-color: #f1f5f9;
            color: #1a202c;
        }

        .btn-save {
            background-color: #0b5bd4;
            color: #ffffff;
            border: none;
            box-shadow: 0 4px 6px rgba(11, 91, 212, 0.15);
        }

        .btn-save:hover {
            background-color: #004bbb;
        }

        /* Responsive Layout */
        @media (max-width: 992px) {
            .sidebar {
                display: none;
            }
            .main-content {
                margin-left: 0;
                padding: 30px 20px;
            }
            .inputs-grid {
                grid-template-columns: 1fr;
                row-gap: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Left Sidebar Menu -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <img src="<?= base_url('logo.png'); ?>" class="sidebar-logo" alt="Logo" onerror="this.src='https://placehold.co/80x80/1D4ED8/ffffff?text=PIK'">
            <h2>SISTEM ABSENSI</h2>
            <p>Sekolah Pancaran Iman & Kasih</p>
        </div>
        
        <nav class="sidebar-nav">
            <a href="<?= base_url('admin/dashboard'); ?>" class="sidebar-link">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= base_url('admin/data-guru'); ?>" class="sidebar-link">
                <i class="fa-solid fa-user-graduate"></i>
                <span>Data Guru</span>
            </a>
            <a href="<?= base_url('admin/data-absen'); ?>" class="sidebar-link">
                <i class="fa-solid fa-clipboard-user"></i>
                <span>Data Absensi</span>
            </a>
            <a href="<?= base_url('admin/rekap-laporan'); ?>" class="sidebar-link">
                <i class="fa-solid fa-file-invoice"></i>
                <span>Rekap dan Laporan</span>
            </a>
            <a href="<?= base_url('admin/pengaturan-lokasi'); ?>" class="sidebar-link">
                <i class="fa-solid fa-map-location-dot"></i>
                <span>Pengaturan Lokasi</span>
            </a>
            <a href="<?= base_url('admin/pengguna'); ?>" class="sidebar-link active">
                <i class="fa-solid fa-circle-user"></i>
                <span>Pengguna</span>
            </a>
            <a href="<?= base_url('auth/logout'); ?>" class="sidebar-link">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>

    <!-- Right Content Area -->
    <div class="main-content">
        <!-- Error alert message -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 py-2.5 px-3 rounded-3 mb-4 d-flex align-items-center" style="font-size: 13px; font-weight: 600; background-color: #fde8e8; color: #e02424;">
                <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                <span><?= session()->getFlashdata('error'); ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/pengguna/simpan'); ?>" method="POST" enctype="multipart/form-data">
            <!-- Grid form inputs -->
            <div class="inputs-grid">
                <div class="form-group">
                    <label class="form-label" for="foto">Foto Profil</label>
                    <input type="file" name="foto" id="foto" class="form-control-custom" accept="image/*">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="alamat">Alamat</label>
                    <input type="text" name="alamat" id="alamat" class="form-control-custom" placeholder="" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control-custom" placeholder="" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control-custom" placeholder="" required autocomplete="username">
                </div>

                <div class="form-group">
                    <label class="form-label" for="jenis_kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control-custom" required>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control-custom" placeholder="" required autocomplete="new-password">
                </div>
            </div>

            <!-- Bottom buttons -->
            <div class="buttons-row">
                <a href="<?= base_url('admin/data-guru'); ?>" class="btn-custom btn-cancel">Batal</a>
                <button type="submit" class="btn-custom btn-save">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>
