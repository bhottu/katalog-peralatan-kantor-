<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Katalog Peralatan Kantor')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|jetbrains-mono:400,500&display=swap" rel="stylesheet">
    <script>
    /* Terapkan tema paling awal (sebelum render) agar tidak terjadi kilatan tema salah (FOUC). Default: dark. */
    (function () {
        var t = 'dark';
        try { var s = localStorage.getItem('theme'); if (s === 'light' || s === 'dark') t = s; } catch (e) {}
        document.documentElement.dataset.theme = t;
    })();
    window.toggleTheme = function (to) {
        var d = document.documentElement;
        var next = to || (d.dataset.theme === 'dark' ? 'light' : 'dark');
        d.classList.add('theme-anim');
        d.dataset.theme = next;
        try { localStorage.setItem('theme', next); } catch (e) {}
        clearTimeout(window.__themeAnim);
        window.__themeAnim = setTimeout(function () { d.classList.remove('theme-anim'); }, 400);
        window.dispatchEvent(new CustomEvent('theme-changed', { detail: next }));
        return next;
    };
    window.addEventListener('storage', function (e) {   // sinkron antar tab
        if (e.key === 'theme' && (e.newValue === 'light' || e.newValue === 'dark')) window.toggleTheme(e.newValue);
    });
</script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        const v = n => `rgb(var(--c-${n}) / <alpha-value>)`;
        tailwind.config = { theme: { extend: { colors: {
            topbar: v('topbar'), side: v('side'), base: v('base'), pop: v('pop'), panel: v('panel'), elev: v('elev'), hov: v('hov'),
            line: v('line'), line2: v('line2'), t1: v('t1'), t2: v('t2'), t3: v('t3'), t4: v('t4'), t5: v('t5'),
            brand: v('brand'), brand2: v('brand2'), ok: v('ok'), danger: v('danger'), warn: v('warn'), purple: v('purple'), info: v('info'),
        } } } };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        /* ===== Tema terpusat (CSS variables, nilai RGB). Default = dark; light via html[data-theme=light] ===== */
        :root, html[data-theme="dark"] {
            --c-topbar: 11 11 11;   --c-side: 23 23 23;   --c-base: 27 27 27;   --c-pop: 31 31 31;
            --c-panel: 36 36 36;    --c-elev: 41 41 41;   --c-hov: 48 48 48;    --c-input: 27 27 27;
            --c-line: 48 48 48;     --c-line2: 56 56 56;
            --c-t1: 232 232 232;    --c-t2: 212 212 212;  --c-t3: 163 163 163;  --c-t4: 119 119 119;  --c-t5: 92 92 92;
            --c-brand: 0 137 232;   --c-brand2: 21 155 255; --c-ok: 105 214 208; --c-danger: 232 91 100;
            --c-warn: 244 165 142;  --c-purple: 169 139 234; --c-info: 82 181 255;
            --shadow: 0 10px 30px rgba(0,0,0,.45);
        }
        html[data-theme="light"] {
            --c-topbar: 255 255 255; --c-side: 248 249 251; --c-base: 240 242 246; --c-pop: 255 255 255;
            --c-panel: 255 255 255;  --c-elev: 243 244 246; --c-hov: 238 241 245;  --c-input: 255 255 255;
            --c-line: 229 231 235;   --c-line2: 209 213 219;
            --c-t1: 17 24 39;        --c-t2: 55 65 81;      --c-t3: 75 85 99;      --c-t4: 107 114 128; --c-t5: 156 163 175;
            --c-brand: 0 119 204;    --c-brand2: 0 98 178;  --c-ok: 13 148 136;    --c-danger: 214 48 59;
            --c-warn: 194 90 54;     --c-purple: 124 77 220; --c-info: 2 114 190;
            --shadow: 0 10px 30px rgba(15,23,42,.14);
        }
        html { color-scheme: dark; }
        html[data-theme="light"] { color-scheme: light; }
        /* animasi transisi halus saat tema berganti (kelas sementara, dilepas setelah selesai) */
        html.theme-anim *, html.theme-anim *::before, html.theme-anim *::after {
            transition: background-color .3s ease, border-color .3s ease, color .3s ease, fill .3s ease, stroke .3s ease !important;
        }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: rgb(var(--c-base)); color: rgb(var(--c-t1)); }
        .shadow-xl { box-shadow: var(--shadow); }
        .ops-panel { background-color: rgb(var(--c-panel)); border: 1px solid rgb(var(--c-line)); border-radius: 2px; }
        .ops-panel-header { padding: .75rem 1rem; border-bottom: 1px solid rgb(var(--c-line)); display: flex; align-items: center; justify-content: space-between; gap: .75rem; }
        .ops-panel-title { font-size: .8125rem; font-weight: 600; color: rgb(var(--c-t1)); letter-spacing: .01em; }
        .ops-kpi-value { font-size: 1.75rem; line-height: 1; font-weight: 700; letter-spacing: -.02em; font-variant-numeric: tabular-nums; color: rgb(var(--c-t1)); }
        .ops-kpi-label { font-size: .6875rem; line-height: 1.25; color: rgb(var(--c-t3)); }
        .ops-input, .ops-select { background-color: rgb(var(--c-input)); border: 1px solid rgb(var(--c-line2)); border-radius: 2px; color: rgb(var(--c-t1)); font-size: .8125rem; padding: .5rem .75rem; transition: border-color 120ms, background-color 120ms; }
        .ops-input::placeholder { color: rgb(var(--c-t4)); }
        .ops-input:focus, .ops-select:focus { outline: none; border-color: rgb(var(--c-brand)); }
        .ops-input.is-invalid, .ops-select.is-invalid { border-color: rgb(var(--c-danger)); }
        .ops-select option { background-color: rgb(var(--c-input)); color: rgb(var(--c-t1)); }
        .ops-label { display: block; font-size: .75rem; font-weight: 500; color: rgb(var(--c-t3)); margin-bottom: .35rem; }
        .ops-error { font-size: 11px; color: rgb(var(--c-danger)); margin-top: .25rem; }
        .ops-btn { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; border-radius: 2px; font-size: .8125rem; font-weight: 500; padding: .5rem .875rem; cursor: pointer; position: relative; transition: background-color 120ms, border-color 120ms, color 120ms, transform 90ms, box-shadow 120ms; }
        .ops-btn:disabled { opacity: .45; cursor: not-allowed; }
        .ops-btn-primary { background-color: rgb(var(--c-brand)); color: #fff; border: 1px solid rgb(var(--c-brand)); }
        .ops-btn-primary:hover:not(:disabled) { background-color: rgb(var(--c-brand2)); border-color: rgb(var(--c-brand2)); }
        .ops-btn-secondary { background-color: rgb(var(--c-elev)); color: rgb(var(--c-t1)); border: 1px solid rgb(var(--c-line2)); }
        .ops-btn-secondary:hover:not(:disabled) { background-color: rgb(var(--c-hov)); }
        .ops-btn-danger { background-color: rgb(var(--c-danger) / .14); color: rgb(var(--c-danger)); border: 1px solid rgb(var(--c-danger) / .4); }
        .ops-btn-danger:hover:not(:disabled) { background-color: rgb(var(--c-danger)); color: #fff; }
        .ops-btn-sm { font-size: .75rem; padding: .35rem .65rem; }
        .ops-btn:active:not(:disabled):not(.is-loading) { transform: scale(.96); }
        .ops-btn.is-loading { pointer-events: none; cursor: progress; }
        .ops-btn.is-loading:disabled { opacity: .75; cursor: progress; }
        .btn-spinner { width: .9em; height: .9em; border: 2px solid currentColor; border-right-color: transparent; border-radius: 50%; display: inline-block; flex-shrink: 0; animation: btn-spin .6s linear infinite; }
        @keyframes btn-spin { to { transform: rotate(360deg); } }
        .btn-spin-icon svg { animation: btn-spin .8s linear infinite; }
        @media (prefers-reduced-motion: reduce) { .btn-spinner, .btn-spin-icon svg { animation-duration: 1.6s; } html.theme-anim * { transition: none !important; } }
        .ops-table { width: 100%; border-collapse: collapse; text-align: left; font-size: .8125rem; }
        .ops-table thead th { background-color: rgb(var(--c-side)); color: rgb(var(--c-t3)); font-size: .6875rem; font-weight: 500; letter-spacing: .03em; padding: .625rem .875rem; border-bottom: 1px solid rgb(var(--c-line2)); white-space: nowrap; }
        .ops-table tbody td { padding: .625rem .875rem; height: 44px; border-bottom: 1px solid rgb(var(--c-line)); color: rgb(var(--c-t1)); vertical-align: middle; }
        .ops-table tbody tr:hover { background-color: rgb(var(--c-hov)); }
        .ops-table tbody tr:last-child td { border-bottom: 0; }
    </style>
    @stack('head')
</head>
<body class="text-t1 antialiased min-h-screen flex flex-col" x-data="{ sidebarOpen: false, profileOpen: false }"
      @keydown.escape.window="profileOpen = false; sidebarOpen = false">
@yield('body')
<script>
/* Tombol eksekusi: animasi loading + otomatis disable agar tidak terjadi klik ganda (semua halaman). */
window.setBtnLoading = function (btn, on, text) {
    if (!btn) return;
    if (on) {
        if (btn.classList.contains('is-loading')) return;
        btn.dataset.origHtml = btn.innerHTML;
        btn.classList.add('is-loading');
        btn.setAttribute('aria-busy', 'true');
        if (btn.tagName === 'BUTTON') btn.disabled = true; else btn.setAttribute('aria-disabled', 'true');
        const label = text || btn.dataset.loadingText;
        const spin = '<span class="btn-spinner" aria-hidden="true"></span>';
        btn.innerHTML = label ? spin + '<span>' + label + '</span>' : spin + btn.innerHTML.replace(/<svg[\s\S]*?<\/svg>/i, '');
    } else if (btn.classList.contains('is-loading')) {
        btn.classList.remove('is-loading');
        btn.removeAttribute('aria-busy'); btn.removeAttribute('aria-disabled');
        if (btn.tagName === 'BUTTON') btn.disabled = false;
        if (btn.dataset.origHtml !== undefined) btn.innerHTML = btn.dataset.origHtml;
    }
};
(function () {
    const defaults = { 'Simpan': 'Menyimpan...', 'Masuk': 'Memproses...', 'Keluar': 'Keluar...', 'Ya, Hapus': 'Menghapus...' };
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (form.dataset.submitting === '1') { e.preventDefault(); return; }
        form.dataset.submitting = '1';
        const btns = form.querySelectorAll('button:not([type=button]), input[type=submit]');
        btns.forEach(b => {
            const t = (b.textContent || '').trim();
            const txt = b.dataset.loadingText || Object.entries(defaults).find(([k]) => t.startsWith(k))?.[1] || 'Memproses...';
            setBtnLoading(b, true, txt);
        });
    }, true);
    // Tautan bergaya tombol (navigasi): animasi + cegah klik ganda
    document.addEventListener('click', function (e) {
        const a = e.target.closest('a.ops-btn[href]');
        if (!a) return;
        if (a.classList.contains('is-loading')) { e.preventDefault(); return; }
        if (a.target === '_blank' || e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) return;
        setBtnLoading(a, true);
    });
    // Kembali via tombol Back (bfcache): reset state
    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) return;
        document.querySelectorAll('form[data-submitting]').forEach(f => delete f.dataset.submitting);
        document.querySelectorAll('.ops-btn.is-loading').forEach(b => setBtnLoading(b, false));
    });
})();
</script>
@stack('scripts')
</body>
</html>
