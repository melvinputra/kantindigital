<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Penjual') — KANTIN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={corePlugins:{preflight:false}}</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; background-color: #FCFCFC; background-image: radial-gradient(#e5e5e5 0.5px, transparent 0.5px); background-size: 24px 24px; }
        .KANTIN-nav-link { color: #a3a3a3; text-decoration: none; font-size: 11px; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; padding: 6px 16px; border-radius: 12px; display: flex; align-items: center; gap: 6px; transition: all 0.2s; }
        .KANTIN-nav-link:hover { color: #171717; background: #f5f5f5; }
        .KANTIN-nav-link.active { color: #854d0e; background: #fef9c3; }
        .KANTIN-flash { animation: flashSlide 0.4s ease-out; }
        @keyframes flashSlide { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
    @stack('styles')
</head>
<body class="text-neutral-900 selection:bg-yellow-200">

    {{-- Top Navigation --}}
    <nav class="sticky top-0 z-50 px-4 sm:px-6 py-4">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white/70 backdrop-blur-xl border border-neutral-200/50 rounded-[2rem] px-4 sm:px-8 h-16 flex items-center justify-between shadow-sm shadow-neutral-100">
                {{-- Left: Brand + Nav --}}
                <div class="flex items-center gap-4 lg:gap-10">
                    <a href="/" class="text-xl font-semibold tracking-tighter text-neutral-950 italic no-underline flex-shrink-0">KANTIN<span class="text-yellow-400">.</span></a>

                    <div class="hidden md:flex items-center gap-1">
                        <a href="{{ route('penjual.dashboard') }}" class="KANTIN-nav-link {{ request()->routeIs('penjual.dashboard') ? 'active' : '' }}">
                            <iconify-icon icon="solar:home-2-linear" style="font-size:16px;"></iconify-icon> Dashboard
                        </a>
                        <a href="{{ route('penjual.menus.index') }}" class="KANTIN-nav-link {{ request()->routeIs('penjual.menus.*') ? 'active' : '' }}">
                            <iconify-icon icon="solar:plate-linear" style="font-size:16px;"></iconify-icon> Menu
                        </a>
                        <a href="{{ route('penjual.orders.index') }}" class="KANTIN-nav-link {{ request()->routeIs('penjual.orders.*') ? 'active' : '' }}">
                            <iconify-icon icon="solar:bag-4-linear" style="font-size:16px;"></iconify-icon> Pesanan
                        </a>
                        <a href="{{ route('penjual.laporan.index') }}" class="KANTIN-nav-link {{ request()->routeIs('penjual.laporan.*') ? 'active' : '' }}">
                            <iconify-icon icon="solar:chart-2-linear" style="font-size:16px;"></iconify-icon> Laporan
                        </a>
                    </div>
                </div>

                {{-- Right: Status + Profile --}}
                <div class="flex items-center gap-3 sm:gap-5">
                    <div class="hidden sm:flex flex-col items-end">
                        <span class="text-neutral-400 font-semibold" style="font-size:9px; letter-spacing:0.1em; text-transform:uppercase;">Stand Aktif</span>
                        <div class="flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse inline-block"></span>
                            <span class="text-xs font-semibold tracking-tight text-neutral-950">{{ auth()->user()->stand->name ?? 'Stand' }}</span>
                        </div>
                    </div>
                    <div class="h-8 w-px bg-neutral-200 hidden sm:block"></div>

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="w-10 h-10 rounded-full bg-neutral-50 border border-neutral-200 text-neutral-500 flex items-center justify-center hover:bg-red-50 hover:text-red-500 hover:border-red-200 transition-all duration-300" title="Logout">
                            <iconify-icon icon="solar:logout-2-linear" style="font-size:18px;"></iconify-icon>
                        </button>
                    </form>

                    {{-- Avatar --}}
                    <div class="w-10 h-10 rounded-full bg-yellow-400 text-neutral-950 flex items-center justify-center font-bold text-xs shadow-lg shadow-yellow-400/20 flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- Page Header + Content --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 pb-28 md:pb-8">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-yellow-500 font-bold block mb-1" style="font-size:10px; letter-spacing:0.2em; text-transform:uppercase;">{{ auth()->user()->stand->name ?? 'Stand' }}</span>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tighter text-neutral-950 leading-tight">@yield('page-title', 'Dashboard')</h1>
            </div>
            @hasSection('header-actions')
                <div class="flex items-center gap-3">
                    @yield('header-actions')
                </div>
            @endif
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="KANTIN-flash mb-6 bg-green-50 border border-green-200 rounded-2xl px-5 py-4 flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-green-100 flex items-center justify-center flex-shrink-0">
                    <iconify-icon icon="solar:check-circle-linear" class="text-green-600" style="font-size:18px;"></iconify-icon>
                </div>
                <p class="text-sm text-green-800 font-medium flex-1 mb-0">{{ session('success') }}</p>
                <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-green-600 transition-colors flex-shrink-0">
                    <iconify-icon icon="solar:close-circle-linear" style="font-size:18px;"></iconify-icon>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="KANTIN-flash mb-6 bg-red-50 border border-red-200 rounded-2xl px-5 py-4 flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                    <iconify-icon icon="solar:danger-triangle-linear" class="text-red-600" style="font-size:18px;"></iconify-icon>
                </div>
                <p class="text-sm text-red-800 font-medium flex-1 mb-0">{{ session('error') }}</p>
                <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600 transition-colors flex-shrink-0">
                    <iconify-icon icon="solar:close-circle-linear" style="font-size:18px;"></iconify-icon>
                </button>
            </div>
        @endif

        {{-- Main Content --}}
        @yield('content')
    </main>

    {{-- Mobile Bottom Navigation --}}
    <div class="md:hidden fixed bottom-4 left-4 right-4 z-50">
        <div class="bg-neutral-950/90 backdrop-blur-xl border border-white/10 rounded-[2rem] px-6 h-16 flex items-center justify-between shadow-2xl">
            <a href="{{ route('penjual.dashboard') }}" class="flex flex-col items-center gap-1 no-underline {{ request()->routeIs('penjual.dashboard') ? 'text-yellow-400' : 'text-neutral-500' }}">
                <iconify-icon icon="solar:home-2-linear" style="font-size:20px;"></iconify-icon>
                <span class="font-bold" style="font-size:8px; letter-spacing:0.1em; text-transform:uppercase;">Home</span>
            </a>
            <a href="{{ route('penjual.orders.index') }}" class="flex flex-col items-center gap-1 no-underline {{ request()->routeIs('penjual.orders.*') ? 'text-yellow-400' : 'text-neutral-500' }}">
                <iconify-icon icon="solar:bag-4-linear" style="font-size:20px;"></iconify-icon>
                <span class="font-bold" style="font-size:8px; letter-spacing:0.1em; text-transform:uppercase;">Pesanan</span>
            </a>
            <a href="{{ route('penjual.menus.index') }}" class="flex flex-col items-center gap-1 no-underline {{ request()->routeIs('penjual.menus.*') ? 'text-yellow-400' : 'text-neutral-500' }}">
                <iconify-icon icon="solar:plate-linear" style="font-size:20px;"></iconify-icon>
                <span class="font-bold" style="font-size:8px; letter-spacing:0.1em; text-transform:uppercase;">Menu</span>
            </a>
            <a href="{{ route('penjual.laporan.index') }}" class="flex flex-col items-center gap-1 no-underline {{ request()->routeIs('penjual.laporan.*') ? 'text-yellow-400' : 'text-neutral-500' }}">
                <iconify-icon icon="solar:chart-2-linear" style="font-size:20px;"></iconify-icon>
                <span class="font-bold" style="font-size:8px; letter-spacing:0.1em; text-transform:uppercase;">Laporan</span>
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

{{-- Custom Confirm Modal --}}
<div id="confirmModal" class="fixed inset-0 z-[9999] flex items-center justify-center hidden" aria-modal="true" role="dialog">
    <div id="confirmOverlay" class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
    <div class="relative bg-white rounded-[2rem] shadow-2xl shadow-neutral-300/60 p-8 max-w-sm w-full mx-4 border border-neutral-100" style="animation: confirmPop .18s cubic-bezier(.4,1.6,.6,1) both;">
        <div class="w-12 h-12 rounded-2xl bg-yellow-50 border border-yellow-100 flex items-center justify-center mb-5">
            <iconify-icon icon="solar:question-circle-linear" style="font-size:26px;" class="text-yellow-500"></iconify-icon>
        </div>
        <p class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest mb-1">Konfirmasi</p>
        <p id="confirmMessage" class="text-base font-semibold text-neutral-950 tracking-tight mb-6">Lanjutkan aksi ini?</p>
        <div class="flex gap-3">
            <button id="confirmCancel" class="flex-1 py-3 rounded-xl border border-neutral-200 text-xs font-bold uppercase tracking-widest text-neutral-500 hover:bg-neutral-50 transition-all">Batal</button>
            <button id="confirmOk" class="flex-1 py-3 rounded-xl bg-neutral-950 text-white text-xs font-bold uppercase tracking-widest hover:bg-yellow-400 hover:text-neutral-950 transition-all duration-300">Ya, Lanjutkan</button>
        </div>
    </div>
</div>
<style>
@keyframes confirmPop { from { opacity:0; transform:scale(.92) translateY(8px); } to { opacity:1; transform:scale(1) translateY(0); } }
</style>
<script>
function showConfirm(message, onConfirm, { okLabel = 'Ya, Lanjutkan', okClass = 'bg-neutral-950 text-white hover:bg-yellow-400 hover:text-neutral-950' } = {}) {
    const modal   = document.getElementById('confirmModal');
    const msgEl   = document.getElementById('confirmMessage');
    const okBtn   = document.getElementById('confirmOk');
    const cancelBtn = document.getElementById('confirmCancel');
    const overlay = document.getElementById('confirmOverlay');
    msgEl.textContent = message;
    okBtn.textContent = okLabel;
    okBtn.className = 'flex-1 py-3 rounded-xl text-xs font-bold uppercase tracking-widest transition-all duration-300 ' + okClass;
    modal.classList.remove('hidden');
    function close() { modal.classList.add('hidden'); }
    const newOk = okBtn.cloneNode(true);
    newOk.textContent = okLabel;
    newOk.className = okBtn.className;
    okBtn.parentNode.replaceChild(newOk, okBtn);
    const newCancel = cancelBtn.cloneNode(true);
    cancelBtn.parentNode.replaceChild(newCancel, cancelBtn);
    document.getElementById('confirmOk').addEventListener('click', function() { close(); onConfirm(); }, { once: true });
    document.getElementById('confirmCancel').addEventListener('click', close, { once: true });
    overlay.addEventListener('click', close, { once: true });
    document.addEventListener('keydown', function esc(e) { if (e.key === 'Escape') { close(); document.removeEventListener('keydown', esc); } });
}
</script>
</body>
</html>
