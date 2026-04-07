<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\InputAspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AspirasiController extends Controller
{
    /**
     * Menampilkan dashboard siswa.
     */
    public function dashboard()
    {
        $user = auth()->user();

        // Ambil 5 aspirasi terbaru
        $aspirasi = InputAspirasi::with('kategori')
            ->where('nis', $user->nis)
            ->latest()
            ->limit(5)
            ->get();

        // Hitung jumlah berdasarkan status
        $counts = InputAspirasi::where('nis', $user->nis)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('aspirasi.dashboard', compact('aspirasi', 'counts'));
    }

    /**
     * Menampilkan form tambah aspirasi.
     */
    public function create()
    {
        return view('aspirasi.create', [
            'categories' => Kategori::all(),
        ]);
    }

    /**
     * Menyimpan data aspirasi.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'lokasi' => ['required', 'string', 'max:255'],
            'ket' => ['required', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        $fotoPath = null;

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('aspirasi', 'public');
        }

        InputAspirasi::create([
            'nis' => auth()->user()->nis,
            'id_kategori' => $validated['id_kategori'],
            'lokasi' => $validated['lokasi'],
            'ket' => $validated['ket'],
            'foto' => $fotoPath,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('aspirasi.history')->with('status', 'Aspirasi berhasil dikirim.');
    }

    /**
     * Menampilkan riwayat aspirasi siswa.
     */
    public function history()
    {
        $aspirasi = InputAspirasi::with('kategori')
            ->where('nis', auth()->user()->nis)
            ->latest()
            ->get();

        return view('aspirasi.history', compact('aspirasi'));
    }

    /**
     * Menampilkan status aspirasi.
     */
    public function status()
    {
        $aspirasi = InputAspirasi::with('kategori')
            ->where('nis', auth()->user()->nis)
            ->latest()
            ->get();

        return view('aspirasi.status', compact('aspirasi'));
    }

    /**
     * Menampilkan feedback dari admin.
     */
    public function feedback()
    {
        $aspirasi = InputAspirasi::with('kategori')
            ->where('nis', auth()->user()->nis)
            ->whereNotNull('feedback')
            ->latest()
            ->get();

        return view('aspirasi.feedback', compact('aspirasi'));
    }

    /**
     * Menampilkan progres aspirasi.
     */
    public function progress()
    {
        $total = InputAspirasi::where('nis', auth()->user()->nis)->count();

        $statusCounts = InputAspirasi::where('nis', auth()->user()->nis)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('aspirasi.progress', compact('total', 'statusCounts'));
    }

    /**
     * Menampilkan form edit aspirasi.
     */
    public function edit(InputAspirasi $aspirasi)
    {
        // Cek kepemilikan
        if ($aspirasi->nis !== auth()->user()->nis) {
            abort(403, 'Anda tidak diizinkan mengakses aspirasi ini.');
        }

        // Cek status
        if (in_array($aspirasi->status, ['Proses', 'Selesai'])) {
            return redirect()->route('aspirasi.history')->with('error', 'Aspirasi yang sudah diproses admin tidak dapat diedit.');
        }

        return view('aspirasi.edit', [
            'aspirasi' => $aspirasi,
            'categories' => Kategori::all(),
        ]);
    }

    /**
     * Mengupdate data aspirasi.
     */
    public function update(Request $request, InputAspirasi $aspirasi)
    {
        // Cek kepemilikan
        if ($aspirasi->nis !== auth()->user()->nis) {
            abort(403, 'Anda tidak diizinkan mengubah aspirasi ini.');
        }

        // Cek status
        if (in_array($aspirasi->status, ['Proses', 'Selesai'])) {
            return redirect()->route('aspirasi.history')->with('error', 'Aspirasi yang sudah diproses admin tidak dapat diedit.');
        }

        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'lokasi' => ['required', 'string', 'max:255'],
            'ket' => ['required', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        // Update foto jika ada
        if ($request->hasFile('foto')) {
            if ($aspirasi->foto) {
                Storage::disk('public')->delete($aspirasi->foto);
            }
            $validated['foto'] = $request->file('foto')->store('aspirasi', 'public');
        }

        $aspirasi->update($validated);

        return redirect()->route('aspirasi.history')->with('status', 'Aspirasi berhasil diperbarui.');
    }

    /**
     * Menghapus aspirasi.
     */
    public function destroy(InputAspirasi $aspirasi)
    {
        // Cek kepemilikan
        if ($aspirasi->nis !== auth()->user()->nis) {
            abort(403, 'Anda tidak diizinkan menghapus aspirasi ini.');
        }

        // Cek status
        if (in_array($aspirasi->status, ['Proses', 'Selesai'])) {
            return redirect()->route('aspirasi.history')->with('error', 'Aspirasi yang sudah diproses admin tidak dapat dihapus.');
        }

        $aspirasi->delete();

        return redirect()->route('aspirasi.history')->with('status', 'Aspirasi berhasil dihapus.');
    }
}