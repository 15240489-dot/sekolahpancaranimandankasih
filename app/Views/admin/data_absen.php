<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Absensi - Admin</title>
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
            flex: 1.2;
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
            font-size: 13px;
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

        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: 750;
            border-radius: 4px;
            text-transform: uppercase;
            text-align: center;
            width: 90px;
        }

        .badge-hadir {
            background-color: #e2f9ec;
            color: #2ea45e;
            border: 1px solid #a3e8be;
        }

        .badge-terlambat {
            background-color: #fffde7;
            color: #b45309;
            border: 1px solid #ffe8a1;
        }

        .badge-sakit {
            background-color: #e8f0fe;
            color: #0b5bd4;
            border: 1px solid #b3d1ff;
        }

        .badge-izin {
            background-color: #fffde7;
            color: #e5a900;
            border: 1px solid #ffe8a1;
        }

        .badge-alpa {
            background-color: #ffeaea;
            color: #e52c27;
            border: 1px solid #fbc2c0;
        }

        /* Avatar & Icon styles */
        .btn-action-view {
            color: #0b5bd4;
            background-color: #e8f0fe;
            border: 1px solid #b3d1ff;
            padding: 6px 10px;
            border-radius: 4px;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-action-view:hover {
            background-color: #0b5bd4;
            color: #ffffff;
        }

        .avatar-img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #cbd5e1;
        }

        .maps-pin-btn {
            color: #0b5bd4;
            font-size: 18px;
            text-decoration: none;
            transition: transform 0.2s ease;
            display: inline-block;
        }

        .maps-pin-btn:hover {
            transform: scale(1.2);
            color: #cc0000;
        }

        /* Bottom Pagination Row */
        .pagination-row {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 10px;
        }

        .pagination-controls {
            display: flex;
            gap: 6px;
        }

        .page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background-color: #ffffff;
            color: #2d3748;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .page-btn.active {
            background-color: #ffffff;
            color: #2d3748;
            border-color: #000000;
            border-width: 1.5px;
        }

        .page-btn:hover:not(.active) {
            background-color: #f1f5f9;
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
            .filter-row {
                flex-direction: column;
                align-items: stretch;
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
        <!-- Notifications -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="font-size: 13px; font-weight: 700;">
                <i class="fa-solid fa-circle-check me-2"></i><?= session()->getFlashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="font-size: 13px; font-weight: 700;">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?= session()->getFlashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Top Filter Row -->
        <div class="filter-row">
            <div class="filter-input-group">
                <i class="fa-regular fa-calendar calendar-icon"></i>
                <input type="text" class="filter-input" value="06/06/2026 - 06/07/2026">
            </div>
            
            <div class="filter-select-group">
                <select class="filter-select" id="filterGuru" onchange="filterAttendance()">
                    <option value="all">Semua Guru</option>
                    <?php 
                        $guruNames = array_unique(array_column($list_absen, 'nama_guru'));
                        foreach ($guruNames as $name): 
                    ?>
                        <option value="<?= esc($name); ?>"><?= esc($name); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-select-group">
                <select class="filter-select" id="filterStatus" onchange="filterAttendance()">
                    <option value="all">Semua Status</option>
                    <option value="Hadir">Hadir</option>
                    <option value="Terlambat">Terlambat</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alpa">Alpa</option>
                </select>
            </div>

            <button type="button" class="btn-search" onclick="filterAttendance()">
                <span>Cari</span>
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            <button type="button" class="btn btn-success fw-bold py-2 px-3 border-0 rounded-3 text-white shadow-sm" style="background-color: #198754; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; transition: background-color 0.2s ease; height: 42px;" data-bs-toggle="modal" data-bs-target="#modalTambahAbsen">
                <span>Input Kehadiran</span>
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

        <!-- Table Panel -->
        <div class="panel-box">
            <div class="table-responsive">
                <table class="table table-custom" id="attendanceTable">
                    <thead>
                        <tr>
                            <th>Nama Guru</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 80px;">Foto</th>
                            <th class="text-center" style="width: 80px;">Lokasi</th>
                            <th class="text-center" style="width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($list_absen as $row): ?>
                            <tr data-guru="<?= esc($row['nama_guru']); ?>" data-status="<?= esc($row['status']); ?>">
                                <td><?= esc($row['nama_guru']); ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                                <td><?= $row['jam_masuk'] ? date('H.i', strtotime($row['jam_masuk'])) : '-'; ?></td>
                                <td><?= $row['jam_keluar'] ? date('H.i', strtotime($row['jam_keluar'])) : '-'; ?></td>
                                <td>
                                    <?php
                                        $badgeClass = 'badge-alpa';
                                        $statusLabel = esc($row['status']);
                                        if ($row['status'] == 'Hadir') $badgeClass = 'badge-hadir';
                                        elseif ($row['status'] == 'Terlambat') $badgeClass = 'badge-terlambat';
                                        elseif ($row['status'] == 'Sakit') $badgeClass = 'badge-sakit';
                                        elseif ($row['status'] == 'Izin') $badgeClass = 'badge-izin';
                                        elseif ($row['status'] == 'Alpa' || $row['status'] == 'Tidak Hadir') {
                                            $badgeClass = 'badge-alpa';
                                            $statusLabel = 'Alpa';
                                        }
                                    ?>
                                    <span class="status-badge <?= $badgeClass; ?>"><?= $statusLabel; ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if (!empty($row['foto_masuk'])): ?>
                                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=60&auto=format&fit=crop" class="avatar-img" alt="Avatar">
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if (!empty($row['lokasi_masuk'])): ?>
                                        <a href="https://www.google.com/maps/search/?api=1&query=<?= esc($row['lokasi_masuk']); ?>" target="_blank" class="maps-pin-btn">
                                            <i class="fa-solid fa-location-dot"></i>
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="<?= base_url('admin/detail-absen/' . esc($row['id_absen'])); ?>" class="btn-action-view" title="Lihat detail absensi"><i class="fa-regular fa-eye"></i></a>
                                        <?php if (!empty($row['id_absen']) && is_numeric($row['id_absen'])): ?>
                                            <button type="button" class="btn border-0 text-warning px-2 py-1 rounded" style="background-color: #fef3c7; border: 1px solid #fde68a; font-size: 13px; display: inline-flex; align-items: center; justify-content: center;" onclick="openEditStatusModal(<?= $row['id_absen']; ?>, '<?= esc($row['nama_guru']); ?>', '<?= esc($row['status']); ?>', '<?= esc($row['tanggal']); ?>')" title="Ubah status kehadiran">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </button>
                                            <a href="<?= base_url('admin/data-absen/hapus/' . esc($row['id_absen'])); ?>" class="btn border-0 text-danger px-2 py-1 rounded" style="background-color: #fee2e2; border: 1px solid #fca5a5; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;" onclick="return confirm('Apakah Anda yakin ingin menghapus data absensi ini?')" title="Hapus absensi">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bottom Pagination Row -->
        <div class="pagination-row">
            <div class="pagination-controls" id="paginationControls">
            </div>
        </div>
    </div>

    <script>
        const rowsPerPage = 10;
        let currentPage = 1;

        function filterAttendance() {
            const selectGuru = document.getElementById("filterGuru").value.toLowerCase();
            const selectStatus = document.getElementById("filterStatus").value.toLowerCase();
            const table = document.getElementById("attendanceTable");
            const tr = table.getElementsByTagName("tbody")[0].getElementsByTagName("tr");

            for (let i = 0; i < tr.length; i++) {
                let show = true;
                const rowGuru = tr[i].getAttribute("data-guru").toLowerCase();
                const rowStatus = tr[i].getAttribute("data-status").toLowerCase();

                if (selectGuru !== "all" && rowGuru !== selectGuru) {
                    show = false;
                }
                
                if (selectStatus !== "all") {
                    if (selectStatus === "alpa" && (rowStatus === "alpa" || rowStatus === "tidak hadir")) {
                        // match alpa and tidak hadir
                    } else if (rowStatus !== selectStatus) {
                        show = false;
                    }
                }

                tr[i].dataset.filtered = show ? "false" : "true";
            }
            currentPage = 1;
            updatePagination();
        }

        function updatePagination() {
            const table = document.getElementById("attendanceTable");
            const tr = Array.from(table.getElementsByTagName("tbody")[0].getElementsByTagName("tr"));
            
            // Get visible rows according to the filter
            const visibleRows = tr.filter(row => row.dataset.filtered !== "true");
            const totalRows = visibleRows.length;
            const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;

            // Hide all rows first
            tr.forEach(row => row.style.display = "none");

            // Show only rows for current page
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            visibleRows.forEach((row, index) => {
                if (index >= start && index < end) {
                    row.style.display = "";
                }
            });

            // Rebuild pagination controls
            const controlsContainer = document.getElementById("paginationControls");
            controlsContainer.innerHTML = "";

            if (totalPages > 1) {
                // Prev button
                const prevBtn = document.createElement("a");
                prevBtn.href = "javascript:void(0)";
                prevBtn.className = "page-btn";
                prevBtn.innerHTML = '<i class="fa-solid fa-angle-left"></i>';
                prevBtn.onclick = () => {
                    if (currentPage > 1) {
                        currentPage--;
                        updatePagination();
                    }
                };
                controlsContainer.appendChild(prevBtn);

                // Page buttons
                for (let i = 1; i <= totalPages; i++) {
                    const pageBtn = document.createElement("a");
                    pageBtn.href = "javascript:void(0)";
                    pageBtn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
                    pageBtn.textContent = i;
                    pageBtn.onclick = () => {
                        currentPage = i;
                        updatePagination();
                    };
                    controlsContainer.appendChild(pageBtn);
                }

                // Next button
                const nextBtn = document.createElement("a");
                nextBtn.href = "javascript:void(0)";
                nextBtn.className = "page-btn";
                nextBtn.innerHTML = '<i class="fa-solid fa-angle-right"></i>';
                nextBtn.onclick = () => {
                    if (currentPage < totalPages) {
                        currentPage++;
                        updatePagination();
                    }
                };
                controlsContainer.appendChild(nextBtn);
            }
        }

        // Initialize on load
        window.addEventListener('load', () => {
            filterAttendance();
        });

        function toggleTimeFields() {
            const status = document.getElementById('selectAddStatus').value;
            const timeFields = document.getElementById('timeFields');
            if (status === 'Hadir' || status === 'Terlambat') {
                timeFields.style.display = 'flex';
            } else {
                timeFields.style.display = 'none';
            }
        }

        function openEditStatusModal(id, nama, status, tanggal) {
            document.getElementById('editIdAbsen').value = id;
            document.getElementById('editNamaGuru').value = nama;
            
            // Format date display
            let displayDate = tanggal;
            try {
                const dateObj = new Date(tanggal);
                if (!isNaN(dateObj)) {
                    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    displayDate = `${dateObj.getDate()} ${months[dateObj.getMonth()]} ${dateObj.getFullYear()}`;
                }
            } catch (e) {}
            
            document.getElementById('editTanggal').value = displayDate;
            document.getElementById('editStatus').value = status;
            
            const editModal = new bootstrap.Modal(document.getElementById('modalEditStatus'));
            editModal.show();
        }
    </script>

    <!-- Modal Input Kehadiran -->
    <div class="modal fade" id="modalTambahAbsen" tabindex="-1" aria-labelledby="modalTambahAbsenLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('admin/data-absen/simpan'); ?>" method="POST">
                    <?= csrf_field(); ?>
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="modalTambahAbsenLabel">Input Kehadiran Guru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex flex-column gap-3">
                        <div>
                            <label class="form-label fw-bold small text-muted">Nama Guru</label>
                            <select class="form-select font-semibold" name="id_guru" required style="font-weight: 600; font-size: 13px;">
                                <option value="" disabled selected>-- Pilih Guru --</option>
                                <?php foreach ($list_guru as $g): ?>
                                    <option value="<?= $g['id_guru']; ?>"><?= esc($g['nama_guru']); ?> - <?= esc($g['jabatan']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-bold small text-muted">Tanggal Kehadiran</label>
                            <input type="date" class="form-control" name="tanggal" value="<?= date('Y-m-d'); ?>" required style="font-weight: 600; font-size: 13px;">
                        </div>
                        <div>
                            <label class="form-label fw-bold small text-muted">Status Kehadiran</label>
                            <select class="form-select" name="status" id="selectAddStatus" onchange="toggleTimeFields()" required style="font-weight: 600; font-size: 13px;">
                                <option value="Hadir">Hadir</option>
                                <option value="Terlambat">Terlambat</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Izin">Izin</option>
                                <option value="Alpa">Alpa</option>
                            </select>
                        </div>
                        <div id="timeFields" class="row">
                            <div class="col-6">
                                <label class="form-label fw-bold small text-muted">Jam Masuk</label>
                                <input type="time" class="form-control" name="jam_masuk" value="07:00" style="font-weight: 600; font-size: 13px;">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small text-muted">Jam Keluar (Optional)</label>
                                <input type="time" class="form-control" name="jam_keluar" style="font-weight: 600; font-size: 13px;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" style="background-color: #0b5bd4; border: none;">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Status Kehadiran -->
    <div class="modal fade" id="modalEditStatus" tabindex="-1" aria-labelledby="modalEditStatusLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('admin/data-absen/update-status'); ?>" method="POST">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id_absen" id="editIdAbsen">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="modalEditStatusLabel">Ubah Status Kehadiran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex flex-column gap-3">
                        <div>
                            <label class="form-label fw-bold small text-muted">Nama Guru</label>
                            <input type="text" class="form-control bg-light" id="editNamaGuru" readonly style="font-weight: 600; font-size: 13px;">
                        </div>
                        <div>
                            <label class="form-label fw-bold small text-muted">Tanggal</label>
                            <input type="text" class="form-control bg-light" id="editTanggal" readonly style="font-weight: 600; font-size: 13px;">
                        </div>
                        <div>
                            <label class="form-label fw-bold small text-muted">Status Kehadiran</label>
                            <select class="form-select" name="status" id="editStatus" required style="font-weight: 600; font-size: 13px;">
                                <option value="Hadir">Hadir</option>
                                <option value="Terlambat">Terlambat</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Izin">Izin</option>
                                <option value="Alpa">Alpa</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" style="background-color: #0b5bd4; border: none;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>