<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Admin CarTune SCA</title>
    <meta name="robots" content="noindex">
    @include('partials.assets')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        /* Admin Sidebar Styling matching reference design */
        #admin-sidebar {
            background-color: #0B0B0B;
            border-right: 1px solid rgba(255, 255, 255, 0.07);
        }

        .adm-brand-link {
            display: flex;
            align-items: center;
            padding: 0.35rem 0.5rem 1.15rem;
            text-decoration: none;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.02em;
            color: #D2FF28;
        }

        .adm-sec-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #66665E;
            padding: 0 0.5rem;
            margin-top: 0.65rem;
            margin-bottom: 0.5rem;
        }

        .adm-nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            padding: 0.5rem 0.65rem;
            border-radius: 9px;
            font-size: 11.5px;
            font-weight: 600;
            color: #B0B0A8;
            text-decoration: none;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .adm-nav-item:hover {
            background-color: rgba(255, 255, 255, 0.04);
            color: #FFFFFF;
        }
        .adm-nav-item.active {
            background-color: #252B14 !important;
            color: #D2FF28 !important;
            font-weight: 700;
        }

        .adm-nav-code {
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
        .adm-nav-item.active .adm-nav-code {
            background-color: #D2FF28;
            border-color: #D2FF28;
            color: #111111;
        }

        .adm-sidebar-footer {
            padding: 0.75rem 0.5rem 0.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
        }
        .adm-footer-title {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #B0B0A8;
            text-transform: uppercase;
        }
        .adm-footer-sub {
            margin-top: 0.15rem;
            font-size: 8px;
            font-weight: 600;
            letter-spacing: 0.08em;
            color: #555550;
            text-transform: uppercase;
        }

        /* Top Header Bar */
        .adm-topbar {
            background-color: #0B0B0B;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.25rem;
        }
        @media (min-width: 1024px) {
            .adm-topbar {
                padding: 0 2.25rem;
            }
        }
        .adm-topbar-label {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #A3A39A;
        }
        .adm-btn-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #D2FF28;
            color: #111111;
            font-size: 11px;
            font-weight: 800;
            padding: 0.42rem 1.65rem;
            border-radius: 9999px;
            border: none;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .adm-btn-logout:hover {
            background-color: #c4f018;
        }
    </style>
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased overflow-x-hidden">

{{-- Mobile/Tablet Overlay Backdrop (< 1024px) --}}
<div id="admin-sidebar-overlay" class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm hidden lg:hidden" onclick="toggleAdminSidebar()"></div>

{{-- Admin Sidebar (Drawer on Mobile/Tablet < 1024px, Fixed on Desktop >= 1024px) --}}
<aside id="admin-sidebar"
    class="fixed inset-y-0 left-0 z-50 w-64 shrink-0 p-4 transform -translate-x-full transition-transform duration-200 ease-in-out overflow-y-auto flex flex-col justify-between
           lg:fixed lg:top-0 lg:bottom-0 lg:left-0 lg:w-60 lg:h-screen lg:z-40 lg:translate-x-0">
    <div>
        {{-- Top Brand --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="adm-brand-link">
                SCA / ADMIN
            </a>
            <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden p-1.5 rounded-lg text-zinc-400 hover:text-white hover:bg-white/10 focus:outline-none" aria-label="Tutup Menu">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="adm-sec-label">MENU UTAMA</div>

        @php 
            $nav = [
                ['admin.dashboard', 'Dashboard', 'admin.dashboard', 'DB'],
                ['admin.orders.index', 'Pesanan', 'admin.orders.*', 'PS'],
                ['admin.payments.index', 'Pembayaran', 'admin.payments.*', 'PB'],
                ['admin.bank-accounts.index', 'Rekening Bank', 'admin.bank-accounts.*', 'RB'],
                ['admin.products.index', 'Barang & Stok', 'admin.products.*', 'BR'],
                ['admin.workshops.index', 'Bengkel', 'admin.workshops.*', 'BK'],
                ['admin.categories.index', 'Kategori', 'admin.categories.*', 'KT'],
                ['admin.services.index', 'Layanan', 'admin.services.*', 'LY'],
                ['admin.vehicle-types.index', 'Tipe Kendaraan', 'admin.vehicle-types.*', 'TK'],
                ['admin.shop-closures.index', 'Toko Libur', 'admin.shop-closures.*', 'TL'],
                ['admin.workshop-slots.index', 'Jadwal Workshop', 'admin.workshop-slots.*', 'JW'],
                ['admin.gallery.index', 'Galeri', 'admin.gallery.*', 'GL'],
                ['admin.settings.index', 'Pengaturan Toko', 'admin.settings.*', 'PT'],
            ]; 
        @endphp

        <nav class="flex flex-col gap-1">
            @foreach ($nav as [$route, $label, $pattern, $code])
                <a href="{{ route($route) }}" class="adm-nav-item {{ request()->routeIs($pattern) ? 'active bg-amber-500/15 text-amber-400 font-semibold' : '' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="adm-nav-code">{{ $code }}</span>
                        <span>{{ $label }}</span>
                    </div>
                    @if ($route === 'admin.payments.index' && !empty($pendingPaymentsCount) && $pendingPaymentsCount > 0)
                        <span style="background-color: #D2FF28; color: #111111; font-size: 10px; font-weight: 800; padding: 1px 7px; border-radius: 9999px;"
                              title="{{ $pendingPaymentsCount }} pembayaran menunggu verifikasi"
                              aria-label="{{ $pendingPaymentsCount }} pembayaran menunggu verifikasi">
                            {{ $pendingPaymentsCount }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Bottom Console Label --}}
    <div class="adm-sidebar-footer mt-6">
        <a href="{{ route('home') }}" style="text-decoration: none; display: block;">
            <div class="adm-footer-title">SCA AUDIO WORKSHOP</div>
            <div class="adm-footer-sub">ADMIN CONSOLE</div>
        </a>
    </div>
</aside>

{{-- Main Admin Content Wrapper (offset on desktop by 240px sidebar) --}}
<div id="admin-main-wrapper" class="ml-0 lg:ml-60 min-h-screen flex flex-col min-w-0">
    {{-- Top Bar --}}
    <header class="adm-topbar sticky top-0 z-30">
        <div class="flex items-center gap-3">
            <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden p-1.5 rounded-lg text-zinc-300 hover:text-white hover:bg-white/10 focus:outline-none" aria-label="Toggle Admin Menu">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <span class="adm-topbar-label">WORKSHOP OPERATIONS</span>
        </div>

        <div class="flex items-center gap-3">
            <form method="POST" action="{{ route('logout') }}" data-confirm="Apakah Anda yakin ingin keluar dari panel admin?" data-confirm-title="Konfirmasi Keluar Admin" data-confirm-btn="Ya, Keluar" data-confirm-type="logout">
                @csrf
                <button type="submit" class="adm-btn-logout">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0 overflow-x-hidden">
        <div id="admin-default-header" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">@yield('title', 'Dashboard')</h1>
            <div class="flex flex-wrap items-center gap-2">
                @yield('actions')
            </div>
        </div>
        @include('partials.flash')
        @yield('content')
    </main>
</div>

<script>
function toggleAdminSidebar() {
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('admin-sidebar-overlay');
    if (!sidebar) return;
    const isHidden = sidebar.classList.contains('-translate-x-full');
    if (isHidden) {
        sidebar.classList.remove('-translate-x-full');
        if (overlay) overlay.classList.remove('hidden');
        document.body.classList.add('overflow-y-hidden', 'lg:overflow-y-auto');
    } else {
        sidebar.classList.add('-translate-x-full');
        if (overlay) overlay.classList.add('hidden');
        document.body.classList.remove('overflow-y-hidden', 'lg:overflow-y-auto');
    }
}
</script>
@include('partials.notifications')
@stack('scripts')
</body>
</html>
