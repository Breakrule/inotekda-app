<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\User;

class ActivityLogController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', User::class); // Pastikan hanya admin
        $activities = Activity::with(['causer', 'subject'])->latest()->paginate(20);
        return view('admin.activity-logs.index', compact('activities'));
    }

    /**
     * (BARU) Method untuk menghapus semua log aktivitas.
     */
    public function clear()
    {
        $this->authorize('viewAny', User::class); // Otorisasi yang sama

        Activity::query()->delete(); // Hapus semua data dari tabel

        return redirect()->route('admin.activity-logs.index')->with('success', 'Semua log aktivitas berhasil dihapus.');
    }
}