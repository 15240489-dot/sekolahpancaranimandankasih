<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Lokasi Sekolah - Admin</title>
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

        /* Form Inputs Grid */
        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            font-size: 16px;
            font-weight: 750;
            color: #1a202c;
            margin: 0;
        }

        .form-control-custom {
            width: 100%;
            padding: 12px 16px;
            border-radius: 8px;
            border: 1.5px solid #cbd5e1;
            font-size: 15px;
            font-weight: 600;
            color: #2d3748;
            outline: none;
            transition: border-color 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: #0b5bd4;
        }

        /* Maps container */
        .map-wrapper {
            margin-bottom: 40px;
        }

        .map-frame {
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            height: 480px;
            width: 100%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            background-color: #edf2f7;
        }

        /* Search Location Bar */
        .search-location-wrapper {
            margin-bottom: 24px;
        }

        .input-group-custom {
            display: flex;
            width: 100%;
        }

        .btn-search {
            background-color: #071530;
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            font-size: 15px;
            font-weight: 750;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .btn-search:hover {
            background-color: #0c234a;
        }

        /* Save Button Container */
        .button-container {
            display: flex;
            justify-content: center;
        }

        .btn-submit {
            background-color: #0b5bd4;
            color: #ffffff;
            border: none;
            padding: 14px 48px;
            font-size: 18px;
            font-weight: 750;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(11, 91, 212, 0.2);
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .btn-submit:hover {
            background-color: #004bbb;
        }

        .btn-submit:active {
            transform: scale(0.98);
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
            .settings-grid {
                grid-template-columns: 1fr;
                gap: 20px;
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
            <a href="<?= base_url('admin/pengaturan-lokasi'); ?>" class="sidebar-link active">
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
        
        <!-- Success/Error Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 py-2.5 px-3 rounded-3 mb-3 d-flex align-items-center" style="font-size: 13px; font-weight: 600; background-color: #d1e7dd; color: #0f5132;">
                <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                <span><?= session()->getFlashdata('success'); ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/pengaturan-lokasi/simpan'); ?>" method="POST">
            <!-- Form Grid -->
            <div class="settings-grid">
                <div class="form-group">
                    <label class="form-label" for="nama_sekolah">Nama Sekolah</label>
                    <input type="text" name="nama_sekolah" id="nama_sekolah" class="form-control-custom" value="<?= esc($settings['nama_sekolah']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="radius">Radius Absensi (meter)</label>
                    <input type="text" name="radius" id="radius" class="form-control-custom" value="<?= esc($settings['radius']); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="longitude">Longitude</label>
                    <input type="text" name="longitude" id="longitude" class="form-control-custom" value="<?= esc($settings['longitude']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="latitude">Latitude</label>
                    <input type="text" name="latitude" id="latitude" class="form-control-custom" value="<?= esc($settings['latitude']); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="jam_masuk">Jam Masuk (Batas Waktu Hadir)</label>
                    <input type="time" name="jam_masuk" id="jam_masuk" class="form-control-custom" value="<?= esc($settings['jam_masuk']); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="jam_keluar">Jam Keluar (Batas Waktu Pulang)</label>
                    <input type="time" name="jam_keluar" id="jam_keluar" class="form-control-custom" value="<?= esc($settings['jam_keluar']); ?>" required>
                </div>
            </div>

            <!-- Search Location Bar -->
            <div class="search-location-wrapper">
                <label class="form-label" for="search_address">Cari Alamat / Lokasi</label>
                <div class="input-group-custom">
                    <input type="text" id="search_address" class="form-control-custom" placeholder="Ketik nama lokasi atau alamat (contoh: Monas, Jakarta)..." style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                    <button type="button" id="btn-search-location" class="btn-search">
                        <i class="fa-solid fa-magnifying-glass me-2"></i>Cari Lokasi
                    </button>
                </div>
                <div id="search-feedback" class="form-text mt-1 text-muted" style="font-size: 13px; font-weight: 600;"></div>
            </div>

            <!-- Map View Area -->
            <div class="map-wrapper">
                <div class="map-frame" id="configMap"></div>
            </div>

            <!-- Submit Button -->
            <div class="button-container">
                <button type="submit" class="btn-submit">Simpan Pengaturan</button>
            </div>
        </form>
    </div>

    <!-- Leaflet JS for Maps -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Get inputs
            const inputLat = document.getElementById('latitude');
            const inputLng = document.getElementById('longitude');
            const inputRadius = document.getElementById('radius');

            let lat = parseFloat(inputLat.value) || -0.0263892;
            let lng = parseFloat(inputLng.value) || 109.3425098;
            let radius = parseFloat(inputRadius.value) || 100;

            // Initialize Map
            const map = L.map('configMap').setView([lat, lng], 16);

            // Google Maps Tile Layers
            const googleStreets = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                attribution: '&copy; Google Maps',
                maxZoom: 20
            });

            const googleHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                attribution: '&copy; Google Maps',
                maxZoom: 20
            });

            const openStreetMap = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            });

            // Set Google Streets as default base map
            googleStreets.addTo(map);

            // Add Layer Control
            const baseMaps = {
                "Google Maps (Default)": googleStreets,
                "Google Satellite (Satelit)": googleHybrid,
                "OpenStreetMap": openStreetMap
            };
            L.control.layers(baseMaps).addTo(map);

            // Add Draggable Marker
            const marker = L.marker([lat, lng], { draggable: true }).addTo(map)
                .bindPopup("<b>Geser Pin</b><br>Tentukan lokasi koordinat sekolah Anda.")
                .openPopup();

            // Add Radius Circle
            const circle = L.circle([lat, lng], {
                color: '#0b5bd4',
                fillColor: '#0b5bd4',
                fillOpacity: 0.2,
                radius: radius
            }).addTo(map);

            // Function to update coordinates in inputs, marker and circle positions
            function updatePosition(newLat, newLng) {
                inputLat.value = newLat.toFixed(7);
                inputLng.value = newLng.toFixed(7);
                marker.setLatLng([newLat, newLng]);
                circle.setLatLng([newLat, newLng]);
            }

            // When marker is dragged, update form values
            marker.on('dragend', function(e) {
                const position = marker.getLatLng();
                updatePosition(position.lat, position.lng);
            });
            
            // Allow clicking map to position marker
            map.on('click', function(e) {
                updatePosition(e.latlng.lat, e.latlng.lng);
            });

            // Update radius circle dynamically when input is changed
            inputRadius.addEventListener('input', function() {
                const r = parseFloat(this.value) || 0;
                circle.setRadius(r);
            });

            // Update map when latitude/longitude values are changed manually
            function onManualCoordinatesChange() {
                const manualLat = parseFloat(inputLat.value);
                const manualLng = parseFloat(inputLng.value);
                if (!isNaN(manualLat) && !isNaN(manualLng)) {
                    marker.setLatLng([manualLat, manualLng]);
                    circle.setLatLng([manualLat, manualLng]);
                    map.setView([manualLat, manualLng]);
                }
            }
            inputLat.addEventListener('input', onManualCoordinatesChange);
            inputLng.addEventListener('input', onManualCoordinatesChange);

            // Geocoding Search Functionality
            const btnSearch = document.getElementById('btn-search-location');
            const searchInput = document.getElementById('search_address');
            const feedback = document.getElementById('search-feedback');

            function performSearch() {
                const query = searchInput.value.trim();
                if (!query) {
                    feedback.textContent = "Silakan masukkan kata kunci lokasi.";
                    feedback.style.color = "#e52c27";
                    return;
                }

                feedback.textContent = "Mencari lokasi...";
                feedback.style.color = "#0b5bd4";

                // Gunakan Esri ArcGIS World Geocoding sebagai pencarian utama (sangat cepat, case-insensitive, handal pada localhost)
                fetch(`https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer/findAddressCandidates?f=json&maxLocations=5&singleLine=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.candidates && data.candidates.length > 0) {
                            const firstResult = data.candidates[0];
                            const newLat = parseFloat(firstResult.location.y);
                            const newLng = parseFloat(firstResult.location.x);

                            // Update positions
                            updatePosition(newLat, newLng);

                            // Center map
                            map.setView([newLat, newLng], 17);

                            feedback.textContent = `Lokasi ditemukan: ${firstResult.address}`;
                            feedback.style.color = "#2ea45e";
                        } else {
                            // Jika Esri tidak menghasilkan apa-apa, gunakan cadangan Nominatim OSM
                            fetchNominatim(query);
                        }
                    })
                    .catch(err => {
                        console.warn("Pencarian utama (Esri) gagal, mencoba Nominatim...", err);
                        fetchNominatim(query);
                    });
            }

            function fetchNominatim(query) {
                fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=5&q=${encodeURIComponent(query)}`, {
                    headers: {
                        'Accept-Language': 'id-ID,id;q=0.9'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data && data.length > 0) {
                        const firstResult = data[0];
                        const newLat = parseFloat(firstResult.lat);
                        const newLng = parseFloat(firstResult.lon);

                        // Update positions
                        updatePosition(newLat, newLng);

                        // Center map
                        map.setView([newLat, newLng], 17);

                        feedback.textContent = `Lokasi ditemukan: ${firstResult.display_name}`;
                        feedback.style.color = "#2ea45e";
                    } else {
                        feedback.textContent = "Lokasi tidak ditemukan. Coba kata kunci lain atau periksa koneksi internet.";
                        feedback.style.color = "#e52c27";
                    }
                })
                .catch(err => {
                    console.error(err);
                    feedback.textContent = "Gagal menghubungi semua layanan pencarian. Silakan coba lagi.";
                    feedback.style.color = "#e52c27";
                });
            }

            btnSearch.addEventListener('click', performSearch);
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    performSearch();
                }
            });
        });
    </script>
</body>
</html>
