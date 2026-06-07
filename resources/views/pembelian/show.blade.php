<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Detail Pembelian') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Skeleton Placeholder Detail Pembelian -->
        <div class="skeleton-placeholder bg-white border-4 border-black p-4 sm:p-6 md:p-8 shadow-brutal-lg rounded-none relative overflow-hidden mb-8 animate-pulse">
            <!-- Decorative Stripe -->
            <div class="absolute top-0 left-0 right-0 h-4 bg-gray-300 border-b-4 border-black"></div>

            <!-- Header Info -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 mt-4 mb-8">
                <div class="space-y-2">
                    <div class="h-8 bg-gray-300 w-48 rounded-none"></div>
                    <div class="h-4 bg-gray-300 w-32 rounded-none"></div>
                </div>
                <div class="w-full sm:w-auto">
                    <div class="h-10 bg-gray-300 w-36 rounded-none border-4 border-black"></div>
                </div>
            </div>

            <hr class="border-t-4 border-gray-200 mb-8" />

            <!-- Details Block -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="space-y-2">
                    <div class="h-3 bg-gray-200 w-24 rounded-none"></div>
                    <div class="h-8 bg-gray-300 w-48 rounded-none border-2 border-black"></div>
                </div>
                <div class="space-y-2">
                    <div class="h-3 bg-gray-200 w-20 rounded-none"></div>
                    <div class="h-6 bg-gray-300 w-40 rounded-none"></div>
                </div>
                <div class="space-y-2">
                    <div class="h-3 bg-gray-200 w-28 rounded-none"></div>
                    <div class="h-6 bg-gray-300 w-16 rounded-none"></div>
                </div>
                <div class="space-y-2">
                    <div class="h-3 bg-gray-200 w-28 rounded-none"></div>
                    <div class="h-6 bg-gray-300 w-32 rounded-none"></div>
                </div>
            </div>

            <hr class="border-t-4 border-gray-200 mb-8" />

            <!-- Bottom Actions -->
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="h-12 bg-gray-300 flex-1 rounded-none"></div>
                <div class="h-12 bg-gray-300 flex-1 rounded-none"></div>
            </div>
        </div>

        <!-- Real Content Container -->
        <div class="real-content bg-white border-4 border-black p-4 sm:p-6 md:p-8 shadow-brutal-lg rounded-none relative overflow-hidden mb-8" style="display:none">
            <!-- Decorative Stripe -->
            <div class="absolute top-0 left-0 right-0 h-4 bg-neupurple border-b-4 border-black"></div>

            <!-- Header Info -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-4 mt-4 mb-8">
                <div>
                    <h1 class="font-black text-3xl uppercase tracking-tight mb-2">PEMBELIAN SUPPLIER</h1>
                    <p class="font-bold text-gray-500 text-sm uppercase">Catatan ID #{{ $pembelian->id }}</p>
                </div>
                <div class="w-full sm:w-auto">
                    @if($pembelian->status === 'selesai')
                        <span class="block sm:inline-block text-center bg-neugreen border-4 border-black px-4 py-2 font-black uppercase text-sm tracking-wider shadow-brutal">
                            STATUS: SELESAI
                        </span>
                    @else
                        <span class="block sm:inline-block text-center bg-neuyellow border-4 border-black px-4 py-2 font-black uppercase text-sm tracking-wider shadow-brutal">
                            STATUS: PENDING
                        </span>
                    @endif
                </div>
            </div>

            <hr class="border-t-4 border-black mb-8" />

            <!-- Details Block -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 font-bold">
                <div>
                    <span class="block font-black text-xs uppercase text-gray-500 mb-1">Nama Barang</span>
                    <span class="text-lg text-black tracking-wide bg-neulavender border-2 border-black px-3 py-1 inline-block shadow-brutal">
                        {{ $pembelian->barang->nama }}
                    </span>
                </div>

                <div>
                    <span class="block font-black text-xs uppercase text-gray-500 mb-1">Supplier</span>
                    <span class="text-lg text-black tracking-wide">
                        {{ $pembelian->supplier->nama }}
                    </span>
                </div>

                <div>
                    <span class="block font-black text-xs uppercase text-gray-500 mb-1">Jumlah Pembelian</span>
                    <span class="text-lg text-black">
                        {{ $pembelian->jumlah }} pcs
                    </span>
                </div>

                <div>
                    <span class="block font-black text-xs uppercase text-gray-500 mb-1">Tanggal Transaksi</span>
                    <span class="text-lg text-black">
                        {{ \Carbon\Carbon::parse($pembelian->tanggal)->translatedFormat('d F Y') }}
                    </span>
                </div>
            </div>

            <hr class="border-t-4 border-black mb-8" />

            <!-- Bottom Actions -->
            <div class="flex flex-col-reverse sm:flex-row gap-4">
                <!-- Back Button -->
                <a href="{{ route('pembelian.index') }}" 
                   class="flex-1 text-center bg-gray-200 border-4 border-black py-3 font-black uppercase tracking-wider text-xs shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100">
                    ← Kembali ke Daftar
                </a>

                <!-- Complete Button -->
                @if($pembelian->status === 'pending')
                    <form action="{{ route('pembelian.selesai', $pembelian->id) }}" method="POST" class="flex-1"
                          onsubmit="return confirm('Apakah Anda yakin barang pembelian ini sudah tiba dan ingin menambahkan kuantitas ke stok barang?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" 
                                class="w-full bg-neugreen border-4 border-black py-3 font-black uppercase tracking-wider text-xs shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer">
                            Selesaikan & Tambah Stok ✓
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
