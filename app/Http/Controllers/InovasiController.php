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
            'deskripsi' => 'nullable|string|max:10000',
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

        // Handle Logika Featured
        $validatedData['is_featured'] = $request->has('is_featured');

        // Handle User ID
        $validatedData['user_id'] = $user->id;

        // Handle Upload Proposal
        $validatedData['proposal_path'] = $request->file('proposal')->store('proposals', 'public');
        unset($validatedData['proposal']);

        // (DIUBAH) Handle Upload Gambar Sampul (Resize & Thumbnail)
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            // Buat nama file unik
            $fileName = Str::uuid() . '.' . $file->extension();

            $largePath = 'covers/' . $fileName;
            $thumbPath = 'covers/thumb_' . $fileName;

            // (FIX) Read image once, resize for both variants
            $image = Image::read($file);

            // 1. Buat Gambar Besar (1600x900)
            $imageLarge = (clone $image)->cover(1600, 900);
            Storage::disk('public')->put($largePath, (string) $imageLarge->encode());

            // 2. Buat Thumbnail (400x300)
            $imageThumb = (clone $image)->cover(400, 300);
            Storage::disk('public')->put($thumbPath, (string) $imageThumb->encode());

            $validatedData['cover_image_path'] = $largePath;
            $validatedData['cover_thumbnail_path'] = $thumbPath;

            unset($validatedData['cover_image']);
        }

        Inovasi::create($validatedData);

        return redirect()->route('dashboard')->with('success', 'Data inovasi berhasil disimpan!');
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
            'deskripsi' => 'nullable|string|max:10000',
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
            // Cek dulu sebelum hapus
            if ($inovasi->proposal_path) {
                Storage::disk('public')->delete($inovasi->proposal_path);
            }
            $validatedData['proposal_path'] = $request->file('proposal')->store('proposals', 'public');
        }

        // (DIUBAH) Handle Gambar Sampul (jika ada file baru)
        if ($request->hasFile('cover_image')) {

            // (DIUBAH) Cek dulu sebelum hapus
            $oldPaths = [];
            if ($inovasi->cover_image_path) {
                $oldPaths[] = $inovasi->cover_image_path;
            }
            if ($inovasi->cover_thumbnail_path) {
                $oldPaths[] = $inovasi->cover_thumbnail_path;
            }

            if (!empty($oldPaths)) {
                Storage::disk('public')->delete($oldPaths);
            }

            // Buat gambar baru (logika sama seperti di store)
            $file = $request->file('cover_image');
            $fileName = Str::uuid() . '.' . $file->extension();
            $largePath = 'covers/' . $fileName;
            $thumbPath = 'covers/thumb_' . $fileName;

            // (FIX) Read image once, resize for both variants
            $image = Image::read($file);

            $imageLarge = (clone $image)->cover(1600, 900);
            Storage::disk('public')->put($largePath, (string) $imageLarge->encode());

            $imageThumb = (clone $image)->cover(400, 300);
            Storage::disk('public')->put($thumbPath, (string) $imageThumb->encode());

            $validatedData['cover_image_path'] = $largePath;
            $validatedData['cover_thumbnail_path'] = $thumbPath;
        }

        unset($validatedData['proposal'], $validatedData['cover_image']);
        $inovasi->update($validatedData);

        return redirect()->route('dashboard')->with('success', 'Data inovasi berhasil diupdate!');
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
     * (BARU) Menampilkan inovasi hanya untuk OPD pengguna yang login.
     */
    public function myInnovations()
    {
        $user = Auth::user();

        // Ambil inovasi HANYA dari OPD pengguna yang login
        $inovasis = Inovasi::where('nama_opd', $user->nama_opd)
            ->with(['user', 'supportingDocuments']) // Eager load
            ->latest()
            ->paginate(10); // Paginasi 10 data per halaman

        $authUserId = $user->id; // Diperlukan oleh partial inovasi-table

        return view('inovasi.saya', compact('inovasis', 'authUserId'));
    }
}
