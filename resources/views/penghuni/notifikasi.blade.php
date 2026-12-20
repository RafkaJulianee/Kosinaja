@extends('layouts.penghuni')

@section('title', 'Notifikasi & Pemberitahuan - Kosin Aja')
@section('active_menu', 'notifikasi')

@push('styles')
    <style>
        .breadcrumb-current { color: var(--blue); font-weight: 700; }

        .notif-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .filter-tabs { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

        .tab-btn {
            padding: 8px 14px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-secondary);
            transition: var(--transition);
        }

        .tab-btn:hover { background: #f1f5f9; color: var(--text-primary); }
        .tab-btn.active { background: #f1f5f9; color: var(--text-primary); font-weight: 700; }

        .search-wrap { position: relative; width: 260px; max-width: 100%; }
        .search-wrap svg { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--text-light); pointer-events: none; }

        .search-input {
            width: 100%;
            padding: 8px 12px 8px 34px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #f8fafc;
            font-family: inherit;
            font-size: 12px;
            color: var(--text-primary);
            outline: none;
            transition: var(--transition);
        }

        .search-input:focus { background: #ffffff; border-color: var(--blue); }

        .notif-list { display: flex; flex-direction: column; gap: 12px; }

        .notif-item {
            border: 1px solid var(--border-soft);
            background: #fafcff;
            border-radius: 14px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            transition: var(--transition);
        }

        .notif-item.unread {
            background: #ffffff;
            border-color: #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .notif-item:hover { border-color: #cbd5e1; }
        .notif-left { display: flex; align-items: flex-start; gap: 14px; flex: 1; }

        .notif-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: #f8fafc;
            border: 1px solid var(--border);
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .notif-item.unread .notif-icon-box {
            background: var(--blue-soft);
            border-color: var(--blue-badge-bg);
            color: var(--blue);
        }

        .notif-title-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 4px; }
        .notif-title { font-size: 13.5px; font-weight: 700; color: var(--text-primary); }
        .notif-item.unread .notif-title { font-weight: 800; }

        .notif-pill { font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 6px; }
        .pill-unread { background: var(--blue-soft); color: var(--blue); }
        .pill-approved { background: var(--green-soft); color: var(--green); }
        .pill-read { background: #f1f5f9; color: var(--text-muted); }

        .notif-desc { font-size: 12.5px; color: var(--text-secondary); line-height: 1.45; margin-bottom: 6px; }
        .notif-time { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; color: var(--text-muted); }

        .notif-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 13px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #ffffff;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-primary);
            white-space: nowrap;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .notif-action-btn:hover { background: var(--bg-dark); border-color: var(--bg-dark); color: #ffffff; }
        .empty-state { display: none; text-align: center; padding: 36px 16px; font-size: 13px; color: var(--text-muted); }

        @media (max-width: 680px) {
            .notif-item { flex-direction: column; align-items: flex-start; }
            .notif-action-btn { width: 100%; justify-content: center; }
            .search-wrap { width: 100%; }
        }
    </style>
@endpush

@section('content')
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-toggle-btn" onclick="toggleSidebar(true)" aria-label="Buka Sidebar">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <div class="breadcrumb">
                        <a href="{{ route('penghuni.beranda') }}">Beranda</a>
                        <span>&gt;</span>
                        <span class="breadcrumb-current">Notifikasi</span>
                    </div>
                    <h1 class="topbar-title">Notifikasi &amp; Pemberitahuan</h1>
                </div>
            </div>

            <button type="button" class="btn-outline-top" onclick="markAllRead()">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 13l3 3 7-7M3 13l3 3"/>
                </svg>
                <span>Tandai Semua Dibaca</span>
            </button>
        </header>

        <main class="content">
            @php
                $notifItems = $notifikasiList ?? collect();
                $unreadCount = $notifItems->where('status', 'belum_dibaca')->count();
                $readCount = $notifItems->where('status', '!=', 'belum_dibaca')->count();
            @endphp
            <section class="card-surface">
                <div class="notif-toolbar">
                    <div class="filter-tabs">
                        <button type="button" class="tab-btn active" onclick="setNotifTab('all', this)">Semua Notifikasi (<span id="countAll">{{ $notifItems->count() }}</span>)</button>
                        <button type="button" class="tab-btn" onclick="setNotifTab('unread', this)">Belum Dibaca (<span id="countUnread">{{ $unreadCount }}</span>)</button>
                        <button type="button" class="tab-btn" onclick="setNotifTab('read', this)">Sudah Dibaca (<span id="countRead">{{ $readCount }}</span>)</button>
                    </div>

                    <div class="search-wrap">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                        </svg>
                        <input id="notifSearchInput" type="text" class="search-input" placeholder="Cari pemberitahuan..." oninput="filterNotifications()">
                    </div>
                </div>

                <div class="notif-list">
                    @forelse ($notifItems as $n)
                        @php
                            $isUnread = $n->status === 'belum_dibaca';
                            $searchAttr = strtolower(($n->judul ?? '') . ' ' . ($n->pesan ?? ''));
                        @endphp
                        <article class="notif-item {{ $isUnread ? 'unread' : '' }}" data-read="{{ $isUnread ? 'false' : 'true' }}" data-search="{{ $searchAttr }}">
                            <div class="notif-left">
                                <span class="notif-icon-box">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                </span>
                                <div>
                                    <div class="notif-title-row">
                                        <span class="notif-title">{{ $n->judul }}</span>
                                        <span class="notif-pill {{ $isUnread ? 'pill-unread' : 'pill-read' }} js-status-pill">
                                            {{ $isUnread ? 'Belum Dibaca' : 'Sudah Dibaca' }}
                                        </span>
                                    </div>
                                    <p class="notif-desc">{{ $n->pesan }}</p>
                                    <div class="notif-time">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                        <span>{{ $n->tanggal ? $n->tanggal->translatedFormat('d M Y • H:i') . ' WIB' : '-' }}</span>
                                    </div>
                                </div>
                            </div>
                            @if ($isUnread)
                                <form method="POST" action="{{ route('penghuni.notifikasi.baca', $n->id_notifikasi) }}">
                                    @csrf
                                    <button type="submit" class="notif-action-btn" style="cursor:pointer;">
                                        <span>Tandai Dibaca</span>
                                    </button>
                                </form>
                            @endif
                        </article>
                    @empty
                        <div class="empty-state" style="display:block;">
                            Belum ada pemberitahuan untuk akun Anda.
                        </div>
                    @endforelse

                    <div id="emptyNotifState" class="empty-state">
                        Tidak ada pemberitahuan yang sesuai dengan filter atau pencarian.
                    </div>
                </div>
            </section>
        </main>
@endsection

@push('scripts')
    <script>
        let currentTab = 'all';

        function setNotifTab(tab, btn) {
            currentTab = tab;
            document.querySelectorAll('.tab-btn').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            filterNotifications();
        }

        function filterNotifications() {
            const query = document.getElementById('notifSearchInput').value.trim().toLowerCase();
            const items = document.querySelectorAll('.notif-item');
            let visibleCount = 0;

            items.forEach((item) => {
                const isRead = item.getAttribute('data-read') === 'true';
                const searchText = item.getAttribute('data-search') || '';
                const okTab = currentTab === 'all' || (currentTab === 'unread' && !isRead) || (currentTab === 'read' && isRead);
                const okSearch = !query || searchText.includes(query);

                const show = okTab && okSearch;
                item.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            document.getElementById('emptyNotifState').style.display = visibleCount === 0 ? 'block' : 'none';
        }

        function updateCounters() {
            const items = document.querySelectorAll('.notif-item');
            let unread = 0;
            let read = 0;

            items.forEach((item) => {
                if (item.getAttribute('data-read') === 'true') read++;
                else unread++;
            });

            document.getElementById('countAll').textContent = items.length;
            document.getElementById('countUnread').textContent = unread;
            document.getElementById('countRead').textContent = read;

            const badge = document.getElementById('sidebarNotifBadge');
            if (badge) {
                badge.style.display = unread === 0 ? 'none' : 'inline-flex';
                badge.textContent = unread;
            }
        }

        function markSingleRead(el) {
            const item = el.closest('.notif-item');
            if (!item || item.getAttribute('data-read') === 'true') return;
            item.setAttribute('data-read', 'true');
            item.classList.remove('unread');
            const pill = item.querySelector('.js-status-pill');
            if (pill) {
                pill.className = 'notif-pill pill-read js-status-pill';
                pill.textContent = 'Sudah Dibaca';
            }
            updateCounters();
        }

        function markAllRead() {
            document.querySelectorAll('.notif-item').forEach((item) => {
                item.setAttribute('data-read', 'true');
                item.classList.remove('unread');
                const pill = item.querySelector('.js-status-pill');
                if (pill) {
                    pill.className = 'notif-pill pill-read js-status-pill';
                    pill.textContent = 'Sudah Dibaca';
                }
            });
            updateCounters();
            filterNotifications();
            showToast('Semua notifikasi telah ditandai sudah dibaca');
        }
    </script>
@endpush
