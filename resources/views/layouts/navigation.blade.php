<nav class="bg-white border-b-4 border-black relative z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="hover:scale-105 transition-transform duration-200">
                        <div class="font-black text-xl tracking-tight bg-neuyellow border-2 border-black px-4 py-1.5 shadow-brutal -rotate-1 select-none">
                            PORTAL<span class="text-neupurple">.</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-4 lg:-my-px lg:ms-10 lg:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if (Route::has('kategori.index'))
                        <x-nav-link :href="route('kategori.index')" :active="request()->routeIs('kategori*')">
                            {{ __('Kategori') }}
                        </x-nav-link>
                    @endif

                    @if (Route::has('barang.index'))
                        <x-nav-link :href="route('barang.index')" :active="request()->routeIs('barang*')">
                            {{ __('Barang') }}
                        </x-nav-link>
                    @endif

                    @if (Route::has('supplier.index'))
                        <x-nav-link :href="route('supplier.index')" :active="request()->routeIs('supplier*')">
                            {{ __('Supplier') }}
                        </x-nav-link>
                    @endif

                    @if (Route::has('penjualan.index'))
                        <x-nav-link :href="route('penjualan.index')" :active="request()->routeIs('penjualan*')">
                            {{ __('Penjualan') }}
                        </x-nav-link>
                    @endif

                    @if (Route::has('pembelian.index'))
                        <x-nav-link :href="route('pembelian.index')" :active="request()->routeIs('pembelian*')">
                            {{ __('Pembelian') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Direct Logout Button (Desktop) -->
            <div class="hidden lg:flex lg:items-center lg:ms-6">
                <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari aplikasi?');">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 border-2 border-black text-xs font-black uppercase tracking-wider bg-red-400 shadow-brutal hover:bg-red-500 hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 cursor-pointer">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center lg:hidden">
                <button onclick="bukaSidebar()" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out" aria-label="Buka Menu">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- ===== PERUBAHAN 4: Sidebar Mobile ===== -->

<!-- Overlay Gelap -->
<div id="sidebar-overlay"
     onclick="tutupSidebar()"
     class="fixed inset-0 z-40 bg-black/60 hidden lg:hidden transition-opacity duration-300"
     aria-hidden="true"></div>

<!-- Panel Sidebar -->
<div id="sidebar-panel"
     class="fixed top-0 left-0 h-full w-72 z-50 bg-white border-r-4 border-black shadow-[8px_0px_0px_0px_rgba(0,0,0,1)] flex flex-col lg:hidden
            transform -translate-x-full transition-transform duration-300 ease-in-out">

    <!-- Header Sidebar -->
    <div class="flex items-center justify-between px-5 py-4 border-b-4 border-black bg-neuyellow">
        <div class="font-black text-lg tracking-tight select-none">
            PORTAL<span class="text-neupurple">.</span>
        </div>
        <!-- Tombol Tutup -->
        <button onclick="tutupSidebar()"
                class="w-9 h-9 flex items-center justify-center border-2 border-black font-black text-lg bg-white hover:bg-red-400 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer"
                aria-label="Tutup Menu">
            &times;
        </button>
    </div>

    <!-- Link Navigasi -->
    <nav class="flex-1 overflow-y-auto py-4 px-4 space-y-1">
        <a href="{{ route('dashboard') }}"
           class="flex items-center px-4 py-3 font-black text-sm uppercase tracking-wider border-2 border-black {{ request()->routeIs('dashboard') ? 'bg-neupurple shadow-brutal' : 'bg-white hover:bg-gray-100' }} transition-colors duration-100">
            Dashboard
        </a>

        @if (Route::has('kategori.index'))
            <a href="{{ route('kategori.index') }}"
               class="flex items-center px-4 py-3 font-black text-sm uppercase tracking-wider border-2 border-black {{ request()->routeIs('kategori*') ? 'bg-neupurple shadow-brutal' : 'bg-white hover:bg-gray-100' }} transition-colors duration-100">
                Kategori
            </a>
        @endif

        @if (Route::has('barang.index'))
            <a href="{{ route('barang.index') }}"
               class="flex items-center px-4 py-3 font-black text-sm uppercase tracking-wider border-2 border-black {{ request()->routeIs('barang*') ? 'bg-neupurple shadow-brutal' : 'bg-white hover:bg-gray-100' }} transition-colors duration-100">
                Barang
            </a>
        @endif

        @if (Route::has('supplier.index'))
            <a href="{{ route('supplier.index') }}"
               class="flex items-center px-4 py-3 font-black text-sm uppercase tracking-wider border-2 border-black {{ request()->routeIs('supplier*') ? 'bg-neupurple shadow-brutal' : 'bg-white hover:bg-gray-100' }} transition-colors duration-100">
                Supplier
            </a>
        @endif

        @if (Route::has('penjualan.index'))
            <a href="{{ route('penjualan.index') }}"
               class="flex items-center px-4 py-3 font-black text-sm uppercase tracking-wider border-2 border-black {{ request()->routeIs('penjualan*') ? 'bg-neupurple shadow-brutal' : 'bg-white hover:bg-gray-100' }} transition-colors duration-100">
                Penjualan
            </a>
        @endif

        @if (Route::has('pembelian.index'))
            <a href="{{ route('pembelian.index') }}"
               class="flex items-center px-4 py-3 font-black text-sm uppercase tracking-wider border-2 border-black {{ request()->routeIs('pembelian*') ? 'bg-neupurple shadow-brutal' : 'bg-white hover:bg-gray-100' }} transition-colors duration-100">
                Pembelian
            </a>
        @endif
    </nav>

    <!-- Tombol Logout di Bawah Sidebar -->
    <div class="px-4 py-4 border-t-4 border-black bg-gray-50">
        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari aplikasi?');">
            @csrf
            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 border-2 border-black text-xs font-black uppercase tracking-wider bg-red-400 shadow-brutal hover:bg-red-500 hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 cursor-pointer">
                Log Out
            </button>
        </form>
    </div>
</div>

<script>
    function bukaSidebar() {
        const panel = document.getElementById('sidebar-panel');
        const overlay = document.getElementById('sidebar-overlay');
        overlay.classList.remove('hidden');
        // Sedikit delay agar transisi muncul setelah display:block
        requestAnimationFrame(function() {
            panel.classList.remove('-translate-x-full');
            panel.classList.add('translate-x-0');
        });
        document.body.style.overflow = 'hidden';
    }

    function tutupSidebar() {
        const panel = document.getElementById('sidebar-panel');
        const overlay = document.getElementById('sidebar-overlay');
        panel.classList.remove('translate-x-0');
        panel.classList.add('-translate-x-full');
        // Sembunyikan overlay setelah animasi selesai (300ms)
        setTimeout(function() {
            overlay.classList.add('hidden');
        }, 300);
        document.body.style.overflow = '';
    }

    // Tutup sidebar saat menekan tombol Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') tutupSidebar();
    });
</script>

