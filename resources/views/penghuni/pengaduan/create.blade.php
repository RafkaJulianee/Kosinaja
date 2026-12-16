@extends('layouts.penghuni')
@section('title', 'Buat Pengaduan Baru - Kosin Aja')
@section('active_menu', 'pengaduan')

@section('content')
    <x-penghuni.topbar title="Buat Pengaduan Baru" breadcrumb="Portal Penghuni / Pengaduan / Buat">
        <a href="{{ route('penghuni.pengaduan') }}" style="padding:8px 14px;border-radius:10px;border:1px solid #e2e8f0;background:#fff;color:#334155;font-size:12.5px;font-weight:600;text-decoration:none;">
            &larr; Kembali
        </a>
    </x-penghuni.topbar>

    <main class="content">
        <div style="max-width:680px;background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:24px;">
            @if ($errors->any())
                <div style="margin-bottom:16px;padding:12px 14px;border-radius:10px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;font-size:12.5px;">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($kontrakAktif->isEmpty())
                <div style="padding:16px;border-radius:12px;background:#fffbeb;border:1px solid #fde68a;color:#92400e;font-size:13px;">
                    Anda belum memiliki kontrak sewa aktif sehingga belum dapat mengirim pengaduan.
                </div>
            @else
                <form action="{{ route('penghuni.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div style="margin-bottom:16px;">
                        <label for="id_kontrak" style="display:block;font-size:12.5px;font-weight:700;color:#0f172a;margin-bottom:6px;">Kamar / Kontrak Sewa *</label>
                        <select id="id_kontrak" name="id_kontrak" required style="width:100%;padding:10px 14px;border-radius:10px;border:1px solid #cbd5e1;font-size:13px;background:#fff;">
                            @foreach ($kontrakAktif as $k)
                                <option value="{{ $k->id_kontrak }}" @selected(old('id_kontrak', $kontrakAktif->first()->id_kontrak) == $k->id_kontrak)>
                                    {{ $k->booking->kamar->nama_kamar ?? 'Kamar' }} &mdash; {{ $k->booking->kamar->kos->nama_kos ?? 'Kos' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom:16px;">
                        <label for="judul" style="display:block;font-size:12.5px;font-weight:700;color:#0f172a;margin-bottom:6px;">Judul Pengaduan *</label>
                        <input id="judul" name="judul" type="text" value="{{ old('judul') }}" required placeholder="Contoh: AC kamar kurang dingin" style="width:100%;padding:10px 14px;border-radius:10px;border:1px solid #cbd5e1;font-size:13px;">
                    </div>

                    <div style="margin-bottom:16px;">
                        <label for="deskripsi" style="display:block;font-size:12.5px;font-weight:700;color:#0f172a;margin-bottom:6px;">Detail Masalah *</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" required placeholder="Jelaskan keluhan fasilitas atau kondisi kamar secara rinci..." style="width:100%;padding:10px 14px;border-radius:10px;border:1px solid #cbd5e1;font-size:13px;">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div style="margin-bottom:20px;">
                        <label for="gambar" style="display:block;font-size:12.5px;font-weight:700;color:#0f172a;margin-bottom:6px;">Foto Pendukung (Opsional, Maks. 2MB)</label>
                        <input id="gambar" name="gambar" type="file" accept="image/*" style="width:100%;font-size:12.5px;">
                    </div>

                    <div style="display:flex;justify-content:flex-end;gap:10px;">
                        <a href="{{ route('penghuni.pengaduan') }}" style="padding:10px 16px;border-radius:10px;border:1px solid #e2e8f0;color:#475569;font-size:13px;font-weight:600;text-decoration:none;">Batal</a>
                        <button type="submit" style="padding:10px 18px;border-radius:10px;border:none;background:#0f172a;color:#fff;font-size:13px;font-weight:700;cursor:pointer;">Kirim Pengaduan</button>
                    </div>
                </form>
            @endif
        </div>
    </main>
@endsection
