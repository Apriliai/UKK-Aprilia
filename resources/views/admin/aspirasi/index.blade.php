@extends('layouts.app')

@section('title', 'Admin - Kelola Aspirasi | Pengaduan Sekolah')

@section('body-class', 'main')
@section('container-class', 'container')
@section('show-brand', '0')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
        <div>
            <h1 style="margin:0; font-size:1.75rem; color:#111827;">⚙️ Kelola Aspirasi</h1>
            <p style="margin:0.5rem 0 0; color:#64748b;">Ubah status aspirasi dan berikan feedback kepada siswa</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="button secondary" style="padding:0.75rem 1rem;">← Kembali</a>
    </div>

    <div style="display:grid; gap:0.75rem; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); margin-bottom:1.5rem;">
        <a href="{{ route('admin.aspirasi.index') }}" class="button" style="text-align:center; padding:0.75rem;">⚙️ Kelola</a>
        <a href="{{ route('admin.aspirasi.history') }}" class="button secondary" style="text-align:center; padding:0.75rem;">📋 Histori</a>
        <a href="{{ route('admin.aspirasi.progress') }}" class="button secondary" style="text-align:center; padding:0.75rem;">📊 Progres</a>
    </div>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    <!-- Filter Form -->
    <div class="notice" style="margin-bottom:1.5rem;">
        <strong>Filter Data</strong>
        <form method="GET" action="{{ route('admin.aspirasi.index') }}" style="margin-top:1rem;">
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
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-input">
                        <option value="">-- Semua Status --</option>
                        <option value="Menunggu" {{ request('status') === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Proses" {{ request('status') === 'Proses' ? 'selected' : '' }}>Proses</option>
                        <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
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
                    <a href="{{ route('admin.aspirasi.index') }}" class="button secondary" style="padding:0.75rem;">Reset</a>
                </div>
            </div>
        </form>
    </div>

    @if ($aspirasi->isEmpty())
        <div class="notice">Belum ada aspirasi untuk dikelola.</div>
    @else
        <div style="background:#f8fafc; padding:1rem; border-radius:0.5rem; margin-bottom:1.5rem;">
            <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.5rem;">
                <span style="font-size:1.2rem;">💡</span>
                <strong>Tips Penggunaan:</strong>
            </div>
            <ul style="margin:0; padding-left:1.5rem; color:#64748b;">
                <li>Klik tombol <strong>"Beri Feedback"</strong> untuk mengubah status aspirasi dan memberikan feedback</li>
                <li>Gunakan filter untuk mencari aspirasi tertentu dengan cepat</li>
                <li>Status dapat diubah dari "Menunggu" → "Proses" → "Selesai"</li>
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
                        <th style="padding:1rem 0.5rem;">Status</th>
                        <th style="padding:1rem 0.5rem;">Aksi</th>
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
                            <td style="padding:0.75rem 0.5rem;">
                                <span style="display:inline-block; padding:0.25rem 0.75rem; border-radius:0.5rem; font-size:0.85rem; font-weight:600;
                                    @if($item->status === 'Menunggu') background:#fef3c7; color:#92400e;
                                    @elseif($item->status === 'Proses') background:#dbeafe; color:#1e40af;
                                    @else background:#dcfce7; color:#166534;
                                    @endif
                                ">{{ $item->status }}</span>
                            </td>
                            <td style="padding:0.75rem 0.5rem;">
                                <div style="display:flex; gap:0.5rem;">
                                    <a href="{{ route('admin.aspirasi.edit', $item) }}" class="button secondary" style="padding:0.5rem 0.75rem; font-size:0.9rem;">Beri Feedback</a>
                                </div>
                            </td>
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

