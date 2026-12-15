<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA')) — {{ \App\Models\BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto') }}</title>
    <meta name="description" content="@yield('meta_description', \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') . ' — ' . \App\Models\BusinessSetting::get('about_summary', 'spesialis audio mobil SCA Audio Purwokerto: speaker, subwoofer, amplifier, instalasi & tuning.'))">
    @include('partials.assets')
    @stack('styles')
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased flex flex-col overflow-x-hidden">
<header class="sticky top-0 z-40 border-b border-white/10 bg-zinc-950/80 backdrop-blur">
    <nav class="mx-auto max-w-7xl px-4 h-16 flex items-center justify-between gap-4">
        @php
            $brandHome = route('home');
            if (auth()->check()) {
                $brandHome = auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard');
            }
        @endphp
        <a href="{{ $brandHome }}" class="text-lg font-bold tracking-tight shrink-0">
            <span class="bg-gradient-to-r from-amber-400 to-orange-500 bg-clip-text text-transparent">{{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }}</span>
        </a>

        {{-- Desktop Navigation Links (>= 1024px) --}}
        <div class="hidden lg:flex items-center gap-1 text-sm">
            <a href="{{ route('home') }}" class="px-3 py-2 rounded-md hover:bg-white/5 {{ request()->routeIs('home') ? 'text-amber-400' : 'text-zinc-300' }}">Beranda</a>
            <a href="{{ route('services.index') }}" class="px-3 py-2 rounded-md hover:bg-white/5 {{ request()->routeIs('services.*') ? 'text-amber-400' : 'text-zinc-300' }}">Layanan</a>
            <a href="{{ route('inventory.index') }}" class="px-3 py-2 rounded-md hover:bg-white/5 {{ request()->routeIs('inventory.*') ? 'text-amber-400' : 'text-zinc-300' }}">Barang</a>
            <a href="{{ route('gallery.index') }}" class="px-3 py-2 rounded-md hover:bg-white/5 {{ request()->routeIs('gallery.*') ? 'text-amber-400' : 'text-zinc-300' }}">Galeri</a>
            <a href="{{ route('home') }}#lokasi-bengkel" class="px-3 py-2 rounded-md hover:bg-white/5 text-zinc-300">Tentang/Kontak</a>
            @auth
                <a href="{{ route('cart.index') }}" class="px-3 py-2 rounded-md hover:bg-white/5 {{ request()->routeIs('cart.*') ? 'text-amber-400' : 'text-zinc-300' }}">
                    Keranjang @if($cartCount = auth()->user()->cart?->totalQuantity())<span class="ml-1 rounded-full bg-amber-500 px-1.5 py-0.5 text-xs font-bold text-zinc-950">{{ $cartCount }}</span>@endif
                </a>
                <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-md hover:bg-white/5 {{ request()->routeIs('orders.*') ? 'text-amber-400' : 'text-zinc-300' }}">Pesanan</a>
                @if (auth()->user()->hasRole('pembeli'))
                    <a href="{{ route('custom-request.create') }}" class="px-3 py-2 rounded-md hover:bg-white/5 {{ request()->routeIs('custom-request.*') ? 'text-amber-400' : 'text-zinc-300' }}">Custom Request</a>
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md hover:bg-white/5 {{ request()->routeIs('dashboard') ? 'text-amber-400' : 'text-zinc-300' }}">Dashboard</a>
                    <a href="{{ route('profile') }}" class="px-3 py-2 rounded-md hover:bg-white/5 {{ request()->routeIs('profile*') ? 'text-amber-400' : 'text-zinc-300' }}">Profil</a>
                @endif
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md text-zinc-300 hover:bg-white/5">Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" data-confirm="Apakah Anda yakin ingin keluar dari akun Anda?" data-confirm-title="Konfirmasi Logout" data-confirm-btn="Ya, Keluar" data-confirm-type="logout">@csrf
                    <button class="px-3 py-2 rounded-md text-zinc-400 hover:bg-white/5">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="ml-2 px-4 py-2 rounded-md bg-amber-500 text-zinc-950 font-semibold hover:bg-amber-400">Masuk</a>
            @endauth
        </div>

        {{-- Mobile/Tablet Controls (Cart Button for Auth + Hamburger Toggle) (< 1024px) --}}
        <div class="flex items-center gap-2 lg:hidden">
            @auth
                <a href="{{ route('cart.index') }}" class="relative p-2 rounded-md text-zinc-300 hover:bg-white/5" aria-label="Keranjang">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @if($cartCount = auth()->user()?->cart?->totalQuantity())
                        <span class="absolute top-1 right-1 rounded-full bg-amber-500 px-1.5 py-0.2 text-[10px] font-bold text-zinc-950">{{ $cartCount }}</span>
                    @endif
                </a>
            @endauth
            <button type="button" onclick="togglePublicNavbar()" class="p-2 rounded-md text-zinc-300 hover:text-white hover:bg-white/10 focus:outline-none" aria-label="Toggle Navigation">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile/Tablet Navigation Dropdown Menu (< 1024px) --}}
    <div id="public-mobile-nav" class="hidden lg:hidden border-t border-white/10 bg-zinc-950 px-4 py-3 space-y-1">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('home') ? 'bg-amber-500/15 text-amber-400 font-semibold' : 'text-zinc-300 hover:bg-white/5' }}">Beranda</a>
        <a href="{{ route('services.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('services.*') ? 'bg-amber-500/15 text-amber-400 font-semibold' : 'text-zinc-300 hover:bg-white/5' }}">Layanan</a>
        <a href="{{ route('inventory.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('inventory.*') ? 'bg-amber-500/15 text-amber-400 font-semibold' : 'text-zinc-300 hover:bg-white/5' }}">Barang</a>
        <a href="{{ route('gallery.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('gallery.*') ? 'bg-amber-500/15 text-amber-400 font-semibold' : 'text-zinc-300 hover:bg-white/5' }}">Galeri</a>
        <a href="{{ route('home') }}#lokasi-bengkel" class="block px-3 py-2 rounded-md text-sm text-zinc-300 hover:bg-white/5">Tentang/Kontak</a>
        @auth
            @if (auth()->user()->hasRole('pembeli'))
                <a href="{{ route('custom-request.create') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('custom-request.*') ? 'bg-amber-500/15 text-amber-400 font-semibold' : 'text-zinc-300 hover:bg-white/5' }}">Custom Request</a>
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('dashboard') ? 'bg-amber-500/15 text-amber-400 font-semibold' : 'text-zinc-300 hover:bg-white/5' }}">Dashboard</a>
            @endif
            <a href="{{ route('cart.index') }}" class="flex items-center justify-between px-3 py-2 rounded-md text-sm {{ request()->routeIs('cart.*') ? 'bg-amber-500/15 text-amber-400 font-semibold' : 'text-zinc-300 hover:bg-white/5' }}">
                <span>Keranjang</span>
                @if($cartCount)
                    <span class="rounded-full bg-amber-500 px-2 py-0.5 text-xs font-bold text-zinc-950">{{ $cartCount }}</span>
                @endif
            </a>
            <a href="{{ route('orders.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('orders.*') ? 'bg-amber-500/15 text-amber-400 font-semibold' : 'text-zinc-300 hover:bg-white/5' }}">Pesanan</a>
            @if (auth()->user()->hasRole('pembeli'))
                <a href="{{ route('profile') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('profile*') ? 'bg-amber-500/15 text-amber-400 font-semibold' : 'text-zinc-300 hover:bg-white/5' }}">Profil</a>
            @endif
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-sm text-zinc-300 hover:bg-white/5">Admin</a>
            @endif
            <div class="border-t border-white/10 pt-2 mt-2">
                <form method="POST" action="{{ route('logout') }}" data-confirm="Apakah Anda yakin ingin keluar dari akun Anda?" data-confirm-title="Konfirmasi Logout" data-confirm-btn="Ya, Keluar" data-confirm-type="logout">@csrf
                    <button class="w-full text-left px-3 py-2 rounded-md text-sm text-rose-400 hover:bg-rose-500/10">Keluar</button>
                </form>
            </div>
        @else
            <div class="pt-1">
                <a href="{{ route('login') }}" class="block text-center px-4 py-2 rounded-md bg-amber-500 text-zinc-950 font-semibold hover:bg-amber-400">Masuk</a>
            </div>
        @endauth
    </div>
</header>
<main class="flex-1 mx-auto w-full max-w-7xl px-4 py-6 sm:py-8">
    @include('partials.flash')
    @yield('content')
</main>
<footer class="border-t border-white/10 py-6 text-center text-xs text-zinc-500 space-y-1 px-4">
    @if (request()->routeIs('services.*'))
        <div><a href="{{ asset('images/kredit-foto.html') }}">Kredit foto</a></div>
    @endif
    <div>&copy; {{ date('Y') }} {{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }} · {{ \App\Models\BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto') }}</div>
    <div>Jam Kerja: {{ \App\Models\BusinessSetting::get('operating_hours', 'Senin – Sabtu, 08:30 – 17:00 WIB') }} @if($wa = \App\Models\BusinessSetting::get('whatsapp_number'))· WhatsApp: {{ $wa }}@endif</div>
</footer>
<script>
function togglePublicNavbar() {
    const nav = document.getElementById('public-mobile-nav');
    if (nav) nav.classList.toggle('hidden');
}
</script>
@include('partials.notifications')
@stack('scripts')
</body>
</html>
