<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class AspirasiController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
        ];
    }

    // Helper untuk cek role admin
    private function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    // Form aspirasi siswa
    public function create()
    {
        $kategoris = Kategori::all();
        return view('aspirasi.create', compact('kategoris'));
    }

    // Simpan aspirasi
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|min:5|max:100',
            'deskripsi' => 'required|min:10'
        ]);

        Aspirasi::create([
            'user_id' => Auth::id(),
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status' => 'pending',
            'progres' => 0
        ]);

        return redirect()->route('aspirasi.histori')
            ->with('success', 'Aspirasi berhasil dikirim!');
    }

    // Histori aspirasi siswa
    public function histori()
    {
        $aspirasis = Aspirasi::with('kategori')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('aspirasi.histori', compact('aspirasis'));
    }

    // Detail aspirasi untuk siswa
    public function show($id)
    {
        $aspirasi = Aspirasi::with(['user', 'kategori'])->findOrFail($id);

        // Cek akses: hanya siswa pemilik aspirasi yang bisa melihat
        if (Auth::user()->role === 'siswa' && $aspirasi->user_id != Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke aspirasi ini.');
        }

        return view('aspirasi.show', compact('aspirasi'));
    }

    // DETAIL ASPIRASI UNTUK ADMIN (Method baru)
    public function detailAdmin($id)
    {
        $this->checkAdmin();

        $aspirasi = Aspirasi::with(['user', 'kategori'])->findOrFail($id);
        $kategoris = Kategori::all();

        return view('admin.aspirasi.detail', compact('aspirasi', 'kategoris'));
    }

    // Admin: daftar semua aspirasi
    public function index(Request $request)
    {
        $this->checkAdmin();

        $query = Aspirasi::with(['user', 'kategori']);

        // Filter menggunakan array
        if ($request->tanggal) {
            $query->whereDate('created_at', $request->tanggal);
        }
        if ($request->bulan) {
            $query->whereMonth('created_at', $request->bulan);
        }
        if ($request->siswa_id) {
            $query->where('user_id', $request->siswa_id);
        }
        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $aspirasis = $query->orderBy('created_at', 'desc')->paginate(15);
        $kategoris = Kategori::all();
        $siswas = User::where('role', 'siswa')->get();

        return view('admin.aspirasi.index', compact('aspirasis', 'kategoris', 'siswas'));
    }

    // Admin: update status dan umpan balik
    public function updateStatus(Request $request, $id)
    {
        $this->checkAdmin();

        $request->validate([
            'status' => 'required|in:pending,proses,selesai,ditolak',
            'umpan_balik' => 'nullable|string',
            'progres' => 'nullable|integer|min:0|max:100'
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->status = $request->status;
        $aspirasi->umpan_balik = $request->umpan_balik;

        if ($request->has('progres')) {
            $aspirasi->progres = $request->progres;
        }

        $aspirasi->save();

        return redirect()->back()->with('success', 'Status aspirasi berhasil diperbarui!');
    }
}
