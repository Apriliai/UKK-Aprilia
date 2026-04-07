@extends('layouts.app')

@section('title', 'Dashboard | Pengaduan Sekolah')

@section('content')
    <p class="subtitle">Haloo {{ auth()->user()->name }}, Selamat Datang di ruang siswa.</p>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    <div class="form-group" style="margin-bottom:1.5rem;">
        <div style="display:grid; gap:1rem; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr));">
            <a href="{{ route('aspirasi.create') }}" class="button secondary" style="text-align:center; padding:1rem;">Input aspirasi</a>
            <a href="{{ route('aspirasi.status') }}" class="button secondary" style="text-align:center; padding:1rem;">Lihat status</a>
            <a href="{{ route('aspirasi.history') }}" class="button secondary" style="text-align:center; padding:1rem;">Lihat histori</a>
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
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($aspirasi as $item)
                            <tr style="border-bottom:1px solid #e2e8f0;">
                                <td style="padding:0.75rem 0">{{ $item->kategori->ket_kategori ?? 'Tidak dikenal' }}</td>
                                <td style="padding:0.75rem 0">{{ $item->lokasi }}</td>
                                <td style="padding:0.75rem 0">{{ $item->status }}</td>
                                <td style="padding:0.75rem 0">{{ $item->created_at->format('d M Y') }}</td>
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
