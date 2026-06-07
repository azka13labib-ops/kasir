<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Detail Penjualan') }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Skeleton Placeholder Invoice Container -->
        <div class="skeleton-placeholder bg-white border-4 border-black p-4 sm:p-6 md:p-8 shadow-brutal-lg rounded-none relative overflow-hidden mb-8 animate-pulse">
            <!-- Decorative Stripe -->
            <div class="absolute top-0 left-0 right-0 h-4 bg-gray-300 border-b-4 border-black"></div>

            <!-- Invoice Header -->
            <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4 mt-4 mb-8">
                <div class="space-y-2">
                    <div class="h-8 bg-gray-300 w-32 rounded-none"></div>
                    <div class="h-4 bg-gray-300 w-48 rounded-none"></div>
                </div>
                <div class="text-left md:text-right space-y-2">
                    <div class="h-3 bg-gray-200 w-24 rounded-none md:ml-auto"></div>
                    <div class="h-5 bg-gray-300 w-36 rounded-none md:ml-auto"></div>
                    <div class="h-6 bg-gray-300 w-28 rounded-none md:ml-auto inline-block"></div>
                </div>
            </div>

            <hr class="border-t-4 border-gray-200 mb-8" />

            <!-- Items Table Skeleton -->
            <div class="overflow-x-auto mb-8">
                <table class="w-full text-left border-collapse border-4 border-black md:min-w-[650px]">
                    <thead>
                        <tr class="bg-black text-white border-b-4 border-black">
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-12 text-center">No</th>
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider">Kategori</th>
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider">Nama Barang</th>
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-36 text-right">Harga Satuan</th>
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-20 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-36 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 0; $i < 3; $i++)
                            <tr>
                                <td class="px-4 py-3 text-center"><div class="h-4 bg-gray-300 w-4 rounded-none mx-auto"></div></td>
                                <td class="px-4 py-3"><div class="h-5 bg-gray-300 w-16 rounded-none"></div></td>
                                <td class="px-4 py-3"><div class="h-4 bg-gray-300 w-1/2 rounded-none"></div></td>
                                <td class="px-4 py-3 text-right"><div class="h-4 bg-gray-300 w-20 rounded-none ml-auto"></div></td>
                                <td class="px-4 py-3 text-center"><div class="h-4 bg-gray-300 w-8 rounded-none mx-auto"></div></td>
                                <td class="px-4 py-3 text-right"><div class="h-4 bg-gray-300 w-24 rounded-none ml-auto"></div></td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            <!-- Grand Total Block Skeleton -->
            <div class="flex justify-end mb-8">
                <div class="w-full md:w-80 border-4 border-black p-4 bg-gray-100 flex justify-between items-center gap-4">
                    <div class="h-3 bg-gray-300 w-20 rounded-none"></div>
                    <div class="h-6 bg-gray-300 w-32 rounded-none"></div>
                </div>
            </div>

            <!-- Bottom Actions Skeleton -->
            <div class="flex flex-col sm:flex-row gap-4 border-t-4 border-gray-200 pt-6">
                <div class="h-12 bg-gray-300 w-full rounded-none"></div>
            </div>
        </div>

        <!-- Invoice Container -->
        <div class="real-content bg-white border-4 border-black p-4 sm:p-6 md:p-8 shadow-brutal-lg rounded-none relative overflow-hidden mb-8" style="display:none">
            <!-- Decorative Stripe -->
            <div class="absolute top-0 left-0 right-0 h-4 bg-neuyellow border-b-4 border-black"></div>

            <!-- Invoice Header -->
            <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4 mt-4 mb-8">
                <div>
                    <h1 class="font-black text-3xl sm:text-4xl uppercase tracking-tight mb-2">INVOICE</h1>
                    <p class="font-bold text-gray-500 text-sm uppercase">Transaksi Penjualan #{{ $penjualan->id }}</p>
                </div>
                <div class="text-left md:text-right">
                    <p class="font-black text-xs uppercase text-gray-500">Tanggal Transaksi</p>
                    <p class="font-black text-base sm:text-lg text-black mb-4">
                        {{ \Carbon\Carbon::parse($penjualan->tanggal_pesan)->translatedFormat('d F Y') }}
                    </p>
                    <span class="inline-block bg-neupurple border-2 border-black px-3 py-1 text-xs font-black tracking-wide shadow-brutal">
                        Kasir: {{ $penjualan->kasir->displayName }}
                    </span>
                </div>
            </div>

            <hr class="border-t-4 border-black mb-8" />

            <!-- Items Table -->
            <div class="overflow-x-auto mb-8">
                <table class="w-full text-left border-collapse border-4 border-black md:min-w-[650px] block md:table">
                    <thead class="hidden md:table-header-group">
                        <tr class="bg-black text-white border-b-4 border-black">
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-12 text-center">No</th>
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider">Kategori</th>
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider">Nama Barang</th>
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-36 text-right">Harga Satuan</th>
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-20 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-36 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-4 divide-black md:divide-y-2 block md:table-row-group">
                        @foreach($penjualan->details as $index => $detail)
                            <tr class="block md:table-row hover:bg-gray-50 transition-colors duration-100">
                                <td class="hidden md:table-cell px-4 py-3 text-center font-bold text-sm">{{ $index + 1 }}</td>
                                <td class="block md:table-cell px-4 pt-4 pb-2 md:py-3">
                                    <span class="bg-neulavender border-2 border-black px-2 py-0.5 text-[10px] font-black tracking-wide">
                                        {{ $detail->barang->kategori->nama }}
                                    </span>
                                </td>
                                <td class="block md:table-cell px-4 pb-4 md:py-3 font-extrabold text-base md:text-sm tracking-wide">
                                    {{ $detail->barang->nama }}
                                </td>
                                <td class="flex justify-between md:table-cell px-4 py-3 border-t border-dashed border-gray-300 md:border-t-0 md:text-right font-bold text-sm text-gray-700">
                                    <span class="md:hidden font-black text-xs uppercase text-gray-500">Harga Satuan</span>
                                    <span>Rp {{ number_format($detail->barang->harga, 2, ',', '.') }}</span>
                                </td>
                                <td class="flex justify-between md:table-cell px-4 py-3 border-t border-dashed border-gray-300 md:border-t-0 md:text-center font-black text-sm">
                                    <span class="md:hidden font-black text-xs uppercase text-gray-500">Jumlah</span>
                                    <span>{{ $detail->jumlah }}</span>
                                </td>
                                <td class="flex justify-between md:table-cell px-4 py-3 border-t-2 border-black md:border-t-0 md:text-right font-black text-sm text-black bg-neuyellow/10 md:bg-transparent">
                                    <span class="md:hidden font-black text-xs uppercase text-black">Subtotal</span>
                                    <span>Rp {{ number_format($detail->total_harga, 2, ',', '.') }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Grand Total Block -->
            <div class="flex justify-end mb-8">
                <div class="w-full md:w-80 border-4 border-black p-4 bg-neuyellow shadow-brutal flex justify-between items-center gap-4">
                    <span class="font-black text-xs uppercase tracking-wider text-black">Total Akhir :</span>
                    <span class="font-black text-xl tracking-tight text-black">
                        Rp {{ number_format($grandTotal, 2, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Bottom Actions -->
            <div class="flex flex-col sm:flex-row gap-4 border-t-4 border-black pt-6">
                <a href="{{ route('penjualan.index') }}" 
                   class="flex-1 text-center bg-gray-200 border-4 border-black py-3 font-black uppercase tracking-wider text-xs shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100">
                    ← Kembali ke Riwayat
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
