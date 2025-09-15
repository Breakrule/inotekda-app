<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // <-- Tambahkan ini di atas
use App\Notifications\InovasiApprovedNotification; // Tambahkan di atas


class InovasiController extends Controller
{
    use AuthorizesRequests;
    /**
     * Menampilkan form untuk membuat data inovasi baru.
     */
    /**
     * Menampilkan form untuk membuat data inovasi baru.
     */
    public function create()
    {
        // BARU: Definisikan daftar OPD di sini
        $opds = [
            'Badan Perencanaan Pembangunan, Riset dan Inovasi Daerah',
            'Badan Penanggulangan Bencana Daerah',
            'Badan Kesatuan Bangsa dan Politik',
            'Badan Pengelolaan Keuangan dan Aset Daerah',
            'Badan Pendapatan Daerah',
            'Badan Kepegawaian dan Pengembangan Sumber Daya Manusia',
            'Sekretariat Daerah',
            'Sekretariat Dewan',
            'Inspektorat',
            'Perusahaan Daerah Air Minum',
            'RSUD Pangeran Jaya Sumitra',
            'Satuan Polisi Pamong Praja dan Pemadam Kebakaran',
            'Dinas Pendidikan dan Kebudayaan',
            'Dinas Kesehatan',
            'Dinas Pekerjaan Umum dan Penataan Ruang',
            'Dinas Perumahan Rakyat, Permukiman dan Pertanahan',
            'Dinas Sosial',
            'Dinas Ketenagakerjaan dan Transmigrasi',
            'Dinas Pemberdayaan Perempuan, Perlindungan Anak, Pengendalian Penduduk dan Keluarga Berencana',
            'Dinas Lingkungan Hidup',
            'Dinas Kependudukan dan Pencatatan Sipil',
            'Dinas Pemberdayaan Masyarakat dan Desa',
            'Dinas Perhubungan',
            'Dinas Komunikasi dan Informatika',
            'Dinas Koperasi, Perindustrian, Perdagangan dan Pasar',
            'Dinas Penanaman Modal dan Perizinan Terpadu Satu Pintu',
            'Dinas Kearsipan dan Perpustakaan',
            'Dinas Perikanan',
            'Dinas Pariwisata, Pemuda dan Olahraga',
            'Dinas Pertanian dan Ketahanan Pangan',
            '[KECAMATAN] Hampang',
            '[KECAMATAN] Kelumpang Barat',
            '[KECAMATAN] Kelumpang Hilir',
            '[KECAMATAN] Kelumpang Hulu',
            '[KECAMATAN] Kelumpang Selatan',
            '[KECAMATAN] Kelumpang Tengah',
            '[KECAMATAN] Kelumpang Utara',
            '[KECAMATAN] Pamukan Barat',
            '[KECAMATAN] Pamukan Selatan',
            '[KECAMATAN] Pamukan Utara',
            '[KECAMATAN] Pulau Laut Barat',
            '[KECAMATAN] Pulau Laut Kepulauan',
            '[KECAMATAN] Pulau Laut Selatan',
            '[KECAMATAN] Pulau Laut Tanjung Selayar',
            '[KECAMATAN] Pulau Laut Tengah',
            '[KECAMATAN] Pulau Laut Timur',
            '[KECAMATAN] Pulau Laut Utara',
            '[KECAMATAN] Pulau Laut Sigam',
            '[KECAMATAN] Pulau Sebuku',
            '[KECAMATAN] Pulau Sembilan',
            '[KECAMATAN] Sampanahan',
            '[KECAMATAN] Sungai Durian'
        ];

        // Kirim data $opds ke view
        return view('inovasi.create', [
            'opds' => $opds,
            'mapboxToken' => config('services.mapbox.token')
        ]);
    }

    /**
     * Menyimpan data inovasi baru ke database.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        // Validasi input
        $validatedData = $request->validate([
            'nama_inovasi' => 'required|string|max:255',
            'tahapan' => 'required|in:Inisiatif,Uji Coba,Penerapan',
            'inisiator' => 'required|string|max:255',
            'latitude' => 'required',
            'longitude' => 'required',
            'jenis' => 'required|in:Digital,Non Digital',
            'proposal' => 'required|file|mimes:pdf,doc,docx|max:5120',
            // (DIUBAH) Validasi nama_opd hanya jika user adalah admin
            'nama_opd' => $user->isSuperAdmin() ? 'required|string' : 'nullable',
        ]);

        // (DIUBAH) Logika baru untuk menentukan nama_opd
        if ($user->isSuperAdmin()) {
            $validatedData['nama_opd'] = $request->input('nama_opd');
        } else {
            $validatedData['nama_opd'] = $user->nama_opd;
        }

        // 2. Proses Upload File
        $path = $request->file('proposal')->store('proposals', 'public');
        $validatedData['proposal_path'] = $path;
        $validatedData['user_id'] = optional(Auth::user())->id;
        unset($validatedData['proposal']);

        // 3. Simpan Data ke Database
        Inovasi::create([
            'nama_opd' => $validatedData['nama_opd'],
            'nama_inovasi' => $validatedData['nama_inovasi'],
            'tahapan' => $validatedData['tahapan'],
            'inisiator' => $validatedData['inisiator'],
            'latitude' => $validatedData['latitude'],
            'longitude' => $validatedData['longitude'],
            'jenis' => $validatedData['jenis'],
            'proposal_path' => $path,
            'user_id' => optional(Auth::user())->id, // Simpan ID user yang login
        ]);
        // 4. Redirect ke Dashboard dengan pesan sukses
        return redirect()->route('dashboard')->with('success', 'Data inovasi berhasil disimpan!');
    }

    // Method baru untuk menampilkan halaman edit
    public function edit(Inovasi $inovasi)
    {
        // 1. Cek hak akses
        $this->authorize('update', $inovasi);

        // 2. Siapkan data OPD (sama seperti di method create)
        $opds = [
            'Badan Perencanaan Pembangunan, Riset dan Inovasi Daerah',
            // ... (seluruh daftar opd Anda) ...
        ];

        // 3. Kirim semua data yang diperlukan ke view
        return view('inovasi.edit', [
            'inovasi' => $inovasi,
            'opds' => $opds,
            'mapboxToken' => config('services.mapbox.token')
        ]);
    }

    // Method baru untuk menghapus data
    public function destroy(Inovasi $inovasi)
    {
        $this->authorize('delete', $inovasi); // Cek hak akses
        $inovasi->delete();
        return back()->with('success', 'Inovasi berhasil dihapus.');
    }

    // Method baru untuk menyetujui
    public function approve(Inovasi $inovasi)
    {
        $this->authorize('approve', $inovasi); // Cek hak akses
        $inovasi->update(['approved_at' => now()]);
        $inovasi->user->notify(new InovasiApprovedNotification($inovasi));

        return back()->with('success', 'Inovasi berhasil disetujui.');
    }

    public function update(Request $request, Inovasi $inovasi)
    {
        // 1. Otorisasi: Pastikan user berhak mengupdate
        $this->authorize('update', $inovasi);
        $user = auth()->user();
        // 2. Validasi (buat proposal nullable)
        $validatedData = $request->validate([
            'nama_inovasi' => 'required|string|max:255',
            'tahapan' => 'required|in:Inisiatif,Uji Coba,Penerapan',
            'inisiator' => 'required|string|max:255',
            'latitude' => 'required',
            'longitude' => 'required',
            'jenis' => 'required|in:Digital,Non Digital',
            'proposal' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'nama_opd' => $user->isSuperAdmin() ? 'required|string' : 'nullable',
        ]);

        // 3. Cek jika ada file proposal baru
        // if ($request->hasFile('proposal')) {
        //     Storage::disk('public')->delete($inovasi->proposal_path);
        //     $validatedData['proposal_path'] = $request->file('proposal')->store('proposals', 'public');
        // }
        if ($user->isSuperAdmin()) {
            $validatedData['nama_opd'] = $request->input('nama_opd');
        }

        if ($request->hasFile('proposal')) {
            Storage::disk('public')->delete($inovasi->proposal_path);
            $validatedData['proposal_path'] = $request->file('proposal')->store('proposals', 'public');
        }
        
        unset($validatedData['proposal']);
        $inovasi->update($validatedData);

        // 5. Redirect ke dashboard
        return redirect()->route('dashboard')->with('success', 'Data inovasi berhasil diupdate!');
    }
}
