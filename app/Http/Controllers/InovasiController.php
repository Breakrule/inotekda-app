<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Opd; // (BARU) Tambahkan model Opd
use Illuminate\Support\Facades\Storage; // <-- Tambahkan ini di atas
use App\Notifications\InovasiApprovedNotification; // Tambahkan di atas


class InovasiController extends Controller
{
    use AuthorizesRequests;

    /**
     * Menampilkan form untuk membuat data inovasi baru.
     */
    public function create()
    {
        // (DIUBAH) Ambil data OPD dari database sebagai objek
        $opds = Opd::orderBy('name')->get();

        return view('inovasi.create', [
            'opds' => $opds,
            'googleMapsApiKey' => config('services.google.maps_api_key')
        ]);
    }

    /**
     * Menyimpan data inovasi baru ke database.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'nama_inovasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tahapan' => 'required|in:Inisiatif,Uji Coba,Penerapan',
            'inisiator' => 'required|string|max:255',
            'latitude' => 'required',
            'longitude' => 'required',
            'jenis' => 'required|in:Digital,Non Digital',
            'proposal' => 'required|file|mimes:pdf,doc,docx|max:5120', // Maks. 5MB
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:500', // Maks. 500KB
            'nama_opd' => $user->isSuperAdmin() ? 'required|string' : 'nullable',
        ]);

        // Handle upload cover image
        if ($request->hasFile('cover_image')) {
            $validatedData['cover_image_path'] = $request->file('cover_image')->store('covers', 'public');
        }

        // (DIUBAH) Logika baru untuk menentukan nama_opd
        $validatedData['nama_opd'] = $user->isSuperAdmin() ? $request->input('nama_opd') : $user->nama_opd;

        // (BARU) Logika eksplisit untuk checkbox 'is_featured'
        $validatedData['is_featured'] = $request->has('is_featured');

        // Handle upload file
        $validatedData['proposal_path'] = $request->file('proposal')->store('proposals', 'public');
        if ($request->hasFile('cover_image')) {
            $validatedData['cover_image_path'] = $request->file('cover_image')->store('covers', 'public');
        }
        $validatedData['user_id'] = $user->id;
        unset($validatedData['proposal'], $validatedData['cover_image']);

        Inovasi::create($validatedData);
        return redirect()->route('dashboard')->with('success', 'Data inovasi berhasil disimpan!');
    }

    // Method baru untuk menampilkan halaman edit
    public function edit(Inovasi $inovasi)
    {
        $this->authorize('update', $inovasi);
        // (DIUBAH) Ambil data OPD dari database sebagai objek
        $opds = Opd::orderBy('name')->get();

        return view('inovasi.edit', [
            'inovasi' => $inovasi,
            'opds' => $opds,
            'googleMapsApiKey' => config('services.google.maps_api_key')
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
        $this->authorize('approve', arguments: $inovasi); // Cek hak akses
        $inovasi->update(['approved_at' => now()]);
        $inovasi->user->notify(new InovasiApprovedNotification($inovasi));

        return back()->with('success', 'Inovasi berhasil disetujui.');
    }

    public function update(Request $request, Inovasi $inovasi)
    {
        // 1. Otorisasi: Pastikan user berhak mengupdate
        $this->authorize('update', $inovasi);
        $user = Auth::user();
        // 2. Validasi (buat proposal nullable)
        $validatedData = $request->validate([
            'nama_inovasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tahapan' => 'required|in:Inisiatif,Uji Coba,Penerapan',
            'inisiator' => 'required|string|max:255',
            'latitude' => 'required',
            'longitude' => 'required',
            'jenis' => 'required|in:Digital,Non Digital',
            'proposal' => 'nullable|file|mimes:pdf,doc,docx|max:5120', // Maks. 5MB
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:500', // Maks. 500KB
            'nama_opd' => $user->isSuperAdmin() ? 'required|string' : 'nullable',
        ]);

        // (DIUBAH) Logika baru untuk menentukan nama_opd
        if ($user->isSuperAdmin()) {
            $validatedData['nama_opd'] = $request->input('nama_opd');
        }
        // (BARU & PENTING) Logika eksplisit untuk checkbox 'is_featured'
        $validatedData['is_featured'] = $request->has('is_featured');

        // Handle upload file
        if ($request->hasFile('proposal')) {
            Storage::disk('public')->delete($inovasi->proposal_path);
            $validatedData['proposal_path'] = $request->file('proposal')->store('proposals', 'public');
        }
        if ($request->hasFile('cover_image')) {
            Storage::disk('public')->delete($inovasi->cover_image_path);
            $validatedData['cover_image_path'] = $request->file('cover_image')->store('covers', 'public');
        }

        unset($validatedData['proposal'], $validatedData['cover_image']);
        $inovasi->update($validatedData);
        // 5. Redirect ke dashboard
        return redirect()->route('dashboard')->with('success', 'Data inovasi berhasil diupdate!');
    }
}
