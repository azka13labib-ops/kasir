<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Daftar Barang') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Action Row: Search & Add Button -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <!-- Search Form -->
            <form method="GET" action="{{ route('barang.index') }}" class="flex w-full md:max-w-md">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari barang atau kategori..." 
                       class="w-full border-4 border-black px-4 py-2 text-sm font-bold placeholder-gray-500 focus:outline-none focus:ring-0 focus:border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none" />
                <button type="submit" 
                        class="bg-neuyellow border-4 border-l-0 border-black px-6 py-2 font-black uppercase text-sm tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:bg-yellow-400 hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer">
                    Cari
                </button>
                @if($search)
                    <a href="{{ route('barang.index') }}" 
                       class="bg-red-400 border-4 border-l-0 border-black px-4 py-2 font-black uppercase text-sm tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:bg-red-500 flex items-center justify-center">
                        ✕
                    </a>
                @endif
            </form>

            <!-- Add Button -->
            <a href="{{ route('barang.create') }}" 
               class="inline-flex items-center justify-center px-6 py-3 bg-neugreen border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-full md:w-auto text-center">
                + Tambah Barang
            </a>
        </div>

        <!-- Data Content -->
        <div class="bg-white border-4 border-black shadow-brutal-lg rounded-none overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-black text-white border-b-4 border-black">
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-24 text-center">Gambar</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider">Nama Barang</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-32 text-center">Stok</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-40 text-right">Harga</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-56 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-4 divide-black">
                        @forelse($barang as $item)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <!-- Image -->
                                <td class="px-6 py-4 text-center">
                                    @if($item->gambar)
                                        <img src="{{ asset($item->gambar) }}" alt="{{ $item->nama }}" 
                                             class="w-16 h-16 object-cover border-2 border-black shadow-brutal rounded-none mx-auto" />
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 border-2 border-black shadow-brutal flex items-center justify-center mx-auto text-[10px] font-black text-gray-500 uppercase">
                                            No Image
                                        </div>
                                    @endif
                                </td>
                                <!-- Name -->
                                <td class="px-6 py-4 font-extrabold text-sm uppercase tracking-wide">
                                    {{ $item->nama }}
                                </td>
                                <!-- Category -->
                                <td class="px-6 py-4">
                                    <span class="bg-neulavender border-2 border-black px-2 py-0.5 text-xs font-black uppercase tracking-wide">
                                        {{ $item->kategori->nama }}
                                    </span>
                                </td>
                                <!-- Stock -->
                                <td class="px-6 py-4 text-center font-black text-sm">
                                    @if($item->stok > 0)
                                        <span class="text-black">{{ $item->stok }}</span>
                                    @else
                                        <span class="bg-red-400 border-2 border-black px-2 py-0.5 text-xs font-black uppercase tracking-wider text-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                            HABIS
                                        </span>
                                    @endif
                                </td>
                                <!-- Price -->
                                <td class="px-6 py-4 text-right font-black text-sm text-black">
                                    Rp {{ number_format($item->harga, 2, ',', '.') }}
                                </td>
                                <!-- Actions -->
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex gap-2">
                                        <!-- Show -->
                                        <a href="{{ route('barang.show', $item->id) }}" 
                                           class="bg-neuyellow border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wide shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-100">
                                            Detail
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('barang.edit', $item->id) }}" 
                                           class="bg-neupurple border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wide shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-100">
                                            Edit
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('barang.destroy', $item->id) }}" method="POST" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-red-400 border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wide shadow-brutal hover:bg-red-500 hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    @if(!empty($search))
                                        <div class="flex flex-col items-center justify-center py-6">
                                            <img src="{{ asset('not-found/not found.jpg') }}" alt="Data Tidak Ditemukan" 
                                                 class="w-48 h-48 object-cover border-4 border-black shadow-brutal mb-4 mx-auto" />
                                            <p class="font-black text-sm uppercase tracking-wider text-black">
                                                Pencarian untuk "{{ $search }}" tidak ditemukan!
                                            </p>
                                        </div>
                                    @else
                                        <span class="text-gray-500 font-bold uppercase tracking-wider">Data kosong</span>
                                    @endif
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-8 pagination-brutal">
            {{ $barang->links() }}
        </div>
    </div>
</x-app-layout>
