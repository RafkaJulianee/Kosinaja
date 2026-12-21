@extends('layouts.penghuni')
@section('title', 'Ulasan Kos - Kosin Aja')
@section('active_menu', 'ulasan')

@section('content')
<x-penghuni.topbar title="Ulasan & Rating Kos" breadcrumb="Ulasan Kos">
    @if ($kos)
        <a href="{{ route('public.detail-kos', $kos->id_kos) }}#ulasan-kos" target="_blank" class="btn-outline-top">
            Lihat di Detail Kos &rarr;
        </a>
    @endif
</x-penghuni.topbar>

<main class="content">
    @if (session('success'))
        <div style="margin-bottom:16px;padding:12px 16px;border-radius:12px;background:#ecfdf5;border:1px solid #bbf7d0;color:#047857;font-size:13px;font-weight:600;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="margin-bottom:16px;padding:12px 16px;border-radius:12px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;font-size:13px;font-weight:600;">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="margin-bottom:16px;padding:12px 16px;border-radius:12px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;font-size:13px;font-weight:600;">
            {{ $errors->first() }}
        </div>
    @endif

    @if (! $kos)
        <div class="card-surface" style="text-align:center;padding:36px 20px;">
            <h2 style="font-size:16px;font-weight:800;color:#0f172a;">Belum Ada Kos Terdaftar</h2>
            <p style="margin-top:6px;font-size:13px;color:#64748b;">Anda dapat memberikan ulasan setelah memiliki booking atau kamar aktif di Kosin Aja.</p>
        </div>
    @else
        <div style="display:grid;gap:18px;max-width:760px;">
            {{-- Info Kos Card --}}
            <section class="card-surface" style="background:linear-gradient(145deg,#0d1526 0%,#070b16 100%);color:#ffffff;border:none;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;">
                <div>
                    <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#94a3b8;">Properti Tempat Tinggal Anda</div>
                    <h2 style="font-size:19px;font-weight:800;margin-top:4px;">{{ $kos->nama_kos }}</h2>
                    <p style="font-size:12.5px;color:#cbd5e1;margin-top:2px;">{{ $activeBooking?->kamar?->nama_kamar ?? '-' }} &bull; {{ $kos->alamat }}</p>
                </div>
                <div style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.14);border-radius:14px;padding:10px 16px;text-align:center;">
                    <div style="font-size:20px;font-weight:800;color:#fbbf24;">&#9733; {{ number_format((float) $ratingAvg, 1) }}</div>
                    <div style="font-size:11px;color:#cbd5e1;">{{ $ulasanCount }} ulasan</div>
                </div>
            </section>

            {{-- Form Ulasan --}}
            <section class="card-surface">
                <h3 style="font-size:15px;font-weight:800;color:#0f172a;">
                    {{ $existingReview ? 'Perbarui Ulasan Anda' : 'Tulis Ulasan untuk Kos Ini' }}
                </h3>
                <p style="font-size:12.5px;color:#64748b;margin-top:4px;">
                    Rating bintang &amp; ulasan Anda akan otomatis tampil di halaman <strong>Detail Kos</strong> dan <strong>Landing Page</strong>.
                </p>

                <form method="POST" action="{{ route('penghuni.ulasan.store') }}" style="margin-top:18px;display:flex;flex-direction:column;gap:16px;">
                    @csrf

                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:700;color:#0f172a;margin-bottom:8px;">Rating Bintang</label>
                        @php $currentRating = (int) old('rating', $existingReview?->rating ?? 5); @endphp
                        <input type="hidden" name="rating" id="penghuniRatingInput" value="{{ $currentRating }}">
                        <div id="penghuniStarPicker" style="display:flex;align-items:center;gap:6px;">
                            @for ($s = 1; $s <= 5; $s++)
                                <button type="button" data-star="{{ $s }}" aria-label="{{ $s }} Bintang" style="padding:4px;cursor:pointer;background:none;border:none;">
                                    <svg width="32" height="32" viewBox="0 0 20 20" fill="{{ $s <= $currentRating ? '#fbbf24' : '#e2e8f0' }}">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </button>
                            @endfor
                            <span id="penghuniRatingText" style="margin-left:8px;font-size:12.5px;font-weight:700;color:#475569;">{{ $currentRating }} / 5 Bintang</span>
                        </div>
                    </div>

                    <div>
                        <label for="komentarUlasan" style="display:block;font-size:12.5px;font-weight:700;color:#0f172a;margin-bottom:6px;">Ulasan Anda</label>
                        <textarea id="komentarUlasan" name="komentar" rows="4" required placeholder="Ceritakan pengalaman tinggal Anda (kenyamanan kamar, kebersihan, fasilitas, keramahan pemilik)..." style="width:100%;border-radius:12px;border:1px solid #cbd5e1;background:#f8fafc;padding:12px 14px;font-family:inherit;font-size:13.5px;color:#0f172a;outline:none;">{{ old('komentar', $existingReview?->komentar ?? '') }}</textarea>
                    </div>

                    <div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;">
                        <button type="submit" style="padding:11px 22px;border-radius:12px;background:#0b1120;color:#ffffff;font-size:13px;font-weight:700;cursor:pointer;border:none;">
                            {{ $existingReview ? 'Simpan Perubahan Ulasan' : 'Kirim Ulasan Sekarang' }}
                        </button>
                    </div>
                </form>
            </section>
        </div>
    @endif
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const picker = document.getElementById('penghuniStarPicker');
    const input = document.getElementById('penghuniRatingInput');
    const label = document.getElementById('penghuniRatingText');
    if (!picker || !input) return;

    picker.querySelectorAll('button[data-star]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const val = Number(btn.dataset.star);
            input.value = val;
            if (label) label.textContent = `${val} / 5 Bintang`;
            picker.querySelectorAll('button[data-star] svg').forEach((svg, idx) => {
                svg.setAttribute('fill', idx < val ? '#fbbf24' : '#e2e8f0');
            });
        });
    });
});
</script>
@endpush
