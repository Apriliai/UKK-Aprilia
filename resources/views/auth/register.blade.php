@extends('layouts.app')

@section('title', 'Daftar | Pengaduan Sekolah')

@section('content')
    <p class="subtitle">Buat akun baru untuk mulai melaporkan aspirasi dan keluhan sekolah.</p>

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

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-input" />
        </div>

        <div class="form-group">
            <label class="form-label" for="nis">NIS</label>
            <input id="nis" type="number" name="nis" value="{{ old('nis') }}" required class="form-input" />
        </div>

        <div class="form-group">
            <label class="form-label" for="kelas">Kelas</label>
            <input id="kelas" type="text" name="kelas" value="{{ old('kelas') }}" required class="form-input" />
        </div>

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-input" />
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" required class="form-input" />
        </div>

        <div class="form-group">
            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="form-input" />
        </div>

        <button type="submit" class="button">Daftar</button>
    </form>

    <p class="helper">Sudah punya akun? <a href="{{ route('login') }}" class="link">Masuk di sini</a>.</p>
@endsection
