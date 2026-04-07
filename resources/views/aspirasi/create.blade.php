@extends('layouts.app')

@section('title', 'Input Aspirasi | Pengaduan Sekolah')

@section('body-class', 'main')
@section('container-class', 'container')
@section('show-brand', '0')

@section('content')
    <p class="subtitle">Laporkan aspirasi atau keluhan sekolah Anda dengan jelas.</p>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="errors">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 0.75rem 0 0; padding-left: 1.25rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('aspirasi.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label class="form-label" for="id_kategori">Kategori</label>
            <select id="id_kategori" name="id_kategori" class="form-input" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id_kategori }}" {{ old('id_kategori') == $category->id_kategori ? 'selected' : '' }}>{{ $category->ket_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label" for="lokasi">Lokasi</label>
            <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi') }}" required class="form-input" />
        </div>

        <div class="form-group">
            <label class="form-label" for="ket">Keterangan</label>
            <textarea id="ket" name="ket" rows="5" class="form-input">{{ old('ket') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="foto">Foto Pendukung (opsional)</label>
            <input id="foto" type="file" name="foto" accept="image/*" class="form-input" />
            <p style="margin:0.5rem 0 0; color:#64748b; font-size:0.9rem;">Unggah foto bukti atau lokasi terkait aspirasi Anda.</p>
        </div>

        <button type="submit" class="button">Kirim Aspirasi</button>
    </form>

    <p class="helper"><a href="{{ route('home') }}" class="link">Kembali ke dashboard</a></p>
@endsection
