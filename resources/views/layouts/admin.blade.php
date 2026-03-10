<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') � KANTIN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-[#FCFCFC] text-neutral-900 font-['Inter'] antialiased min-h-screen" style="background-image: radial-gradient(#e5e5e5 0.5px, transparent 0.5px); background-size: 24px 24px;">

@php
    $pendingTopups = \App\Models\Transaction::where('type','topup')->where('status','pending')->count();
    $navItems = [
        ['route' => 'admin.dashboard',    'icon' => 'solar:home-2-linear',             'label' => 'Dashboard', 'match' => 'admin.dashboard'],
        ['route' => 'admin.stands.index', 'icon' => 'solar:shop-linear',               'label' => 'Stand',     'match' => 'admin.stands.*'],
        ['route' => 'admin.users.index',  'icon' => 'solar:users-group-rounded-linear', 'label' => 'Users',     'match' => 'admin.users.*'],
        ['route' => 'admin.laporan.index','icon' => 'solar:chart-2-linear',             'label' => 'Laporan',   'match' => 'admin.laporan.*'],
        ['route' => 'admin.topups.index', 'icon' => 'solar:wallet-money-linear',        'label' => 'Top Up',    'match' => 'admin.topups.*', 'badge' => $pendingTopups],
    ];
@endphp

<div class="flex min-h-screen">

    {{-- ===== SIDEBAR ===== --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-neutral-950 flex flex-col transition-transform duration-300 -translate-x-full md:translate-x-0">

        {{-- Logo --}}
        <div class="px-6 py-6 border-b border-white/5">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-semibold tracking-tighter text-white italic no-underline">
                KANTIN<span class="text-yellow-400">.</span>
            </a>
            <div class="mt-1 flex items-center gap-1.5">
                <iconify-icon icon="solar:shield-check-linear" style="font-size:11px;" class="text-yellow-400"></iconify-icon>
                <span class="text-[9px] font-bold text-yellow-400 uppercase tracking-[0.2em]">Admin Panel</span>
            </div>
        </div>

        {{-- Nav Items --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @foreach($navItems as $item)
            @php $active = request()->routeIs($item['match']); @endphp
            <a href="{{ route($item['route']) }}"
               class="group flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all no-underline relative {{ $active ? 'bg-yellow-400/15 text-yellow-400' : 'text-neutral-400 hover:bg-white/5 hover:text-white' }}">
                <iconify-icon icon="{{ $item['icon'] }}" style="font-size:18px;" class="shrink-0"></iconify-icon>
                <span class="text-[11px] font-semibold uppercase tracking-widest">{{ $item['label'] }}</span>
                @if(!empty($item['badge']) && $item['badge'] > 0)
                    <span class="ml-auto w-5 h-5 bg-yellow-400 text-neutral-950 text-[9px] font-bold rounded-full flex items-center justify-center shrink-0">{{ $item['badge'] }}</span>
                @endif
                @if($active)
                    <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-5 bg-yellow-400 rounded-r-full"></span>
                @endif
            </a>
            @endforeach
        </nav>

        {{-- User + Logout --}}
        <div class="px-3 py-4 border-t border-white/5">
            <div class="flex items-center gap-3 px-3 py-2 rounded-xl bg-white/5 mb-2">
                <div class="w-8 h-8 rounded-full bg-yellow-400/20 border border-yellow-400/30 flex items-center justify-center shrink-0">
                    @php $initials = collect(explode(' ', auth()->user()->name))->map(fn($w) => strtoupper(substr($w,0,1)))->take(2)->join(''); @endphp
                    <span class="text-[10px] font-bold text-yellow-400">{{ $initials }}</span>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[9px] text-neutral-500 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-neutral-400 hover:bg-yellow-400/10 hover:text-yellow-400 transition-all text-[11px] font-semibold uppercase tracking-widest">
                    <iconify-icon icon="solar:logout-2-linear" style="font-size:18px;"></iconify-icon> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Sidebar Overlay (mobile) --}}
    <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden" onclick="closeSidebar()"></div>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="flex-1 flex flex-col md:ml-64 min-h-screen">

        {{-- Top Bar --}}
        <header class="sticky top-0 z-20 bg-white/80 backdrop-blur border-b border-neutral-200/60 px-3 sm:px-6 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <button onclick="openSidebar()" class="md:hidden w-8 h-8 flex items-center justify-center text-neutral-600 hover:text-neutral-950 transition-all">
                    <iconify-icon icon="solar:hamburger-menu-linear" style="font-size:22px;"></iconify-icon>
                </button>
                <div>
                    <h1 class="text-sm font-semibold tracking-tight text-neutral-950 leading-none">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-[10px] text-neutral-400 mt-0.5">Admin Panel � KANTIN E-Canteen</p>
                </div>
            </div>
            @hasSection('header-actions')
                <div class="flex items-center gap-3">
                    @yield('header-actions')
                </div>
            @endif
        </header>

        {{-- Page Content --}}
        <main class="flex-1 p-3 sm:p-6">
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-2xl px-5 py-4 flex items-center gap-3">
                    <iconify-icon icon="solar:check-circle-linear" class="text-green-600 shrink-0" style="font-size:18px;"></iconify-icon>
                    <p class="text-sm text-green-800 font-medium flex-1">{{ session('success') }}</p>
                    <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-green-600 shrink-0">
                        <iconify-icon icon="solar:close-circle-linear" style="font-size:18px;"></iconify-icon>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 rounded-2xl px-5 py-4 flex items-center gap-3">
                    <iconify-icon icon="solar:danger-triangle-linear" class="text-red-600 shrink-0" style="font-size:18px;"></iconify-icon>
                    <p class="text-sm text-red-800 font-medium flex-1">{{ session('error') }}</p>
                    <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600 shrink-0">
                        <iconify-icon icon="solar:close-circle-linear" style="font-size:18px;"></iconify-icon>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.remove('-translate-x-full');
        document.getElementById('sidebarOverlay').classList.remove('hidden');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.add('-translate-x-full');
        document.getElementById('sidebarOverlay').classList.add('hidden');
    }
</script>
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
