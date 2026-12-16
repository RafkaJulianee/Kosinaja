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
            left: 14px;
            right: 14px;
            bottom: calc(14px + env(safe-area-inset-bottom));
            z-index: 55;
            pointer-events: none;
        }
        .kosin-mobile-dock {
            pointer-events: auto;
            display: flex;
            align-items: center;
            gap: 6px;
            max-width: 100%;
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
            padding: 7px 10px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.95);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12), 0 2px 8px rgba(15, 23, 42, 0.06);
        }
        .kosin-mobile-dock::-webkit-scrollbar {
            display: none;
        }
        .kosin-dock-item {
            position: relative;
            flex: 0 0 auto;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            min-width: 56px;
            padding: 6px 10px;
            border-radius: 9999px;
            color: #475569;
            text-decoration: none;
            border: none;
            background: transparent;
            cursor: pointer;
            transition: background-color 0.16s ease, color 0.16s ease, transform 0.12s ease;
        }
        .kosin-dock-item:active {
            transform: scale(0.93);
        }
        .kosin-dock-item.is-active {
            background: #f1f5f9;
            color: #0b1220;
        }
        .kosin-dock-item svg {
            width: 20px;
            height: 20px;
            stroke-width: 1.9;
        }
        .kosin-dock-item.is-active svg {
            stroke-width: 2.3;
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
            right: 12px;
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background: #ef4444;
            border: 1.5px solid #ffffff;
        }
    }
</style>

<div class="kosin-mobile-dock-wrap" aria-label="Navigasi Cepat Mobile">
    <nav class="kosin-mobile-dock">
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
</div>
