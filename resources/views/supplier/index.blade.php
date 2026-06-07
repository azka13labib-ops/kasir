<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Daftar Supplier') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Action Row: Search & Add Button -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <!-- Search Form -->
            <form method="GET" action="{{ route('supplier.index') }}" class="flex w-full md:max-w-md">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, alamat, atau kode pos..." 
                       class="w-full border-4 border-black px-4 py-2 text-sm font-bold placeholder-gray-500 focus:outline-none focus:ring-0 focus:border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none" />
                <button type="submit" 
                        class="bg-neublue border-4 border-l-0 border-black px-6 py-2 font-black uppercase text-sm tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:bg-blue-400 hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer">
                    Cari
                </button>
                @if($search)
                    <a href="{{ route('supplier.index') }}" 
                       class="bg-red-400 border-4 border-l-0 border-black px-4 py-2 font-black uppercase text-sm tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:bg-red-500 flex items-center justify-center">
                        ✕
                    </a>
                @endif
            </form>

            <!-- Add Button -->
            <a href="{{ route('supplier.create') }}" 
               class="inline-flex items-center justify-center px-6 py-3 bg-neupurple border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-full md:w-auto text-center">
                + Tambah Supplier
            </a>

        </div>

        <!-- Data Content -->
        <div class="bg-white border-4 border-black shadow-brutal-lg rounded-none overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse md:min-w-[650px] block md:table">
                    <thead class="hidden md:table-header-group">
                        <tr class="bg-black text-white border-b-4 border-black">
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-24">ID</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider">Nama Supplier</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider">Alamat</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-36 text-center">Kode Pos</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-48 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <!-- Skeleton Placeholder -->
                    <tbody class="skeleton-placeholder block md:table-row-group">
                        @for($i = 0; $i < 5; $i++)
                            <tr class="block md:table-row animate-pulse">
                                <td class="hidden md:table-cell px-6 py-4">
                                    <div class="h-4 bg-gray-300 w-8 rounded-none"></div>
                                </td>
                                <td class="block md:table-cell px-6 py-4">
                                    <div class="h-4 bg-gray-300 w-1/2 rounded-none"></div>
                                </td>
                                <td class="block md:table-cell px-6 py-4">
                                    <div class="h-4 bg-gray-300 w-3/4 rounded-none"></div>
                                </td>
                                <td class="block md:table-cell px-6 py-4 md:text-center">
                                    <div class="h-4 bg-gray-300 w-16 rounded-none md:mx-auto"></div>
                                </td>
                                <td class="block md:table-cell px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <div class="h-6 bg-gray-300 w-12 rounded-none"></div>
                                        <div class="h-6 bg-gray-300 w-12 rounded-none"></div>
                                    </div>
                                </td>
                            </tr>
                        @endfor
                    </tbody>

                    <tbody class="real-content divide-y-4 divide-black block md:table-row-group" style="display:none">
                        @forelse($supplier as $item)
                            <tr class="block md:table-row hover:bg-gray-50 transition-colors duration-150">
                                <td class="hidden md:table-cell px-6 py-4 font-black text-sm">{{ $item->id }}</td>
                                <td class="block md:table-cell px-6 pt-4 pb-2 md:py-4 font-extrabold text-base md:text-sm tracking-wide">{{ $item->nama }}</td>
                                <td class="block md:table-cell px-6 pb-4 md:py-4 font-bold text-sm text-gray-700">{{ $item->alamat }}</td>
                                <td class="flex justify-between md:table-cell px-6 py-3 border-t border-dashed border-gray-300 md:border-t-0 md:text-center font-black text-sm">
                                    <span class="md:hidden font-black text-xs uppercase text-gray-500">Kode Pos</span>
                                    <span>{{ $item->kode_pos }}</span>
                                </td>
                                <td class="block md:table-cell px-6 pt-3 pb-4 border-t border-solid border-black md:border-t-0 bg-gray-50 md:bg-transparent text-center">
                                    <div class="flex flex-col sm:flex-row sm:justify-center items-center gap-2">
                                        <!-- Edit -->
                                        <a href="{{ route('supplier.edit', $item->id) }}" 
                                           class="bg-neupurple border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wide shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 w-full sm:w-auto text-center">
                                            Edit
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('supplier.destroy', $item->id) }}" method="POST" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')"
                                              class="w-full sm:w-auto">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-red-400 border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wide shadow-brutal hover:bg-red-500 hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer w-full">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="block md:table-row">
                                <td colspan="5" class="block md:table-cell px-6 py-12 text-center w-full">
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
            {{ $supplier->links() }}
        </div>
    </div>
</x-app-layout>
