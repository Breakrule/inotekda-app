<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use App\Models\Opd;
use App\Notifications\InovasiApprovedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; // <-- Pastikan ini ada
use Illuminate\Support\Str; // <-- Tambahkan ini untuk generate nama file
use Intervention\Image\Laravel\Facades\Image;

class InovasiController extends Controller
{
    /**
     * Menampilkan form untuk membuat inovasi baru.
     */
    public function create()
    {
        $opds = Opd::orderBy('name')->get();
        return view('inovasi.create', [
            'opds' => $opds,
            'googleMapsApiKey' => config('services.google.maps_api_key')
        ]);
    }

    /**
     * Menyimpan inovasi baru ke database.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Inovasi::class);
        $user = Auth::user();

        $validatedData = $request->validate([
            'nama_inovasi' => 'required|string|max:255',
            'inisiator_inovasi_daerah' => 'required|in:Kepala Daerah,Anggota DPRD,OPD,ASN,Masyarakat',
            'klasifikasi_inovasi' => 'required|in:Inovasi Perangkat Daerah,Inovasi Desa dan Kelurahan,Inovasi Masyarakat',
            'bentuk_inovasi' => 'required|in:Inovasi Tata Kelola Pemerintah Daerah,Inovasi Pelayanan Publik,Inovasi Bentuk Lainnya,Inovasi Masyarakat',
            'urusan_utama' => 'required|string|max:255',
            'urusan_beririsan' => 'nullable|string|max:255',
            'rancang_bangun' => ['required', 'string', function ($attribute, $value, $fail) {
                $wordCount = str_word_count(strip_tags($value));
                if ($wordCount < 300) {
                    $fail("Rancang Bangun harus minimal 300 kata. Saat ini: {$wordCount} kata.");
                }
            }],
            'waktu_pengembangan' => 'nullable|date',
            'waktu_penerapan' => 'nullable|date',
            'tahapan' => 'required|in:Inisiatif,Uji Coba,Penerapan',
            'inisiator' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'jenis' => 'required|in:Digital,Non Digital',
            'link_aplikasi' => 'nullable|url|max:255',
            'proposal' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nama_opd' => $user->isSuperAdmin() ? 'required|string' : 'nullable',
        ]);

        // Handle Logika OPD
        $validatedData['nama_opd'] = $user->isSuperAdmin() ? $request->input('nama_opd') : $user->nama_opd;

        $validatedData['is_featured'] = $request->has('is_featured');

        // Handle Upload Proposal
        $validatedData['proposal_path'] = $request->file('proposal')->store('proposals', 'public');
        unset($validatedData['proposal']);

        // Handle Upload Gambar Sampul
        if ($request->hasFile('cover_image')) {
            $paths = $this->processImage($request->file('cover_image'));
            $validatedData['cover_image_path'] = $paths['large'];
            $validatedData['cover_thumbnail_path'] = $paths['thumb'];
            unset($validatedData['cover_image']);
        }

        $inovasi = new Inovasi($validatedData);
        $inovasi->user_id = $user->id;
        $inovasi->save();

        $redirectRoute = $user->isSuperAdmin() ? 'dashboard' : 'inovasi.saya';

        return redirect()->route($redirectRoute)->with('success', 'Data inovasi berhasil disimpan!');
    }

    /**
     * Menampilkan form untuk mengedit inovasi.
     */
    public function edit(Inovasi $inovasi)
    {
        $this->authorize('update', $inovasi);
        $opds = Opd::orderBy('name')->get();
        return view('inovasi.edit', [
            'inovasi' => $inovasi,
            'opds' => $opds,
            'googleMapsApiKey' => config('services.google.maps_api_key')
        ]);
    }

    /**
     * Memperbarui inovasi di database.
     */
    public function update(Request $request, Inovasi $inovasi)
    {
        $this->authorize('update', $inovasi);
        $user = Auth::user();

        $validatedData = $request->validate([
            'nama_inovasi' => 'required|string|max:255',
            'inisiator_inovasi_daerah' => 'required|in:Kepala Daerah,Anggota DPRD,OPD,ASN,Masyarakat',
            'klasifikasi_inovasi' => 'required|in:Inovasi Perangkat Daerah,Inovasi Desa dan Kelurahan,Inovasi Masyarakat',
            'bentuk_inovasi' => 'required|in:Inovasi Tata Kelola Pemerintah Daerah,Inovasi Pelayanan Publik,Inovasi Bentuk Lainnya,Inovasi Masyarakat',
            'urusan_utama' => 'required|string|max:255',
            'urusan_beririsan' => 'nullable|string|max:255',
            'rancang_bangun' => ['required', 'string', function ($attribute, $value, $fail) {
                $wordCount = str_word_count(strip_tags($value));
                if ($wordCount < 300) {
                    $fail("Rancang Bangun harus minimal 300 kata. Saat ini: {$wordCount} kata.");
                }
            }],
            'waktu_pengembangan' => 'nullable|date',
            'waktu_penerapan' => 'nullable|date',
            'tahapan' => 'required|in:Inisiatif,Uji Coba,Penerapan',
            'inisiator' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'jenis' => 'required|in:Digital,Non Digital',
            'proposal' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nama_opd' => $user->isSuperAdmin() ? 'required|string' : 'nullable',
            'link_aplikasi' => 'nullable|url|max:255',
        ]);

        if ($user->isSuperAdmin()) {
            $validatedData['nama_opd'] = $request->input('nama_opd');
        }
        $validatedData['is_featured'] = $request->has('is_featured');

        // Handle Proposal (jika ada file baru)
        if ($request->hasFile('proposal')) {
            if ($inovasi->proposal_path) {
                Storage::disk('public')->delete($inovasi->proposal_path);
            }
            $validatedData['proposal_path'] = $request->file('proposal')->store('proposals', 'public');
        }

        // Handle Gambar Sampul (jika ada file baru)
        if ($request->hasFile('cover_image')) {
            // Delete old images
            $oldPaths = array_filter([$inovasi->cover_image_path, $inovasi->cover_thumbnail_path]);
            if (!empty($oldPaths)) {
                Storage::disk('public')->delete($oldPaths);
            }

            $paths = $this->processImage($request->file('cover_image'));
            $validatedData['cover_image_path'] = $paths['large'];
            $validatedData['cover_thumbnail_path'] = $paths['thumb'];
        }

        unset($validatedData['proposal'], $validatedData['cover_image']);
        $inovasi->update($validatedData);

        $redirectRoute = $user->isSuperAdmin() ? 'dashboard' : 'inovasi.saya';

        return redirect()->route($redirectRoute)->with('success', 'Data inovasi berhasil diupdate!');
    }

    /**
     * Menghapus inovasi.
     */
    public function destroy(Inovasi $inovasi)
    {
        $this->authorize('delete', $inovasi);

        // (FIX) Null-safe file deletion
        $filesToDelete = array_filter([
            $inovasi->proposal_path,
            $inovasi->cover_image_path,
            $inovasi->cover_thumbnail_path,
        ]);
        if (!empty($filesToDelete)) {
            Storage::disk('public')->delete($filesToDelete);
        }

        $inovasi->delete();
        return back()->with('success', 'Inovasi berhasil dihapus.');
    }

    /**
     * Menyetujui inovasi.
     */
    public function approve(Inovasi $inovasi)
    {
        $this->authorize('approve', $inovasi);
        $inovasi->update(['approved_at' => now()]);

        $inovasi->user->notify(new InovasiApprovedNotification($inovasi));

        return back()->with('success', 'Inovasi berhasil disetujui.');
    }

    /**
     * Process an uploaded image: resize to large (1600x900) and thumb (400x300).
     */
    private function processImage($file): array
    {
        $fileName = Str::uuid() . '.' . $file->extension();
        $largePath = 'covers/' . $fileName;
        $thumbPath = 'covers/thumb_' . $fileName;

        $image = Image::read($file);

        $imageLarge = (clone $image)->cover(1600, 900);
        Storage::disk('public')->put($largePath, (string) $imageLarge->encode());

        $imageThumb = (clone $image)->cover(400, 300);
        Storage::disk('public')->put($thumbPath, (string) $imageThumb->encode());

        return ['large' => $largePath, 'thumb' => $thumbPath];
    }

    /**
     * (BARU) Menampilkan inovasi hanya untuk OPD pengguna yang login.
     */
    public function myInnovations()
    {
        $user = Auth::user();

        // Ambil inovasi HANYA milik pengguna yang login
        $inovasis = Inovasi::where('user_id', $user->id)
            ->with(['user', 'supportingDocuments']) // Eager load
            ->latest()
            ->paginate(10); // Paginasi 10 data per halaman

        $authUserId = $user->id; // Diperlukan oleh partial inovasi-table

        return view('inovasi.saya', compact('inovasis', 'authUserId'));
    }

    /**
     * Download all supporting documents as a ZIP archive (Super Admin only).
     */
    public function downloadZip(Inovasi $inovasi)
    {
        if (!Auth::user()?->isSuperAdmin()) {
            abort(403, 'Aksi ini hanya diperbolehkan untuk Super Admin.');
        }

        $documents = $inovasi->supportingDocuments()->with('documentType')->get();

        if ($documents->isEmpty()) {
            return back()->with('error', 'Tidak ada dokumen yang bisa diunduh.');
        }

        $zipFileName = 'Data_Dukung_' . Str::slug($inovasi->nama_inovasi) . '_' . date('Ymd_His') . '.zip';
        $zipPath = storage_path('app/' . $zipFileName);

        $zip = new \ZipArchive;
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
            $addedFiles = 0;
            foreach ($documents as $doc) {
                if ($doc->documentType?->upload_type === 'video') {
                    continue;
                }

                if (Storage::disk('public')->exists($doc->file_path)) {
                    $fileContent = Storage::disk('public')->get($doc->file_path);
                    $originalName = $doc->document_name ?: basename($doc->file_path);
                    $typeName = Str::slug($doc->documentType?->name ?? 'Dokumen');
                    $zipEntryName = $typeName . '_' . $originalName;

                    $zip->addFromString($zipEntryName, $fileContent);
                    $addedFiles++;
                }
            }
            $zip->close();

            if ($addedFiles > 0) {
                return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
            }
            
            if (file_exists($zipPath)) {
                unlink($zipPath);
            }
        }

        return back()->with('error', 'Gagal membuat file ZIP atau tidak ada file fisik.');
    }
}
