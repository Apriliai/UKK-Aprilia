@extends('layouts.app')

{{-- Template untuk halaman histori lengkap aspirasi di panel admin --}}
@section('title', 'Admin - Histori Aspirasi | Pengaduan Sekolah')

@section('body-class', 'main')
@section('container-class', 'container')
@section('show-brand', '0')

@section('content')
{{ -- Halaman ini menampilkan histori lengkap semua aspirasi yang pernah diajukan oleh siswa, dengan informasi detail seperti nama siswa, kategori, lokasi, keterangan, status, umpan balik, dan tanggal --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
        <div>
            <h1 style="margin:0; font-size:1.75rem; color:#111827;">📋 Histori Lengkap Aspirasi</h1>
            <p style="margin:0.5rem 0 0; color:#64748b;">Lihat semua detail aspirasi siswa dengan informasi lengkap</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="button secondary" style="padding:0.75rem 1rem;">← Kembali</a>
    </div>

{{-- Navigasi tab untuk berpindah antara halaman kelola, histori, dan progres aspirasi --}}
    <div style="display:grid; gap:0.75rem; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); margin-bottom:1.5rem;">
        <a href="{{ route('admin.aspirasi.index') }}" class="button secondary" style="text-align:center; padding:0.75rem;">⚙️ Kelola</a>
        <a href="{{ route('admin.aspirasi.history') }}" class="button" style="text-align:center; padding:0.75rem;">📋 Histori</a>
        <a href="{{ route('admin.aspirasi.progress') }}" class="button secondary" style="text-align:center; padding:0.75rem;">📊 Progres</a>
    </div>

    <!-- Filter Form -->
    <div class="notice" style="margin-bottom:1.5rem;">
        <strong>Filter Data</strong>
        <form method="GET" action="{{ route('admin.aspirasi.history') }}" style="margin-top:1rem;">
            <div style="display:grid; gap:1rem; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));">
                <div class="form-group" style="margin:0;">
                    <label class="form-label" for="student">Nama/NIS Siswa</label>
                    <input id="student" type="text" name="student" value="{{ request('student') }}" placeholder="Cari nama atau NIS..." class="form-input" />
                </div>

                <div class="form-group" style="margin:0;">
                    <label class="form-label" for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" class="form-input">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->ket_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin:0;">
                    <label class="form-label" for="start_date">Tanggal Mulai</label>
                    <input id="start_date" type="date" name="start_date" value="{{ request('start_date') }}" class="form-input" />
                </div>

                <div class="form-group" style="margin:0;">
                    <label class="form-label" for="end_date">Tanggal Akhir</label>
                    <input id="end_date" type="date" name="end_date" value="{{ request('end_date') }}" class="form-input" />
                </div>

                <div style="display:flex; gap:0.5rem; align-items:flex-end;">
                    <button type="submit" class="button" style="flex:1;">Cari</button>
                    <a href="{{ route('admin.aspirasi.history') }}" class="button secondary" style="padding:0.75rem;">Reset</a>
                </div>
            </div>
        </form>
    </div>

    @if ($aspirasi->isEmpty())
        <div class="notice">Belum ada histori aspirasi untuk ditampilkan.</div>
    @else
        <div style="background:#f8fafc; padding:1rem; border-radius:0.5rem; margin-bottom:1.5rem;">
            <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.5rem;">
                <span style="font-size:1.2rem;">📋</span>
                <strong>Informasi:</strong>
            </div>
            <ul style="margin:0; padding-left:1.5rem; color:#64748b;">
                <li>Halaman ini menampilkan semua detail aspirasi siswa secara lengkap</li>
                <li>Gunakan filter untuk mencari aspirasi berdasarkan siswa, kategori, atau tanggal</li>
            </ul>
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:0.95rem;">
                <thead>
                    <tr style="text-align:left; border-bottom:2px solid #cbd5e1;">
                        <th style="padding:1rem 0.5rem;">NIS</th>
                        <th style="padding:1rem 0.5rem;">Nama</th>
                        <th style="padding:1rem 0.5rem;">Kelas</th>
                        <th style="padding:1rem 0.5rem;">Kategori</th>
                        <th style="padding:1rem 0.5rem;">Lokasi</th>
                        <th style="padding:1rem 0.5rem;">Foto</th>
                        <th style="padding:1rem 0.5rem;">Keterangan</th>
                        <th style="padding:1rem 0.5rem;">Status</th>
                        <th style="padding:1rem 0.5rem;">Umpan Balik</th>
                        <th style="padding:1rem 0.5rem;">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aspirasi as $item)
                        <tr style="border-bottom:1px solid #e2e8f0;">
                            <td style="padding:0.75rem 0.5rem;">{{ $item->siswa->nis }}</td>
                            <td style="padding:0.75rem 0.5rem;">{{ $item->siswa->name }}</td>
                            <td style="padding:0.75rem 0.5rem;">{{ $item->siswa->kelas }}</td>
                            <td style="padding:0.75rem 0.5rem;">{{ $item->kategori->ket_kategori ?? '-' }}</td>
                            <td style="padding:0.75rem 0.5rem;">{{ $item->lokasi }}</td>
                                <td style="padding:0.75rem 0.5rem;">
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto aspirasi" style="max-width:120px; border-radius:0.5rem;" />
                                    @else
                                        -
                                    @endif
                            <td style="padding:0.75rem 0.5rem; font-size:0.9rem;">{{ Str::limit($item->ket, 50) }}</td>
                            <td style="padding:0.75rem 0.5rem;">
                                <span class="status-chip status-{{ Str::lower($item->status) }}">{{ $item->status }}</span>
                            </td>
                            <td style="padding:0.75rem 0.5rem; font-size:0.9rem;">{{ Str::limit($item->feedback ?? '-', 40) }}</td>
                            <td style="padding:0.75rem 0.5rem; white-space:nowrap;">{{ $item->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:1.5rem;">
            {{ $aspirasi->links() }}
        </div>
    @endif
@endsection
