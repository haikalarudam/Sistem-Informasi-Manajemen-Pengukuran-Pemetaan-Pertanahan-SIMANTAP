<?php
// app/Http/Controllers/BerkasController.php
namespace App\Http\Controllers;

use App\Models\BerkasPermohonan;
use App\Models\BidangTanah;
use Illuminate\Http\Request;

class BerkasController extends Controller
{

public function index(Request $request)
{
    // Daftar Kecamatan & Desa di Kabupaten Sampang (Bisa diperluas sesuai kebutuhan)
    $wilayahSampang = [
        'Sampang' => ['Banyuanyar', 'Karang Dalem', 'Gunung Sekar', 'Polagan', 'Tanggumong', 'Tanjung', 'Pembantenan'],
        'Torjun' => ['Torjun', 'Bringin', 'Dulang', 'Jatra Timur', 'Kecermen', 'Kodih', 'Aeng Tabar'],
        'Camplong' => ['Camplong', 'Tlagah', 'Madupat', 'Tambaan', 'Sejati', 'Banjar Tabuluh', 'Rapa Laok'],
        'Omben' => ['Omben', 'Aeng Sareh', 'Rapa Daya', 'Tambak Oso', 'Karang Gayam', 'Jrangoan'],
        'Jrengik' => ['Jrengik', 'Akor', 'Jungkarang', 'Kotah', 'Nangkah', 'Nov Girgis', 'Plampaan'],
        'Ketapang' => ['Ketapang Daya', 'Ketapang Laok', 'Bira Barat', 'Bunten Timur', 'Pangereman'],
    ];

    $query = BerkasPermohonan::with(['bidangTanah', 'penugasan']);

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where('nomor_berkas', 'like', "%{$search}%")
              ->orWhere('nama_pemohon', 'like', "%{$search}%");
    }

    $berkas = $query->orderBy('id', 'asc')->get();
    $totalBerkas = BerkasPermohonan::count();
    $totalMenunggu = BerkasPermohonan::where('status', 'like', '%Menunggu%')->orWhere('status', 'like', '%Proses%')->count();
    $totalSelesai = BerkasPermohonan::where('status', 'Selesai')->count();

    // Kirim variabel $wilayahSampang ke view
    return view('berkas.index', compact('berkas', 'totalBerkas', 'totalMenunggu', 'totalSelesai', 'wilayahSampang'));
}

    public function store(Request $request)
{
    // 1. Validasi input form
    $request->validate([
        'nomor_berkas' => 'required|unique:berkas_permohonan',
        'nama_pemohon' => 'required',
        'jenis_layanan'=> 'required',
        'desa'         => 'required',
        'kecamatan'    => 'required',
        'latitude'     => 'required',
        'longitude'    => 'required',
    ]);

    // 2. Simpan data berkas permohonan utama
    $berkas = BerkasPermohonan::create([
        'nomor_berkas' => $request->nomor_berkas,
        'nama_pemohon' => $request->nama_pemohon,
        'jenis_layanan'=> $request->jenis_layanan,
        'desa'         => $request->desa,
        'kecamatan'    => $request->kecamatan, // <-- Tambahkan baris ini
        'status'       => 'Menunggu',
    ]);

    // 3. Simpan data spasial koordinat ke tabel bidang_tanah
    BidangTanah::create([
        'berkas_id' => $berkas->id,
        'koordinat' => $request->latitude . ',' . $request->longitude,
    ]);

    // 4. Kembalikan ke halaman sebelumnya dengan sukses
    return redirect()->back()->with('success', 'Berkas berhasil disimpan!');
}

    public function storeBidangTanah(Request $request, $berkasId)
    {
        // Contoh input koordinat dari form (format GeoJSON string atau WKT MySQL)
        // POLYGON((lng lat, lng lat, lng lat, lng lat))
        $request->validate([
            'nomor_pbt' => 'required',
            'luas_meter' => 'required|numeric',
            'wkt_polygon' => 'required' // Contoh: POLYGON((106.8 -6.2, 106.9 -6.2, 106.9 -6.3, 106.8 -6.3, 106.8 -6.2))
        ]);

        BidangTanah::create([
            'berkas_id' => $berkasId,
            'nomor_pbt' => $request->nomor_pbt,
            'luas_meter' => $request->luas_meter,
            'koordinat_poligon' => DB::raw("ST_GeomFromText('{$request->wkt_polygon}')")
        ]);

        return redirect()->back()->with('success', 'Data spasial bidang tanah berhasil disimpan.');
    }

    // Menampilkan halaman form edit
   public function edit($id)
    {
        $berkas = BerkasPermohonan::with('bidangTanah')->findOrFail($id);

        // Daftar Kecamatan & Desa di Kabupaten Sampang
        $wilayahSampang = [
            'Sampang' => ['Banyuanyar', 'Karang Dalem', 'Gunung Sekar', 'Polagan', 'Tanggumong', 'Tanjung', 'Pembantenan'],
            'Torjun' => ['Torjun', 'Bringin', 'Dulang', 'Jatra Timur', 'Kecermen', 'Kodih', 'Aeng Tabar'],
            'Camplong' => ['Camplong', 'Tlagah', 'Madupat', 'Tambaan', 'Sejati', 'Banjar Tabuluh', 'Rapa Laok'],
            'Omben' => ['Omben', 'Aeng Sareh', 'Rapa Daya', 'Tambak Oso', 'Karang Gayam', 'Jrangoan'],
            'Jrengik' => ['Jrengik', 'Akor', 'Jungkarang', 'Kotah', 'Nangkah', 'Nov Girgis', 'Plampaan'],
            'Ketapang' => ['Ketapang Daya', 'Ketapang Laok', 'Bira Barat', 'Bunten Timur', 'Pangereman'],
        ];

        return view('berkas.edit', compact('berkas', 'wilayahSampang'));
    }

    // Memproses pembaruan data
 public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_berkas' => 'required|unique:berkas_permohonan,nomor_berkas,' . $id,
            'nama_pemohon' => 'required',
            'jenis_layanan'=> 'required',
            'desa'         => 'required',
            'kecamatan'    => 'required',
            // latitude dan longitude dibuat nullable agar tidak error saat ubah status langsung dari tabel
            'latitude'     => 'nullable',
            'longitude'    => 'nullable',
        ]);

        $berkas = BerkasPermohonan::findOrFail($id);

        // Update data berdasarkan input yang dikirimkan dari form
        $berkas->update([
            'nomor_berkas'  => $request->nomor_berkas ?? $berkas->nomor_berkas,
            'nama_pemohon'  => $request->nama_pemohon ?? $berkas->nama_pemohon,
            'jenis_layanan' => $request->jenis_layanan ?? $berkas->jenis_layanan,
            'desa'          => $request->desa ?? $berkas->desa,
            'kecamatan'     => $request->kecamatan ?? $berkas->kecamatan,
            'status'        => $request->status ?? $berkas->status, // Menyimpan status baru
        ]);

        // Perbarui atau buat data bidang tanah terkait
        $berkas->bidangTanah()->updateOrCreate(
            ['berkas_id' => $berkas->id],
            ['koordinat' => $request->latitude . ',' . $request->longitude]
        );

        return redirect()->route('berkas.index')->with('success', 'Status berkas berhasil diperbarui!');
    }

    // Menghapus data berkas
    public function destroy($id)
    {
        $berkas = BerkasPermohonan::findOrFail($id);
        $berkas->bidangTanah()->delete(); // Hapus data spasial terkait terlebih dahulu
        $berkas->delete(); // Hapus berkas utama

        return redirect()->back()->with('success', 'Berkas berhasil dihapus!');
    }
}
