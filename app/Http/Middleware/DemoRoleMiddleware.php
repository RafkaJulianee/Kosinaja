<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoRoleMiddleware
{
    private const STORAGE_KEYS = [
        'penghuni' => 'kosinaja_demo_penghuni',
        'admin_kos' => 'kosinaja_demo_admin_kos',
        'admin_super' => 'kosinaja_demo_admin_super',
    ];

    /**
     * Menyisipkan proteksi sesi demo frontend & binding tombol Keluar
     * secara terpusat tanpa mengotori file routes maupun duplikasi di tiap view.
     */
    public function handle(Request $request, Closure $next, string $role = 'penghuni'): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $response->isRedirection()) {
            return $response;
        }

        $content = $response->getContent();
        if (! is_string($content) || ! str_contains($content, '<html')) {
            return $response;
        }

        $storageKey = self::STORAGE_KEYS[$role] ?? self::STORAGE_KEYS['penghuni'];
        $assetUrl = asset('js/demo-auth.js');

        $headGuard = <<<HTML
<script>
if (!sessionStorage.getItem('{$storageKey}') && !localStorage.getItem('{$storageKey}')) {
    document.documentElement.style.visibility = 'hidden';
    window.location.replace('/login?need_login=1&role={$role}&redirect=' + encodeURIComponent(window.location.pathname + window.location.search));
}
</script>
HTML;

        $footerScript = <<<HTML
<script src="{$assetUrl}"></script>
<script>
if (window.KosinDemoAuth) {
    window.KosinDemoAuth.bindSidebarLogout('{$role}');
}
</script>
HTML;

        if (str_contains($content, '<head')) {
            $content = preg_replace('/(<head[^>]*>)/i', '$1'."\n".$headGuard, $content, 1);
        }

        if (str_contains($content, '</body>')) {
            $content = str_replace('</body>', $footerScript."\n</body>", $content);
        }

        $response->setContent($content);

        return $response;
    }
}
