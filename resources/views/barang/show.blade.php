<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Detail Barang') }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Link -->
        <div class="mb-6">
            <a href="{{ route('barang.index') }}" class="inline-flex items-center text-xs font-black uppercase tracking-wider text-black hover:text-neupurple transition-colors duration-150">
                ← Kembali ke Daftar
            </a>
        </div>

        <!-- Detail Card -->
        <div class="bg-white border-4 border-black p-8 shadow-brutal-lg rounded-none">
            <div class="flex flex-col md:flex-row gap-8">
                <!-- Product Image -->
                <div class="w-full md:w-1/3 flex-shrink-0">
                    @if($barang->gambar)
                        <img src="{{ asset($barang->gambar) }}" alt="{{ $barang->nama }}" 
                             class="w-full h-auto aspect-square object-cover border-4 border-black shadow-brutal rounded-none" />
                    @else
                        <div class="w-full aspect-square bg-gray-200 border-4 border-black shadow-brutal flex flex-col items-center justify-center text-center p-4">
                            <span class="text-sm font-black text-gray-500 uppercase tracking-widest">Gambar Tidak Tersedia</span>
                        </div>
                    @endif
                </div>

                <!-- Product Information -->
                <div class="w-full md:w-2/3 flex flex-col justify-between">
                    <div>
                        <!-- Category Badge -->
                        <span class="inline-block bg-neulavender border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wide mb-4 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                            {{ $barang->kategori->nama }}
                        </span>

                        <!-- Product Name -->
                        <h1 class="font-black text-3xl md:text-4xl uppercase tracking-tight text-black mb-6 leading-none">
                            {{ $barang->nama }}
                        </h1>

                        <!-- Details Grid -->
                        <div class="grid grid-cols-2 gap-6 pb-6 border-b-4 border-dashed border-black">
                            <div>
                                <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-1">Stok Tersedia</p>
                                @if($barang->stok > 0)
                                    <p class="font-black text-2xl text-black uppercase">{{ $barang->stok }} <span class="text-xs font-extrabold text-gray-500">Unit</span></p>
                                @else
                                    <p class="inline-block bg-red-400 border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wider text-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                        HABIS
                                    </p>
                                @endif
                            </div>

                            <div>
                                <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-1">Harga Satuan</p>
                                <p class="font-black text-2xl text-black">Rp {{ number_format($barang->harga, 2, ',', '.') }}</p>
                            </div>
                        </div>

                        <!-- Extra Info -->
                        <div class="mt-6 space-y-2 text-xs font-bold text-gray-600 uppercase">
                            <p>Ditambahkan pada: {{ $barang->created_at->format('d F Y, H:i') }}</p>
                            <p>Terakhir diupdate: {{ $barang->updated_at->format('d F Y, H:i') }}</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-4 mt-8 pt-6">
                        <a href="{{ route('barang.index') }}" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-gray-200 border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-1/2 md:w-auto">
                            Kembali
                        </a>
                        
                        <a href="{{ route('barang.edit', $barang->id) }}" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-neupurple border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-1/2 md:w-auto text-center">
                            Edit Barang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
