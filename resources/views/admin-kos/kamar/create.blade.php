@extends('layouts.admin-kos')
@section('title', 'Tambah Kamar - KosinAja')
@section('active_menu', 'kamar')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">
    <x-admin-kos.page-header title="Tambah Kamar Baru" :breadcrumb="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Data Kamar', 'url' => route('admin.kamar.index')], ['label' => 'Tambah Kamar']]">
        <a href="{{ route('admin.kamar.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-[13px] font-semibold hover:bg-slate-50 transition">
            &larr; Kembali
        </a>
    </x-admin-kos.page-header>

    @if ($kosList->isEmpty())
        <div class="mt-5 max-w-2xl rounded-2xl border border-amber-200 bg-amber-50 p-6">
            <h3 class="text-sm font-bold text-amber-900">Profil Kos Belum Diatur</h3>
            <p class="mt-1 text-xs text-amber-800 leading-relaxed">
                Silakan isi dan simpan <strong>Profil &amp; Fasilitas Kos</strong> terlebih dahulu sebelum menambahkan unit kamar.
            </p>
            <a href="{{ route('admin.profil') }}" class="mt-3.5 inline-flex items-center gap-2 rounded-xl bg-[#0B1220] px-4 py-2 text-xs font-bold text-white hover:bg-slate-800 transition">
                Buka Profil &amp; Fasilitas Kos &rarr;
            </a>
        </div>
    @else
        <div class="mt-5 max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700">
                    {{ session('error') }}
                </div>
            @endif

            <form id="createKamarForm" action="{{ route('admin.kamar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="id_kos" class="mb-1.5 block text-xs font-semibold text-slate-800">Properti Kos <span class="text-rose-500">*</span></label>
                    <select id="id_kos" name="id_kos" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                        @foreach ($kosList as $kos)
                            <option value="{{ $kos->id_kos }}" @selected(old('id_kos', $kosList->first()->id_kos) == $kos->id_kos)>{{ $kos->nama_kos }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nama_kamar" class="mb-1.5 block text-xs font-semibold text-slate-800">Nama / Nomor Kamar <span class="text-rose-500">*</span></label>
                    <input id="nama_kamar" name="nama_kamar" type="text" value="{{ old('nama_kamar') }}" placeholder="Contoh: Kamar A-01 (Tipe Deluxe)" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="harga" class="mb-1.5 block text-xs font-semibold text-slate-800">Harga Sewa / Bulan (Rp) <span class="text-rose-500">*</span></label>
                        <input id="harga_display" type="text" inputmode="numeric" value="{{ old('harga') ? number_format((int) old('harga'), 0, ',', '.') : '' }}" placeholder="1.450.000" required
                               oninput="const raw = this.value.replace(/\D/g, ''); document.getElementById('harga').value = raw; this.value = raw ? raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                        <input id="harga" name="harga" type="hidden" value="{{ old('harga') }}">
                    </div>

                    <div>
                        <label for="kapasitas" class="mb-1.5 block text-xs font-semibold text-slate-800">Kapasitas (Orang) <span class="text-rose-500">*</span></label>
                        <input id="kapasitas" name="kapasitas" type="number" min="1" value="{{ old('kapasitas', 1) }}" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="status" class="mb-1.5 block text-xs font-semibold text-slate-800">Status Kamar <span class="text-rose-500">*</span></label>
                    <select id="status" name="status" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                        <option value="tersedia" @selected(old('status', 'tersedia') === 'tersedia')>Tersedia</option>
                        <option value="terisi" @selected(old('status') === 'terisi')>Terisi</option>
                        <option value="perbaikan" @selected(old('status') === 'perbaikan')>Perbaikan</option>
                    </select>
                </div>

                <!-- Multi-Photo Upload -->
                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label class="block text-xs font-semibold text-slate-800">Foto Kamar (Bisa Lebih dari 1 Foto)</label>
                        <span id="photoCountLabel" class="text-[11px] font-semibold text-blue-600">0 foto dipilih</span>
                    </div>

                    <input id="fotoKamarInput" name="foto_kamar[]" type="file" accept="image/png,image/jpeg,image/webp" multiple class="hidden">

                    <div onclick="document.getElementById('fotoKamarInput').click()" class="cursor-pointer rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 p-5 text-center transition hover:border-blue-400 hover:bg-blue-50/30">
                        <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-600 shadow-2xs">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                        </div>
                        <p class="mt-2 text-xs font-bold text-slate-800">Klik untuk pilih beberapa foto kamar sekaligus</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">Format JPG, PNG, WEBP (Maks. 2MB per foto). Bisa tambah foto berulang kali.</p>
                    </div>

                    <div id="photoPreviewGrid" class="mt-3 grid grid-cols-3 gap-3 sm:grid-cols-4 hidden"></div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <a href="{{ route('admin.kamar.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">Batal</a>
                    <button id="submitKamarBtn" type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B1220] text-white text-xs font-bold hover:bg-slate-800 disabled:opacity-70 transition">
                        <svg id="submitKamarSpinner" class="w-3.5 h-3.5 animate-spin hidden" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span id="submitKamarText">Simpan Kamar</span>
                    </button>
                </div>
            </form>
        </div>
    @endif
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('fotoKamarInput');
    const grid = document.getElementById('photoPreviewGrid');
    const countLabel = document.getElementById('photoCountLabel');
    const form = document.getElementById('createKamarForm');
    if (!input || !grid) return;

    let selectedFiles = [];

    function syncInputFiles() {
        const dt = new DataTransfer();
        selectedFiles.forEach((file) => dt.items.add(file));
        input.files = dt.files;
        countLabel.textContent = `${selectedFiles.length} foto dipilih`;
    }

    function renderPreviews() {
        if (selectedFiles.length === 0) {
            grid.classList.add('hidden');
            grid.innerHTML = '';
            return;
        }
        grid.classList.remove('hidden');
        grid.innerHTML = '';

        selectedFiles.forEach((file, idx) => {
            const url = URL.createObjectURL(file);
            const item = document.createElement('div');
            item.className = 'relative group aspect-square rounded-xl overflow-hidden border border-slate-200 bg-slate-100';
            item.innerHTML = `
                <img src="${url}" alt="Preview ${idx + 1}" class="w-full h-full object-cover">
                ${idx === 0 ? '<span class="absolute bottom-1.5 left-1.5 rounded-md bg-slate-900/80 px-1.5 py-0.5 text-[9.5px] font-bold text-white">Utama</span>' : ''}
                <button type="button" data-remove-idx="${idx}" class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-rose-600 text-white text-xs font-bold flex items-center justify-center shadow hover:bg-rose-700" title="Hapus foto">
                    &times;
                </button>
            `;
            item.querySelector('[data-remove-idx]').addEventListener('click', function () {
                selectedFiles.splice(idx, 1);
                syncInputFiles();
                renderPreviews();
            });
            grid.appendChild(item);
        });
    }

    input.addEventListener('change', function (e) {
        const incoming = Array.from(e.target.files || []);
        incoming.forEach((f) => selectedFiles.push(f));
        syncInputFiles();
        renderPreviews();
    });

    if (form) {
        form.addEventListener('submit', function () {
            const btn = document.getElementById('submitKamarBtn');
            const sp = document.getElementById('submitKamarSpinner');
            const tx = document.getElementById('submitKamarText');
            if (btn) btn.disabled = true;
            if (sp) sp.classList.remove('hidden');
            if (tx) tx.textContent = 'Menyimpan...';
        });
    }
});
</script>
@endpush
