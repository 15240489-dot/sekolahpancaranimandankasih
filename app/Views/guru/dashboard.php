<?php
$session = session();
$userId = $session->get('id_user') ?? $session->get('id_pengguna');
$db = \Config\Database::connect();

if (!$userId && $session->get('username')) {
    $userRow = $db->table('pengguna')->where('username', $session->get('username'))->get()->getRowArray();
    if ($userRow) {
        $userId = $userRow['id_pengguna'];
        $session->set('id_user', $userId);
        $session->set('id_pengguna', $userId);
    }
}

if ($userId) {
    $guruRow = $db->table('guru')->where('id_pengguna', $userId)->get()->getRowArray();
    if (!$guruRow) {
        $username = $session->get('username') ?? 'guru';
        $rawName = ($username === 'guru' || $username === 'susikay') ? 'Ibu Susi, S.Pd' : ucwords(str_replace('_', ' ', $username));
        $db->table('guru')->insert([
            'id_pengguna' => $userId,
            'nama_guru'   => $rawName,
            'jabatan'     => ($username === 'guru' || $username === 'susikay') ? 'Guru Bahasa Inggris' : 'Guru Bidang Studi'
        ]);
        
        $session->set('id_pengguna', $userId);
        $session->set('id_user', $userId);
        
        header("Location: " . base_url('guru'));
        exit();
    } else {
        if (!$session->get('id_pengguna')) {
            $session->set('id_pengguna', $userId);
            header("Location: " . base_url('guru'));
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Guru Mobile - Sekolah Pancaran Iman & Kasih</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.4.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Leaflet.js for Interactive Location Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Google Fonts for Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #0b132b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 0;
        }

        /* Mobile Device Simulator */
        .phone-frame {
            max-width: 412px;
            width: 100%;
            background-color: #ffffff;
            height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: none;
        }

        @media (min-width: 576px) {
            body {
                background-color: #0b132b;
            }
            .phone-frame {
                height: 820px;
                border-radius: 40px;
                border: 8px solid #1c2541;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
            }
        }

        @media (max-width: 575.98px) {
            body {
                background-color: #ffffff;
            }
            .phone-frame {
                max-width: 100%;
                width: 100vw;
                height: 100vh;
                border: none;
                border-radius: 0;
                box-shadow: none;
            }
        }

        /* App Header */
        .app-header {
            background-color: #11237a;
            color: #ffffff;
            padding: 24px 20px 48px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            flex-shrink: 0;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .header-info p {
            margin: 0;
            line-height: 1.3;
        }

        .header-title-hi {
            font-size: 11px;
            font-weight: 500;
            color: #cbd5e1;
        }

        .header-name {
            font-size: 15px;
            font-weight: 800;
        }

        .header-role {
            font-size: 11px;
            font-weight: 600;
            color: #cbd5e1;
        }

        .header-avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffffff;
        }

        /* Screen Wrapper */
        .screen-content {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 0px 20px 80px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Date Time Widget (Absolutely positioned over the header bottom boundary) */
        .datetime-card {
            background-color: #ffffff;
            border-radius: 12px;
            border: 1px solid #f0f0f0;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            position: absolute;
            bottom: -24px;
            left: 20px;
            right: 20px;
            z-index: 30;
        }

        .date-label {
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
        }

        .time-text {
            font-size: 18px;
            font-weight: 800;
            color: #11237a;
        }

        /* Status Cards */
        .status-title {
            font-size: 12px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .status-alert-box {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            border-radius: 12px;
            border: 1px solid transparent;
        }

        .alert-yellow {
            background-color: #fffdeb;
            border-color: #fef08a;
        }

        .alert-green {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
        }

        .alert-blue {
            background-color: #f0f9ff;
            border-color: #bae6fd;
        }

        .alert-icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            flex-shrink: 0;
        }

        .bg-warning-orange {
            background-color: #fcb017;
        }

        .bg-success-green {
            background-color: #16a34a;
        }

        .bg-info-blue {
            background-color: #3ba3d6;
        }

        .text-warning-orange {
            color: #b45309;
            font-weight: 800;
            font-size: 13px;
        }

        .text-success-green {
            color: #15803d;
            font-weight: 800;
            font-size: 13px;
        }

        .text-info-blue {
            color: #0369a1;
            font-weight: 800;
            font-size: 13px;
        }

        .alert-content-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .alert-desc {
            font-size: 11px;
            color: #4b5563;
            font-weight: 500;
            line-height: 1.4;
        }

        /* Attendance info items inside cards */
        .time-badge-pill {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .pill-item {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 700;
        }

        .pill-item span.lbl {
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .pill-item span.lbl i {
            color: #16a34a;
            font-size: 14px;
        }

        .pill-item span.val {
            color: #11237a;
        }

        /* Buttons */
        .btn-attendance {
            border-radius: 12px;
            padding: 16px;
            font-weight: 800;
            font-size: 14px;
            letter-spacing: 0.5px;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            transition: all 0.2s ease;
            border: none;
            line-height: 1.2;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .btn-attendance span.sub {
            font-size: 10px;
            font-weight: 500;
            opacity: 0.8;
            margin-top: 2px;
        }

        .btn-green {
            background-color: #16a34a;
            color: #ffffff;
        }

        .btn-green:hover:not(:disabled) {
            background-color: #15803d;
        }

        .btn-red {
            background-color: #dc2626;
            color: #ffffff;
        }

        .btn-red:hover:not(:disabled) {
            background-color: #b91c1c;
        }

        .btn-blue-outline {
            background-color: #3ba3d6;
            color: #ffffff;
        }

        .btn-disabled {
            background-color: #dcdcdc;
            color: #a0a0a0;
            cursor: not-allowed;
            box-shadow: none;
        }

        /* Monthly Summary Badge Cards */
        .summary-badge-grid {
            display: grid;
            grid-template-cols: repeat(4, 1fr);
            gap: 10px;
        }

        .summary-badge-box {
            border-radius: 12px;
            padding: 12px 4px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .summary-badge-box .lbl {
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .summary-badge-box .val {
            font-size: 20px;
            font-weight: 900;
        }

        /* Colors for badges */
        .badge-hadir {
            background-color: #e8f5e9;
            border: 1px solid #c8e6c9;
            color: #2e7d32;
        }

        .badge-terlambat {
            background-color: #fffde7;
            border: 1px solid #fff9c4;
            color: #b45309;
        }

        .badge-izin {
            background-color: #fffde7;
            border: 1px solid #fff9c4;
            color: #fbc02d;
        }

        .badge-sakit {
            background-color: #e3f2fd;
            border: 1px solid #bbdefb;
            color: #1565c0;
        }

        .badge-alpa {
            background-color: #ffebee;
            border: 1px solid #ffcdd2;
            color: #c62828;
        }

        /* Bottom Nav Bar */
        .app-bottom-nav {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 64px;
            background-color: #ffffff;
            border-top: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 50;
            flex-shrink: 0;
        }

        .bottom-nav-btn {
            border: none;
            background: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: color 0.2s ease;
            text-decoration: none;
            flex: 1;
            height: 100%;
        }

        .bottom-nav-btn i {
            font-size: 18px;
            margin-bottom: 4px;
        }

        .bottom-nav-btn.active {
            color: #11237a;
        }

        /* Header layout for subpages */
        .subpage-header {
            background-color: #11237a;
            color: #ffffff;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            font-weight: 700;
            font-size: 16px;
            position: relative;
            z-index: 10;
            flex-shrink: 0;
        }

        .btn-subpage-back {
            color: white;
            border: none;
            background: none;
            font-size: 18px;
            margin-right: 12px;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .subpage-header .gps-badge {
            margin-left: auto;
            font-size: 9px;
            font-weight: 800;
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
            padding: 4px 8px;
            border-radius: 20px;
        }

        /* Scrollable container inside tabs */
        .pane-scrollable-content {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
        }

        /* Pane layouts to prevent double scroll or layout overflow issues */
        #pane-absensi, #pane-riwayat, #pane-profil, #pane-editprofil, #pane-ubahpassword, #pane-ubahpasswordsuccess {
            height: 100% !important;
            min-height: 0 !important;
            overflow: hidden !important;
            display: flex;
            flex-direction: column;
        }

        /* Camera Screen Styles */
        .info-card-gps {
            background-color: #ffffff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            padding: 16px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .row-gps-header {
            font-size: 13px;
            font-weight: 700;
            color: #1f2937;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .gps-active-badge {
            font-size: 9px;
            font-weight: 800;
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
            padding: 4px 8px;
            border-radius: 20px;
            display: flex;
            align-items: center;
        }

        .gps-fields {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .gps-field-row {
            display: grid;
            grid-template-cols: 100px 10px 1fr;
            font-size: 12px;
            font-weight: 600;
            color: #4b5563;
        }

        .gps-field-row .lbl {
            color: #64748b;
        }

        .gps-field-row .val {
            font-weight: 700;
            color: #1f2937;
        }

        .gps-alert-inarea {
            background-color: #e8f5e9;
            border: 1px solid #c8e6c9;
            color: #2e7d32;
            padding: 10px 14px;
            border-radius: 8px;
            font-weight: 700;
            display: flex;
            align-items: center;
            font-size: 12px;
        }

        .camera-container {
            position: relative;
            width: 100%;
            background-color: #000000;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .camera-frame {
            aspect-ratio: 4/3;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .camera-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .camera-video.mirrored {
            transform: scaleX(-1);
        }

        .mini-map-floating {
            position: absolute;
            bottom: 12px;
            right: 12px;
            width: 110px;
            height: 80px;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            z-index: 100;
        }

        #miniMap {
            width: 100%;
            height: 100%;
        }

        /* History List */
        .history-card-item {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .history-card-left {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .history-date {
            font-weight: 800;
            font-size: 13px;
            color: #0f172a;
        }

        .history-times-table {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            margin-top: 6px;
        }

        .history-time-row {
            display: flex;
            gap: 16px;
        }

        .history-time-row .lbl {
            width: 55px;
            color: #64748b;
            font-weight: 500;
        }

        .history-time-row .val {
            color: #1e293b;
            font-weight: 700;
        }

        .history-photo-thumb {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            overflow: hidden;
            background-color: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #e2e8f0;
        }

        .badge-status-pill {
            font-size: 10px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            width: fit-content;
            display: inline-block;
        }

        /* Profile Layout */
        .profile-card {
            background-color: #ffffff;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 24px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }

        .profile-img-large {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #11237a;
            margin: 0 auto 12px;
        }

        .profile-name {
            font-size: 16px;
            font-weight: 800;
            color: #1f2937;
            margin: 0;
        }

        .profile-details-list {
            background-color: #ffffff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 8px 16px;
        }

        .profile-details-item {
            padding: 12px 0px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            font-size: 12px;
        }

        .profile-details-item span.lbl {
            font-weight: 700;
            color: #4b5563;
            margin-top: 4px;
        }

        .profile-details-item span.val {
            font-weight: 700;
            color: #1e293b;
            text-align: right;
            padding-bottom: 4px;
            border-bottom: 1.5px solid #cbd5e1;
            min-width: 160px;
        }

        /* External Form Label (Ubah Password) */
        .field-label {
            font-size: 12px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 6px;
            display: block;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom input, .input-group-custom textarea {
            width: 100%;
            padding: 14px 16px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            font-size: 13px;
            font-weight: 500;
            color: #1f2937;
            outline: none;
            transition: all 0.2s ease;
            background-color: #ffffff;
        }

        .input-group-custom .input-pwd {
            padding-right: 44px;
        }

        .input-group-custom input:focus, .input-group-custom textarea:focus {
            border-color: #11237a;
            box-shadow: 0 0 0 3px rgba(17, 35, 122, 0.1);
        }

        .input-group-custom .btn-toggle-pwd {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #d1d5db;
            cursor: pointer;
            z-index: 10;
            font-size: 16px;
            padding: 0;
        }

        /* Warning alert for password change page */
        .warning-card {
            background-color: #d8e7fc;
            border: none;
            border-radius: 12px;
            padding: 16px;
            font-size: 11px;
            color: #11237a;
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            gap: 12px;
            line-height: 1.5;
            font-weight: 600;
        }

        .warning-card .badge-orange {
            background-color: #fcb017;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 9px;
            border: 2px solid white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        /* Success screen on Ubah password */
        .success-pane-center {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 20px;
            flex: 1;
        }

        .success-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #15803d;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            margin: 0 auto 1.5rem;
        }

        /* Hidden Class helper */
        .d-none-custom {
            display: none !important;
        }
    </style>
</head>
<body>

    <div class="phone-frame shadow-lg">
        

        <!-- Main Application Header (Only shown on primary tabs) -->
        <div id="mainAppHeader" class="app-header">
            <div class="header-left">
                <img src="<?= base_url('logo.png'); ?>" class="header-logo" alt="Logo" onerror="this.src='https://placehold.co/80x80/1D4ED8/ffffff?text=PIK'">
                <div class="header-info">
                    <p class="header-title-hi">Selamat Pagi,</p>
                    <p class="header-name"><?= esc($guru['nama_guru']); ?></p>
                    <p class="header-role"><?= esc($guru['jabatan']); ?></p>
                </div>
            </div>
            <img class="header-avatar" 
                 src="<?= !empty($guru['foto']) ? base_url('uploads/' . esc($guru['foto'])) : 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=150&auto=format&fit=crop'; ?>" 
                 alt="Foto Profil" 
                 onerror="this.src='https://placehold.co/150x150/1e3a8a/ffffff?text=<?= urlencode(substr(esc($guru['nama_guru']), 0, 2)); ?>'">
            
            <!-- Date Time Card floating at the bottom boundary of the header -->
            <div class="datetime-card">
                <span id="txtRealtimeDate" class="date-label">Selasa, 05 Juni 2026</span>
                <span id="txtRealtimeClock" class="time-text">07.00.01</span>
            </div>
        </div>

        <!-- Dynamic Success/Error Toast Alerts (Positioned floating inside simulator) -->
        <div class="position-absolute w-100 px-3 z-3" style="top: 80px; left: 0;" id="alertToastBox">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success border-0 shadow-sm py-2.5 px-3 rounded-3 d-flex align-items-center justify-content-between" style="font-size: 11px; font-weight: 700; background-color: #d1e7dd; color: #0f5132;">
                    <span class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-check fs-6"></i>
                        <span><?= session()->getFlashdata('success'); ?></span>
                    </span>
                    <button type="button" class="btn-close ms-2" style="font-size: 8px;" onclick="this.parentElement.remove()"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger border-0 shadow-sm py-2.5 px-3 rounded-3 d-flex align-items-center justify-content-between" style="font-size: 11px; font-weight: 700; background-color: #f8d7da; color: #842029;">
                    <span class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation fs-6"></i>
                        <span><?= session()->getFlashdata('error'); ?></span>
                    </span>
                    <button type="button" class="btn-close ms-2" style="font-size: 8px;" onclick="this.parentElement.remove()"></button>
                </div>
            <?php endif; ?>
        </div>

        <!-- ==================== MAIN SCROLLABLE CONTENT REGION ==================== -->
        <div class="flex-grow-1 overflow-hidden position-relative d-flex flex-column bg-light" style="min-height: 0;">

            <!-- ==================== TAB 1: DASHBOARD ==================== -->
            <div id="pane-dashboard" class="screen-content tab-pane-container">
                <!-- Overhang Spacer to make room for absolute floating datetime-card -->
                <div style="height: 32px; flex-shrink: 0;"></div>

                <!-- Status Kehadiran Card Block -->
                <div>
                    <div class="status-title">Status Kehadiran Hari ini</div>
                    
                    <div class="card border-0 rounded-4 p-3 bg-white shadow-sm" style="border: 1px solid #e5e7eb !important;">
                        <div id="dashboardStatusCard">
                            <?php if (!$absen_hari_ini): ?>
                                <!-- YELLOW CARD (Belum Absen) -->
                                <div class="status-alert-box alert-yellow">
                                    <div class="alert-icon-circle bg-warning-orange">
                                        <i class="fa-solid fa-hourglass-half"></i>
                                    </div>
                                    <div class="alert-content-text">
                                        <div class="alert-title text-warning-orange">Belum Absen</div>
                                        <div class="alert-desc">Silahkan melakukan absensi masuk untuk melakukan aktivitas.</div>
                                    </div>
                                </div>
                            <?php elseif ($absen_hari_ini && !$absen_hari_ini['jam_keluar']): ?>
                                <?php if ($absen_hari_ini['status'] === 'Terlambat'): ?>
                                    <!-- YELLOW CARD (Hadir tapi Terlambat) -->
                                    <div class="status-alert-box alert-yellow">
                                        <div class="alert-icon-circle bg-warning-orange">
                                            <i class="fa-solid fa-clock"></i>
                                        </div>
                                        <div class="alert-content-text">
                                            <div class="alert-title text-warning-orange">HADIR (TERLAMBAT)</div>
                                            <div class="alert-desc">Anda terlambat <?= esc($absen_hari_ini['keterlambatan']); ?> menit. Tetap semangat mengajar!</div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <!-- GREEN CARD (Hadir / Checked In) -->
                                    <div class="status-alert-box alert-green">
                                        <div class="alert-icon-circle bg-success-green">
                                            <i class="fa-solid fa-check"></i>
                                        </div>
                                        <div class="alert-content-text">
                                            <div class="alert-title text-success-green">HADIR</div>
                                            <div class="alert-desc">Kehadiran Anda tercatat tepat waktu. Selamat mengajar!</div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="time-badge-pill mt-3">
                                    <div class="pill-item">
                                        <span class="lbl"><i class="fa-regular fa-clock"></i> Jam Masuk</span>
                                        <span class="val"><?= date('H:i', strtotime($absen_hari_ini['jam_masuk'])); ?> WIB</span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- BLUE CARD (Kehadiran Selesai) -->
                                <div class="status-alert-box alert-blue">
                                    <div class="alert-icon-circle bg-info-blue">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                    <div class="alert-content-text">
                                        <div class="alert-title text-info-blue">Kehadiran Selesai</div>
                                        <div class="alert-desc">Terima Kasih, Anda sudah menyelesaikan absensi hari ini.<?= $absen_hari_ini['status'] === 'Terlambat' ? ' (Terlambat ' . esc($absen_hari_ini['keterlambatan']) . ' menit)' : ''; ?></div>
                                    </div>
                                </div>
                                <div class="time-badge-pill mt-3 d-flex flex-column gap-2">
                                    <div class="pill-item">
                                        <span class="lbl"><i class="fa-regular fa-clock"></i> Jam Masuk</span>
                                        <span class="val"><?= date('H:i', strtotime($absen_hari_ini['jam_masuk'])); ?> WIB</span>
                                    </div>
                                    <div class="pill-item">
                                        <span class="lbl"><i class="fa-regular fa-clock"></i> Jam Keluar</span>
                                        <span class="val"><?= date('H:i', strtotime($absen_hari_ini['jam_keluar'])); ?> WIB</span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Action Button Block -->
                <div class="pt-2" id="dashboardActionButtons">
                    <?php if (!$absen_hari_ini): ?>
                        <button type="button" onclick="openCameraScreen('masuk')" class="btn-attendance btn-green mb-3">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <span>ABSEN MASUK</span>
                        </button>
                        <button type="button" class="btn-attendance btn-disabled">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>ABSEN KELUAR</span>
                        </button>
                    <?php elseif ($absen_hari_ini && !$absen_hari_ini['jam_keluar']): ?>
                        <button type="button" class="btn-attendance btn-disabled mb-3">
                            <i class="fa-solid fa-check"></i>
                            <div class="text-start">
                                <div>SUDAH ABSEN MASUK</div>
                                <span class="sub text-muted" style="font-size: 9px; display: block; font-weight: 500; text-transform: none;">Tidak dapat absen masuk lagi</span>
                            </div>
                        </button>
                        <button type="button" onclick="openCameraScreen('keluar')" class="btn-attendance btn-red">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>ABSEN KELUAR</span>
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn-attendance btn-blue-outline py-3">
                            <i class="fa-solid fa-check text-white"></i>
                            <div class="text-start">
                                <div>ABSENSI SELESAI</div>
                                <span class="sub text-white" style="font-size: 10px; font-weight: 500; text-transform: none;">Sampai Jumpa Besok</span>
                            </div>
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Ringkasan Kehadiran Bulan Ini -->
                <div class="mt-2">
                    <div class="status-title">Ringkasan Kehadiran Bulan Ini</div>
                    <?php
                        $cHadir = 0; $cIzin = 0; $cSakit = 0; $cAlpa = 0;
                        foreach($riwayat as $r) {
                            $status = $r['status'] ?? 'Hadir';
                            if($status == 'Hadir') $cHadir++;
                            elseif($status == 'Izin') $cIzin++;
                            elseif($status == 'Sakit') $cSakit++;
                            elseif($status == 'Alpa') $cAlpa++;
                        }
                    ?>
                    <div class="summary-badge-grid">
                        <div class="summary-badge-box badge-hadir">
                            <span class="lbl">Hadir</span>
                            <span class="val" id="summaryHadirCount"><?= $cHadir; ?></span>
                        </div>
                        <div class="summary-badge-box badge-izin">
                            <span class="lbl">Izin</span>
                            <span class="val"><?= $cIzin; ?></span>
                        </div>
                        <div class="summary-badge-box badge-sakit">
                            <span class="lbl">Sakit</span>
                            <span class="val"><?= $cSakit; ?></span>
                        </div>
                        <div class="summary-badge-box badge-alpa">
                            <span class="lbl">Alpa</span>
                            <span class="val"><?= $cAlpa; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================== TAB 2: ABSENSI (WEBCAM + GEOLOCATION) ==================== -->
            <div id="pane-absensi" class="d-none-custom h-100 flex-column" style="flex: 1;">
                <div class="subpage-header" id="absensiHeader">
                    <button type="button" onclick="closeCameraScreen()" class="btn-subpage-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <span id="absensiHeaderTitle">ABSENSI MASUK</span>
                    <span class="gps-badge" id="gpsBadgeLabel"><i class="fa-solid fa-circle-notch fa-spin me-1"></i> GPS Melacak</span>
                </div>

                <div class="p-3 pane-scrollable-content d-flex flex-column gap-3" style="padding-bottom: 40px !important;">
                    <div class="info-card-gps">
                        <div class="row-gps-header">
                            <span>Informasi Lokasi</span>
                            <span class="gps-active-badge" id="gpsBadgeLabelInner"><i class="fa-solid fa-compass me-1"></i>GPS Aktif</span>
                        </div>
                        <div class="gps-fields mt-2">
                            <div class="gps-field-row">
                                <span class="lbl">Latitude</span>
                                <span class="sep">:</span>
                                <span class="val" id="gpsLatitude">-</span>
                            </div>
                            <div class="gps-field-row">
                                <span class="lbl">Longitude</span>
                                <span class="sep">:</span>
                                <span class="val" id="gpsLongitude">-</span>
                            </div>
                            <div class="gps-field-row">
                                <span class="lbl">Radius Sekolah</span>
                                <span class="sep">:</span>
                                <span class="val">100 Meter</span>
                            </div>
                        </div>
                        <div class="gps-alert-inarea mt-2" id="gpsAreaAlert">
                            <i class="fa-solid fa-circle-check me-2"></i>
                            <span>Dalam Area Sekolah</span>
                            <i class="fa-solid fa-check ms-auto"></i>
                        </div>
                    </div>

                    <div>
                        <div class="status-title">Foto Selfie</div>
                        <div class="camera-container">
                            <div class="camera-frame">
                                <!-- Mirror Toggle Button -->
                                <button type="button" id="btnToggleMirror" onclick="toggleMirror()" class="btn btn-sm btn-dark position-absolute top-0 start-0 m-2 z-3" style="opacity: 0.8; background-color: rgba(0,0,0,0.6); border: none; border-radius: 20px; font-size: 10px; padding: 4px 10px; color: #ffffff;">
                                    <i class="fa-solid fa-arrows-left-right me-1"></i> <span id="lblMirrorState">Mirror: Off</span>
                                </button>
                                <video id="webcam" autoplay playsinline class="camera-video d-none"></video>
                                <canvas id="photoCanvas" class="d-none"></canvas>
                                <div id="cameraPlaceholder" class="text-center p-4 text-white">
                                    <i class="fa-solid fa-spinner fa-spin text-primary fs-3 mb-2"></i>
                                    <div class="small fw-bold">Mengakses Kamera...</div>
                                </div>
                                <!-- Mini Map Floating -->
                                <div class="mini-map-floating">
                                    <div id="miniMap"></div>
                                </div>
                            </div>
                        </div>
                        <button type="button" onclick="capturePhoto()" id="btnCapture" class="btn w-100 py-3 text-white fw-bold fs-6 rounded-3 border-0 mt-3" style="background-color: #11237a; letter-spacing: 0.5px; box-shadow: 0 4px 6px rgba(0,0,0,0.15);">
                            AMBIL FOTO
                        </button>
                    </div>

                    <!-- Jam Row -->
                    <div class="p-3 rounded-3" id="boxAbsenTimeRow" style="text-align: left; line-height: 1.4; background-color: #e0f2fe; color: #0369a1;">
                        <div style="font-size: 11px; font-weight: 700;" id="lblAbsenTimeType">Jam Masuk</div>
                        <div id="txtAbsenTimeVal" style="font-size: 20px; font-weight: 800;">--:--:--</div>
                    </div>

                    <!-- form -->
                    <form id="attendanceForm" method="POST" action="" class="mt-1 mb-4">
                        <input type="hidden" name="id_guru" value="<?= esc($guru['id_guru']); ?>">
                        <input type="hidden" name="id_absen" value="<?= $absen_hari_ini ? esc($absen_hari_ini['id_absen']) : ''; ?>">
                        <input type="hidden" name="lokasi" id="inputLokasi" value="">
                        <input type="hidden" name="image" id="inputImage" value="">
                        
                        <button type="submit" id="btnSubmitAttendance" class="btn btn-success w-100 py-3 rounded-3 fw-bold fs-6 shadow-sm disabled" style="background-color: #198754; border: none;">
                            SIMPAN ABSENSI MASUK
                        </button>
                    </form>
                </div>
            </div>

            <!-- ==================== TAB 3: RIWAYAT ==================== -->
            <div id="pane-riwayat" class="d-none-custom h-100 flex-column" style="flex: 1;">
                <div class="subpage-header">
                    <button type="button" onclick="switchTab('dashboard')" class="btn-subpage-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <span>RIWAYAT ABSENSI</span>
                    <?php
                        $currentMonthNum = date('n');
                        $currentYear = date('Y');
                        $indoMonths = [
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ];
                        $currentIndoMonthName = $indoMonths[$currentMonthNum] . ' ' . $currentYear;
                    ?>
                    <select class="form-select form-select-sm ms-auto py-1 px-2 border-0 fw-bold rounded-2 text-dark bg-white" style="width: auto; font-size: 11px;" id="selectHistoryFilter">
                        <option value="current" selected><?= $currentIndoMonthName; ?></option>
                        <option value="all">Semua Bulan</option>
                    </select>
                </div>

                <div class="p-3 pane-scrollable-content d-flex flex-column gap-3" id="riwayatListContainer">
                    <?php if (empty($riwayat)): ?>
                        <div class="text-center py-5 text-muted" id="riwayatEmptyState">
                            <i class="fa-regular fa-folder-open fs-2 mb-2"></i>
                            <div class="small fw-bold">Belum ada riwayat absen.</div>
                        </div>
                    <?php else: foreach ($riwayat as $log): ?>
                        <?php
                            $dateStr = $log['tanggal'];
                            $timestamp = strtotime($dateStr);
                            $day = date('j', $timestamp);
                            $monthNum = date('n', $timestamp);
                            $year = date('Y', $timestamp);
                            
                            $indoMonthsList = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];
                            $indoMonthName = $indoMonthsList[$monthNum] ?? date('F', $timestamp);
                            $displayDate = "$day $indoMonthName $year";
                        ?>
                        <div class="history-card-item" <?= ($log['tanggal'] === date('Y-m-d')) ? 'id="riwayat-card-today"' : ''; ?>>
                            <div class="history-card-left">
                                <div class="history-date"><?= $displayDate; ?></div>
                                <div class="history-times-table">
                                    <div class="history-time-row">
                                        <span class="lbl">Masuk</span>
                                        <span class="val" <?= ($log['tanggal'] === date('Y-m-d')) ? 'id="riwayat-masuk-val"' : ''; ?>><?= $log['jam_masuk'] ? date('H:i', strtotime($log['jam_masuk'])) : '--:--'; ?></span>
                                    </div>
                                    <div class="history-time-row">
                                        <span class="lbl">Keluar</span>
                                        <span class="val" <?= ($log['tanggal'] === date('Y-m-d')) ? 'id="riwayat-keluar-val"' : ''; ?>><?= $log['jam_keluar'] ? date('H:i', strtotime($log['jam_keluar'])) : '--:--'; ?></span>
                                    </div>
                                </div>
                                <?php
                                    $statusVal = $log['status'] ?? 'Hadir';
                                    $pillClass = '';
                                    if ($statusVal == 'Hadir') $pillClass = 'badge-hadir';
                                    elseif ($statusVal == 'Terlambat') $pillClass = 'badge-terlambat';
                                    elseif ($statusVal == 'Izin') $pillClass = 'badge-izin';
                                    elseif ($statusVal == 'Sakit') $pillClass = 'badge-sakit';
                                    else $pillClass = 'badge-alpa';
                                ?>
                                <span class="badge-status-pill <?= $pillClass; ?> mt-2">
                                    <?= esc($statusVal); ?>
                                    <?php if ($statusVal == 'Terlambat' && !empty($log['keterlambatan'])): ?>
                                        (<?= esc($log['keterlambatan']); ?>m)
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="history-card-right">
                                <div class="history-photo-thumb">
                                    <?php if (!empty($log['foto_masuk'])): ?>
                                        <img src="<?= base_url('uploads/' . $log['foto_masuk']); ?>" class="w-100 h-100" style="object-fit: cover;" onerror="this.outerHTML='<i class=&quot;fa-solid fa-user text-muted fs-4&quot;></i>'">
                                    <?php else: ?>
                                        <i class="fa-solid fa-user text-muted fs-4"></i>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>

            <!-- ==================== TAB 4: PROFIL ==================== -->
            <div id="pane-profil" class="d-none-custom h-100 flex-column" style="flex: 1;">
                <div class="subpage-header">
                    <button type="button" onclick="switchTab('dashboard')" class="btn-subpage-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <span>PROFIL</span>
                </div>

                <div class="p-3 pane-scrollable-content d-flex flex-column gap-3">
                    <div class="profile-card">
                        <div class="text-center mb-3">
                            <img src="<?= base_url('logo.png'); ?>" alt="Logo Sekolah" style="width: 80px; height: 80px; object-fit: contain;">
                        </div>
                        <img class="profile-img-large" 
                             src="<?= !empty($guru['foto']) ? base_url('uploads/' . esc($guru['foto'])) : 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=150&auto=format&fit=crop'; ?>" 
                             alt="Profile Photo"
                             onerror="this.src='https://placehold.co/150x150/1e3a8a/ffffff?text=<?= urlencode(substr(esc($guru['nama_guru']), 0, 2)); ?>'">
                        <h4 class="profile-name"><?= esc($guru['nama_guru']); ?></h4>
                    </div>

                    <div class="profile-details-list">
                        <div class="profile-details-item">
                            <span class="lbl">No. Hp</span>
                            <span class="val"><?= esc($guru['no_hp'] && $guru['no_hp'] !== '-' ? $guru['no_hp'] : '-'); ?></span>
                        </div>
                        <div class="profile-details-item">
                            <span class="lbl">Alamat</span>
                            <span class="val"><?= esc($guru['alamat'] && $guru['alamat'] !== '-' ? $guru['alamat'] : '-'); ?></span>
                        </div>
                        <div class="profile-details-item">
                            <span class="lbl">Email</span>
                            <span class="val"><?= esc($guru['email'] && $guru['email'] !== '-' ? $guru['email'] : '-'); ?></span>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2 mt-2 mb-4">
                        <button type="button" onclick="showSubScreen('pane-editprofil')" class="btn w-100 py-3 text-white fw-bold fs-6 rounded-3 shadow-sm border-0" style="background-color: #0b5bd4; border-radius: 10px !important;">
                            EDIT PROFIL
                        </button>
                        <button type="button" onclick="showSubScreen('pane-ubahpassword')" class="btn w-100 py-3 text-white fw-bold fs-6 rounded-3 shadow-sm border-0" style="background-color: #11237a; border-radius: 10px !important;">
                            UBAH PASSWORD
                        </button>
                        <a href="<?= base_url('auth/logout'); ?>" class="btn btn-danger w-100 py-3 fw-bold fs-6 rounded-3 shadow-sm border-0" style="background-color: #dc3545; border-radius: 10px !important; text-decoration: none; text-align: center;">
                            LOGOUT
                        </a>
                    </div>
                </div>
            </div>

            <!-- ==================== SUB-PAGE: EDIT PROFIL ==================== -->
            <div id="pane-editprofil" class="d-none-custom h-100 flex-column" style="flex: 1;">
                <div class="subpage-header">
                    <button type="button" onclick="showSubScreen('pane-profil')" class="btn-subpage-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <span>Edit Profil</span>
                </div>

                <div class="p-4 pane-scrollable-content" style="padding-bottom: 40px !important;">
                    <form action="<?= base_url('guru/edit-profil'); ?>" method="POST" class="d-flex flex-column gap-3 mt-2">
                        <?= csrf_field(); ?>
                        
                        <div class="mb-3">
                            <label class="field-label" for="editNoHp">No. Handphone</label>
                            <div class="input-group-custom">
                                <input type="text" id="editNoHp" name="no_hp" required placeholder="Masukkan nomor handphone" 
                                       value="<?= esc($guru['no_hp'] && $guru['no_hp'] !== '-' ? $guru['no_hp'] : ''); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="editEmail">Email</label>
                            <div class="input-group-custom">
                                <input type="email" id="editEmail" name="email" required placeholder="Masukkan alamat email" 
                                       value="<?= esc($guru['email'] && $guru['email'] !== '-' ? $guru['email'] : ''); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="field-label" for="editAlamat">Alamat Lengkap</label>
                            <div class="input-group-custom">
                                <textarea id="editAlamat" name="alamat" required placeholder="Masukkan alamat lengkap" 
                                          style="min-height: 100px; resize: none;"><?= esc($guru['alamat'] && $guru['alamat'] !== '-' ? $guru['alamat'] : ''); ?></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold fs-6 rounded-3 border-0 mt-2" style="background-color: #0b5bd4;">
                            SIMPAN PERUBAHAN
                        </button>
                    </form>
                </div>
            </div>

            <!-- ==================== SUB-PAGE: UBAH PASSWORD ==================== -->
            <div id="pane-ubahpassword" class="d-none-custom h-100 flex-column" style="flex: 1;">
                <div class="subpage-header">
                    <button type="button" onclick="showSubScreen('pane-profil')" class="btn-subpage-back">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <span>Ubah Password</span>
                </div>

                <div class="p-4 pane-scrollable-content" style="padding-bottom: 40px !important;">
                    <div class="warning-card">
                        <div class="badge-orange">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <strong>Jaga Keamanan Akun Anda</strong><br>
                            Gunakan Password yang kuat dan jangan bagikan kepada Siapapun.
                        </div>
                    </div>

                    <form action="<?= base_url('guru/ubah-password'); ?>" method="POST" class="d-flex flex-column gap-3 mt-2">
                        <?= csrf_field(); ?>
                        <!-- Password Lama -->
                        <div class="mb-3">
                            <label class="field-label" for="old_password">Password Lama</label>
                            <div class="input-group-custom position-relative">
                                <input type="password" class="input-pwd" name="old_password" id="old_password" required placeholder="Masukkan password lama" autocomplete="current-password">
                                <button type="button" onclick="togglePasswordVisibility('old_password', 'eyeOld')" class="btn-toggle-pwd">
                                    <i id="eyeOld" class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Password Baru -->
                        <div class="mb-3">
                            <label class="field-label" for="new_password">Password Baru</label>
                            <div class="input-group-custom position-relative mb-1">
                                <input type="password" class="input-pwd" name="new_password" id="new_password" required placeholder="Masukkan password baru" autocomplete="new-password">
                                <button type="button" onclick="togglePasswordVisibility('new_password', 'eyeNew')" class="btn-toggle-pwd">
                                    <i id="eyeNew" class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                            <div class="text-muted" style="font-size: 10px; padding-left: 2px;">
                                Minimal 8 karakter, kombinasi huruf dan angka.
                            </div>
                        </div>

                        <!-- Konfirmasi Password Baru -->
                        <div class="mb-4">
                            <label class="field-label" for="confirm_password">Konfirmasi Password Baru</label>
                            <div class="input-group-custom position-relative">
                                <input type="password" class="input-pwd" name="confirm_password" id="confirm_password" required placeholder="Masukkan ulang password baru" autocomplete="new-password">
                                <button type="button" onclick="togglePasswordVisibility('confirm_password', 'eyeConfirm')" class="btn-toggle-pwd">
                                    <i id="eyeConfirm" class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold fs-6 rounded-3 border-0" style="background-color: #11237a;">
                            <i class="fa-solid fa-lock me-2"></i> SIMPAN PASSWORD
                        </button>
                    </form>
                </div>
            </div>

            <!-- ==================== SUB-PAGE: UBAH PASSWORD SUCCESS ==================== -->
            <div id="pane-ubahpasswordsuccess" class="d-none-custom h-100 flex-column" style="flex: 1;">
                <div class="subpage-header">
                    <span>Ubah Password</span>
                </div>

                <div class="success-pane-center">
                    <div class="success-circle">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">Berhasil!</h4>
                    <p class="text-muted px-3 mb-4" style="font-size: 12px; line-height: 1.6;">
                        Password anda berhasil diubah.<br>Silahkan login kembali dengan password baru Anda.
                    </p>
                    <a href="<?= base_url('auth/logout'); ?>" class="btn w-100 py-3 text-white fw-bold fs-6 rounded-3 border-0" style="background-color: #11237a; max-width: 280px; text-decoration: none;">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> KEMBALI KE LOGIN
                    </a>
                </div>
            </div>

        </div>

        <!-- ==================== MAIN BOTTOM NAVIGATION BAR ==================== -->
        <nav id="appBottomNav" class="app-bottom-nav">
            <button onclick="switchTab('dashboard')" id="btnNav-dashboard" class="bottom-nav-btn active">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </button>
            <button onclick="triggerAbsenTab()" id="btnNav-absensi" class="bottom-nav-btn">
                <i class="fa-solid fa-file-circle-check"></i>
                <span>Absensi</span>
            </button>
            <button onclick="switchTab('riwayat')" id="btnNav-riwayat" class="bottom-nav-btn">
                <i class="fa-solid fa-file-lines"></i>
                <span>Riwayat</span>
            </button>
            <button onclick="switchTab('profil')" id="btnNav-profil" class="bottom-nav-btn">
                <i class="fa-solid fa-user"></i>
                <span>Profil</span>
            </button>
        </nav>

    </div>

    <!-- Script Handling Tab Swapping, Webcam, Leaflet Map, and GPS location -->
    <script>
        <?php
        $settingsFile = WRITEPATH . 'school_settings.json';
        $school_lat = -0.0263892;
        $school_lng = 109.3425098;
        $school_radius = 100;
        if (file_exists($settingsFile)) {
            $settings = json_decode(file_get_contents($settingsFile), true);
            if ($settings) {
                $school_lat = (float)($settings['latitude'] ?? $school_lat);
                $school_lng = (float)($settings['longitude'] ?? $school_lng);
                $school_radius = (float)($settings['radius'] ?? $school_radius);
            }
        }
        ?>
        const schoolLat = <?= $school_lat; ?>;
        const schoolLng = <?= $school_lng; ?>;
        const schoolRadius = <?= $school_radius; ?>;

        function getDistance(lat1, lon1, lat2, lon2) {
            const R = 6371000; // in meters
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }

        let hasCapturedPhoto = false;
        let isWithinSchoolArea = false;

        function updateSubmitButtonState() {
            const submitBtn = document.getElementById('btnSubmitAttendance');
            if (submitBtn) {
                if (hasCapturedPhoto && isWithinSchoolArea) {
                    submitBtn.classList.remove('disabled');
                    submitBtn.removeAttribute('disabled');
                } else {
                    submitBtn.classList.add('disabled');
                    submitBtn.setAttribute('disabled', 'disabled');
                }
            }
        }

        const video = document.getElementById('webcam');
        const canvas = document.getElementById('photoCanvas');
        const cameraPlaceholder = document.getElementById('cameraPlaceholder');
        
        const inputImage = document.getElementById('inputImage');
        const inputLokasi = document.getElementById('inputLokasi');
        const formAttendance = document.getElementById('attendanceForm');
        const btnSubmitAttendance = document.getElementById('btnSubmitAttendance');
        const gpsBadgeLabel = document.getElementById('gpsBadgeLabel');
        const gpsBadgeLabelInner = document.getElementById('gpsBadgeLabelInner');

        const gpsLatitude = document.getElementById('gpsLatitude');
        const gpsLongitude = document.getElementById('gpsLongitude');
        const gpsAreaAlert = document.getElementById('gpsAreaAlert');

        let activeAction = ''; // 'masuk' or 'keluar'
        let mapInstance = null;
        let markerInstance = null;
        let streamObject = null;
        let watchId = null;
        let currentJamMasuk = "<?= $absen_hari_ini ? date('H:i', strtotime($absen_hari_ini['jam_masuk'])) : ''; ?>";

        // 1. Clock and Date Realtime Update (formatted as Indonesian naming)
        function startRealtimeClock() {
            const dateEl = document.getElementById('txtRealtimeDate');
            const clockEl = document.getElementById('txtRealtimeClock');

            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            setInterval(() => {
                const now = new Date();
                const hrs = String(now.getHours()).padStart(2, '0');
                const mins = String(now.getMinutes()).padStart(2, '0');
                const secs = String(now.getSeconds()).padStart(2, '0');
                
                // Clock format: '07.00.01'
                if (clockEl) clockEl.textContent = `${hrs}.${mins}.${secs}`;
                
                const timeRowVal = document.getElementById('txtAbsenTimeVal');
                if (timeRowVal) timeRowVal.textContent = `${hrs}.${mins}.${secs}`;

                const dayName = days[now.getDay()];
                const day = now.getDate();
                const monthName = months[now.getMonth()];
                const year = now.getFullYear();

                if (dateEl) dateEl.textContent = `${dayName}, ${day} ${monthName} ${year}`;
            }, 1000);
        }

        // 2. Tab Switching
        function switchTab(tabId) {
            stopCamera();

            // Hide all primary tabs and headers
            document.getElementById('pane-dashboard').classList.add('d-none-custom');
            document.getElementById('pane-absensi').classList.add('d-none-custom');
            document.getElementById('pane-riwayat').classList.add('d-none-custom');
            document.getElementById('pane-profil').classList.add('d-none-custom');
            document.getElementById('pane-ubahpassword').classList.add('d-none-custom');
            document.getElementById('pane-ubahpasswordsuccess').classList.add('d-none-custom');
            document.getElementById('pane-editprofil').classList.add('d-none-custom');

            // Show target primary tab
            const targetPane = document.getElementById('pane-' + tabId);
            if (targetPane) targetPane.classList.remove('d-none-custom');

            // Show main header only for dashboard, profile and riwayat
            const header = document.getElementById('mainAppHeader');
            const bottomNav = document.getElementById('appBottomNav');
            
            if (tabId === 'dashboard') {
                header.classList.remove('d-none-custom');
                bottomNav.classList.remove('d-none-custom');
            } else {
                header.classList.add('d-none-custom');
                bottomNav.classList.remove('d-none-custom');
            }

            // Update bottom navigation bar buttons
            document.querySelectorAll('.bottom-nav-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            const activeNavBtn = document.getElementById('btnNav-' + (tabId === 'absensi' ? 'absensi' : tabId));
            if (activeNavBtn) activeNavBtn.classList.add('active');
        }

        // Sub Screen (like Ubah Password which does NOT show bottom navbar)
        function showSubScreen(screenId) {
            stopCamera();

            document.getElementById('pane-dashboard').classList.add('d-none-custom');
            document.getElementById('pane-absensi').classList.add('d-none-custom');
            document.getElementById('pane-riwayat').classList.add('d-none-custom');
            document.getElementById('pane-profil').classList.add('d-none-custom');
            document.getElementById('pane-ubahpassword').classList.add('d-none-custom');
            document.getElementById('pane-ubahpasswordsuccess').classList.add('d-none-custom');
            document.getElementById('pane-editprofil').classList.add('d-none-custom');

            document.getElementById('mainAppHeader').classList.add('d-none-custom');
            document.getElementById('appBottomNav').classList.add('d-none-custom');

            const targetPane = document.getElementById(screenId);
            if (targetPane) targetPane.classList.remove('d-none-custom');
        }

        // 3. Trigger Absen Action (Tab click behavior)
        function triggerAbsenTab() {
            // Determine action based on PHP variables of attendance status
            const hasCheckedIn = currentJamMasuk !== "";
            const statusCardText = document.getElementById('dashboardStatusCard') ? document.getElementById('dashboardStatusCard').innerText : '';
            const hasFinished = statusCardText.includes('Kehadiran Selesai');

            if (!hasCheckedIn) {
                openCameraScreen('masuk');
            } else if (hasCheckedIn && !hasFinished) {
                openCameraScreen('keluar');
            } else {
                alert("Absensi hari ini sudah selesai!");
                switchTab('dashboard');
            }
        }

        // 4. Open Camera / Absen Screen
        function openCameraScreen(action) {
            activeAction = action;

            // Show camera tab screen
            switchTab('absensi');
            
            // Hide bottom navbar and main header
            document.getElementById('mainAppHeader').classList.add('d-none-custom');
            document.getElementById('appBottomNav').classList.add('d-none-custom');

            const titleEl = document.getElementById('absensiHeaderTitle');
            const submitBtn = document.getElementById('btnSubmitAttendance');
            const headerBox = document.getElementById('absensiHeader');
            const btnCap = document.getElementById('btnCapture');
            const timeRowLabel = document.getElementById('boxAbsenTimeRow');

            if (action === 'masuk') {
                formAttendance.action = "<?= base_url('guru/absen-masuk'); ?>";
                titleEl.textContent = "ABSENSI MASUK";
                headerBox.style.backgroundColor = "#11237a";
                btnCap.style.backgroundColor = "#11237a";
                timeRowLabel.style.backgroundColor = "#e0f2fe";
                timeRowLabel.style.color = "#0369a1";
                timeRowLabel.innerHTML = `
                    <div style="font-size: 11px; font-weight: 700;" id="lblAbsenTimeType">Jam Masuk</div>
                    <div id="txtAbsenTimeVal" style="font-size: 20px; font-weight: 800;">--:--:--</div>
                `;
                submitBtn.textContent = "SIMPAN ABSENSI MASUK";
                submitBtn.style.backgroundColor = "#16a34a";
            } else {
                formAttendance.action = "<?= base_url('guru/absen-keluar'); ?>";
                titleEl.textContent = "ABSENSI KELUAR";
                headerBox.style.backgroundColor = "#dc3545";
                btnCap.style.backgroundColor = "#dc3545";
                timeRowLabel.style.backgroundColor = "#fde8e8";
                timeRowLabel.style.color = "#9b1c1c";
                timeRowLabel.innerHTML = `
                    <div style="font-size: 11px; font-weight: 700;" id="lblAbsenTimeType">Jam Keluar</div>
                    <div id="txtAbsenTimeVal" style="font-size: 20px; font-weight: 800;">--:--:--</div>
                `;
                submitBtn.textContent = "SIMPAN ABSENSI KELUAR";
                submitBtn.style.backgroundColor = "#dc2626";
            }

            hasCapturedPhoto = false;
            isWithinSchoolArea = false;
            updateSubmitButtonState();

            // Initialize camera and map immediately
            startCamera();
            trackLocation();
        }

        function closeCameraScreen() {
            stopCamera();
            switchTab('dashboard');
        }

        // 5. Camera Management
        function startCamera() {
            cameraPlaceholder.classList.remove('d-none');
            video.classList.add('d-none');
            
            navigator.mediaDevices.getUserMedia({ 
                video: { 
                    facingMode: "user",
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                } 
            })
            .then(stream => {
                streamObject = stream;
                video.srcObject = stream;
                video.classList.remove('d-none');
                cameraPlaceholder.classList.add('d-none');
            })
            .catch(err => {
                console.error("Camera access failed:", err);
                cameraPlaceholder.innerHTML = `
                    <i class="fa-solid fa-video-slash text-danger fs-3 mb-2"></i>
                    <div class="small fw-black text-danger">Kamera Gagal Dimuat</div>
                    <div class="text-muted" style="font-size: 8px;">Izinkan akses kamera di browser Anda</div>
                `;
            });
        }

        function stopCamera() {
            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
                watchId = null;
            }
            if (streamObject) {
                streamObject.getTracks().forEach(track => track.stop());
                streamObject = null;
            }
            if (video.srcObject) {
                video.srcObject = null;
            }
            video.classList.add('d-none');
            cameraPlaceholder.classList.remove('d-none');
            
            hasCapturedPhoto = false;
            updateSubmitButtonState();
        }

        // 6. Geolocation & Floating Leaflet Map (watchPosition for real-time tracking)
        function trackLocation() {
            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
                watchId = null;
            }

            if ("geolocation" in navigator) {
                gpsBadgeLabel.innerHTML = `<i class="fa-solid fa-spinner fa-spin me-1"></i> Melacak GPS...`;
                gpsBadgeLabel.className = "gps-badge bg-warning text-dark border-warning";
                if (gpsBadgeLabelInner) {
                    gpsBadgeLabelInner.innerHTML = `<i class="fa-solid fa-spinner fa-spin me-1"></i> GPS Melacak`;
                    gpsBadgeLabelInner.className = "gps-active-badge bg-warning text-dark border-warning";
                }

                watchId = navigator.geolocation.watchPosition(
                    position => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        inputLokasi.value = `${lat},${lng}`;
                        
                        gpsLatitude.textContent = lat.toFixed(7);
                        gpsLongitude.textContent = lng.toFixed(7);
                        
                        gpsBadgeLabel.innerHTML = `<i class="fa-solid fa-location-dot me-1"></i> GPS Aktif`;
                        gpsBadgeLabel.className = "gps-badge";
                        if (gpsBadgeLabelInner) {
                            gpsBadgeLabelInner.innerHTML = `<i class="fa-solid fa-compass me-1"></i> GPS Aktif`;
                            gpsBadgeLabelInner.className = "gps-active-badge";
                        }
                        gpsAreaAlert.classList.remove('d-none');

                        // Calculate distance to school
                        const distance = getDistance(lat, lng, schoolLat, schoolLng);
                        if (distance <= schoolRadius) {
                            isWithinSchoolArea = true;
                            gpsAreaAlert.style.backgroundColor = "#e8f5e9";
                            gpsAreaAlert.style.borderColor = "#c8e6c9";
                            gpsAreaAlert.style.color = "#2e7d32";
                            gpsAreaAlert.innerHTML = `<i class="fa-solid fa-circle-check me-2"></i> <span>Dalam Area Sekolah</span> <i class="fa-solid fa-check ms-auto"></i>`;
                        } else {
                            isWithinSchoolArea = false;
                            gpsAreaAlert.style.backgroundColor = "#ffebee";
                            gpsAreaAlert.style.borderColor = "#ffcdd2";
                            gpsAreaAlert.style.color = "#c62828";
                            gpsAreaAlert.innerHTML = `<i class="fa-solid fa-triangle-exclamation me-2"></i> <span>Di Luar Area Sekolah</span>`;
                        }
                        updateSubmitButtonState();

                        initLeafletMap(lat, lng);
                    },
                    err => {
                        console.warn("GPS error:", err);
                        isWithinSchoolArea = false;
                        inputLokasi.value = "";
                        
                        gpsLatitude.textContent = "-";
                        gpsLongitude.textContent = "-";
                        
                        gpsBadgeLabel.innerHTML = `<i class="fa-solid fa-triangle-exclamation me-1"></i> GPS Error`;
                        gpsBadgeLabel.className = "gps-badge bg-danger text-white border-danger";
                        if (gpsBadgeLabelInner) {
                            gpsBadgeLabelInner.innerHTML = `<i class="fa-solid fa-triangle-exclamation me-1"></i> GPS Error`;
                            gpsBadgeLabelInner.className = "gps-active-badge bg-danger text-white border-danger";
                        }
                        gpsAreaAlert.classList.remove('d-none');

                        gpsAreaAlert.style.backgroundColor = "#ffebee";
                        gpsAreaAlert.style.borderColor = "#ffcdd2";
                        gpsAreaAlert.style.color = "#c62828";
                        gpsAreaAlert.innerHTML = `<i class="fa-solid fa-triangle-exclamation"></i> <span>Gagal melacak lokasi! GPS wajib diaktifkan.</span>`;

                        updateSubmitButtonState();
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                );
            } else {
                isWithinSchoolArea = false;
                inputLokasi.value = "";
                gpsLatitude.textContent = "-";
                gpsLongitude.textContent = "-";
                
                gpsBadgeLabel.textContent = "GPS Off";
                gpsBadgeLabel.className = "gps-badge bg-danger text-white border-danger";
                
                gpsAreaAlert.classList.remove('d-none');
                gpsAreaAlert.style.backgroundColor = "#ffebee";
                gpsAreaAlert.style.borderColor = "#ffcdd2";
                gpsAreaAlert.style.color = "#c62828";
                gpsAreaAlert.innerHTML = `<i class="fa-solid fa-triangle-exclamation"></i> <span>Browser tidak mendukung GPS!</span>`;

                updateSubmitButtonState();
            }
        }

        // Update Dashboard DOM dynamically in real-time on check-in/check-out success
        function updateDashboardDOM(data, isMasuk) {
            const statusCard = document.getElementById('dashboardStatusCard');
            const actionButtons = document.getElementById('dashboardActionButtons');
            const summaryHadirCount = document.getElementById('summaryHadirCount');
            const riwayatListContainer = document.getElementById('riwayatListContainer');
            const riwayatEmptyState = document.getElementById('riwayatEmptyState');

            if (isMasuk) {
                currentJamMasuk = data.jam_masuk;
                
                // Update Status Card
                let statusCardHTML = '';
                if (data.status === 'Terlambat') {
                    statusCardHTML = `
                        <div class="status-alert-box alert-yellow">
                            <div class="alert-icon-circle bg-warning-orange">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div class="alert-content-text">
                                <div class="alert-title text-warning-orange">HADIR (TERLAMBAT)</div>
                                <div class="alert-desc">Anda terlambat ${data.keterlambatan} menit. Tetap semangat mengajar!</div>
                            </div>
                        </div>
                    `;
                } else {
                    statusCardHTML = `
                        <div class="status-alert-box alert-green">
                            <div class="alert-icon-circle bg-success-green">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div class="alert-content-text">
                                <div class="alert-title text-success-green">HADIR</div>
                                <div class="alert-desc">Kehadiran Anda tercatat tepat waktu. Selamat mengajar!</div>
                            </div>
                        </div>
                    `;
                }
                statusCardHTML += `
                    <div class="time-badge-pill mt-3">
                        <div class="pill-item">
                            <span class="lbl"><i class="fa-regular fa-clock"></i> Jam Masuk</span>
                            <span class="val">${data.jam_masuk} WIB</span>
                        </div>
                    </div>
                `;
                if (statusCard) statusCard.innerHTML = statusCardHTML;

                // Update Action Buttons
                if (actionButtons) {
                    actionButtons.innerHTML = `
                        <button type="button" class="btn-attendance btn-disabled mb-3">
                            <i class="fa-solid fa-check"></i>
                            <div class="text-start">
                                <div>SUDAH ABSEN MASUK</div>
                                <span class="sub text-muted" style="font-size: 9px; display: block; font-weight: 500; text-transform: none;">Tidak dapat absen masuk lagi</span>
                            </div>
                        </button>
                        <button type="button" onclick="openCameraScreen('keluar')" class="btn-attendance btn-red">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>ABSEN KELUAR</span>
                        </button>
                    `;
                }

                // Increment Hadir Summary Count
                if (summaryHadirCount) {
                    summaryHadirCount.textContent = parseInt(summaryHadirCount.textContent || '0') + 1;
                }

                // Prepend to Riwayat
                if (riwayatEmptyState) {
                    riwayatEmptyState.remove();
                }

                if (riwayatListContainer) {
                    const now = new Date();
                    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    const displayDate = `${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
                    
                    let badgeClass = 'badge-hadir';
                    if (data.status === 'Terlambat') badgeClass = 'badge-terlambat';

                    const newCardHTML = `
                        <div class="history-card-item" id="riwayat-card-today">
                            <div class="history-card-left">
                                <div class="history-date">${displayDate}</div>
                                <div class="history-times-table">
                                    <div class="history-time-row">
                                        <span class="lbl">Masuk</span>
                                        <span class="val" id="riwayat-masuk-val">${data.jam_masuk}</span>
                                    </div>
                                    <div class="history-time-row">
                                        <span class="lbl">Keluar</span>
                                        <span class="val" id="riwayat-keluar-val">--:--</span>
                                    </div>
                                </div>
                                <span class="badge-status-pill ${badgeClass} mt-2">
                                    ${data.status} ${data.status === 'Terlambat' ? '(' + data.keterlambatan + 'm)' : ''}
                                </span>
                            </div>
                            <div class="history-card-right">
                                <div class="history-photo-thumb">
                                    <img src="<?= base_url('uploads/'); ?>${data.foto_masuk}" class="w-100 h-100" style="object-fit: cover;" onerror="this.outerHTML='<i class=&quot;fa-solid fa-user text-muted fs-4&quot;></i>'">
                                </div>
                            </div>
                        </div>
                    `;
                    riwayatListContainer.insertAdjacentHTML('afterbegin', newCardHTML);
                }
            } else {
                // Absen Keluar
                // Update Status Card
                if (statusCard) {
                    statusCard.innerHTML = `
                        <div class="status-alert-box alert-blue">
                            <div class="alert-icon-circle bg-info-blue">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div class="alert-content-text">
                                <div class="alert-title text-info-blue">Kehadiran Selesai</div>
                                <div class="alert-desc">Terima Kasih, Anda sudah menyelesaikan absensi hari ini.</div>
                            </div>
                        </div>
                        <div class="time-badge-pill mt-3 d-flex flex-column gap-2">
                            <div class="pill-item">
                                <span class="lbl"><i class="fa-regular fa-clock"></i> Jam Masuk</span>
                                <span class="val">${currentJamMasuk ? currentJamMasuk : '--:--'} WIB</span>
                            </div>
                            <div class="pill-item">
                                <span class="lbl"><i class="fa-regular fa-clock"></i> Jam Keluar</span>
                                <span class="val">${data.jam_keluar} WIB</span>
                            </div>
                        </div>
                    `;
                }

                // Update Action Buttons
                if (actionButtons) {
                    actionButtons.innerHTML = `
                        <button type="button" class="btn-attendance btn-blue-outline py-3">
                            <i class="fa-solid fa-check text-white"></i>
                            <div class="text-start">
                                <div>ABSENSI SELESAI</div>
                                <span class="sub text-white" style="font-size: 10px; font-weight: 500; text-transform: none;">Sampai Jumpa Besok</span>
                            </div>
                        </button>
                    `;
                }

                // Update Today's Riwayat Card values
                const riwayatKeluarVal = document.getElementById('riwayat-keluar-val');
                if (riwayatKeluarVal) {
                    riwayatKeluarVal.textContent = data.jam_keluar;
                }
            }
        }

        // Handle AJAX form submission for check-in and check-out
        formAttendance.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent standard page reload submit

            // Validation
            if (inputLokasi.value) {
                const parts = inputLokasi.value.split(',');
                const lat = parseFloat(parts[0]);
                const lng = parseFloat(parts[1]);
                const distance = getDistance(lat, lng, schoolLat, schoolLng);
                if (distance > schoolRadius) {
                    alert("Gagal melakukan absensi! Anda berada di luar radius area sekolah.");
                    return false;
                }
            }

            if (!inputImage.value) {
                alert("Gagal melakukan absensi! Foto selfie wajib diambil.");
                return false;
            }

            // Disable submit button during upload and show loading text
            btnSubmitAttendance.disabled = true;
            btnSubmitAttendance.classList.add('disabled');
            const originalBtnText = btnSubmitAttendance.textContent;
            btnSubmitAttendance.innerHTML = `<i class="fa-solid fa-spinner fa-spin me-2"></i> Mengirim Absensi...`;

            const formData = new FormData(formAttendance);
            fetch(formAttendance.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(res => {
                // Restore button state
                btnSubmitAttendance.disabled = false;
                btnSubmitAttendance.classList.remove('disabled');
                btnSubmitAttendance.textContent = originalBtnText;

                if (res.status === 'success') {
                    // Update state inside browser in real-time!
                    const isMasuk = activeAction === 'masuk';
                    
                    // Show a custom success alert toast (original look) inside the simulator
                    const toastBox = document.getElementById('alertToastBox');
                    if (toastBox) {
                        toastBox.innerHTML = `
                            <div class="alert alert-success border-0 shadow-sm py-2.5 px-3 rounded-3 d-flex align-items-center justify-content-between" style="font-size: 11px; font-weight: 700; background-color: #d1e7dd; color: #0f5132;">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-circle-check fs-6"></i>
                                    <span>${res.message}</span>
                                </span>
                                <button type="button" class="btn-close ms-2" style="font-size: 8px;" onclick="this.parentElement.remove()"></button>
                            </div>
                        `;
                    }
                    
                    // Update dashboard DOM
                    updateDashboardDOM(res.data, isMasuk);

                    // If it was check-in, save the new id_absen
                    if (isMasuk) {
                        const inputIdAbsen = document.getElementsByName('id_absen')[0];
                        if (inputIdAbsen) {
                            inputIdAbsen.value = res.data.id_absen;
                        }
                    }

                    // Stop camera and return to dashboard
                    closeCameraScreen();
                } else {
                    alert(res.message || "Terjadi kesalahan saat memproses absensi.");
                }
            })
            .catch(err => {
                console.error("AJAX Attendance Error:", err);
                btnSubmitAttendance.disabled = false;
                btnSubmitAttendance.classList.remove('disabled');
                btnSubmitAttendance.textContent = originalBtnText;
                alert("Gagal menghubungi server! Periksa koneksi internet Anda.");
            });
        });

        function initLeafletMap(lat, lng) {
            setTimeout(() => {
                if (!mapInstance) {
                    mapInstance = L.map('miniMap', {
                        zoomControl: false,
                        attributionControl: false
                    }).setView([lat, lng], 15);
                    
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19
                    }).addTo(mapInstance);
                    
                    markerInstance = L.marker([lat, lng]).addTo(mapInstance);
                } else {
                    mapInstance.setView([lat, lng], 15);
                    markerInstance.setLatLng([lat, lng]);
                }
                
                mapInstance.invalidateSize();
            }, 300);
        }

        function toggleMirror() {
            video.classList.toggle('mirrored');
            const lbl = document.getElementById('lblMirrorState');
            if (lbl) {
                lbl.textContent = video.classList.contains('mirrored') ? "Mirror: On" : "Mirror: Off";
            }
        }

        // 7. Capture Camera Photo
        function capturePhoto() {
            if (!streamObject) {
                alert("Kamera belum aktif!");
                return;
            }
            
            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 480;
            
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            // Flip captured photo if mirrored is toggled active
            if (video.classList.contains('mirrored')) {
                ctx.translate(canvas.width, 0);
                ctx.scale(-1, 1);
            }
            
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            // Reset transforms
            ctx.setTransform(1, 0, 0, 1, 0, 0);
            
            const base64Img = canvas.toDataURL('image/png');
            inputImage.value = base64Img;
            
            // Enable Save attendance button
            hasCapturedPhoto = true;
            updateSubmitButtonState();
            
            alert("Foto berhasil diambil! Tekan tombol SIMPAN di bawah untuk merekam absensi.");
        }

        function togglePasswordVisibility(fieldId, iconId) {
            const passwordField = document.getElementById(fieldId);
            const eyeIcon = document.getElementById(iconId);
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.classList.remove('fa-regular', 'fa-eye');
                eyeIcon.classList.add('fa-solid', 'fa-eye-slash');
            } else {
                passwordField.type = 'password';
                eyeIcon.classList.remove('fa-solid', 'fa-eye-slash');
                eyeIcon.classList.add('fa-regular', 'fa-eye');
            }
        }

        // Initialize on load
        window.addEventListener('load', () => {
            startRealtimeClock();
            
            // Check if password change redirect happened successfully
            const successAlert = "<?= session()->getFlashdata('success') ?? ''; ?>";
            if (successAlert.includes("Password berhasil") || successAlert.includes("Password berhasil diubah")) {
                showSubScreen('pane-ubahpasswordsuccess');
            }
        });
    </script>
</body>
</html>