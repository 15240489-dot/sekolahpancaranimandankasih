<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap dan Laporan - Admin</title>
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
            padding: 40px;
            background-color: #ffffff;
            min-height: 100vh;
        }

        /* Top Filter Row */
        .filter-row {
            display: flex;
            gap: 15px;
            margin-bottom: 24px;
            align-items: center;
        }

        .filter-input-group {
            position: relative;
            flex: 1;
        }

        .filter-select-group {
            flex: 1;
        }

        .filter-input {
            width: 100%;
            padding: 10px 16px 10px 42px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            font-weight: 600;
            outline: none;
            color: #2d3748;
            background-color: #ffffff;
        }

        .filter-select {
            width: 100%;
            padding: 10px 16px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            font-weight: 600;
            outline: none;
            color: #2d3748;
            background-color: #ffffff;
            cursor: pointer;
        }

        .calendar-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #4a5568;
            font-size: 16px;
        }

        .btn-search {
            background-color: #0b5bd4;
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .btn-search:hover {
            background-color: #004bbb;
        }

        /* Panel Box (Table) */
        .panel-box {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #e8e8e8;
            margin-bottom: 24px;
        }

        .table-custom {
            margin-bottom: 0;
            width: 100%;
        }

        .table-custom th {
            color: #1a202c;
            font-weight: 800;
            font-size: 14px;
            border-bottom: 2px solid #e2e8f0;
            padding: 14px 16px;
        }

        .table-custom td {
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 13px;
            color: #2d3748;
            font-weight: 700;
            border-bottom: 1px solid #edf2f7;
        }

        .table-custom tr:last-child td {
            border-bottom: none;
        }

        /* Spreadsheet Monthly Grid Styles */
        .table-rekap {
            border-collapse: collapse;
            font-size: 11px !important;
        }
        .table-rekap th, .table-rekap td {
            border: 1px solid #1a202c !important;
            text-align: center;
            vertical-align: middle;
            padding: 4px 6px !important;
            font-weight: 700;
        }
        .table-rekap th {
            background-color: #f8fafc;
            color: #1a202c;
        }
        .day-col {
            width: 25px;
            min-width: 25px;
            font-size: 10px;
        }
        .sunday-cell {
            background-color: #e52c27 !important;
            color: #ffffff !important;
        }
        .status-cell-sakit {
            background-color: #dbeafe !important;
            color: #1d4ed8 !important;
        }
        .status-cell-izin {
            background-color: #fef9c3 !important;
            color: #a16207 !important;
        }
        .status-cell-alpa {
            background-color: #fee2e2 !important;
            color: #b91c1c !important;
        }

        /* Action Buttons Row */
        .action-buttons-row {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .btn-export {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 800;
            border: none;
            color: #ffffff;
            cursor: pointer;
            transition: opacity 0.2s ease;
        }

        .btn-export:hover {
            opacity: 0.9;
        }

        .btn-pdf { background-color: #e52c27; }
        .btn-excel { background-color: #2ea45e; }
        .btn-print { background-color: #fcb017; }

        /* Responsive Layout */
        @media (max-width: 992px) {
            .sidebar {
                display: none;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .filter-row {
                flex-direction: column;
                align-items: stretch;
            }
            .action-buttons-row {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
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
            <a href="<?= base_url('admin/rekap-laporan'); ?>" class="sidebar-link active">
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
        <!-- Top Filter Row -->
        <form method="GET" action="<?= base_url('admin/rekap-laporan'); ?>" class="filter-row w-100 d-print-none">
            <div class="filter-input-group">
                <i class="fa-regular fa-calendar calendar-icon"></i>
                <input type="month" name="bulan" class="filter-input" value="<?= $bulanInput; ?>" onchange="this.form.submit()">
            </div>
            
            <div class="filter-select-group">
                <select class="filter-select" id="filterGuru" onchange="filterRekap()">
                    <option value="all">Semua Guru</option>
                    <?php foreach ($rekap as $r): ?>
                        <option value="<?= esc($r['nama_guru']); ?>"><?= esc($r['nama_guru']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>

        <!-- Header Text Block matching the screenshot (Only visible when printing) -->
        <div class="d-none d-print-block text-center mb-4 text-uppercase fw-bold" style="font-size: 13px; color: #071530; letter-spacing: 0.5px; border-bottom: 2px solid #000; padding-bottom: 15px;">
            <h5 class="m-0 fw-bold" style="font-size: 15px;">PRESENSI KEHADIRAN GURU DAN STAF SEKOLAH PANCARAN IMAN DAN KASIH</h5>
            <p class="m-0 text-muted" style="font-size: 10px; text-transform: none;">Jl. Siaga No.131 Kelurahan Sungai Raya Kecamatan Sungai Raya Kabupaten Kubu Raya Kalimantan Barat</p>
            
            <div class="d-flex justify-content-between mt-3 text-start text-dark fw-bold" style="font-size: 11px; text-transform: none; font-weight: 700;">
                <div>
                    Bulan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?= $namaBulan; ?> <?= $tahun; ?><br>
                    Keterangan : Presensi Kehadiran
                </div>
            </div>
        </div>

        <!-- 1. Screen Summary Table (Real-time count, hidden during print) -->
        <div class="panel-box d-print-none">
            <div class="table-responsive">
                <table class="table table-custom" id="rekapTableScreen">
                    <thead>
                        <tr>
                            <th>Nama Guru</th>
                            <th class="text-center" style="width: 100px;">Hadir</th>
                            <th class="text-center" style="width: 100px;">Izin</th>
                            <th class="text-center" style="width: 100px;">Sakit</th>
                            <th class="text-center" style="width: 100px;">Alpa</th>
                            <th class="text-center" style="width: 120px;">Presentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($rekap as $row): 
                            $total = $row['hadir'] + $row['izin'] + $row['sakit'] + $row['alpa'];
                            $presentase = $total > 0 ? round(($row['hadir'] / $total) * 100) . '%' : '0%';
                        ?>
                            <tr data-guru="<?= esc($row['nama_guru']); ?>">
                                <td><?= esc($row['nama_guru']); ?></td>
                                <td class="text-center text-success"><?= esc($row['hadir']); ?></td>
                                <td class="text-center text-warning"><?= esc($row['izin']); ?></td>
                                <td class="text-center text-primary"><?= esc($row['sakit']); ?></td>
                                <td class="text-center text-danger"><?= esc($row['alpa']); ?></td>
                                <td class="text-center font-bold"><?= $presentase; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2. Print Calendar Grid Table (Spreadsheet style, only visible during print) -->
        <div class="panel-box d-none d-print-block" style="box-shadow: none; border: none; padding: 0;">
            <div class="table-responsive">
                <table class="table table-bordered table-rekap" id="rekapTablePrint" style="border: 1px solid #1a202c; width: 100%;">
                    <thead>
                        <tr>
                            <th rowspan="2" style="vertical-align: middle;">No.</th>
                            <th rowspan="2" style="vertical-align: middle; text-align: left; min-width: 180px;">Nama</th>
                            <th colspan="<?= $jumlahHari; ?>">Tanggal</th>
                            <th rowspan="2" style="vertical-align: middle; font-size: 9px; width: 45px;">Hari Kerja</th>
                            <th rowspan="2" style="vertical-align: middle; min-width: 140px; text-align: left;">Jabatan</th>
                            <th rowspan="2" style="vertical-align: middle; min-width: 80px;">Keterangan</th>
                            <th colspan="2">Tanda Tangan</th>
                        </tr>
                        <tr>
                            <?php for ($d = 1; $d <= $jumlahHari; $d++): 
                                $dayOfWeek = (int)date('N', mktime(0, 0, 0, $bulan, $d, $tahun));
                                $isSunday = ($dayOfWeek == 7);
                            ?>
                                <th class="day-col <?= $isSunday ? 'sunday-cell' : ''; ?>"><?= $d; ?></th>
                            <?php endfor; ?>
                            <th style="font-size: 9px; width: 55px;">Tangan</th>
                            <th style="font-size: 9px; width: 55px;">Tangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($rekap as $row): ?>
                            <tr data-guru="<?= esc($row['nama_guru']); ?>">
                                <td><?= $no++; ?></td>
                                <td style="text-align: left; font-weight: 800;"><?= esc($row['nama_guru']); ?></td>
                                <?php for ($d = 1; $d <= $jumlahHari; $d++): 
                                    $dayOfWeek = (int)date('N', mktime(0, 0, 0, $bulan, $d, $tahun));
                                    $isSunday = ($dayOfWeek == 7);
                                    
                                    $val = $row['days'][$d] ?? '';
                                    $cellClass = '';
                                    if ($isSunday) {
                                        $cellClass = 'sunday-cell';
                                        $val = '';
                                    } elseif ($val === 'S') {
                                        $cellClass = 'status-cell-sakit';
                                    } elseif ($val === 'I') {
                                        $cellClass = 'status-cell-izin';
                                    } elseif ($val === 'A') {
                                        $cellClass = 'status-cell-alpa';
                                    }
                                ?>
                                    <td class="<?= $cellClass; ?>"><?= $val; ?></td>
                                <?php endfor; ?>
                                <td><?= esc($row['hari_kerja']); ?></td>
                                <td style="text-align: left;"><?= esc($row['jabatan']); ?></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Action Buttons Row -->
        <div class="action-buttons-row d-print-none">
            <button onclick="window.print();" class="btn-export btn-pdf">
                <i class="fa-regular fa-file-pdf"></i>
                <span>Export PDF</span>
            </button>
            <button onclick="exportToExcel();" class="btn-export btn-excel">
                <i class="fa-regular fa-file-excel"></i>
                <span>Export Excel</span>
            </button>
            <button onclick="window.print();" class="btn-export btn-print">
                <i class="fa-solid fa-print"></i>
                <span>Cetak</span>
            </button>
        </div>
    </div>

    <script>
        function filterRekap() {
            const selectGuru = document.getElementById("filterGuru").value.toLowerCase();
            
            // Filter screen summary table
            const screenRows = document.querySelectorAll("#rekapTableScreen tbody tr");
            screenRows.forEach(row => {
                const rowGuru = row.getAttribute("data-guru").toLowerCase();
                row.style.display = (selectGuru === "all" || rowGuru === selectGuru) ? "" : "none";
            });

            // Filter print spreadsheet table
            const printRows = document.querySelectorAll("#rekapTablePrint tbody tr");
            printRows.forEach(row => {
                const rowGuru = row.getAttribute("data-guru").toLowerCase();
                row.style.display = (selectGuru === "all" || rowGuru === selectGuru) ? "" : "none";
            });
        }

        function exportToExcel() {
            const table = document.getElementById("rekapTablePrint");
            if (!table) return;
            const html = table.outerHTML;
            const url = 'data:application/vnd.ms-excel;charset=utf-8,\uFEFF' + encodeURIComponent(html);
            const link = document.createElement("a");
            link.href = url;
            link.download = "rekap_absensi_<?= str_replace(' ', '_', $namaBulan) ?>_<?= $tahun ?>.xls";
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
</body>
</html>
