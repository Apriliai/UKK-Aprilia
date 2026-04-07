@extends('layouts.app')

@section('title', 'Status Aspirasi | Pengaduan Sekolah')

@section('body-class', 'main')
@section('container-class', 'container')
@section('show-brand', '0')

@section('content')
    <p class="subtitle">Pantau status masing-masing aspirasi Anda.</p>

    @if ($aspirasi->isEmpty())
        <div class="notice">Belum ada aspirasi untuk ditampilkan. Silakan ajukan aspirasi terlebih dulu.</div>
    @else
        <div style="margin-top:1rem;">
            @foreach ($aspirasi as $item)
                <div class="notice" style="padding:1rem 1rem 0.75rem; margin-bottom:1rem;">
                    <div style="font-weight:700; margin-bottom:0.5rem;">{{ $item->kategori->ket_kategori ?? 'Kategori tidak dikenal' }} - {{ $item->status }}</div>
                    <div style="margin-bottom:0.5rem;">Lokasi: {{ $item->lokasi }}</div>
                    <div style="margin-bottom:0.5rem;">Tanggal: {{ $item->created_at->format('d M Y') }}</div>
                    <div style="color:#475569;">{{ strlen($item->ket) > 120 ? substr($item->ket, 0, 120) . '...' : $item->ket }}</div>
                </div>
            @endforeach
        </div>
    @endif

    <p class="helper"><a href="{{ route('home') }}" class="link">Kembali ke dashboard</a></p>
@endsection
