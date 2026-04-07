@extends('layouts.app')

@section('title', 'Progres Aspirasi | Pengaduan Sekolah')

@section('body-class', 'main')
@section('container-class', 'container')
@section('show-brand', '0')

@section('content')
    <p class="subtitle">Lihat progres pengolahan aspirasi Anda secara cepat.</p>

    @if ($total === 0)
        <div class="notice">Belum ada aspirasi. Silakan kirim aspirasi agar bisa diproses.</div>
    @else
        <div style="margin-top:1rem;">
            @foreach (['Menunggu', 'Proses', 'Selesai'] as $status)
                @php
                    $count = $statusCounts[$status] ?? 0;
                    $percentage = $total ? round($count / $total * 100) : 0;
                @endphp
                <div style="margin-bottom:1rem;"><strong>{{ $status }}</strong> — {{ $count }} laporan</div>
                <div style="background:#e2e8f0; border-radius:999px; height:1rem; overflow:hidden;">
                    <div style="width:{{ $percentage }}%; background:#6366f1; height:100%;"></div>
                </div>
                <div style="color:#475569; font-size:0.95rem; margin-top:0.5rem;">{{ $percentage }}% dari total {{ $total }} aspirasi</div>
            @endforeach
        </div>
    @endif

    <p class="helper"><a href="{{ route('home') }}" class="link">Kembali ke dashboard</a></p> 
@endsection
