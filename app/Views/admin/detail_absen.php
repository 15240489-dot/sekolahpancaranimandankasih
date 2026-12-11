<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Absensi Guru - Admin</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.4.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Leaflet CSS for Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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
            padding: 40px;
            background-color: #ffffff;
            min-height: 100vh;
        }

        /* Top Details Row */
        .info-row {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .info-box {
            background-color: #ffffff;
            border: 1.5px solid #a0aec0;
            border-radius: 4px;
            padding: 15px;
            text-align: center;
        }

        .info-label {
            font-size: 14px;
            font-weight: 750;
            color: #2d3748;
            margin-bottom: 5px;
            text-transform: capitalize;
        }

        .info-value {
            font-size: 14px;
            font-weight: 700;
            color: #2d3748;
            margin: 0;
        }

        .info-value-status {
            color: #2ea45e;
            font-weight: 800;
            border: 1.5px solid #a3e8be;
            background-color: #e2f9ec;
            padding: 3px 10px;
            border-radius: 4px;
            display: inline-block;
        }

        /* Photo Columns Layout */
        .photos-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .photo-column {
            text-align: center;
        }

        .photo-title {
            font-size: 18px;
            font-weight: 800;
            color: #1a202c;
            margin-bottom: 15px;
        }

        .photo-frame {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            width: 100%;
            height: 480px;
            background-color: #f7fafc;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .photo-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Map Container */
        .map-section-title {
            font-size: 18px;
            font-weight: 800;
            color: #1a202c;
            margin-bottom: 15px;
            text-align: center;
        }

        .map-frame {
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            height: 450px;
            width: 100%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            background-color: #edf2f7;
        }

        /* Responsive Layout */
        @media (max-width: 992px) {
            .sidebar {
                display: none;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .info-row {
                grid-template-columns: repeat(2, 1fr);
            }
            .photos-row {
                grid-template-columns: 1fr;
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
            <a href="<?= base_url('admin/data-absen'); ?>" class="sidebar-link active">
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
            <a href="<?= base_url('admin/pengguna'); ?>" class="sidebar-link">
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
        <!-- Top Info Row -->
        <div class="info-row">
            <div class="info-box">
                <div class="info-label">Nama Guru</div>
                <p class="info-value"><?= esc($absen['nama_guru']); ?></p>
            </div>
            <div class="info-box">
                <div class="info-label">Tanggal</div>
                <p class="info-value"><?= date('d F Y', strtotime($absen['tanggal'])); ?></p>
            </div>
            <div class="info-box">
                <div class="info-label">Jam Masuk</div>
                <p class="info-value"><?= $absen['jam_masuk'] ? date('H.i', strtotime($absen['jam_masuk'])) : '-'; ?></p>
            </div>
            <div class="info-box">
                <div class="info-label">Jam Keluar</div>
                <p class="info-value"><?= $absen['jam_keluar'] ? date('H.i', strtotime($absen['jam_keluar'])) : '-'; ?></p>
            </div>
            <div class="info-box" style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                <div class="info-label" style="margin-bottom: 8px;">Status</div>
                <div class="info-value-status"><?= esc($absen['status']); ?></div>
            </div>
        </div>

        <!-- Photos Row -->
        <div class="photos-row">
            <div class="photo-column">
                <div class="photo-title">Foto Masuk</div>
                <div class="photo-frame">
                    <?php if (!empty($absen['foto_masuk']) && $absen['foto_masuk'] != 'avatar'): ?>
                        <img src="<?= base_url('uploads/' . esc($absen['foto_masuk'])); ?>" class="photo-img" alt="Foto Selfie Masuk">
                    <?php else: ?>
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=480&auto=format&fit=crop" class="photo-img" alt="Mockup Foto Masuk">
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="photo-column">
                <div class="photo-title">Foto Keluar</div>
                <div class="photo-frame">
                    <?php if (!empty($absen['foto_keluar'])): ?>
                        <img src="<?= base_url('uploads/' . esc($absen['foto_keluar'])); ?>" class="photo-img" alt="Foto Selfie Keluar">
                    <?php else: ?>
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=480&auto=format&fit=crop" class="photo-img" alt="Mockup Foto Keluar">
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Maps Section -->
        <div class="map-section-title">Titik Lokasi GPS Absensi</div>
        <div class="map-frame" id="detailMap"></div>
    </div>

    <!-- Leaflet JS for Maps -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Get coordinates
            const locMasukStr = "<?= esc($absen['lokasi_masuk'] ?? '0,0'); ?>";
            const parts = locMasukStr.split(',');
            const lat = parseFloat(parts[0]) || -0.0263892;
            const lng = parseFloat(parts[1]) || 109.3425098;

            // Initialize map
            const map = L.map('detailMap').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Add marker
            const marker = L.marker([lat, lng]).addTo(map)
                .bindPopup("<b><?= esc($absen['nama_guru']); ?></b><br>Absen Masuk di sini.")
                .openPopup();
        });
    </script>
</body>
</html>
