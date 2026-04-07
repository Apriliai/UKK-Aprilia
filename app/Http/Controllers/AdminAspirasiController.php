<?php

namespace App\Http\Controllers;

use App\Models\InputAspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AdminAspirasiController extends Controller
{
    /**
     * Menampilkan data aspirasi beserta filter.
     */
    public function index(Request $request)
    {
        $query = InputAspirasi::with('siswa', 'kategori');

        // Filter berdasarkan tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter berdasarkan siswa (NIS atau nama)
        if ($request->filled('student')) {
            $student = $request->student;
            $query->whereHas('siswa', function ($q) use ($student) {
                $q->where('nis', 'like', "%$student%")
                  ->orWhere('name', 'like', "%$student%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $aspirasi = $query->latest()->paginate(15);
        $kategoris = Kategori::all();

        return view('admin.aspirasi.index', compact('aspirasi', 'kategoris'));
    }

    /**
     * Menampilkan riwayat aspirasi.
     */
    public function history(Request $request)
    {
        $query = InputAspirasi::with('siswa', 'kategori');

        // Filter tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter siswa
        if ($request->filled('student')) {
            $student = $request->student;
            $query->whereHas('siswa', function ($q) use ($student) {
                $q->where('nis', 'like', "%$student%")
                  ->orWhere('name', 'like', "%$student%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $aspirasi = $query->latest()->paginate(20);
        $kategoris = Kategori::all();

        return view('admin.aspirasi.history', compact('aspirasi', 'kategoris'));
    }

    /**
     * Menampilkan progres berdasarkan status aspirasi.
     */
    public function progress(Request $request)
    {
        $query = InputAspirasi::with('siswa', 'kategori');

        // Filter tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter siswa
        if ($request->filled('student')) {
            $student = $request->student;
            $query->whereHas('siswa', function ($q) use ($student) {
                $q->where('nis', 'like', "%$student%")
                  ->orWhere('name', 'like', "%$student%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $allAspirasi = $query->get();
        
        // Hitung jumlah berdasarkan status
        $counts = [
            'Menunggu' => $allAspirasi->where('status', 'Menunggu')->count(),
            'Proses' => $allAspirasi->where('status', 'Proses')->count(),
            'Selesai' => $allAspirasi->where('status', 'Selesai')->count(),
        ];

        $total = $counts['Menunggu'] + $counts['Proses'] + $counts['Selesai'];

        $kategoris = Kategori::all();

        return view('admin.aspirasi.progress', compact('counts', 'total', 'kategoris'));
    }

    /**
     * Menampilkan form edit aspirasi.
     */
    public function edit(InputAspirasi $aspirasi)
    {
        return view('admin.aspirasi.edit', compact('aspirasi'));
    }

    /**
     * Mengupdate status dan feedback aspirasi.
     */
    public function update(Request $request, InputAspirasi $aspirasi)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu,Proses,Selesai'],
            'feedback' => ['required', 'string', 'max:1000'],
        ]);

        $aspirasi->update($validated);

        return redirect()->route('admin.aspirasi.index')
            ->with('status', 'Aspirasi berhasil diperbarui.');
    }

    /**
     * Menghapus data aspirasi.
     */
    public function destroy(InputAspirasi $aspirasi)
    {
        $aspirasi->delete();

        return redirect()->route('admin.aspirasi.index')
            ->with('status', 'Aspirasi berhasil dihapus.');
    }
}