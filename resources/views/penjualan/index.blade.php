<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Transaksi Penjualan') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Action Row: Search & Filter & Add Button -->
        <div class="bg-white border-4 border-black p-6 shadow-brutal mb-8 rounded-none">
            <form method="GET" action="{{ route('penjualan.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <!-- Search Input -->
                <div class="flex flex-col">
                    <label for="search" class="font-black text-xs uppercase mb-2">Cari ID Transaksi / Kasir</label>
                    <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Contoh: 1 atau kasir1" 
                           class="w-full border-4 border-black px-4 py-2 text-sm font-bold placeholder-gray-500 focus:outline-none focus:ring-0 focus:border-black rounded-none" />
                </div>

                <!-- Start Date -->
                <div class="flex flex-col">
                    <label for="start_date" class="font-black text-xs uppercase mb-2">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" 
                           class="w-full border-4 border-black px-4 py-2 text-sm font-bold focus:outline-none focus:ring-0 focus:border-black rounded-none" />
                </div>

                <!-- End Date -->
                <div class="flex flex-col">
                    <label for="end_date" class="font-black text-xs uppercase mb-2">Tanggal Selesai</label>
                    <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" 
                           class="w-full border-4 border-black px-4 py-2 text-sm font-bold focus:outline-none focus:ring-0 focus:border-black rounded-none" />
                </div>

                <!-- Submit and Clear Buttons -->
                <div class="flex gap-2">
                    <button type="submit" 
                            class="flex-1 bg-neublue border-4 border-black py-2 font-black uppercase text-sm tracking-wider shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer text-center">
                        Filter
                    </button>
                    @if($search || $startDate || $endDate)
                        <a href="{{ route('penjualan.index') }}" 
                           class="bg-red-400 border-4 border-black px-4 py-2 font-black uppercase text-sm tracking-wider shadow-brutal hover:bg-red-500 flex items-center justify-center">
                            ✕
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 mb-8 justify-between">
            <!-- PDF Export Button with filters carried over -->
            <a href="{{ route('penjualan.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="inline-flex items-center justify-center px-6 py-3 bg-neupurple border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-full sm:w-auto text-center">
                ⎙ Ekspor PDF
            </a>

            <!-- Add Button -->
            <a href="{{ route('penjualan.create') }}" 
               class="inline-flex items-center justify-center px-6 py-3 bg-neupurple border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-full sm:w-auto text-center">
                + Transaksi Baru
            </a>
        </div>

        <!-- Data Content -->
        
        <!-- Desktop Version (Tabel) -->
        <div class="hidden md:block bg-white border-4 border-black shadow-brutal-lg rounded-none overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead>
                        <tr class="bg-black text-white border-b-4 border-black">
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-32">ID Transaksi</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider">Tanggal Transaksi</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider">Kasir</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-center w-32">Total Barang</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-right w-48">Total Belanja</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-32 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <!-- Skeleton Placeholder Desktop -->
                    <tbody class="skeleton-placeholder">
                        @for($i = 0; $i < 5; $i++)
                            <tr class="animate-pulse">
                                <td class="px-6 py-4"><div class="h-4 bg-gray-300 w-16 rounded-none"></div></td>
                                <td class="px-6 py-4"><div class="h-4 bg-gray-300 w-32 rounded-none"></div></td>
                                <td class="px-6 py-4"><div class="h-6 bg-gray-300 w-24 rounded-none border border-black inline-block"></div></td>
                                <td class="px-6 py-4 text-center"><div class="h-4 bg-gray-300 w-8 rounded-none mx-auto"></div></td>
                                <td class="px-6 py-4 text-right"><div class="h-4 bg-gray-300 w-28 rounded-none ml-auto"></div></td>
                                <td class="px-6 py-4 text-center"><div class="h-6 bg-gray-300 w-16 rounded-none mx-auto border border-black"></div></td>
                            </tr>
                        @endfor
                    </tbody>

                    <tbody class="real-content divide-y-4 divide-black" style="display:none">
                        @forelse($penjualan as $item)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <!-- Transaction ID -->
                                <td class="px-6 py-4 font-black text-sm">#{{ $item->id }}</td>
                                
                                <!-- Date -->
                                <td class="px-6 py-4 font-bold text-sm">
                                    {{ \Carbon\Carbon::parse($item->tanggal_pesan)->translatedFormat('d F Y') }}
                                </td>

                                <!-- Cashier Name -->
                                <td class="px-6 py-4">
                                    <span class="bg-neulavender border-2 border-black px-2 py-0.5 text-xs font-black tracking-wide">
                                        {{ $item->kasir->displayName }}
                                    </span>
                                </td>

                                <!-- Quantity Count -->
                                <td class="px-6 py-4 text-center font-bold text-sm">
                                    {{ $item->details->sum('jumlah') }}
                                </td>

                                <!-- Total Price -->
                                <td class="px-6 py-4 text-right font-black text-sm text-black">
                                    Rp {{ number_format($item->details->sum('total_harga'), 2, ',', '.') }}
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('penjualan.show', $item->id) }}" 
                                       class="inline-block bg-neublue border-2 border-black px-4 py-1 text-xs font-black uppercase tracking-wide shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-100">
                                        Detail
                                    </a>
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

        <!-- Mobile Version Skeleton -->
        <div class="skeleton-placeholder block md:hidden space-y-4 mb-8">
            @for($i = 0; $i < 3; $i++)
                <div class="bg-white border-4 border-black p-4 shadow-brutal flex flex-col gap-3 rounded-none animate-pulse">
                    <div class="flex justify-between items-center border-b-2 border-gray-200 pb-2">
                        <div class="h-4 bg-gray-300 w-16 rounded-none"></div>
                        <div class="h-3 bg-gray-300 w-24 rounded-none"></div>
                    </div>
                    <div class="flex flex-col gap-2 text-sm">
                        <div class="flex justify-between items-center">
                            <div class="h-3 bg-gray-200 w-12 rounded-none"></div>
                            <div class="h-5 bg-gray-300 w-20 rounded-none"></div>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="h-3 bg-gray-200 w-20 rounded-none"></div>
                            <div class="h-4 bg-gray-300 w-12 rounded-none"></div>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="h-3 bg-gray-200 w-20 rounded-none"></div>
                            <div class="h-4 bg-gray-300 w-24 rounded-none"></div>
                        </div>
                    </div>
                    <div class="pt-2 border-t-2 border-dashed border-gray-200">
                        <div class="h-8 bg-gray-300 w-full rounded-none"></div>
                    </div>
                </div>
            @endfor
        </div>

        <!-- Mobile Version (Kartu) -->
        <div class="real-content block md:hidden space-y-4 mb-8" style="display:none">
            @forelse($penjualan as $item)
                <div class="bg-white border-4 border-black p-4 shadow-brutal flex flex-col gap-3 rounded-none">
                    <!-- Header: ID Transaksi & Tanggal -->
                    <div class="flex justify-between items-center border-b-2 border-black pb-2">
                        <span class="font-black text-sm">#{{ $item->id }}</span>
                        <span class="text-xs font-bold text-gray-700">
                            {{ \Carbon\Carbon::parse($item->tanggal_pesan)->translatedFormat('d F Y') }}
                        </span>
                    </div>
                    <!-- Body: Kasir, Total Barang, Total Belanja -->
                    <div class="flex flex-col gap-2 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-xs uppercase text-gray-500">Kasir:</span>
                            <span class="bg-neulavender border-2 border-black px-2 py-0.5 text-xs font-black tracking-wide">
                                {{ $item->kasir->displayName }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-xs uppercase text-gray-500">Total Barang:</span>
                            <span class="font-black text-black">
                                {{ $item->details->sum('jumlah') }} Pcs
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-xs uppercase text-gray-500">Total Belanja:</span>
                            <span class="font-black text-black">
                                Rp {{ number_format($item->details->sum('total_harga'), 2, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    <!-- Footer: Aksi -->
                    <div class="pt-2 border-t-2 border-dashed border-black">
                        <a href="{{ route('penjualan.show', $item->id) }}" 
                           class="block text-center bg-neublue border-2 border-black py-2 text-xs font-black uppercase tracking-wide shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[0px_0px_0px_0px_rgba(0,0,0,1)] transition-all">
                            Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white border-4 border-black p-8 text-center shadow-brutal rounded-none mb-8">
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
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8 pagination-brutal">
            {{ $penjualan->links() }}
        </div>
    </div>
</x-app-layout>
