<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sekolah Pancaran Iman & Kasih</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.4.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        /* Cards Grid Layout */
        .cards-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }

        .metric-card {
            border-radius: 10px;
            padding: 24px;
            color: #ffffff;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 150px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
        }

        .metric-title {
            font-size: 15px;
            font-weight: 700;
        }

        .metric-value {
            font-size: 56px;
            font-weight: 800;
            margin: 0;
            line-height: 1;
        }

        .card-green { background-color: #2ea45e; }
        .card-orange { background-color: #fcb017; }
        .card-blue { background-color: #0b5bd4; }
        .card-red { background-color: #e52c27; }

        /* Dashboard Grid Layout (Chart + Table) */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 24px;
            align-items: start;
        }

        .panel-box {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #e8e8e8;
        }

        .panel-title {
            font-size: 13px;
            font-weight: 750;
            color: #2d3748;
            margin-bottom: 20px;
        }

        /* Chart container */
        .chart-wrapper {
            position: relative;
            height: 380px;
            width: 100%;
        }

        /* Attendance List Styles */
        .attendance-list {
            max-height: 380px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .attendance-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 10px;
            border-bottom: 1px solid #edf2f7;
            font-size: 13px;
        }

        .attendance-item:last-child {
            border-bottom: none;
        }

        .attendance-name {
            font-weight: 700;
            color: #2d3748;
            flex: 2;
        }

        .attendance-time {
            color: #2d3748;
            flex: 1;
            text-align: center;
            font-weight: 700;
        }

        .attendance-status {
            flex: 1;
            text-align: right;
        }

        /* Badges */
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            font-size: 10px;
            font-weight: 750;
            border-radius: 3px;
            text-align: center;
            width: 82px;
        }

        .badge-hadir {
            background-color: #e2f9ec;
            color: #2ea45e;
            border: 1px solid #a3e8be;
        }

        .badge-terlambat {
            background-color: #ffeaea;
            color: #e52c27;
            border: 1px solid #fbc2c0;
        }

        .badge-tidak-hadir {
            background-color: #ffeaea;
            color: #e52c27;
            border: 1px solid #fbc2c0;
        }

        .btn-view-all {
            display: block;
            text-align: right;
            color: #0b5bd4;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            margin-top: 20px;
            transition: color 0.2s ease;
        }

        .btn-view-all:hover {
            color: #cc0000;
            text-decoration: underline;
        }

        /* Custom Scrollbar for list */
        .attendance-list::-webkit-scrollbar {
            width: 5px;
        }
        .attendance-list::-webkit-scrollbar-track {
            background: #f7fafc;
        }
        .attendance-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        /* Responsive Layout */
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                display: none;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .cards-row {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
        }

        @media (max-width: 576px) {
            .cards-row {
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
            <a href="<?= base_url('admin/dashboard'); ?>" class="sidebar-link active">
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
        <!-- Cards Grid Layout -->
        <div class="cards-row">
            <div class="metric-card card-green">
                <span class="metric-title">Kehadiran Hari Ini</span>
                <h3 class="metric-value" id="val-hadir"><?= $total_hadir; ?></h3>
            </div>
            <div class="metric-card card-orange">
                <span class="metric-title">Izin</span>
                <h3 class="metric-value" id="val-izin"><?= $total_izin; ?></h3>
            </div>
            <div class="metric-card card-blue">
                <span class="metric-title">Sakit</span>
                <h3 class="metric-value" id="val-sakit"><?= $total_sakit; ?></h3>
            </div>
            <div class="metric-card card-red">
                <span class="metric-title">Alpa</span>
                <h3 class="metric-value" id="val-alpa"><?= $total_alpa; ?></h3>
            </div>
        </div>

        <!-- Dashboard Grid (Chart + Attendance List) -->
        <div class="dashboard-grid">
            <!-- Left Line Chart Panel -->
            <div class="panel-box">
                <div class="panel-title">Statistik Kehadiran (<?= $grafik_bulan; ?>)</div>
                <div class="chart-wrapper">
                    <canvas id="absenChart"></canvas>
                </div>
            </div>

            <!-- Right Attendance List Panel -->
            <div class="panel-box">
                <div class="panel-title">Absensi Hari Ini</div>
                <div class="attendance-list" id="attendance-list-container">
                    <?php if (empty($absensi_hari_ini)): ?>
                        <div class="text-center py-5 text-muted fw-bold">
                            Belum ada absensi hari ini.
                        </div>
                    <?php else: foreach ($absensi_hari_ini as $item): ?>
                        <div class="attendance-item">
                            <div class="attendance-name"><?= esc($item['nama_guru']); ?></div>
                            <div class="attendance-time">
                                <?= $item['jam_masuk'] ? date('H.i', strtotime($item['jam_masuk'])) : '-'; ?>
                            </div>
                            <div class="attendance-status">
                                <?php
                                    $badgeClass = 'badge-hadir';
                                    $statusLabel = esc($item['status']);
                                    if ($item['status'] == 'Terlambat') {
                                        $badgeClass = 'badge-terlambat';
                                    } elseif ($item['status'] == 'Tidak Hadir' || $item['status'] == 'Alpa') {
                                        $badgeClass = 'badge-tidak-hadir';
                                        $statusLabel = 'Tidak Hadir';
                                    }
                                ?>
                                <span class="status-badge <?= $badgeClass; ?>"><?= $statusLabel; ?></span>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
                <a href="<?= base_url('admin/data-absen'); ?>" class="btn-view-all">Lihat semua</a>
            </div>
        </div>
    </div>

    <!-- Script Chart.js line chart -->
    <script>
        const ctx = document.getElementById('absenChart').getContext('2d');
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($grafik_label); ?>,
                datasets: [{
                    label: 'Kehadiran',
                    data: <?= json_encode($grafik_data); ?>,
                    borderColor: '#111827',
                    backgroundColor: 'transparent',
                    borderWidth: 1.5,
                    tension: 0.1,
                    pointBackgroundColor: '#111827',
                    pointBorderColor: '#111827',
                    pointRadius: 3,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 50,
                        ticks: {
                            stepSize: 10,
                            font: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                            color: '#1a202c'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.08)'
                        }
                    },
                    x: {
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                            color: '#1a202c'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Realtime update of admin dashboard stats
        function updateAdminLiveStats() {
            fetch('<?= base_url('admin/live-stats'); ?>')
                .then(response => response.json())
                .then(data => {
                    // Update metric cards
                    const cardHadir = document.getElementById('val-hadir');
                    const cardIzin = document.getElementById('val-izin');
                    const cardSakit = document.getElementById('val-sakit');
                    const cardAlpa = document.getElementById('val-alpa');

                    if (cardHadir) cardHadir.textContent = data.total_hadir;
                    if (cardIzin) cardIzin.textContent = data.total_izin;
                    if (cardSakit) cardSakit.textContent = data.total_sakit;
                    if (cardAlpa) cardAlpa.textContent = data.total_alpa;

                    // Update attendance list
                    const container = document.getElementById('attendance-list-container');
                    if (container) {
                        if (data.absensi_hari_ini.length === 0) {
                            container.innerHTML = `
                                <div class="text-center py-5 text-muted fw-bold">
                                    Belum ada absensi hari ini.
                                </div>
                            `;
                        } else {
                            let html = '';
                            data.absensi_hari_ini.forEach(item => {
                                let badgeClass = 'badge-hadir';
                                let statusLabel = item.status;
                                if (item.status === 'Terlambat') {
                                    badgeClass = 'badge-terlambat';
                                } else if (item.status === 'Tidak Hadir' || item.status === 'Alpa') {
                                    badgeClass = 'badge-tidak-hadir';
                                    statusLabel = 'Tidak Hadir';
                                }
                                html += `
                                    <div class="attendance-item">
                                        <div class="attendance-name">${item.nama_guru}</div>
                                        <div class="attendance-time">${item.jam_masuk}</div>
                                        <div class="attendance-status">
                                            <span class="status-badge ${badgeClass}">${statusLabel}</span>
                                        </div>
                                    </div>
                                `;
                            });
                            container.innerHTML = html;
                        }
                    }
                })
                .catch(err => console.error('Error fetching live stats:', err));
        }

        // Poll every 5 seconds
        setInterval(updateAdminLiveStats, 5000);
    </script>
</body>
</html>