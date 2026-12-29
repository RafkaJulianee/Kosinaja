@props(['items' => []])

<style>
    .kosin-mobile-dock-wrap {
        display: none;
    }
    @media (max-width: 1023px) {
        .kosin-mobile-dock-wrap {
            display: flex;
            justify-content: center;
            position: fixed;
            left: 10px;
            right: 10px;
            bottom: calc(10px + env(safe-area-inset-bottom));
            z-index: 55;
            pointer-events: none;
        }
        .kosin-mobile-dock-shell {
            pointer-events: auto;
            display: flex;
            align-items: center;
            width: 100%;
            max-width: 520px;
            padding: 6px;
            gap: 4px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(226, 232, 240, 0.95);
            box-shadow: 0 12px 34px rgba(15, 23, 42, 0.14), 0 2px 8px rgba(15, 23, 42, 0.06);
        }
        .kosin-mobile-dock {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 3px;
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
            scroll-snap-type: x proximity;
        }
        .kosin-mobile-dock::-webkit-scrollbar {
            display: none;
        }
        .kosin-dock-item {
            position: relative;
            flex: 0 0 auto;
            scroll-snap-align: center;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2.5px;
            min-width: 60px;
            min-height: 48px;
            padding: 8px 10px;
            border-radius: 16px;
            color: #64748b;
            text-decoration: none;
            border: none;
            background: transparent;
            cursor: pointer;
            transition: background-color 0.16s ease, color 0.16s ease, transform 0.12s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.16s ease;
        }
        .kosin-dock-item:active {
            transform: scale(0.92);
        }
        .kosin-dock-item.is-active {
            background: #0b1220;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(11, 18, 32, 0.22);
        }
        .kosin-dock-item svg {
            width: 19px;
            height: 19px;
            stroke-width: 1.9;
        }
        .kosin-dock-item.is-active svg {
            stroke-width: 2.2;
        }
        .kosin-dock-label {
            font-size: 9.5px;
            font-weight: 600;
            line-height: 1.1;
            white-space: nowrap;
            letter-spacing: -0.01em;
        }
        .kosin-dock-item.is-active .kosin-dock-label {
            font-weight: 700;
        }
        .kosin-dock-dot {
            position: absolute;
            top: 5px;
            right: 11px;
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background: #ef4444;
            border: 1.5px solid #ffffff;
        }
        .kosin-dock-divider {
            flex: 0 0 auto;
            width: 1px;
            height: 28px;
            background: rgba(203, 213, 225, 0.8);
            margin: 0 2px;
        }
        .kosin-dock-menu-btn {
            flex: 0 0 auto;
            min-width: 50px;
            padding: 7px 8px;
            border-radius: 16px;
            background: #f1f5f9;
            color: #0f172a;
        }
    }
</style>

<div class="kosin-mobile-dock-wrap" aria-label="Navigasi Cepat Mobile">
    <div class="kosin-mobile-dock-shell">
        <nav class="kosin-mobile-dock" id="kosinMobileDock">
            @foreach ($items as $item)
                @if (!empty($item['action']))
                    <button
                        type="button"
                        onclick="{{ $item['action'] }}"
                        title="{{ $item['label'] }}"
                        aria-label="{{ $item['label'] }}"
                        class="kosin-dock-item {{ !empty($item['active']) ? 'is-active' : '' }}"
                    >
                        {!! $item['icon'] !!}
                        <span class="kosin-dock-label">{{ $item['short'] ?? $item['label'] }}</span>
                        @if (!empty($item['dot']))
                            <span class="kosin-dock-dot"></span>
                        @endif
                    </button>
                @else
                    <a
                        href="{{ $item['href'] }}"
                        title="{{ $item['label'] }}"
                        aria-label="{{ $item['label'] }}"
                        class="kosin-dock-item {{ !empty($item['active']) ? 'is-active' : '' }}"
                    >
                        {!! $item['icon'] !!}
                        <span class="kosin-dock-label">{{ $item['short'] ?? $item['label'] }}</span>
                        @if (!empty($item['dot']))
                            <span class="kosin-dock-dot"></span>
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>

        <span class="kosin-dock-divider" aria-hidden="true"></span>

        <button
            type="button"
            onclick="if (typeof toggleSidebar === 'function') toggleSidebar(true);"
            title="Menu Lainnya"
            aria-label="Menu Lainnya"
            class="kosin-dock-item kosin-dock-menu-btn"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round">
                <line x1="4" y1="7" x2="20" y2="7"/>
                <line x1="4" y1="12" x2="20" y2="12"/>
                <line x1="4" y1="17" x2="14" y2="17"/>
            </svg>
            <span class="kosin-dock-label">Menu</span>
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const activeDockItem = document.querySelector('#kosinMobileDock .kosin-dock-item.is-active');
    if (activeDockItem && window.innerWidth < 1024) {
        activeDockItem.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'instant' });
    }
});
</script>
