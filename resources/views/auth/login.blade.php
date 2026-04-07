@extends('layouts.app')

@section('title', 'Masuk | Pengaduan Sekolah')

@section('content')
    <p class="subtitle">Masuk untuk membuat atau melihat aspirasi sekolah.</p>

    @if (session('status'))
        <div class="notice">
            {{ session('status') }}
        </div>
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

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="identifier">Email</label>
            <input id="identifier" type="email" name="identifier" value="{{ old('identifier') }}" required autofocus class="form-input" placeholder="Masukkan email Anda" />
            <small style="color:#64748b; margin-top:0.5rem; display:block;">Gunakan email untuk login</small>
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" required class="form-input" />
        </div>

        <div class="form-group" style="display:flex; align-items:center; gap:0.75rem;">
            <input id="remember" type="checkbox" name="remember" />
            <label for="remember" style="font-size:0.95rem; color:#475569;">Ingat saya</label>
        </div>

        <button type="submit" class="button">Masuk</button>
    </form>

    <p class="helper">Belum punya akun? <a href="{{ route('register') }}" class="link">Daftar di sini</a>.</p>
@endsection
