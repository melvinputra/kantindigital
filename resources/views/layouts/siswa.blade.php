<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Siswa Dashboard') — KANTIN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-[#FCFCFC] text-neutral-900 font-['Inter'] antialiased selection:bg-yellow-200" style="background-image: radial-gradient(#e5e5e5 0.5px, transparent 0.5px); background-size: 24px 24px;">

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 px-3 sm:px-6 py-4">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white/70 backdrop-blur-xl border border-neutral-200/50 rounded-[2rem] px-4 sm:px-8 h-16 flex items-center justify-between shadow-sm shadow-neutral-100">
                <div class="flex items-center gap-4 md:gap-12">
                    <a href="{{ route('siswa.dashboard') }}" class="text-xl font-semibold tracking-tighter text-neutral-950 italic">KANTIN<span class="text-yellow-400">.</span></a>
                    <div class="hidden md:flex items-center gap-2">
                        <div class="bg-green-500 w-2 h-2 rounded-full animate-pulse"></div>
                        <span class="text-[10px] font-bold text-neutral-500 uppercase tracking-widest">Kantin Terbuka</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-4">
                    {{-- Saldo Badge --}}
                    <a href="{{ route('siswa.wallet.index') }}" class="hidden sm:flex items-center gap-2 px-4 py-2 rounded-full bg-neutral-50 border border-neutral-200 hover:border-yellow-400 transition-all">
                        <iconify-icon icon="solar:wallet-money-linear" style="font-size: 16px;" class="text-yellow-500"></iconify-icon>
                        <span class="text-xs font-semibold text-neutral-950">Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }}</span>
                    </a>
                    {{-- Cart Button --}}
                    @php $cartCount = array_sum(session('cart', [])); @endphp
                    <a href="{{ route('siswa.cart.index') }}" class="relative w-10 h-10 rounded-full bg-neutral-50 border border-neutral-200 text-neutral-950 flex items-center justify-center hover:bg-neutral-950 hover:text-white transition-all duration-500 group">
                        <iconify-icon icon="solar:cart-large-minimalistic-linear" style="font-size: 20px;"></iconify-icon>
                        <span class="absolute -top-1 -right-1 w-5 h-5 bg-yellow-400 text-neutral-950 text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white cart-badge {{ $cartCount > 0 ? '' : 'hidden' }}" id="navCartBadge">{{ $cartCount }}</span>
                    </a>
                    {{-- Notification Bell --}}
                    <div class="relative" id="notifWrapper">
                        <button onclick="toggleNotifPanel()" class="relative w-10 h-10 rounded-full bg-neutral-50 border border-neutral-200 text-neutral-950 flex items-center justify-center hover:bg-neutral-950 hover:text-white transition-all duration-500">
                            <iconify-icon icon="solar:bell-linear" style="font-size: 20px;"></iconify-icon>
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white hidden" id="notifBadge">0</span>
                        </button>
                        <div id="notifPanel" class="hidden absolute right-0 top-12 w-72 sm:w-80 bg-white border border-neutral-200 rounded-2xl shadow-xl z-50 overflow-hidden">
                            <div class="px-4 py-3 border-b border-neutral-100 flex items-center justify-between">
                                <span class="text-xs font-semibold text-neutral-950">Notifikasi</span>
                                <button onclick="markAllNotifRead()" class="text-[10px] font-bold text-yellow-500 hover:text-yellow-600 uppercase tracking-widest">Tandai semua</button>
                            </div>
                            <div id="notifList" class="max-h-72 overflow-y-auto">
                                <div class="px-4 py-8 text-center text-xs text-neutral-400">Memuat...</div>
                            </div>
                        </div>
                    </div>
                    <div class="h-8 w-px bg-neutral-200 hidden sm:block"></div>
                    <div class="flex items-center gap-3">
                        <div class="hidden sm:flex flex-col items-end">
                            <span class="text-xs font-semibold tracking-tight text-neutral-950">{{ auth()->user()->name }}</span>
                            <span class="text-[9px] uppercase tracking-widest text-neutral-400 font-semibold">Siswa</span>
                        </div>
                        {{-- Avatar --}}
                        @php
                            $initials = collect(explode(' ', auth()->user()->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                        @endphp
                        <div class="relative group">
                            <div class="w-10 h-10 rounded-full bg-neutral-950 text-white flex items-center justify-center font-bold text-xs border-2 border-white shadow-xl cursor-pointer" onclick="document.getElementById('userDropdown').classList.toggle('hidden')">
                                {{ $initials }}
                            </div>
                            <div id="userDropdown" class="hidden absolute right-0 top-12 w-48 bg-white border border-neutral-200 rounded-2xl shadow-xl py-2 z-50">
                                <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-neutral-50 transition-all">
                                    <iconify-icon icon="solar:home-smile-linear" style="font-size: 16px;"></iconify-icon> Dashboard
                                </a>
                                <a href="{{ route('siswa.profile.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-neutral-50 transition-all">
                                    <iconify-icon icon="solar:user-linear" style="font-size: 16px;"></iconify-icon> Profil
                                </a>
                                <a href="{{ route('siswa.wallet.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-neutral-50 transition-all">
                                    <iconify-icon icon="solar:wallet-money-linear" style="font-size: 16px;"></iconify-icon> Canteen Pay
                                </a>
                                <hr class="my-1 border-neutral-100">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-500 hover:bg-red-50 transition-all">
                                        <iconify-icon icon="solar:logout-2-linear" style="font-size: 16px;"></iconify-icon> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-3 sm:px-6 py-8 pb-32">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-2xl flex items-center justify-between" id="alertSuccess">
                <div class="flex items-center gap-3">
                    <iconify-icon icon="solar:check-circle-linear" style="font-size: 20px;" class="text-green-500"></iconify-icon>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button onclick="document.getElementById('alertSuccess').remove()" class="text-green-400 hover:text-green-600">
                    <iconify-icon icon="solar:close-circle-linear" style="font-size: 18px;"></iconify-icon>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-2xl flex items-center justify-between" id="alertError">
                <div class="flex items-center gap-3">
                    <iconify-icon icon="solar:danger-triangle-linear" style="font-size: 20px;" class="text-red-500"></iconify-icon>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
                <button onclick="document.getElementById('alertError').remove()" class="text-red-400 hover:text-red-600">
                    <iconify-icon icon="solar:close-circle-linear" style="font-size: 18px;"></iconify-icon>
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer Mobile Navigation -->
    <div class="fixed bottom-6 left-6 right-6 z-50">
        <div class="max-w-md mx-auto bg-neutral-950/90 backdrop-blur-xl border border-white/10 rounded-[2rem] px-8 h-16 flex items-center justify-between shadow-2xl">
            <a href="{{ route('siswa.dashboard') }}" class="{{ request()->routeIs('siswa.dashboard') ? 'text-yellow-400' : 'text-neutral-500' }} flex flex-col items-center gap-1 hover:text-white transition-all">
                <iconify-icon icon="solar:home-smile-linear" style="font-size: 20px;"></iconify-icon>
                <span class="text-[8px] font-bold uppercase tracking-widest">Home</span>
            </a>
            <a href="{{ route('siswa.stands.index') }}" class="{{ request()->routeIs('siswa.stands.*') ? 'text-yellow-400' : 'text-neutral-500' }} flex flex-col items-center gap-1 hover:text-white transition-all">
                <iconify-icon icon="solar:shop-2-linear" style="font-size: 20px;"></iconify-icon>
                <span class="text-[8px] font-bold uppercase tracking-widest">Stand</span>
            </a>
            <a href="{{ route('siswa.cart.index') }}" class="relative {{ request()->routeIs('siswa.cart.*') ? 'text-yellow-400' : 'text-neutral-500' }} flex flex-col items-center gap-1 hover:text-white transition-all">
                <iconify-icon icon="solar:cart-large-minimalistic-linear" style="font-size: 20px;"></iconify-icon>
                <span class="text-[8px] font-bold uppercase tracking-widest">Keranjang</span>
                @if($cartCount > 0)
                <span class="absolute -top-1 right-0 w-4 h-4 bg-yellow-400 text-neutral-950 text-[8px] font-bold rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                @endif
            </a>
            <a href="{{ route('siswa.orders.index') }}" class="{{ request()->routeIs('siswa.orders.*') ? 'text-yellow-400' : 'text-neutral-500' }} flex flex-col items-center gap-1 hover:text-white transition-all">
                <iconify-icon icon="solar:bill-list-linear" style="font-size: 20px;"></iconify-icon>
                <span class="text-[8px] font-bold uppercase tracking-widest">Riwayat</span>
            </a>
            <a href="{{ route('siswa.wallet.index') }}" class="{{ request()->routeIs('siswa.wallet.*') ? 'text-yellow-400' : 'text-neutral-500' }} flex flex-col items-center gap-1 hover:text-white transition-all">
                <iconify-icon icon="solar:wallet-money-linear" style="font-size: 20px;"></iconify-icon>
                <span class="text-[8px] font-bold uppercase tracking-widest">Saldo</span>
            </a>
        </div>
    </div>

    <script>
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('userDropdown');
            if (dropdown && !e.target.closest('.relative.group')) {
                dropdown.classList.add('hidden');
            }
        });

        // Global add-to-cart function
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        function addToCart(menuId, btn) {
            if (btn) btn.disabled = true;

            fetch('{{ route("siswa.cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ menu_id: menuId, quantity: 1 })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    // Update badge
                    const badge = document.getElementById('navCartBadge');
                    if (badge) {
                        badge.textContent = data.cart_count;
                        badge.classList.remove('hidden');
                    }
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message || 'Gagal menambahkan ke keranjang', 'error');
                }
            })
            .catch(() => showToast('Terjadi kesalahan', 'error'))
            .finally(() => { if (btn) btn.disabled = false; });
        }

        // Toast notification
        function showToast(message, type) {
            const toast = document.createElement('div');
            toast.className = `fixed top-24 right-6 z-[100] px-6 py-4 rounded-2xl shadow-xl text-sm font-medium flex items-center gap-3 transition-all duration-500 transform translate-x-full ${type === 'success' ? 'bg-green-50 border border-green-200 text-green-800' : 'bg-red-50 border border-red-200 text-red-800'}`;
            toast.innerHTML = `<iconify-icon icon="${type === 'success' ? 'solar:check-circle-linear' : 'solar:danger-triangle-linear'}" style="font-size: 18px;"></iconify-icon> ${message}`;
            document.body.appendChild(toast);
            requestAnimationFrame(() => toast.classList.remove('translate-x-full'));
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => toast.remove(), 500);
            }, 2500);
        }
    </script>
    <script>
        // Notification system
        let lastNotifCount = 0;

        function toggleNotifPanel() {
            const panel = document.getElementById('notifPanel');
            panel.classList.toggle('hidden');
            if (!panel.classList.contains('hidden')) fetchNotifications();
        }

        function fetchNotifications() {
            fetch('{{ route("siswa.notifications.index") }}', {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            })
            .then(r => r.json())
            .then(data => {
                const badge = document.getElementById('notifBadge');
                if (data.unread_count > 0) {
                    badge.textContent = data.unread_count;
                    badge.classList.remove('hidden');
                    if (data.unread_count > lastNotifCount && lastNotifCount >= 0) {
                        const newest = data.notifications.find(n => !n.read);
                        if (newest) showToast(newest.data.message, 'success');
                    }
                } else {
                    badge.classList.add('hidden');
                }
                lastNotifCount = data.unread_count;
                renderNotifications(data.notifications);
            })
            .catch(() => {});
        }

        function renderNotifications(notifications) {
            const list = document.getElementById('notifList');
            if (!notifications.length) {
                list.innerHTML = '<div class="px-4 py-8 text-center text-xs text-neutral-400">Belum ada notifikasi.</div>';
                return;
            }
            list.innerHTML = notifications.map(n => `
                <a href="/siswa/orders/${n.data.order_id}" onclick="markNotifRead('${n.id}')"
                   class="block px-4 py-3 border-b border-neutral-50 hover:bg-neutral-50 transition-colors ${!n.read ? 'bg-yellow-50/50' : ''}">
                    <div class="flex items-start gap-3">
                        <iconify-icon icon="${n.data.icon}" style="font-size: 18px;" class="text-yellow-500 mt-0.5 shrink-0"></iconify-icon>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs ${!n.read ? 'font-semibold text-neutral-950' : 'text-neutral-600'} truncate">${n.data.message}</p>
                            <p class="text-[10px] text-neutral-400 mt-0.5">${n.data.stand_name} · ${n.time}</p>
                        </div>
                        ${!n.read ? '<span class="w-2 h-2 rounded-full bg-yellow-400 shrink-0 mt-1.5"></span>' : ''}
                    </div>
                </a>
            `).join('');
        }

        function markNotifRead(id) {
            fetch(`/siswa/notifications/${id}/read`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
        }

        function markAllNotifRead() {
            fetch('{{ route("siswa.notifications.readAll") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            }).then(() => fetchNotifications());
        }

        // Close notification panel when clicking outside
        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('notifWrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                document.getElementById('notifPanel').classList.add('hidden');
            }
        });

        // Poll for new notifications every 15 seconds
        fetchNotifications();
        setInterval(fetchNotifications, 15000);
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
