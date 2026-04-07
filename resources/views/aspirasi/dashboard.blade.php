@extends('layouts.app')

@section('title', 'Dashboard Aspirasi | Pengaduan Sekolah')

@section('body-class', 'main')
@section('container-class', 'container')
@section('show-brand', '0')

@section('content')
    <p class="subtitle">Halo {{ auth()->user()->name }}, selamat datang di ruang siswa.</p>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div class="errors">
            <strong>Pemberitahuan:</strong> {{ session('error') }}
        </div>
    @endif

    <div class="form-group" style="margin-bottom:1.5rem;">
        <div style="display:grid; gap:1rem; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr));">
            <a href="{{ route('aspirasi.create') }}" class="button secondary" style="text-align:center; padding:1rem;">Input aspirasi</a>
            <a href="{{ route('aspirasi.status') }}" class="button secondary" style="text-align:center; padding:1rem;">Lihat status</a>
            <a href="{{ route('aspirasi.feedback') }}" class="button secondary" style="text-align:center; padding:1rem;">Lihat umpan balik</a>
            <a href="{{ route('aspirasi.progress') }}" class="button secondary" style="text-align:center; padding:1rem;">Lihat progres</a>
        </div>
    </div>

    <div class="notice">
        <strong>Ringkasan Aspirasi</strong>
        <div style="margin-top:0.75rem; display:grid; gap:0.75rem;">
            <div>Status Menunggu: {{ $counts['Menunggu'] ?? 0 }}</div>
            <div>Status Proses: {{ $counts['Proses'] ?? 0 }}</div>
            <div>Status Selesai: {{ $counts['Selesai'] ?? 0 }}</div>
        </div>
    </div>

    <div style="margin-top:1.5rem;">
        <h2 style="margin:0 0 0.75rem; font-size:1.25rem; color:#111827;">Laporan Terakhir</h2>
        
        <div style="background:#f8fafc; padding:1rem; border-radius:0.5rem; margin-bottom:1rem;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.5rem;">
                    <span style="font-size:1.2rem;">ℹ️</span>
                    <strong>Informasi:</strong>
                </div>
                <a href="{{ route('aspirasi.history') }}" class="button secondary" style="padding:0.75rem 1rem; white-space:nowrap;">Lihat histori lengkap</a>
            </div>
            <ul style="margin:0; padding-left:1.5rem; color:#64748b;">
                <li>Aspirasi dengan status "Proses" atau "Selesai" sudah diproses admin dan tidak dapat diedit/hapus</li>
                <li>Hanya aspirasi dengan status "Menunggu" yang masih bisa diubah</li>
            </ul>
        </div>
        
        @if ($aspirasi->isEmpty())
            <div class="notice">Belum ada aspirasi. Silakan ajukan melalui tombol "Input aspirasi".</div>
        @else
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="text-align:left; border-bottom:1px solid #cbd5e1;">
                            <th style="padding:0.75rem 0">Kategori</th>
                            <th style="padding:0.75rem 0">Lokasi</th>
                            <th style="padding:0.75rem 0">Status</th>
                            <th style="padding:0.75rem 0">Tanggal</th>
                            <th style="padding:0.75rem 0">Foto</th>
                            <th style="padding:0.75rem 0">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($aspirasi as $item)
                            <tr style="border-bottom:1px solid #e2e8f0;">
                                <td style="padding:0.75rem 0">{{ $item->kategori->ket_kategori ?? 'Tidak dikenal' }}</td>
                                <td style="padding:0.75rem 0">{{ $item->lokasi }}</td>
                                <td style="padding:0.75rem 0">{{ $item->status }}</td>
                                <td style="padding:0.75rem 0">{{ $item->created_at->format('d M Y') }}</td>
                                <td style="padding:0.75rem 0">
                                    @if($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Aspirasi" style="max-width:100px; max-height:100px; object-fit:cover; border-radius:0.25rem;">
                                    @else
                                        <span style="color:#64748b;">Tidak ada foto</span>
                                    @endif
                                </td>
                                <td style="padding:0.75rem 0">
                                    <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                                        @if(!in_array($item->status, ['Proses', 'Selesai']))
                                            <a href="{{ route('aspirasi.edit', $item) }}" class="button secondary" style="padding:0.4rem 0.75rem; font-size:0.85rem;">Edit</a>
                                            <form method="POST" action="{{ route('aspirasi.destroy', $item) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus aspirasi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="button secondary" style="padding:0.4rem 0.75rem; font-size:0.85rem; background:#fee2e2; color:#991b1b;">Hapus</button>
                                            </form>
                                        @else
                                            <span style="color:#64748b; font-size:0.85rem; font-style:italic;">Terkunci</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <form method="POST" action="{{ route('logout') }}" style="margin-top:1.5rem;">
        @csrf
        <button type="submit" class="button">Keluar</button>
    </form>
@endsection