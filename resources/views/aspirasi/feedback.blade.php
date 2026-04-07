@extends('layouts.app')

@section('title', 'Umpan Balik Aspirasi | Pengaduan Sekolah')

@section('body-class', 'main')
@section('container-class', 'container')
@section('show-brand', '0')

@section('content')
    <p class="subtitle">Lihat umpan balik dari pengelola untuk aspirasi Anda.</p>

    @if ($aspirasi->isEmpty())
        <div class="notice">Belum ada umpan balik yang tersedia untuk aspirasi Anda.</div>
    @else
        <div style="margin-top:1rem;">
            @foreach ($aspirasi as $item)
                <div class="notice" style="padding:1rem; margin-bottom:1rem;">
                    <div style="font-weight:700; margin-bottom:0.5rem;">{{ $item->kategori->ket_kategori ?? 'Kategori tidak dikenal' }} - {{ $item->status }}</div>
                    <div style="margin-bottom:0.75rem;">Lokasi: {{ $item->lokasi }}</div>
                    <div style="margin-bottom:0.75rem;">Umpan balik:</div>
                    <div style="color:#0f172a; background:#f8fafc; padding:0.75rem; border-radius:0.75rem;">{{ $item->feedback }}</div>
                </div>
            @endforeach
        </div>
    @endif

    <p class="helper"><a href="{{ route('home') }}" class="link">Kembali ke dashboard</a></p>
@endsection
