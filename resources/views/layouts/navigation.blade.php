<nav x-data="{ open: false }" class="bg-white border-b-4 border-black relative z-40">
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

                <!-- Navigation Links -->
                <div class="hidden space-x-4 sm:-my-px sm:ms-10 sm:flex">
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

            <!-- Direct Logout Button -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 border-2 border-black text-xs font-black uppercase tracking-wider bg-red-400 shadow-brutal hover:bg-red-500 hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 cursor-pointer">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-b-4 border-black">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if (Route::has('kategori.index'))
                <x-responsive-nav-link :href="route('kategori.index')" :active="request()->routeIs('kategori*')">
                    {{ __('Kategori') }}
                </x-responsive-nav-link>
            @endif

            @if (Route::has('barang.index'))
                <x-responsive-nav-link :href="route('barang.index')" :active="request()->routeIs('barang*')">
                    {{ __('Barang') }}
                </x-responsive-nav-link>
            @endif

            @if (Route::has('supplier.index'))
                <x-responsive-nav-link :href="route('supplier.index')" :active="request()->routeIs('supplier*')">
                    {{ __('Supplier') }}
                </x-responsive-nav-link>
            @endif

            @if (Route::has('penjualan.index'))
                <x-responsive-nav-link :href="route('penjualan.index')" :active="request()->routeIs('penjualan*')">
                    {{ __('Penjualan') }}
                </x-responsive-nav-link>
            @endif

            @if (Route::has('pembelian.index'))
                <x-responsive-nav-link :href="route('pembelian.index')" :active="request()->routeIs('pembelian*')">
                    {{ __('Pembelian') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-4 border-t border-gray-200 bg-gray-50">
            <div class="px-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border-2 border-black text-xs font-black uppercase tracking-wider bg-red-400 shadow-brutal hover:bg-red-500 transition-all duration-150 cursor-pointer">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
