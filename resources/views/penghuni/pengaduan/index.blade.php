@extends('layouts.penghuni')
@section('title', 'Pengaduan Penghuni - Kosin Aja')
@section('active_menu', 'pengaduan')

@php
    $list = collect($pengaduanList?->items() ?? $pengaduanList ?? []);
    $total = $list->count();
    $menunggu = $list->where('status', 'menunggu_penanganan')->count();
    $diproses = $list->where('status', 'diproses')->count();
    $selesai = $list->where('status', 'selesai')->count();
@endphp

@section('content')
    <x-penghuni.topbar title="Pengaduan & Keluhan" breadcrumb="Portal Penghuni / Pengaduan">
        <a href="{{ route('penghuni.pengaduan.create') }}" style="display:inline-flex;align-items:center;gap:6px;padding:9px 14px;border-radius:10px;background:#0f172a;color:#fff;font-size:12.5px;font-weight:700;text-decoration:none;">
            + Buat Pengaduan
        </a>
    </x-penghuni.topbar>

    <main class="content">
        @if (session('success'))
            <div style="margin-bottom:16px;padding:12px 16px;border-radius:12px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;font-size:13px;font-weight:600;">
                {{ session('success') }}
            </div>
        @endif

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:18px;">
            <div class="card-surface" style="padding:16px;">
                <div style="font-size:11.5px;font-weight:600;color:#64748b;">Total Pengaduan</div>
                <div style="font-size:24px;font-weight:800;color:#0f172a;margin-top:4px;">{{ $total }}</div>
            </div>
            <div class="card-surface" style="padding:16px;">
                <div style="font-size:11.5px;font-weight:600;color:#b45309;">Menunggu</div>
                <div style="font-size:24px;font-weight:800;color:#d97706;margin-top:4px;">{{ $menunggu }}</div>
            </div>
            <div class="card-surface" style="padding:16px;">
                <div style="font-size:11.5px;font-weight:600;color:#1d4ed8;">Diproses</div>
                <div style="font-size:24px;font-weight:800;color:#2563eb;margin-top:4px;">{{ $diproses }}</div>
            </div>
            <div class="card-surface" style="padding:16px;">
                <div style="font-size:11.5px;font-weight:600;color:#047857;">Selesai</div>
                <div style="font-size:24px;font-weight:800;color:#059669;margin-top:4px;">{{ $selesai }}</div>
            </div>
        </div>

        <section class="card-surface">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;flex-wrap:wrap;">
                <div>
                    <h2 class="card-title">Riwayat Pengaduan Anda</h2>
                    <p class="card-subtitle">Semua laporan kerusakan atau keluhan dikirim langsung ke Admin Kos.</p>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;min-width:600px;text-align:left;">
                    <thead>
                        <tr style="border-bottom:1px solid #e2e8f0;font-size:11px;text-transform:uppercase;color:#64748b;">
                            <th style="padding:10px 12px;">Judul &amp; Deskripsi</th>
                            <th style="padding:10px 12px;">Kamar</th>
                            <th style="padding:10px 12px;">Tanggal</th>
                            <th style="padding:10px 12px;">Status</th>
                            <th style="padding:10px 12px;text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($list as $item)
                            <tr style="border-bottom:1px solid #f1f5f9;font-size:13px;">
                                <td style="padding:12px;">
                                    <div style="font-weight:700;color:#0f172a;">{{ $item->judul }}</div>
                                    <div style="font-size:12px;color:#64748b;margin-top:2px;">{{ \Illuminate\Support\Str::limit($item->deskripsi, 70) }}</div>
                                </td>
                                <td style="padding:12px;color:#334155;">
                                    {{ $item->kontrakSewa?->booking?->kamar?->nama_kamar ?? '-' }}
                                </td>
                                <td style="padding:12px;color:#64748b;">
                                    {{ $item->tanggal_pengaduan?->format('d M Y') ?? $item->created_at?->format('d M Y') }}
                                </td>
                                <td style="padding:12px;">
                                    @if ($item->status === 'selesai')
                                        <span style="padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;background:#ecfdf5;color:#047857;">Selesai</span>
                                    @elseif ($item->status === 'diproses')
                                        <span style="padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;background:#eff6ff;color:#1d4ed8;">Diproses</span>
                                    @elseif ($item->status === 'ditolak')
                                        <span style="padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;background:#fef2f2;color:#b91c1c;">Ditolak</span>
                                    @else
                                        <span style="padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;background:#fffbeb;color:#b45309;">Menunggu</span>
                                    @endif
                                </td>
                                <td style="padding:12px;text-align:right;">
                                    <a href="{{ route('penghuni.pengaduan.show', $item->id_pengaduan) }}" style="padding:6px 12px;border-radius:8px;border:1px solid #e2e8f0;color:#0f172a;font-size:12px;font-weight:600;text-decoration:none;">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:32px;text-align:center;color:#64748b;font-size:13px;">
                                    Belum ada pengaduan. Klik <strong>+ Buat Pengaduan</strong> jika ada kendala di kamar Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection
