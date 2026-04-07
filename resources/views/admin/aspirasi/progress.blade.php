@extends('layouts.app')

@section('title', 'Admin - Analisis Progres Aspirasi | Pengaduan Sekolah')

@section('body-class', 'main')
@section('container-class', 'container')
@section('show-brand', '0')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
        <div>
            <h1 style="margin:0; font-size:1.75rem; color:#111827;">📊 Analisis Progres Aspirasi</h1>
            <p style="margin:0.5rem 0 0; color:#64748b;">Pantau statistik dan progress penyelesaian aspirasi siswa</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="button secondary" style="padding:0.75rem 1rem;">← Kembali</a>
    </div>

    <div style="display:grid; gap:0.75rem; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); margin-bottom:1.5rem;">
    <a href="{{ route('admin.aspirasi.index') }}" class="button secondary" style="text-align:center; padding:0.75rem;">⚙️ Kelola</a>
    <a href="{{ route('admin.aspirasi.history') }}" class="button secondary" style="text-align:center; padding:0.75rem;">📋 Histori</a>
    <a href="{{ route('admin.aspirasi.progress') }}" class="button" style="text-align:center; padding:0.75rem;">📊 Progres</a>
</div>

<!-- Filter Form -->
<div class="notice" style="margin-bottom:1.5rem;">
    <strong>Filter Data</strong>
    <form method="GET" action="{{ route('admin.aspirasi.progress') }}" style="margin-top:1rem;">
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
                <a href="{{ route('admin.aspirasi.progress') }}" class="button secondary" style="padding:0.75rem;">Reset</a>
            </div>
        </div>
    </form>
</div>

<!-- Statistics -->
<div style="margin-bottom:2rem;">
    <h2 style="margin:0 0 1rem; font-size:1.25rem; color:#111827;">📈 Statistik Aspirasi</h2>
    
    <div style="display:grid; gap:1rem; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); margin-bottom:1.5rem;">
        <div class="notice">
            <strong style="font-size:1.5rem; color:#111827;">{{ $total }}</strong>
            <div style="color:#64748b; margin-top:0.5rem;">Total Aspirasi</div>
        </div>

        <div class="notice" style="border-left:4px solid #fef3c7;">
            <strong style="font-size:1.5rem; color:#92400e;">{{ $counts['Menunggu'] }}</strong>
            <div style="color:#64748b; margin-top:0.5rem;">Status Menunggu</div>
        </div>

        <div class="notice" style="border-left:4px solid #dbeafe;">
            <strong style="font-size:1.5rem; color:#1e40af;">{{ $counts['Proses'] }}</strong>
            <div style="color:#64748b; margin-top:0.5rem;">Status Proses</div>
        </div>

        <div class="notice" style="border-left:4px solid #dcfce7;">
            <strong style="font-size:1.5rem; color:#166534;">{{ $counts['Selesai'] }}</strong>
            <div style="color:#64748b; margin-top:0.5rem;">Status Selesai</div>
        </div>
    </div>

    <!-- Progress Bars -->
    @php
        $menungguWidth = $total > 0 ? round(($counts['Menunggu'] / $total) * 100, 1) : 0;
        $prosesWidth = $total > 0 ? round(($counts['Proses'] / $total) * 100, 1) : 0;
        $selesaiWidth = $total > 0 ? round(($counts['Selesai'] / $total) * 100, 1) : 0;
    @endphp

    <style>
        .progress-fill { width:0%; height:100%; display:flex; align-items:center; justify-content:flex-end; transition:width 0.35s ease; }
        .progress-menunggu { background:#fef3c7; }
        .progress-proses { background:#dbeafe; }
        .progress-selesai { background:#dcfce7; }
    </style>

    <div class="notice">
        <strong style="display:block; margin-bottom:1rem;">📊 Persentase Progres</strong>

        <div style="margin-bottom:1.5rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                <span style="font-weight:600;">Menunggu</span>
                <span style="background:#fef3c7; color:#92400e; padding:0.25rem 0.75rem; border-radius:0.5rem; font-size:0.9rem; font-weight:600;">
                    {{ $menungguWidth }}%
                </span>
            </div>
            <div style="width:100%; height:1.5rem; background:#f1f5f9; border-radius:0.25rem; overflow:hidden;">
                <div class="progress-fill progress-menunggu" data-width="{{ $menungguWidth }}"></div>
            </div>
        </div>

        <div style="margin-bottom:1.5rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                <span style="font-weight:600;">Proses</span>
                <span style="background:#dbeafe; color:#1e40af; padding:0.25rem 0.75rem; border-radius:0.5rem; font-size:0.9rem; font-weight:600;">
                    {{ $prosesWidth }}%
                </span>
            </div>
            <div style="width:100%; height:1.5rem; background:#f1f5f9; border-radius:0.25rem; overflow:hidden;">
                <div class="progress-fill progress-proses" data-width="{{ $prosesWidth }}"></div>
            </div>
        </div>

        <div style="margin-bottom:1.5rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                <span style="font-weight:600;">Selesai</span>
                <span style="background:#dcfce7; color:#166534; padding:0.25rem 0.75rem; border-radius:0.5rem; font-size:0.9rem; font-weight:600;">
                    {{ $selesaiWidth }}%
                </span>
            </div>
            <div style="width:100%; height:1.5rem; background:#f1f5f9; border-radius:0.25rem; overflow:hidden;">
                <div class="progress-fill progress-selesai" data-width="{{ $selesaiWidth }}"></div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.progress-fill').forEach(function(el) {
            el.style.width = el.dataset.width + '%';
        });
    </script>
</div>

@if ($total === 0)
    <div class="notice">Tidak ada data untuk ditampilkan dengan filter yang dipilih.</div>
@else
    <div style="background:#f8fafc; padding:1rem; border-radius:0.5rem; margin-bottom:1.5rem;">
        <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.5rem;">
            <span style="font-size:1.2rem;">📊</span>
            <strong>Analisis Progres:</strong>
        </div>
        <ul style="margin:0; padding-left:1.5rem; color:#64748b;">
            <li>Lihat statistik keseluruhan dan persentase penyelesaian aspirasi</li>
            <li>Gunakan filter untuk menganalisis data dalam periode tertentu</li>
            <li>Progress bar menunjukkan distribusi status aspirasi</li>
        </ul>
    </div>
@endif


@endsection
