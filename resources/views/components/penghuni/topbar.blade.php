@props([
    'title',
    'breadcrumb' => null,
    'eyebrow' => null,
])

{{--
    Topbar Portal Penghuni (dipakai semua halaman penghuni).
    - breadcrumb : teks halaman aktif -> tampil "Beranda > {breadcrumb}"
    - eyebrow    : teks kecil di atas judul (dipakai jika tidak ada breadcrumb, mis. Beranda)
    - slot       : tombol/aksi di sisi kanan (sebelum avatar profil)
--}}
<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="mobile-toggle-btn" onclick="toggleSidebar(true)" aria-label="Buka Sidebar">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <div>
            @if ($breadcrumb)
                <div class="breadcrumb">
                    <a href="{{ route('penghuni.beranda') }}">Beranda</a>
                    <span>&gt;</span>
                    <span class="breadcrumb-current">{{ $breadcrumb }}</span>
                </div>
            @elseif ($eyebrow)
                <div class="topbar-eyebrow">{{ $eyebrow }}</div>
            @endif
            <h1 class="topbar-title">{{ $title }}</h1>
        </div>
    </div>

    <div class="topbar-actions">
        {{ $slot }}

        <a href="{{ route('penghuni.profil') }}" class="avatar-circle" title="Profil Penghuni">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </a>
    </div>
</header>
