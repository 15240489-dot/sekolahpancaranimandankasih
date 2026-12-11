<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN - Absensi Guru Sekolah Pancaran Iman & Kasih</title>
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

        /* Title Styling */
        .title-sub {
            font-size: 13px;
            font-weight: 700;
            color: #11237a;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .title-main {
            font-size: 26px;
            font-weight: 900;
            color: #11237a;
            letter-spacing: 1.5px;
            margin-bottom: 2px;
        }

        .title-school {
            font-size: 10px;
            font-weight: 700;
            color: #11237a;
            letter-spacing: 0.5px;
            margin-bottom: 0;
        }

        /* Input Styles */
        .input-group-custom {
            position: relative;
            margin-bottom: 1.25rem;
        }

        .input-group-custom .icon-left {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #d1d5db;
            z-index: 10;
            font-size: 16px;
        }

        .input-group-custom input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            font-size: 13px;
            font-weight: 500;
            color: #1f2937;
            outline: none;
            transition: all 0.2s ease;
            background-color: #ffffff;
        }

        .input-group-custom input::placeholder {
            color: #d1d5db;
        }

        .input-group-custom input:focus {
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

        /* External Form Label (Ubah Password) */
        .field-label {
            font-size: 12px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 6px;
            display: block;
        }

        .input-no-icon input {
            padding-left: 16px !important;
        }

        /* Wave Footer SVG */
        .wave-footer {
            position: relative;
            width: 100%;
            height: 120px;
            background-color: transparent;
            overflow: hidden;
            flex-shrink: 0;
        }

        .wave-svg {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .footer-text {
            position: absolute;
            bottom: 12px;
            left: 0;
            right: 0;
            text-align: center;
            color: #ffffff;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 0.5px;
            line-height: 1.4;
            z-index: 10;
        }

        /* Buttons */
        .btn-login-custom {
            background-color: #11237a;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-weight: 800;
            font-size: 14px;
            letter-spacing: 0.5px;
            width: 100%;
            transition: all 0.2s ease;
        }

        .btn-login-custom:hover {
            background-color: #0b1754;
        }

        /* Reset Password Link */
        .reset-link {
            font-size: 11px;
            font-weight: 600;
            color: #c0c0c0;
            text-decoration: underline;
            transition: color 0.2s ease;
        }

        .reset-link:hover {
            color: #11237a;
        }

        /* Header Style for Reset page */
        .reset-header {
            background-color: #11237a;
            color: white;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            font-weight: 700;
            font-size: 16px;
        }

        .btn-back-reset {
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

        /* Alert Warning Card */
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

        /* Transition Screen Styles */
        .screen-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2.5rem 2rem;
            z-index: 5;
        }

        .hidden {
            display: none !important;
        }

        .school-logo {
            width: 140px;
            height: 140px;
            object-fit: contain;
            margin-bottom: 0.5rem;
        }

        /* Check Circle Success */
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
    </style>
</head>
<body>

    <div class="phone-frame shadow-lg">
        
        <!-- Screen 1: LOGIN -->
        <div id="loginScreen" class="screen-container">
            <!-- Logo Section -->
            <div class="text-center mb-4">
                <img src="<?= base_url('logo.png'); ?>" class="school-logo" alt="Logo Sekolah" onerror="this.src='https://placehold.co/120x120/1D4ED8/ffffff?text=PIK'">
                <div class="title-sub">SISTEM INFORMASI</div>
                <div class="title-main">ABSENSI</div>
                <div class="title-school">SEKOLAH PANCARAN IMAN & KASIH</div>
            </div>

            <!-- Login Form -->
            <div class="mt-2">
                <!-- Alert Flash Messages -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger border-0 py-2.5 px-3 rounded-3 mb-3 d-flex align-items-center" style="font-size: 11px; font-weight: 600; background-color: #fde8e8; color: #e02424;">
                        <i class="fa-solid fa-circle-exclamation me-2 fs-6"></i>
                        <span><?= session()->getFlashdata('error'); ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('auth/login'); ?>" method="POST">
                    <!-- Username Input -->
                    <div class="input-group-custom">
                        <i class="fa-solid fa-user icon-left"></i>
                        <input type="text" name="username" required placeholder="Username" autocomplete="username">
                    </div>

                    <!-- Password Input -->
                    <div class="input-group-custom">
                        <i class="fa-solid fa-lock icon-left"></i>
                        <input type="password" name="password" id="password" required placeholder="Password" autocomplete="current-password">
                        <button type="button" onclick="togglePasswordVisibility('password', 'eyeIcon')" class="btn-toggle-pwd">
                            <i id="eyeIcon" class="fa-regular fa-eye"></i>
                        </button>
                    </div>

                    <!-- Reset Password Link -->
                    <div class="text-end mb-3" style="margin-top: -6px;">
                        <a href="javascript:void(0)" onclick="showScreen('resetScreen')" class="reset-link">Reset Password</a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-login-custom mt-2">LOGIN</button>
                </form>
            </div>
        </div>

        <!-- Screen 2: RESET PASSWORD (Simulated) -->
        <div id="resetScreen" class="hidden flex-column h-100 justify-content-between" style="flex: 1;">
            <div class="reset-header">
                <button type="button" onclick="showScreen('loginScreen')" class="btn-back-reset">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <span>Ubah Password</span>
            </div>

            <div class="p-4 flex-grow-1">
                <div class="warning-card">
                    <div class="badge-orange">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <strong>Jaga Keamanan Akun Anda</strong><br>
                        Gunakan Password yang kuat dan jangan bagikan kepada Siapapun.
                    </div>
                </div>

                <form id="simulatedResetForm" onsubmit="handleResetSubmit(event)">
                    <!-- Username Input -->
                    <div class="mb-3">
                        <label class="field-label" for="resetUsername">Username Anda</label>
                        <div class="input-group-custom input-no-icon">
                            <input type="text" id="resetUsername" required placeholder="Masukkan username anda">
                        </div>
                    </div>

                    <!-- Old Password -->
                    <div class="mb-3">
                        <label class="field-label" for="resetOldPassword">Password Lama</label>
                        <div class="input-group-custom input-no-icon">
                            <input type="password" id="resetOldPassword" required placeholder="Masukkan password lama">
                            <button type="button" onclick="togglePasswordVisibility('resetOldPassword', 'eyeOld')" class="btn-toggle-pwd">
                                <i id="eyeOld" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- New Password -->
                    <div class="mb-3">
                        <label class="field-label" for="resetNewPassword">Password Baru</label>
                        <div class="input-group-custom input-no-icon mb-1">
                            <input type="password" id="resetNewPassword" required placeholder="Masukkan password baru">
                            <button type="button" onclick="togglePasswordVisibility('resetNewPassword', 'eyeNew')" class="btn-toggle-pwd">
                                <i id="eyeNew" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        <div class="text-muted" style="font-size: 10px; padding-left: 2px;">
                            Minimal 8 karakter, kombinasi huruf dan angka.
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label class="field-label" for="resetConfirmPassword">Konfirmasi Password Baru</label>
                        <div class="input-group-custom input-no-icon">
                            <input type="password" id="resetConfirmPassword" required placeholder="Masukkan ulang password baru">
                            <button type="button" onclick="togglePasswordVisibility('resetConfirmPassword', 'eyeConfirm')" class="btn-toggle-pwd">
                                <i id="eyeConfirm" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-login-custom mt-2" style="background-color: #11237a;">
                        <i class="fa-solid fa-lock me-2"></i> SIMPAN PASSWORD
                    </button>
                </form>
            </div>
        </div>

        <!-- Screen 3: RESET PASSWORD SUCCESS (Simulated) -->
        <div id="resetSuccessScreen" class="hidden flex-column h-100 justify-content-between" style="flex: 1;">
            <div class="reset-header">
                <span>Ubah Password</span>
            </div>

            <div class="p-4 flex-grow-1 d-flex flex-column justify-content-center text-center">
                <div class="success-circle">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Berhasil!</h4>
                <p class="text-muted px-3" style="font-size: 12px; line-height: 1.6;">
                    Password anda berhasil diubah.<br>Silahkan login kembali dengan password baru Anda.
                </p>
                <div class="mt-4 px-3">
                    <button type="button" onclick="showScreen('loginScreen')" class="btn-login-custom" style="background-color: #11237a;">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> KEMBALI KE LOGIN
                    </button>
                </div>
            </div>
        </div>

        <!-- Bottom Curved Wave Accent (Yellow and Blue and Red) -->
        <div class="wave-footer" id="mainFooter">
            <svg class="wave-svg" viewBox="0 0 412 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Yellow wave (bottom right) -->
                <path d="M150,120 C250,110 320,60 412,60 L412,120 Z" fill="#fcb017"></path>
                <!-- Blue wave (middle, drawn on top of yellow but lower on the right) -->
                <path d="M0,100 C150,130 300,110 412,95 L412,120 L0,120 Z" fill="#11237a"></path>
                <!-- Red wave (bottom left) -->
                <path d="M0,120 C40,115 80,130 120,120 L120,120 L0,120 Z" fill="#dc3545" opacity="0.95"></path>
            </svg>
            <div class="footer-text">
                2026 Sekolah Pancaran Iman & Kasih<br>Semua hak dilindungi
            </div>
        </div>

    </div>

    <script>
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

        function showScreen(screenId) {
            // Hide all screens
            document.getElementById('loginScreen').classList.add('hidden');
            document.getElementById('resetScreen').classList.add('hidden');
            document.getElementById('resetSuccessScreen').classList.add('hidden');

            // Hide/Show footer wave
            const footer = document.getElementById('mainFooter');
            
            if (screenId === 'loginScreen') {
                document.getElementById('loginScreen').classList.remove('hidden');
                footer.classList.remove('hidden');
            } else if (screenId === 'resetScreen') {
                document.getElementById('resetScreen').classList.remove('hidden');
                footer.classList.add('hidden');
            } else if (screenId === 'resetSuccessScreen') {
                document.getElementById('resetSuccessScreen').classList.remove('hidden');
                footer.classList.add('hidden');
            }
        }

        function handleResetSubmit(e) {
            e.preventDefault();
            const username = document.getElementById('resetUsername').value;
            const oldPass = document.getElementById('resetOldPassword').value;
            const newPass = document.getElementById('resetNewPassword').value;
            const confirmPass = document.getElementById('resetConfirmPassword').value;

            if (newPass.length < 8) {
                alert("Password baru minimal 8 karakter!");
                return;
            }
            if (newPass !== confirmPass) {
                alert("Konfirmasi password baru tidak cocok!");
                return;
            }

            // Simulate successful request
            showScreen('resetSuccessScreen');
        }
    </script>
</body>
</html>