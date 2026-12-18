<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berkas - SIMANTAP</title>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 30px; background: #f8fafc; color: #1e293b; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 700px; margin: 0 auto; }
        h3 { margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; color: #0f172a; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; }
        .form-control { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; box-sizing: border-box; background: #fff; }
        .form-control:focus { outline: none; border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15); }
        .btn { padding: 10px 18px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
        .btn-success { background: #10b981; color: white; }
        .btn-success:hover { background: #059669; }
        .btn-secondary { background: #64748b; color: white; }
        #map-picker { height: 320px; width: 100%; border-radius: 8px; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h3>Edit Berkas Permohonan: {{ $berkas->nomor_berkas }}</h3>

        <form action="{{ route('berkas.update', $berkas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nomor Berkas:</label>
                <input type="text" name="nomor_berkas" class="form-control" value="{{ $berkas->nomor_berkas }}" required>
            </div>

            <div class="form-group">
                <label>Nama Pemohon:</label>
                <input type="text" name="nama_pemohon" class="form-control" value="{{ $berkas->nama_pemohon }}" required>
            </div>

            <!-- Dropdown Jenis Layanan -->
            <div class="form-group">
                <label>Jenis Layanan:</label>
                <select name="jenis_layanan" class="form-control" required>
                    <option value="">-- Pilih Jenis Layanan --</option>
                    <option value="Pengukuran & Pemetaan" {{ $berkas->jenis_layanan == 'Pengukuran & Pemetaan' ? 'selected' : '' }}>Pengukuran & Pemetaan</option>
                    <option value="Pendaftaran Tanah Pertama Kali (PTSL/Rutin)" {{ $berkas->jenis_layanan == 'Pendaftaran Tanah Pertama Kali (PTSL/Rutin)' ? 'selected' : '' }}>Pendaftaran Tanah Pertama Kali (PTSL/Rutin)</option>
                    <option value="Pecahan Bidang Tanah" {{ $berkas->jenis_layanan == 'Pecahan Bidang Tanah' ? 'selected' : '' }}>Pecahan Bidang Tanah</option>
                    <option value="Penggabungan Bidang Tanah" {{ $berkas->jenis_layanan == 'Penggabungan Bidang Tanah' ? 'selected' : '' }}>Penggabungan Bidang Tanah</option>
                    <option value="Peningkatan Hak (HGB ke HM)" {{ $berkas->jenis_layanan == 'Peningkatan Hak (HGB ke HM)' ? 'selected' : '' }}>Peningkatan Hak (HGB ke HM)</option>
                    <option value="Pengecekan Sertipikat & SKPT" {{ $berkas->jenis_layanan == 'Pengecekan Sertipikat & SKPT' ? 'selected' : '' }}>Pengecekan Sertipikat & SKPT</option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <!-- Dropdown Kecamatan -->
                <div class="form-group">
                    <label>Kecamatan:</label>
                    <select name="kecamatan" id="select-kecamatan" class="form-control" required>
                        <option value="">-- Pilih Kecamatan --</option>
                        @foreach($wilayahSampang as $kecamatan => $desas)
                            <option value="{{ $kecamatan }}" {{ $berkas->kecamatan == $kecamatan ? 'selected' : '' }}>{{ $kecamatan }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown Desa / Kelurahan -->
                <div class="form-group">
                    <label>Desa/Kelurahan:</label>
                    <select name="desa" id="select-desa" class="form-control" required>
                        <option value="">-- Pilih Desa/Kelurahan --</option>
                    </select>
                </div>
            </div>

            <!-- Peta Picker untuk Memperbarui Titik Koordinat -->
            <div class="form-group" style="margin-top: 15px;">
                <label><b>Pilih Titik Lokasi pada Peta:</b></label>
                <div id="map-picker"></div>

                @php
                    // Ambil koordinat lama, berikan default ke Sampang jika kosong/null
                    $latLama = -7.165;
                    $lngLama = 113.245;

                    if ($berkas->bidangTanah->isNotEmpty() && !empty($berkas->bidangTanah->first()->koordinat)) {
                        $coords = explode(',', $berkas->bidangTanah->first()->koordinat);
                        if(count($coords) == 2 && is_numeric(trim($coords[0])) && is_numeric(trim($coords[1]))) {
                            $latLama = trim($coords[0]);
                            $lngLama = trim($coords[1]);
                        }
                    }
                @endphp

                <input type="hidden" id="latitude" name="latitude" value="{{ $latLama }}">
                <input type="hidden" id="longitude" name="longitude" value="{{ $lngLama }}">
                <small style="color: #64748b; display: block; margin-top: 5px;">*Klik pada peta untuk memperbarui atau menentukan titik koordinat bidang tanah.</small>
            </div>

            <div style="margin-top: 25px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="{{ route('berkas.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

   <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Data Wilayah Sampang
        const dataWilayah = @json($wilayahSampang);
        const kecamatanSelect = document.getElementById('select-kecamatan');
        const desaSelect = document.getElementById('select-desa');
        const desaLama = "{{ $berkas->desa }}";

        function loadDesa(kecamatan, selectedDesa = '') {
            desaSelect.innerHTML = '<option value="">-- Pilih Desa/Kelurahan --</option>';
            if (kecamatan && dataWilayah[kecamatan]) {
                dataWilayah[kecamatan].forEach(desa => {
                    let option = document.createElement('option');
                    option.value = desa;
                    option.textContent = desa;
                    if (desa === selectedDesa) {
                        option.selected = true;
                    }
                    desaSelect.appendChild(option);
                });
            }
        }

        if (kecamatanSelect.value) {
            loadDesa(kecamatanSelect.value, desaLama);
        }

        kecamatanSelect.addEventListener('change', function() {
            loadDesa(this.value);
        });

        // Inisialisasi Peta Picker dengan Fallback Aman
        var initialLat = parseFloat("{{ $latLama }}");
        var initialLng = parseFloat("{{ $lngLama }}");

        var pickerMap = L.map('map-picker').setView([initialLat, initialLng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(pickerMap);

        var currentMarker = L.marker([initialLat, initialLng]).addTo(pickerMap)
            .bindPopup("Lokasi Titik Koordinat<br>Lat: " + initialLat + "<br>Lng: " + initialLng)
            .openPopup();

        pickerMap.on('click', function(e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            if (currentMarker) {
                pickerMap.removeLayer(currentMarker);
            }

            currentMarker = L.marker([lat, lng]).addTo(pickerMap)
                .bindPopup("Lokasi baru terpilih:<br>Lat: " + lat.toFixed(5) + "<br>Lng: " + lng.toFixed(5))
                .openPopup();

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
        });
    </script>
    </body>
</html>
