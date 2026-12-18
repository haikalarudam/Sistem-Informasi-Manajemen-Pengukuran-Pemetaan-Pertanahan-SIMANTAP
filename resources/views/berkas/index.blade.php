<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMANTAP - Kantor Pertanahan</title>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --card-bg: rgba(255, 255, 255, 0.95);
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        body {
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)),
                        url('/images/Kantor.png') no-repeat center center fixed;
            background-size: cover;
            color: var(--text-main);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header Navbar */
        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--card-bg);
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            backdrop-filter: blur(5px);
        }
        .header-bar h2 {
            margin: 0;
            font-size: 22px;
            color: #0f172a;
        }

        /* Kotak Statistik / Ringkasan */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-left: 5px solid var(--primary);
            backdrop-filter: blur(5px);
        }
        .stat-card.warning { border-left-color: #f59e0b; }
        .stat-card.success { border-left-color: #10b981; }
        .stat-card h4 { margin: 0; font-size: 14px; color: var(--text-muted); font-weight: 600; }
        .stat-card p { font-size: 28px; font-weight: 700; margin: 8px 0 0 0; color: var(--text-main); }

        /* Card / Kotak Konten Umum */
        .card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            backdrop-filter: blur(5px);
        }
        .card h3 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 18px;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
            color: #0f172a;
        }

        /* Form Input */
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 13px;
        }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
            transition: border-color 0.2s;
            background: #ffffff;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        /* Tombol */
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.2s;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-success { background: #10b981; color: white; }
        .btn-success:hover { background: #059669; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }
        .btn-warning { background: #f59e0b; color: white; }
        .btn-warning:hover { background: #d97706; }
        .btn-secondary { background: #64748b; color: white; }

        /* Tabel Data */
        .table-wrapper {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }
        th {
            background-color: #f1f5f9;
            font-weight: 600;
            color: var(--text-muted);
        }
        tr:hover { background-color: #f8fafc; }

        /* Badge Status */
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-selesai { background: #d1fae5; color: #065f46; }
        .badge-proses { background: #fef3c7; color: #92400e; }
        .badge-menunggu { background: #e0f2fe; color: #0369a1; }

        /* Peta */
        #map { height: 420px; width: 100%; border-radius: 8px; margin-top: 10px; }
        #map-picker { height: 320px; width: 100%; border-radius: 8px; margin-top: 5px; }
    </style>
</head>
<body>

    <div class="container">

        <!-- Header Bar -->
        <div class="header-bar">
            <h2>🗺️ Dashboard SIMANTAP - Kantor Pertanahan</h2>
            <div>
                @auth
                    <span style="margin-right: 15px; font-weight: 600; color: var(--text-muted);">Halo, {{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger" style="padding: 7px 14px;">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Login Admin</a>
                @endauth
            </div>
        </div>

        <!-- Kotak Ringkasan / Statistik Berkas -->
        <div class="stats-grid">
            <div class="stat-card">
                <h4>Total Berkas</h4>
                <p>{{ $totalBerkas }}</p>
            </div>
            <div class="stat-card warning">
                <h4>Menunggu / Proses</h4>
                <p>{{ $totalMenunggu }}</p>
            </div>
            <div class="stat-card success">
                <h4>Selesai</h4>
                <p>{{ $totalSelesai }}</p>
            </div>
        </div>

        <!-- FORM TAMBAH BERKAS (Hanya Tampil Jika Admin Login) -->
        @auth
        <div class="card">
            <h3>➕ Tambah Berkas Permohonan Baru</h3>
            <form action="{{ route('berkas.store') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <div class="form-group">
                            <label>Nomor Berkas:</label>
                            <input type="text" name="nomor_berkas" class="form-control" required placeholder="Contoh: 08/2026">
                        </div>
                        <div class="form-group">
                            <label>Nama Pemohon:</label>
                            <input type="text" name="nama_pemohon" class="form-control" required placeholder="Nama lengkap pemohon">
                        </div>

                       <div class="form-group">
                        <label>Jenis Layanan:</label>
                         <select name="jenis_layanan" class="form-control" required>
                            <option value="">-- Pilih Jenis Layanan --</option>
                            <option value="Pengukuran & Pemetaan">Pengukuran & Pemetaan</option>
                            <option value="Pendaftaran Tanah Pertama Kali (PTSL/Rutin)">Pendaftaran Tanah Pertama Kali (PTSL/Rutin)</option>
                            <option value="Pecahan Bidang Tanah">Pecahan Bidang Tanah</option>
                            <option value="Penggabungan Bidang Tanah">Penggabungan Bidang Tanah</option>
                            <option value="Peningkatan Hak (HGB ke HM)">Peningkatan Hak (HGB ke HM)</option>
                            <option value="Pengecekan Sertipikat & SKPT">Pengecekan Sertipikat & SKPT</option>
                            </select>
                        </div>

                    </div>
                    <div>
                        <!-- Dropdown Kecamatan di Kabupaten Sampang -->
                        <div class="form-group">
                            <label>Kecamatan:</label>
                            <select name="kecamatan" id="select-kecamatan" class="form-control" required>
                                <option value="">-- Pilih Kecamatan di Sampang --</option>
                                @foreach($wilayahSampang as $kecamatan => $desas)
                                    <option value="{{ $kecamatan }}">{{ $kecamatan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dropdown Desa / Kelurahan -->
                        <div class="form-group">
                            <label>Desa/Kelurahan:</label>
                            <select name="desa" id="select-desa" class="form-control" required>
                                <option value="">-- Pilih Desa/Kelurahan --</option>
                                <!-- Opsi desa akan terisi otomatis atau bisa diisi manual sesuai kecamatan -->
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Peta Picker untuk Input Titik Koordinat -->
                <div class="form-group" style="margin-top: 10px;">
                    <label><b>Pilih Titik Lokasi pada Peta:</b></label>
                    <div id="map-picker"></div>

                    <input type="hidden" id="latitude" name="latitude" value="-7.165">
                    <input type="hidden" id="longitude" name="longitude" value="113.245">
                    <small style="color: var(--text-muted); display: block; margin-top: 5px;">*Klik pada peta di atas untuk menentukan titik koordinat lokasi bidang tanah.</small>
                </div>

                <div style="margin-top: 20px;">
                    <button type="submit" class="btn btn-success">Simpan Berkas Permohonan</button>
                </div>
            </form>
        </div>
        @endauth

        <!-- TABEL & PENCARIAN -->
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
                <h3 style="margin: 0; border: none; padding: 0;">📁 Daftar Berkas Permohonan & Pengukuran</h3>

                <form action="{{ route('berkas.index') }}" method="GET" style="display: flex; gap: 8px;">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Berkas / Pemohon..." class="form-control" style="width: 240px; padding: 7px 12px;">
                    <button type="submit" class="btn btn-primary" style="padding: 7px 14px;">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('berkas.index') }}" class="btn btn-secondary" style="padding: 7px 14px; text-decoration: none; line-height: 1.5;">Reset</a>
                    @endif
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No. Berkas</th>
                            <th>Pemohon</th>
                            <th>Layanan</th>
                            <th>Desa</th>
                            <th>Status</th>
                            @auth
                            <th style="text-align: center;">Aksi</th>
                            @endauth
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($berkas as $b)
                        <tr>
                            <td><b>{{ $b->nomor_berkas }}</b></td>
                            <td>{{ $b->nama_pemohon }}</td>
                            <td>{{ $b->jenis_layanan }}</td>
                            <td>{{ $b->desa }}</td>
                            <td>
                                @auth
                                    <!-- Form Cepat untuk Mengubah Status Langsung dari Tabel -->
                                    <form action="{{ route('berkas.update', $b->id) }}" method="POST" style="display: flex; gap: 5px; align-items: center;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="nomor_berkas" value="{{ $b->nomor_berkas }}">
                                        <input type="hidden" name="nama_pemohon" value="{{ $b->nama_pemohon }}">
                                        <input type="hidden" name="jenis_layanan" value="{{ $b->jenis_layanan }}">
                                        <input type="hidden" name="desa" value="{{ $b->desa }}">
                                        <input type="hidden" name="kecamatan" value="{{ $b->kecamatan }}">

                                        <select name="status" class="form-control" style="padding: 5px 8px; font-size: 12px; width: auto;">
                                            <option value="Menunggu" {{ $b->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="Proses Ukur" {{ $b->status == 'Proses Ukur' ? 'selected' : '' }}>Proses Ukur</option>
                                            <option value="Selesai" {{ $b->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="Valid PBT" {{ $b->status == 'Valid PBT' ? 'selected' : '' }}>Valid PBT</option>
                                        </select>
                                        <button type="submit" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Ubah</button>
                                    </form>
                                @else
                                    <!-- Tampilan Badge Biasa untuk Pengunjung Umum -->
                                    @php
                                        $badgeClass = 'badge-menunggu';
                                        if(strtolower($b->status) == 'selesai') $badgeClass = 'badge-selesai';
                                        elseif(str_contains(strtolower($b->status), 'proses')) $badgeClass = 'badge-proses';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $b->status }}</span>
                                @endauth
                            </td>
                            @auth
                            <td style="text-align: center; white-space: nowrap;">
                                <a href="{{ route('berkas.edit', $b->id) }}" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px; margin-right: 4px;">Edit</a>
                                <form action="{{ route('berkas.destroy', $b->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus berkas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Hapus</button>
                                </form>
                            </td>
                            @endauth
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ Auth::check() ? '6' : '5' }}" style="text-align: center; color: var(--text-muted); padding: 30px;">Tidak ada data berkas yang ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PETA UTAMA SEBARAN BIDANG TANAH -->
        <div class="card">
            <h3>🌍 Peta Sebaran Bidang Tanah</h3>
            <div id="map"></div>
        </div>

    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // ==========================================
        // 1. INISIALISASI PETA UTAMA
        // ==========================================
        var map = L.map('map').setView([-7.165, 113.245], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const berkasData = @json($berkas);

        berkasData.forEach(item => {
            if (item.bidang_tanah && item.bidang_tanah.length > 0) {
                let koordinatStr = item.bidang_tanah[0].koordinat;

                if (koordinatStr) {
                    let coords = koordinatStr.split(',');
                    let lat = parseFloat(coords[0]);
                    let lng = parseFloat(coords[1]);

                    if (!isNaN(lat) && !isNaN(lng)) {
                        let popupContent = `
                            <div style="font-family: 'Segoe UI', sans-serif; font-size: 13px; line-height: 1.5;">
                                <b style="color: #4f46e5; font-size: 14px;">No. Berkas: ${item.nomor_berkas}</b><hr style="margin: 6px 0; border: 0; border-top: 1px solid #e2e8f0;">
                                <b>Nama Pemohon:</b> ${item.nama_pemohon}<br>
                                <b>Jenis Layanan:</b> ${item.jenis_layanan}<br>
                                <b>Desa:</b> ${item.desa}<br>
                                <b>Kecamatan:</b> ${item.kecamatan}<br>
                                <b>Status:</b> <span style="color: #059669; font-weight: bold;">${item.status}</span>
                            </div>
                        `;

                        L.marker([lat, lng]).addTo(map)
                          .bindPopup(popupContent);
                    }
                }
            }
        });

        // ==========================================
        // 2. INISIALISASI PETA PICKER (Hanya Jika Admin Login)
        // ==========================================
        if (document.getElementById('map-picker')) {
            var pickerMap = L.map('map-picker').setView([-7.165, 113.245], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(pickerMap);

            var currentMarker = null;

            pickerMap.on('click', function(e) {
                var lat = e.latlng.lat;
                var lng = e.latlng.lng;

                if (currentMarker) {
                    pickerMap.removeLayer(currentMarker);
                }

                currentMarker = L.marker([lat, lng]).addTo(pickerMap)
                    .bindPopup("Lokasi terpilih:<br>Lat: " + lat.toFixed(5) + "<br>Lng: " + lng.toFixed(5))
                    .openPopup();

                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
            });
        }
    </script>

    <!-- TAMBAHKAN SKRIP KECAMATAN & DESA DINAMIS DI SINI -->
    <script>
        const dataWilayah = @json($wilayahSampang ?? []);

        document.getElementById('select-kecamatan').addEventListener('change', function() {
            let kecamatanTerpilih = this.value;
            let selectDesa = document.getElementById('select-desa');

            // Bersihkan opsi desa sebelumnya
            selectDesa.innerHTML = '<option value="">-- Pilih Desa/Kelurahan --</option>';

            if (kecamatanTerpilih && dataWilayah[kecamatanTerpilih]) {
                dataWilayah[kecamatanTerpilih].forEach(desa => {
                    let option = document.createElement('option');
                    option.value = desa;
                    option.textContent = desa;
                    selectDesa.appendChild(option);
                });
            }
        });
    </script>

</body>
</html>
