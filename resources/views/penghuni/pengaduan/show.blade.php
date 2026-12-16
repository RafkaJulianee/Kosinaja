@extends('layouts.penghuni')
@section('title', 'Detail Pengaduan - Kosin Aja')
@section('active_menu', 'pengaduan')

@section('content')
    <x-penghuni.topbar title="Detail Pengaduan" breadcrumb="Portal Penghuni / Pengaduan / Detail">
        <a href="{{ route('penghuni.pengaduan') }}" style="padding:8px 14px;border-radius:10px;border:1px solid #e2e8f0;background:#fff;color:#334155;font-size:12.5px;font-weight:600;text-decoration:none;">
            &larr; Kembali
        </a>
    </x-penghuni.topbar>

    <main class="content">
        <div style="max-width:740px;background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:24px;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:14px;flex-wrap:wrap;">
                <div>
                    <h2 style="font-size:18px;font-weight:800;color:#0f172a;margin:0;">{{ $pengaduan->judul }}</h2>
                    <p style="font-size:12px;color:#64748b;margin-top:4px;">
                        Kamar: {{ $pengaduan->kontrakSewa?->booking?->kamar?->nama_kamar ?? '-' }} &bull;
                        Dilaporkan: {{ $pengaduan->tanggal_pengaduan?->format('d M Y, H:i') ?? $pengaduan->created_at?->format('d M Y, H:i') }}
                    </p>
                </div>
                <span style="padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;background:#eff6ff;color:#1d4ed8;">
                    {{ ucfirst(str_replace('_', ' ', $pengaduan->status)) }}
                </span>
            </div>

            <div style="padding:14px;border-radius:12px;background:#f8fafc;border:1px solid #f1f5f9;font-size:13.5px;line-height:1.6;color:#334155;margin-bottom:16px;">
                {{ $pengaduan->deskripsi }}
            </div>

            @if ($pengaduan->gambar)
                <div style="margin-bottom:16px;">
                    <p style="font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;">Foto Lampiran:</p>
                    <img src="{{ asset('storage/' . $pengaduan->gambar) }}" alt="Foto Pengaduan" style="max-width:100%;max-height:340px;border-radius:12px;border:1px solid #e2e8f0;">
                </div>
            @endif
        </div>
    </main>
@endsection
