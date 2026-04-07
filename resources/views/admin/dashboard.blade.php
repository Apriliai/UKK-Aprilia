@extends('layouts.app')

@section('title', 'Admin Dashboard | Pengaduan Sekolah')

@section('body-class', 'main')
@section('container-class', 'container')
@section('show-brand', '0')

@section('content')
    <p class="subtitle">Halo Admin, selamat datang di panel manajemen.</p>

    <div style="display:grid; gap:1rem; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); margin-bottom:2rem;">
        <a href="{{ route('admin.aspirasi.index') }}" class="notice" style="padding:1.5rem; text-decoration:none; cursor:pointer; transition:box-shadow 0.2s;">
            <div style="font-size:2.5rem; font-weight:700; color:#6366f1; margin-bottom:0.5rem;">
                {{ App\Models\InputAspirasi::count() }}
            </div>
            <div style="font-weight:600; color:#0f172a;">Total Aspirasi</div>
        </a>

        <div class="notice" style="padding:1.5rem;">
            <div style="font-size:2.5rem; font-weight:700; color:#f59e0b; margin-bottom:0.5rem;">
                {{ App\Models\InputAspirasi::where('status', 'Menunggu')->count() }}
            </div>
            <div style="font-weight:600; color:#0f172a;">Menunggu Diproses</div>
        </div>

        <div class="notice" style="padding:1.5rem;">
            <div style="font-size:2.5rem; font-weight:700; color:#3b82f6; margin-bottom:0.5rem;">
                {{ App\Models\InputAspirasi::where('status', 'Proses')->count() }}
            </div>
            <div style="font-weight:600; color:#0f172a;">Sedang Diproses</div>
        </div>

        <div class="notice" style="padding:1.5rem;">
            <div style="font-size:2.5rem; font-weight:700; color:#10b981; margin-bottom:0.5rem;">
                {{ App\Models\InputAspirasi::where('status', 'Selesai')->count() }}
            </div>
            <div style="font-weight:600; color:#0f172a;">Selesai</div>
        </div>
    </div>

    <div style="margin-bottom:1.5rem;">
        <h2 style="margin:0 0 1rem; font-size:1.25rem; color:#111827;">Menu Manajemen Aspirasi</h2>
        <div style="display:grid; gap:1rem; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));">
            <a href="{{ route('admin.aspirasi.index') }}" class="notice" style="text-decoration:none; cursor:pointer; transition:box-shadow 0.2s; padding:1.5rem;">
                <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1rem;">
                    <div style="width:3rem; height:3rem; background:#6366f1; border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-size:1.5rem; font-weight:700;">⚙️</div>
                    <div>
                        <div style="font-weight:700; color:#111827; font-size:1.1rem;">Kelola Aspirasi</div>
                        <div style="color:#64748b; font-size:0.9rem;">Ubah status & berikan feedback</div>
                    </div>
                </div>
                <div style="color:#6366f1; font-weight:600;">→ Kelola sekarang</div>
            </a>

            <a href="{{ route('admin.aspirasi.history') }}" class="notice" style="text-decoration:none; cursor:pointer; transition:box-shadow 0.2s; padding:1.5rem;">
                <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1rem;">
                    <div style="width:3rem; height:3rem; background:#10b981; border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-size:1.5rem; font-weight:700;">📋</div>
                    <div>
                        <div style="font-weight:700; color:#111827; font-size:1.1rem;">Histori Lengkap</div>
                        <div style="color:#64748b; font-size:0.9rem;">Lihat semua aspirasi & detail</div>
                    </div>
                </div>
                <div style="color:#10b981; font-weight:600;">→ Lihat histori</div>
            </a>

            <a href="{{ route('admin.aspirasi.progress') }}" class="notice" style="text-decoration:none; cursor:pointer; transition:box-shadow 0.2s; padding:1.5rem;">
                <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1rem;">
                    <div style="width:3rem; height:3rem; background:#f59e0b; border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-size:1.5rem; font-weight:700;">📊</div>
                    <div>
                        <div style="font-weight:700; color:#111827; font-size:1.1rem;">Analisis Progres</div>
                        <div style="color:#64748b; font-size:0.9rem;">Statistik & progress aspirasi</div>
                    </div>
                </div>
                <div style="color:#f59e0b; font-weight:600;">→ Lihat analisis</div>
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="button">Keluar</button>
    </form>
@endsection
