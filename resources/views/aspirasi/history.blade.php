@extends('layouts.app')

@section('title', 'Histori Aspirasi | Pengaduan Sekolah')

@section('body-class', 'main')
@section('container-class', 'container')
@section('show-brand', '0')

@section('content')
    <p class="subtitle">Riwayat lengkap aspirasi Anda dari waktu ke waktu.</p>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div class="errors">
            <strong>Pemberitahuan:</strong> {{ session('error') }}
        </div>
    @endif

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; gap:1rem; flex-wrap:wrap;">
        <div>
            <h1 style="margin:0; font-size:1.5rem; color:#111827;">📜 Histori Aspirasi</h1>
            <p style="margin:0.5rem 0 0; color:#64748b;">Lihat detail semua aspirasi yang pernah Anda kirim.</p>
        </div>
        <a href="{{ route('home') }}" class="button secondary" style="padding:0.75rem 1rem; white-space:nowrap;">← Kembali ke dashboard</a>
    </div>

    @if ($aspirasi->isEmpty())
        <div class="notice">Belum ada histori aspirasi. Silakan ajukan aspirasi terlebih dahulu.</div>
    @else
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:0.95rem;">
                <thead>
                    <tr style="text-align:left; border-bottom:2px solid #cbd5e1;">
                        <th style="padding:0.75rem 0.5rem;">Kategori</th>
                        <th style="padding:0.75rem 0.5rem;">Lokasi</th>
                        <th style="padding:0.75rem 0.5rem;">Foto</th>
                        <th style="padding:0.75rem 0.5rem;">Keterangan</th>
                        <th style="padding:0.75rem 0.5rem;">Status</th>
                        <th style="padding:0.75rem 0.5rem;">Tanggal</th>
                        <th style="padding:0.75rem 0.5rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aspirasi as $item)
                        <tr style="border-bottom:1px solid #e2e8f0;">
                            <td style="padding:0.75rem 0.5rem;">{{ $item->kategori->ket_kategori ?? '-' }}</td>
                            <td style="padding:0.75rem 0.5rem;">{{ $item->lokasi }}</td>
                            <td style="padding:0.75rem 0.5rem;">
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto aspirasi" style="max-width:120px; border-radius:0.5rem;" />
                                @else
                                    -
                                @endif
                            </td>
                            <td style="padding:0.75rem 0.5rem; font-size:0.9rem;">{{ Str::limit($item->ket, 60) }}</td>
                            <td style="padding:0.75rem 0.5rem;">{{ $item->status }}</td>
                            <td style="padding:0.75rem 0.5rem; white-space:nowrap;">{{ $item->created_at->format('d M Y') }}</td>
                            <td style="padding:0.75rem 0.5rem;">
                                <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                                    @if(!in_array($item->status, ['Proses', 'Selesai']))
                                        <a href="{{ route('aspirasi.edit', $item) }}" class="button secondary" style="padding:0.4rem 0.75rem; font-size:0.85rem;">Edit</a>
                                        <form method="POST" action="{{ route('aspirasi.destroy', $item) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus aspirasi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button secondary" style="padding:0.4rem 0.75rem; font-size:0.85rem; background:#fee2e2; color:#991b1b;">Hapus</button>
                                        </form>
                                    @else
                                        <span style="color:#64748b; font-size:0.85rem; font-style:italic;">Tidak bisa diubah</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
