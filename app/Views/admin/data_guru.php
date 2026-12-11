<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - Admin</title>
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

        /* Top Action Row */
        .action-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .search-container {
            position: relative;
            width: 320px;
        }

        .search-input {
            width: 100%;
            padding: 10px 16px 10px 42px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.2s ease;
        }

        .search-input:focus {
            border-color: #0b5bd4;
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        .btn-add-data {
            background-color: #0b5bd4;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: background-color 0.2s ease;
        }

        .btn-add-data:hover {
            background-color: #004bbb;
            color: #ffffff;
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
            padding: 16px 20px;
        }

        .table-custom td {
            padding: 16px 20px;
            vertical-align: middle;
            font-size: 13px;
            color: #2d3748;
            font-weight: 600;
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

        .badge-belum {
            background-color: #f7fafc;
            color: #718096;
            border: 1px solid #e2e8f0;
        }

        /* Action Buttons */
        .btn-action-view {
            color: #0b5bd4;
            background-color: #e8f0fe;
            border: 1px solid #b3d1ff;
            padding: 6px 10px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .btn-action-view:hover {
            background-color: #0b5bd4;
            color: #ffffff;
        }

        .btn-action-edit {
            color: #d97706;
            background-color: #fef3c7;
            border: 1px solid #fde68a;
            padding: 6px 10px;
            border-radius: 4px;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-action-edit:hover {
            background-color: #d97706;
            color: #ffffff;
        }

        .btn-action-delete {
            color: #e52c27;
            background-color: #ffeaea;
            border: 1px solid #fbc2c0;
            padding: 6px 10px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .btn-action-delete:hover {
            background-color: #e52c27;
            color: #ffffff;
        }

        /* Bottom Pagination Row */
        .pagination-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            font-weight: 700;
            color: #1a202c;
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
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .page-btn.active {
            background-color: #0b5bd4;
            color: #ffffff;
            border-color: #0b5bd4;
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
            <a href="<?= base_url('admin/data-guru'); ?>" class="sidebar-link active">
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
        <!-- Top Action Row -->
        <div class="action-row">
            <div class="search-container">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" class="search-input" id="searchGuru" placeholder="Cari guru..." onkeyup="filterTeachers()">
            </div>
            <a href="<?= base_url('admin/pengguna'); ?>" class="btn-add-data">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah data</span>
            </a>
        </div>

        <!-- Alert messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 py-2.5 px-3 rounded-3 mb-3 d-flex align-items-center" style="font-size: 13px; font-weight: 600; background-color: #d1e7dd; color: #0f5132;">
                <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                <span><?= session()->getFlashdata('success'); ?></span>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 py-2.5 px-3 rounded-3 mb-3 d-flex align-items-center" style="font-size: 13px; font-weight: 600; background-color: #f8d7da; color: #842029;">
                <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                <span><?= session()->getFlashdata('error'); ?></span>
            </div>
        <?php endif; ?>

        <!-- Table Panel -->
        <div class="panel-box">
            <div class="table-responsive">
                <table class="table table-custom" id="teacherTable">
                    <thead>
                        <tr>
                            <th>Nama Guru</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>No HP</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($list_guru as $row): ?>
                            <tr>
                                <td><?= esc($row['nama_guru']); ?></td>
                                <td><?= esc($row['username'] ?? '-'); ?></td>
                                <td style="font-family: monospace; font-weight: bold; color: #cc0000;"><?= esc($row['password_plain'] ?? '-'); ?></td>
                                <td><?= esc($row['no_hp']); ?></td>
                                <td>
                                    <?php
                                        $badgeClass = 'badge-belum';
                                        $statusLabel = esc($row['status']);
                                        if ($row['status'] == 'Hadir') $badgeClass = 'badge-hadir';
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
                                    <button type="button" class="btn-action-edit me-1" title="Edit Data" onclick="openEditModal(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8'); ?>)">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <a href="<?= base_url('admin/data-guru/hapus/' . esc($row['id_guru'])); ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data guru ini beserta akunnya?');" class="btn-action-delete" title="Hapus"><i class="fa-regular fa-trash-can"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bottom Pagination Row -->
        <div class="pagination-row">
            <div>Menampilkan 1-<?= count($list_guru); ?> dari <?= count($list_guru); ?> data</div>
        </div>
    </div>

    <!-- Edit Teacher Modal -->
    <div class="modal fade" id="editTeacherModal" tabindex="-1" aria-labelledby="editTeacherModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header bg-dark text-white border-0" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <h5 class="modal-title fw-bold" id="editTeacherModalLabel"><i class="fa-solid fa-user-pen me-2"></i>Edit Data Guru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editTeacherForm" method="POST" action="" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <!-- Nama Guru -->
                            <div class="col-md-6">
                                <label for="edit_nama_guru" class="form-label fw-bold" style="font-size: 13px; color: #4a5568;">Nama Guru <span class="text-danger">*</span></label>
                                <input type="text" class="form-control py-2" id="edit_nama_guru" name="nama_guru" required placeholder="Masukkan Nama Guru" style="border-radius: 8px;">
                            </div>

                            <!-- Jabatan -->
                            <div class="col-md-6">
                                <label for="edit_jabatan" class="form-label fw-bold" style="font-size: 13px; color: #4a5568;">Jabatan</label>
                                <input type="text" class="form-control py-2" id="edit_jabatan" name="jabatan" placeholder="Masukkan Jabatan" style="border-radius: 8px;">
                            </div>

                            <!-- No HP -->
                            <div class="col-md-6">
                                <label for="edit_no_hp" class="form-label fw-bold" style="font-size: 13px; color: #4a5568;">No HP</label>
                                <input type="text" class="form-control py-2" id="edit_no_hp" name="no_hp" placeholder="Masukkan No HP" style="border-radius: 8px;">
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="col-md-6">
                                <label for="edit_jenis_kelamin" class="form-label fw-bold" style="font-size: 13px; color: #4a5568;">Jenis Kelamin</label>
                                <select class="form-select py-2" id="edit_jenis_kelamin" name="jenis_kelamin" style="border-radius: 8px;">
                                    <option value="-">- Pilih Jenis Kelamin -</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="edit_email" class="form-label fw-bold" style="font-size: 13px; color: #4a5568;">Email</label>
                                <input type="email" class="form-control py-2" id="edit_email" name="email" placeholder="Masukkan Email" style="border-radius: 8px;">
                            </div>

                            <!-- Foto Profil -->
                            <div class="col-md-6">
                                <label for="edit_foto" class="form-label fw-bold" style="font-size: 13px; color: #4a5568;">Foto Profil</label>
                                <input type="file" class="form-control py-2" id="edit_foto" name="foto" accept="image/*" style="border-radius: 8px;">
                                <small class="text-muted" style="font-size: 11px;">Unggah foto jika ingin mengubah.</small>
                            </div>

                            <!-- Alamat -->
                            <div class="col-12">
                                <label for="edit_alamat" class="form-label fw-bold" style="font-size: 13px; color: #4a5568;">Alamat</label>
                                <textarea class="form-control py-2" id="edit_alamat" name="alamat" rows="2" placeholder="Masukkan Alamat" style="border-radius: 8px;"></textarea>
                            </div>

                            <div class="col-12 border-top my-3 pt-3">
                                <h6 class="fw-bold text-dark"><i class="fa-solid fa-key me-2"></i>Kredensial Akun Login</h6>
                            </div>

                            <!-- Username -->
                            <div class="col-md-6">
                                <label for="edit_username" class="form-label fw-bold" style="font-size: 13px; color: #4a5568;">Username Login</label>
                                <input type="text" class="form-control py-2" id="edit_username" name="username" placeholder="Masukkan Username" style="border-radius: 8px;">
                            </div>

                            <!-- Password -->
                            <div class="col-md-6">
                                <label for="edit_password" class="form-label fw-bold" style="font-size: 13px; color: #4a5568;">Password Login</label>
                                <input type="password" class="form-control py-2" id="edit_password" name="password" placeholder="Kosongkan jika tidak ingin diubah" style="border-radius: 8px;">
                                <small class="text-muted" style="font-size: 11px;">Biarkan kosong jika password tidak diubah.</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0" style="border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                        <button type="button" class="btn btn-secondary fw-bold px-3 py-2" data-bs-dismiss="modal" style="font-size: 13px; border-radius: 6px;">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4 py-2" style="font-size: 13px; background-color: #0b5bd4; border-color: #0b5bd4; border-radius: 6px;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterTeachers() {
            const input = document.getElementById("searchGuru");
            const filter = input.value.toLowerCase();
            const table = document.getElementById("teacherTable");
            const tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let show = false;
                const tdName = tr[i].getElementsByTagName("td")[0];
                
                if (tdName) {
                    if (tdName.textContent.toLowerCase().indexOf(filter) > -1) {
                        show = true;
                    }
                }
                tr[i].style.display = show ? "" : "none";
            }
        }

        function openEditModal(guru) {
            // Set form action URL dynamically
            document.getElementById('editTeacherForm').action = '<?= base_url("admin/data-guru/update"); ?>/' + guru.id_guru;
            
            // Set form values
            document.getElementById('edit_nama_guru').value = guru.nama_guru || '';
            document.getElementById('edit_jabatan').value = (guru.jabatan && guru.jabatan !== '-') ? guru.jabatan : '';
            document.getElementById('edit_no_hp').value = (guru.no_hp && guru.no_hp !== '-') ? guru.no_hp : '';
            
            // Gender selection
            const jkSelect = document.getElementById('edit_jenis_kelamin');
            jkSelect.value = '-';
            const genderVal = guru.jenis_kelamin || '';
            for (let i = 0; i < jkSelect.options.length; i++) {
                if (jkSelect.options[i].value.toLowerCase() === genderVal.toLowerCase()) {
                    jkSelect.value = jkSelect.options[i].value;
                    break;
                }
            }

            document.getElementById('edit_email').value = (guru.email && guru.email !== '-') ? guru.email : '';
            document.getElementById('edit_alamat').value = (guru.alamat && guru.alamat !== '-') ? guru.alamat : '';
            document.getElementById('edit_username').value = guru.username || '';
            document.getElementById('edit_password').value = guru.password_plain || '';

            // Show the modal
            const editModal = new bootstrap.Modal(document.getElementById('editTeacherModal'));
            editModal.show();
        }
    </script>
</body>
</html>