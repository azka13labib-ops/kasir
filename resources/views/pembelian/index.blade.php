<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Pembelian Barang dari Supplier') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Action Row: Search & Add Button -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <!-- Search Form -->
            <form method="GET" action="{{ route('pembelian.index') }}" class="flex w-full md:max-w-md">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari barang atau supplier..." 
                       class="w-full border-4 border-black px-4 py-2 text-sm font-bold placeholder-gray-500 focus:outline-none focus:ring-0 focus:border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none" />
                <button type="submit" 
                        class="bg-neuyellow border-4 border-l-0 border-black px-6 py-2 font-black uppercase text-sm tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:bg-yellow-400 hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer">
                    Cari
                </button>
                @if($search)
                    <a href="{{ route('pembelian.index') }}" 
                       class="bg-red-400 border-4 border-l-0 border-black px-4 py-2 font-black uppercase text-sm tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:bg-red-500 flex items-center justify-center">
                        ✕
                    </a>
                @endif
            </form>

            <!-- Add Button -->
            <a href="{{ route('pembelian.create') }}" 
               class="inline-flex items-center justify-center px-6 py-3 bg-neugreen border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-full md:w-auto text-center">
                + Catat Pembelian
            </a>
        </div>

        <!-- Data Content -->
        <div class="bg-white border-4 border-black shadow-brutal-lg rounded-none overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-black text-white border-b-4 border-black">
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-24">ID</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider">Nama Barang</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider">Supplier</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-center w-28">Jumlah</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-36 text-center">Status</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-48 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-4 divide-black">
                        @forelse($pembelian as $item)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <!-- ID -->
                                <td class="px-6 py-4 font-black text-sm">#{{ $item->id }}</td>

                                <!-- Date -->
                                <td class="px-6 py-4 font-bold text-sm">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                                </td>

                                <!-- Barang Name -->
                                <td class="px-6 py-4 font-extrabold text-sm uppercase tracking-wide">
                                    {{ $item->barang->nama }}
                                </td>

                                <!-- Supplier Name -->
                                <td class="px-6 py-4 font-bold text-sm text-gray-700">
                                    {{ $item->supplier->nama }}
                                </td>

                                <!-- Qty -->
                                <td class="px-6 py-4 text-center font-black text-sm">
                                    {{ $item->jumlah }} pcs
                                </td>

                                <!-- Status Badge -->
                                <td class="px-6 py-4 text-center">
                                    @if($item->status === 'selesai')
                                        <span class="inline-block bg-neugreen border-2 border-black px-2.5 py-0.5 text-xs font-black uppercase tracking-wider shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-block bg-neuyellow border-2 border-black px-2.5 py-0.5 text-xs font-black uppercase tracking-wider shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                            Pending
                                        </span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex gap-2">
                                        <!-- Show Details -->
                                        <a href="{{ route('pembelian.show', $item->id) }}" 
                                           class="bg-neulavender border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wide shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 text-black">
                                            Detail
                                        </a>

                                        <!-- Selesaikan (Only if status is pending) -->
                                        @if($item->status === 'pending')
                                            <form action="{{ route('pembelian.selesai', $item->id) }}" method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin barang pembelian ini sudah tiba dan ingin menambahkan kuantitas ke stok barang?')">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" 
                                                        class="bg-neugreen border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wide shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer">
                                                    Selesai
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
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
            {{ $pembelian->links() }}
        </div>
    </div>
</x-app-layout>
