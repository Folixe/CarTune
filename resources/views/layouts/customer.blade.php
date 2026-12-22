<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Profil') — {{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }}</title>
    @include('partials.assets')

    {{-- Immediate script execution in head to prevent layout flash on desktop --}}
    <script>
        (function () {
            try {
                var state = localStorage.getItem('cartune_customer_sidebar');
                if (window.innerWidth >= 1024 && state === 'collapsed') {
                    document.documentElement.classList.add('customer-sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        /* Sidebar Styling matching reference design */
        #customer-sidebar {
            background-color: #0B0B0B;
            border-right: 1px solid rgba(255, 255, 255, 0.07);
        }

        .cust-brand-wrap {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.25rem 0.35rem 1.15rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            text-decoration: none;
        }
        .cust-brand-badge {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background-color: #D2FF28;
            color: #111111;
            font-weight: 800;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cust-brand-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #FFFFFF;
            letter-spacing: 0.03em;
            line-height: 1.1;
            display: block;
        }
        .cust-brand-sub {
            font-size: 8px;
            font-weight: 600;
            color: #8E8E86;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            display: block;
            margin-top: 2px;
        }

        .cust-sec-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #66665E;
            padding: 0 0.5rem;
            margin-top: 1.1rem;
            margin-bottom: 0.45rem;
        }

        .cust-nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            padding: 0.5rem 0.65rem;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            color: #B0B0A8;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .cust-nav-item:hover {
            background-color: rgba(255, 255, 255, 0.04);
            color: #FFFFFF;
        }
        .cust-nav-item.active {
            background-color: #252B14 !important;
            color: #D2FF28 !important;
            font-weight: 700;
        }

        .cust-nav-code {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            background-color: #171914;
            border: 1px solid rgba(255, 255, 255, 0.06);
            color: #8E8E86;
            font-size: 9px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }
        .cust-nav-item.active .cust-nav-code {
            background-color: #D2FF28;
            border-color: #D2FF28;
            color: #111111;
        }

        /* Top Header Bar */
        .cust-topbar {
            background-color: #0B0B0B;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        }
        .cust-workspace-label {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #A3A39A;
            text-decoration: none;
        }
        .cust-user-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #161812;
            border: 1px solid rgba(210, 255, 40, 0.18);
            border-radius: 9999px;
            padding: 0.38rem 0.95rem;
            font-size: 11px;
            color: #E5E5DF;
            text-decoration: none;
            transition: border-color 0.15s ease;
        }
        .cust-user-pill:hover {
            border-color: rgba(210, 255, 40, 0.45);
        }
        .cust-user-dot {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background-color: #D2FF28;
            flex-shrink: 0;
        }

        /* Desktop Smooth Sidebar Collapse Transitions */
        @media (min-width: 1024px) {
            #customer-sidebar {
                transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1),
                            visibility 0.25s;
            }

            #customer-main-content {
                transition: margin-left 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            }

            /* Collapsed State on Desktop (>= 1024px) */
            html.customer-sidebar-collapsed #customer-sidebar {
                transform: translateX(-100%) !important;
                visibility: hidden;
                pointer-events: none;
            }

            html.customer-sidebar-collapsed #customer-main-content {
                margin-left: 0 !important;
            }

            html.customer-sidebar-collapsed #sidebar-icon-collapse {
                display: none !important;
            }

            html.customer-sidebar-collapsed #sidebar-icon-menu {
                display: inline-block !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased overflow-x-hidden">

{{-- Top Header: CarTune SCA (Fixed at Top) --}}
<header class="cust-topbar fixed top-0 inset-x-0 z-40 h-16 px-4 lg:pl-64 transition-all">
    <div class="mx-auto w-full max-w-7xl h-full flex items-center justify-between gap-3">
        <div class="flex min-w-0 items-center gap-2.5 sm:gap-3">
            {{-- Unified Sidebar Toggle Button (Desktop & Mobile) --}}
            <button type="button"
                id="customer-sidebar-toggle"
                onclick="toggleCustomerSidebar()"
                aria-label="Toggle Menu Navigasi"
                aria-expanded="true"
                title="Sembunyikan / Tampilkan Sidebar"
                class="inline-flex shrink-0 items-center justify-center p-2 rounded-lg text-zinc-300 hover:text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-lime-400/40 transition">
                {{-- Hamburger menu icon (shown when sidebar is collapsed/closed) --}}
                <svg id="sidebar-icon-menu" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                {{-- Collapse / Chevron left icon (shown on desktop when sidebar is expanded) --}}
                <svg id="sidebar-icon-collapse" class="h-5 w-5 hidden lg:block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                </svg>
            </button>

            <a href="{{ route('dashboard') }}" class="cust-workspace-label truncate">
                SCA AUDIO<span class="hidden sm:inline"> / CUSTOMER WORKSPACE</span>
            </a>
        </div>

        <div class="flex min-w-0 items-center gap-3">
            {{-- User identifier badge --}}
            <a href="{{ route('profile') }}" class="cust-user-pill max-w-[11rem] sm:max-w-none">
                <span class="cust-user-dot"></span>
                <span class="truncate font-semibold text-white">{{ auth()->user()->name }}</span>
                <span class="hidden shrink-0 text-zinc-400 sm:inline">&middot; Pembeli</span>
            </a>
        </div>
    </div>
</header>

{{-- Mobile/Tablet Overlay Backdrop (< 1024px) --}}
<div id="customer-sidebar-overlay" class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm hidden lg:hidden" onclick="closeCustomerSidebar()"></div>

{{-- Sidebar Pembeli (Drawer on Mobile/Tablet < 1024px, Fixed on Desktop >= 1024px) --}}
<aside id="customer-sidebar"
    class="fixed inset-y-0 left-0 z-50 w-64 shrink-0 p-4 transform -translate-x-full transition-transform duration-200 ease-in-out overflow-y-auto flex flex-col justify-between
           lg:top-0 lg:bottom-0 lg:left-0 lg:w-60 lg:h-screen lg:z-50 lg:translate-x-0">

    <div>
        {{-- Top Brand Block inside Sidebar --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="cust-brand-wrap flex-1">
                <span class="cust-brand-badge">S</span>
                <span>
                    <span class="cust-brand-title">SCA AUDIO</span>
                    <span class="cust-brand-sub">CUSTOMER SPACE</span>
                </span>
            </a>
            <button type="button" onclick="closeCustomerSidebar()" class="lg:hidden p-1.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/10 focus:outline-none" aria-label="Tutup Menu">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <span class="sr-only">Menu Pembeli</span>

        {{-- Section 1: MENU UTAMA --}}
        <div class="cust-sec-label">MENU UTAMA</div>
        <nav class="flex flex-col gap-1">
            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
                class="cust-nav-item {{ request()->routeIs('dashboard') ? 'active bg-amber-500/15 text-amber-400 font-semibold' : '' }}">
                <div class="flex items-center gap-2.5">
                    <span class="cust-nav-code">DB</span>
                    <span>Dashboard</span>
                </div>
            </a>

            {{-- Layanan --}}
            <a href="{{ route('services.index') }}"
                title="Layanan Bengkel Audio"
                class="cust-nav-item {{ request()->routeIs('services.*') ? 'active bg-amber-500/15 text-amber-400 font-semibold' : '' }}">
                <div class="flex items-center gap-2.5">
                    <span class="cust-nav-code">LY</span>
                    <span>Layanan</span>
                </div>
            </a>

            {{-- Barang (Inventory) --}}
            <a href="{{ route('inventory.index') }}"
                title="Barang Ambil di Bengkel"
                class="cust-nav-item {{ request()->routeIs('inventory.index') ? 'active bg-amber-500/15 text-amber-400 font-semibold' : '' }}">
                <div class="flex items-center gap-2.5">
                    <span class="cust-nav-code">BR</span>
                    <span>Barang</span>
                </div>
            </a>

            {{-- Custom Request --}}
            <a href="{{ route('custom-request.create') }}"
                title="Ajukan Modifikasi / Custom Request"
                class="cust-nav-item {{ request()->routeIs('custom-request.*') ? 'active bg-amber-500/15 text-amber-400 font-semibold' : '' }}">
                <div class="flex items-center gap-2.5">
                    <span class="cust-nav-code">LY</span>
                    <span>Custom Request</span>
                </div>
            </a>

            {{-- Galeri Kegiatan --}}
            <a href="{{ route('gallery.index') }}"
                title="Galeri Kegiatan Bengkel"
                class="cust-nav-item {{ request()->routeIs('gallery.*') ? 'active bg-amber-500/15 text-amber-400 font-semibold' : '' }}">
                <div class="flex items-center gap-2.5">
                    <span class="cust-nav-code">GL</span>
                    <span>Galeri</span>
                </div>
            </a>
        </nav>

        {{-- Section 2: AKUN --}}
        <div class="cust-sec-label">AKUN</div>
        <nav class="flex flex-col gap-1">
            {{-- Cart --}}
            <a href="{{ route('cart.index') }}"
                class="cust-nav-item {{ request()->routeIs('cart.*') || request()->routeIs('checkout.*') ? 'active bg-amber-500/15 text-amber-400 font-semibold' : '' }}">
                <div class="flex items-center gap-2.5">
                    <span class="cust-nav-code">CT</span>
                    <span>Cart</span>
                </div>
                @if ($cartCount = auth()->user()->cart?->totalQuantity())
                    <span style="background-color: #D2FF28; color: #111111; font-size: 10px; font-weight: 800; padding: 1px 7px; border-radius: 9999px;">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

            {{-- Inventory Cart --}}
            <a href="{{ route('inventory.cart.index') }}"
                class="cust-nav-item {{ request()->routeIs('inventory.cart.*') || request()->routeIs('inventory.checkout.*') ? 'active bg-amber-500/15 text-amber-400 font-semibold' : '' }}">
                <div class="flex items-center gap-2.5">
                    <span class="cust-nav-code">KB</span>
                    <span>Keranjang Barang</span>
                </div>
                @if ($productCartCount = auth()->user()->productCartItems()->sum('quantity'))
                    <span style="background-color: #D2FF28; color: #111111; font-size: 10px; font-weight: 800; padding: 1px 7px; border-radius: 9999px;">
                        {{ $productCartCount }}
                    </span>
                @endif
            </a>

            {{-- My Orders --}}
            <a href="{{ route('orders.index') }}"
                class="cust-nav-item {{ request()->routeIs('orders.*') || request()->routeIs('payment.*') ? 'active bg-amber-500/15 text-amber-400 font-semibold' : '' }}">
                <div class="flex items-center gap-2.5">
                    <span class="cust-nav-code">OR</span>
                    <span>My Orders</span>
                </div>
            </a>

            {{-- Profile --}}
            <a href="{{ route('profile') }}"
                class="cust-nav-item {{ request()->routeIs('profile*') ? 'active bg-amber-500/15 text-amber-400 font-semibold' : '' }}">
                <div class="flex items-center gap-2.5">
                    <span class="cust-nav-code">PR</span>
                    <span>Profile</span>
                </div>
            </a>
        </nav>
    </div>

    {{-- Bottom Part: Logout --}}
    <div class="border-t border-white/10 pt-3 mt-6">
        <form method="POST" action="{{ route('logout') }}" data-confirm="Apakah Anda yakin ingin keluar dari akun Anda?" data-confirm-title="Konfirmasi Logout" data-confirm-btn="Ya, Keluar" data-confirm-type="logout">
            @csrf
            <button type="submit"
                class="cust-nav-item w-full text-left hover:text-rose-400">
                <div class="flex items-center gap-2.5">
                    <span class="cust-nav-code">&nearr;</span>
                    <span>Logout</span>
                </div>
            </button>
        </form>
    </div>
</aside>

{{-- Main Page Content Wrapper (clears 64px header, offset on desktop by 240px sidebar when expanded) --}}
<div id="customer-main-content" class="pt-16 ml-0 lg:ml-60 min-h-screen flex flex-col justify-between min-w-0">
    <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0">
        <div class="mx-auto w-full max-w-7xl">
            @include('partials.flash')
            @yield('content')
        </div>
    </main>

    <footer class="border-t border-white/10 py-6 text-center text-xs text-zinc-500 space-y-1 px-4 mt-auto">
        @if (request()->routeIs('dashboard', 'services.*'))
            <div><a href="{{ asset('images/kredit-foto.html') }}">Kredit foto</a></div>
        @endif
        <div>&copy; {{ date('Y') }} {{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }} &middot; {{ \App\Models\BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto') }}</div>
        <div>Jam Kerja: {{ \App\Models\BusinessSetting::get('operating_hours', 'Senin – Sabtu, 08:30 – 17:00 WIB') }} @if($wa = \App\Models\BusinessSetting::get('whatsapp_number'))&middot; WhatsApp: {{ $wa }}@endif</div>
    </footer>
</div>

<script>
function updateCustomerSidebarUI() {
    const isDesktop = window.innerWidth >= 1024;
    const isCollapsed = document.documentElement.classList.contains('customer-sidebar-collapsed');
    const toggleBtn = document.getElementById('customer-sidebar-toggle');
    const iconMenu = document.getElementById('sidebar-icon-menu');
    const iconCollapse = document.getElementById('sidebar-icon-collapse');

    if (toggleBtn) {
        if (isDesktop) {
            toggleBtn.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
            toggleBtn.setAttribute('title', isCollapsed ? 'Tampilkan Sidebar Navigasi' : 'Sembunyikan Sidebar Navigasi');
            if (iconMenu && iconCollapse) {
                if (isCollapsed) {
                    iconMenu.classList.remove('hidden');
                    iconCollapse.classList.add('hidden');
                } else {
                    iconMenu.classList.add('hidden');
                    iconCollapse.classList.remove('hidden');
                }
            }
        } else {
            const sidebar = document.getElementById('customer-sidebar');
            const isOpen = sidebar && !sidebar.classList.contains('-translate-x-full');
            toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            toggleBtn.setAttribute('title', isOpen ? 'Tutup Menu' : 'Buka Menu');
            if (iconMenu && iconCollapse) {
                iconMenu.classList.remove('hidden');
                iconCollapse.classList.add('hidden');
            }
        }
    }
}

function toggleCustomerSidebar() {
    const isDesktop = window.innerWidth >= 1024;
    const sidebar = document.getElementById('customer-sidebar');
    const overlay = document.getElementById('customer-sidebar-overlay');
    if (!sidebar) return;

    if (isDesktop) {
        // Toggle desktop collapse state
        const isCollapsed = document.documentElement.classList.toggle('customer-sidebar-collapsed');
        try {
            localStorage.setItem('cartune_customer_sidebar', isCollapsed ? 'collapsed' : 'expanded');
        } catch (e) {}
        updateCustomerSidebarUI();
    } else {
        // Toggle mobile drawer
        const isHidden = sidebar.classList.contains('-translate-x-full');
        if (isHidden) {
            sidebar.classList.remove('-translate-x-full');
            if (overlay) overlay.classList.remove('hidden');
            document.body.classList.add('overflow-y-hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            if (overlay) overlay.classList.add('hidden');
            document.body.classList.remove('overflow-y-hidden');
        }
        updateCustomerSidebarUI();
    }
}

function closeCustomerSidebar() {
    const sidebar = document.getElementById('customer-sidebar');
    const overlay = document.getElementById('customer-sidebar-overlay');
    if (sidebar) sidebar.classList.add('-translate-x-full');
    if (overlay) overlay.classList.add('hidden');
    document.body.classList.remove('overflow-y-hidden');
    updateCustomerSidebarUI();
}

// Initialize on DOMContentLoaded and watch for window resize
document.addEventListener('DOMContentLoaded', updateCustomerSidebarUI);
window.addEventListener('resize', function () {
    if (window.innerWidth >= 1024) {
        closeCustomerSidebar();
    }
    updateCustomerSidebarUI();
});
</script>
@include('partials.notifications')
@stack('scripts')
</body>
</html>
