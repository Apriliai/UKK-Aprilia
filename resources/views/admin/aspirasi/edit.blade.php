@extends('layouts.app')

@section('title', 'Feedback Aspirasi | Pengaduan Sekolah')

@section('content')
    {{-- Judul halaman --}}
    <h2 style="margin:0 0 1rem; font-size:1.5rem; color:#111827;">Beri Feedback</h2>

    {{-- Menampilkan error validasi jika ada --}}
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

    {{-- Detail data siswa --}}
    <div class="notice" style="margin-bottom:1.5rem;">
        <strong>Detail Siswa</strong>
        <div style="margin-top:0.75rem; display:grid; gap:0.5rem;">
            <div>NIS: {{ $aspirasi->siswa->nis }}</div>
            <div>Nama: {{ $aspirasi->siswa->name }}</div>
            <div>Kelas: {{ $aspirasi->siswa->kelas }}</div>
            <div>Email: {{ $aspirasi->siswa->email }}</div>
        </div>
    </div>

    {{-- Detail aspirasi --}}
    <div class="notice" style="margin-bottom:1.5rem;">
        <strong>Detail Aspirasi</strong>
        <div style="margin-top:0.75rem; display:grid; gap:0.5rem;">
            <div>Kategori: {{ $aspirasi->kategori->ket_kategori ?? '-' }}</div>
            <div>Lokasi: {{ $aspirasi->lokasi }}</div>
            <div>Keterangan: {{ $aspirasi->ket }}</div>
            <div>Tanggal: {{ $aspirasi->created_at->format('d M Y H:i') }}</div>
        </div>
    </div>

    {{-- Form update feedback aspirasi --}}
    <form method="POST" action="{{ route('admin.aspirasi.update', $aspirasi) }}">
        @csrf
        @method('PUT')

        {{-- Pilihan status aspirasi --}}
        <div class="form-group">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-input" required>
                <option value="Menunggu" {{ $aspirasi->status === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="Proses" {{ $aspirasi->status === 'Proses' ? 'selected' : '' }}>Proses</option>
                <option value="Selesai" {{ $aspirasi->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        {{-- Kolom feedback --}}
        <div class="form-group">
            <label class="form-label" for="feedback">Umpan Balik</label>
            <textarea id="feedback" name="feedback" rows="6" class="form-input" required>{{ old('feedback', $aspirasi->feedback) }}</textarea>
        </div>

        {{-- Tombol aksi --}}
        <div style="display:flex; gap:1rem;">
            <button type="submit" class="button">Simpan Perubahan</button>
            <a href="{{ route('admin.aspirasi.index') }}" class="button secondary">Batal</a>
        </div>
    </form>
@endsection