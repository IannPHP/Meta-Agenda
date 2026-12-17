<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MetaAgenda — @yield('title', 'Sistema Acadêmico')</title>
    @include('partials.meta')
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 50:'#eef2ff', 100:'#e0e7ff', 200:'#c7d2fe', 300:'#a5b4fc', 400:'#818cf8', 500:'#6366f1', 600:'#4f46e5', 700:'#4338ca', 800:'#3730a3', 900:'#1e1b4b', 950:'#0f0e2e' },
                        amber: { 400:'#fbbf24', 500:'#f59e0b' },
                        slate: { 50:'#f8fafc', 100:'#f1f5f9', 200:'#e2e8f0', 300:'#cbd5e1', 400:'#94a3b8', 500:'#64748b', 600:'#475569', 700:'#334155', 800:'#1e293b', 900:'#0f172a', 950:'#020617' },
                    },
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'], mono: ['DM Mono', 'monospace'] },
                }
            }
        }
    </script>
    <style>
        .ms { font-family: 'Material Symbols Rounded'; font-variation-settings: 'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; }
        .ms-fill { font-variation-settings: 'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24; }
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .sidebar-link.active { background: #eef2ff; color: #4338ca; font-weight: 700; }
        .sidebar-link.active .ms { color: #4338ca; }
        input, select, textarea { font-family: 'Plus Jakarta Sans', sans-serif !important; }
        .modal-overlay { backdrop-filter: blur(4px); }
        /* Celular: cada linha das tabelas vira um cartão, com o nome da coluna ao lado do valor */
        @media (max-width: 767px) {
            main table, main table tbody, main table tr, main table td { display: block; width: 100%; }
            main table thead { display: none; }
            main table tr { padding: .75rem 1rem; border-bottom: 1px solid #f1f5f9; }
            main table td { display: flex; justify-content: space-between; align-items: center; gap: .75rem; padding: .3rem 0 !important; text-align: right !important; }
            main table td::before { content: attr(data-l); font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #94a3b8; text-align: left; flex-shrink: 0; }
            main table td[data-l=""]::before, main table td:not([data-l])::before { display: none; }
            main table td:not([data-l]), main table td[data-l=""] { justify-content: flex-end; }
            main table td > * { min-width: 0; overflow-wrap: anywhere; }
            /* 1ª coluna é o título do cartão: sem rótulo, alinhada à esquerda */
            main table td:first-child { justify-content: flex-start; text-align: left !important; padding-bottom: .5rem !important; }
            main table td:first-child::before { display: none; }
        }
        /* Celular: botões do topo numa linha própria, dividindo a largura */
        @media (max-width: 1023px) {
            #acoes-topo { width: 100%; flex-wrap: wrap; }
            #acoes-topo > * { flex: 1 1 9rem; min-width: 0; justify-content: center; padding: .55rem .5rem !important; font-size: .8rem; white-space: nowrap; }
            #acoes-topo > * .ms { font-size: 1.15rem; }
        }
        @keyframes fadeIn { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }
        .animate-in { animation: fadeIn .25s ease forwards; }
        @keyframes slideIn { from{opacity:0;transform:scale(.96)} to{opacity:1;transform:scale(1)} }
        .modal-box { animation: slideIn .2s ease forwards; }
    </style>
    @yield('head')
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex">

{{-- SIDEBAR --}}
{{-- Fundo escuro atrás do menu no celular --}}
<div id="sidebar-fundo" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden" onclick="menuLateral(false)"></div>

<aside class="w-64 max-w-[85vw] h-screen h-[100dvh] bg-white border-r border-slate-200 flex flex-col fixed top-0 left-0 z-40 shadow-sm -translate-x-full lg:translate-x-0 transition-transform duration-200" id="sidebar">
    {{-- Logo --}}
    <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-100">
        <div class="w-8 h-8 rounded-lg bg-brand-900 flex items-center justify-center">
            <span class="ms text-white text-sm ms-fill">school</span>
        </div>
        <div>
            <span class="font-extrabold text-brand-900 text-base tracking-tight"><a href="{{ url('/') }}" title="Ir para a tela inicial" style="color:inherit;text-decoration:none;cursor:pointer">MetaAgenda</a></span>
            <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-widest -mt-0.5">@yield('sidebar-role', 'Sistema')</p>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 py-4 px-3 space-y-0.5 overflow-y-auto">
        @yield('sidebar-nav')
    </nav>

    {{-- User --}}
    <div class="border-t border-slate-100 p-4">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-brand-900 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name ?? 'Usuário', 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-slate-800 truncate">@yield('user-name', 'Usuário')</p>
                <p class="text-xs text-slate-400 truncate">@yield('user-role', '')</p>
            </div>
            @yield('sidebar-logout')
        </div>
    </div>
</aside>

{{-- MAIN --}}
<div class="flex-1 lg:ml-64 flex flex-col min-h-screen min-w-0 w-full">
    {{-- Top bar --}}
    <header class="min-h-16 py-2 bg-white border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 px-4 lg:px-8 sticky top-0 z-20">
        <button type="button" onclick="menuLateral(true)" class="lg:hidden -ml-1 mr-1 w-10 h-10 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-100" aria-label="Abrir menu">
            <span class="ms">menu</span>
        </button>
        <div class="flex-1 min-w-0">
            <h1 class="font-bold text-slate-900 text-base lg:text-lg truncate">@yield('page-title', '')</h1>
            <p class="text-xs text-slate-400">@yield('page-subtitle', '')</p>
        </div>
        <div id="acoes-topo" class="flex items-center gap-2 lg:gap-3 empty:hidden">
            @yield('header-actions')
        </div>
    </header>

    {{-- Alerts --}}
    <div class="px-4 lg:px-8 pt-4">
        @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-sm font-medium mb-4 animate-in">
            <span class="ms ms-fill text-emerald-500">check_circle</span>
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 text-sm font-medium mb-4 animate-in">
            <span class="ms ms-fill text-red-500">error</span>
            {{ session('error') }}
        </div>
        @endif
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 text-sm font-medium mb-4 animate-in">
            <div class="flex items-center gap-2 mb-1"><span class="ms ms-fill text-red-500">error</span><strong>Erros encontrados:</strong></div>
            <ul class="list-disc list-inside space-y-0.5 ml-6">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
        @endif
    </div>

    {{-- Content --}}
    <main class="flex-1 px-4 lg:px-8 pb-12 min-w-0">
        @yield('content')
    </main>
</div>

@yield('modals')
<script>
    // Menu lateral vira gaveta no celular (abre pelo botão ☰ do topo).
    function menuLateral(abrir) {
        document.getElementById('sidebar').classList.toggle('-translate-x-full', !abrir);
        document.getElementById('sidebar-fundo').classList.toggle('hidden', !abrir);
    }
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') menuLateral(false); });
    // Põe o nome da coluna em cada célula (usado no celular, onde a tabela vira cartões).
    document.querySelectorAll('main table').forEach(function (t) {
        var nomes = Array.from(t.querySelectorAll('thead th')).map(function (th) { return th.innerText.trim(); });
        t.querySelectorAll('tbody tr').forEach(function (tr) {
            Array.from(tr.children).forEach(function (td, i) {
                if (td.colSpan > 1) return;
                var n = nomes[i] || '';
                td.setAttribute('data-l', /^a[cç][oõ]es$/i.test(n) ? '' : n);
            });
        });
    });
</script>
@yield('scripts')
</body>
</html>
