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
                        class="bg-neublue border-4 border-l-0 border-black px-6 py-2 font-black uppercase text-sm tracking-wider shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:bg-blue-400 hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer">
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
               class="inline-flex items-center justify-center px-6 py-3 bg-neupurple border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-full md:w-auto text-center">
                + Tambah Barang
            </a>

        </div>

        <!-- Data Content -->
        <div class="bg-white border-4 border-black shadow-brutal-lg rounded-none overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse md:min-w-[700px] block md:table">
                    <thead class="hidden md:table-header-group">
                        <tr class="bg-black text-white border-b-4 border-black">
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-24 text-center">Gambar</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider">Nama Barang</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-32 text-center">Stok</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-40 text-right">Harga</th>
                            <th class="px-6 py-4 text-xs font-black uppercase tracking-wider w-56 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <!-- Skeleton Placeholder -->
                    <tbody class="skeleton-placeholder block md:table-row-group">
                        @for($i = 0; $i < 5; $i++)
                            <tr class="block md:table-row animate-pulse">
                                <!-- Image -->
                                <td class="block md:table-cell px-6 py-4 text-center">
                                    <div class="w-16 h-16 bg-gray-300 border-2 border-gray-400 mx-auto rounded-none"></div>
                                </td>
                                <!-- Name -->
                                <td class="block md:table-cell px-6 py-4">
                                    <div class="h-4 bg-gray-300 w-3/4 rounded-none"></div>
                                </td>
                                <!-- Category -->
                                <td class="block md:table-cell px-6 py-4">
                                    <div class="h-6 bg-gray-300 w-20 rounded-none inline-block"></div>
                                </td>
                                <!-- Stock -->
                                <td class="block md:table-cell px-6 py-4 md:text-center">
                                    <div class="h-4 bg-gray-300 w-12 rounded-none md:mx-auto"></div>
                                </td>
                                <!-- Price -->
                                <td class="block md:table-cell px-6 py-4 md:text-right">
                                    <div class="h-4 bg-gray-300 w-24 rounded-none md:ml-auto"></div>
                                </td>
                                <!-- Actions -->
                                <td class="block md:table-cell px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <div class="h-6 bg-gray-300 w-12 rounded-none"></div>
                                        <div class="h-6 bg-gray-300 w-12 rounded-none"></div>
                                        <div class="h-6 bg-gray-300 w-12 rounded-none"></div>
                                    </div>
                                </td>
                            </tr>
                        @endfor
                    </tbody>

                    <tbody class="real-content divide-y-4 divide-black block md:table-row-group" style="display:none">
                        @forelse($barang as $item)
                            <tr class="block md:table-row hover:bg-gray-50 transition-colors duration-150">
                                <!-- Image -->
                                <td class="block md:table-cell px-6 pt-4 pb-2 md:py-4 text-center">
                                    @if($item->gambar)
                                        <img src="{{ asset($item->gambar) }}" alt="{{ $item->nama }}" 
                                             class="w-16 h-16 object-cover border-2 border-black shadow-brutal rounded-none mx-auto cursor-pointer hover:opacity-80 transition-opacity duration-150"
                                             onclick="bukaPreviewGambar('{{ asset($item->gambar) }}', '{{ addslashes($item->nama) }}')"
                                             title="Klik untuk melihat gambar lebih besar" />
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 border-2 border-black shadow-brutal flex items-center justify-center mx-auto text-[10px] font-black text-gray-500 uppercase">
                                            No Image
                                        </div>
                                    @endif
                                </td>
                                <!-- Name -->
                                <td class="block md:table-cell px-6 pb-2 md:py-4 font-extrabold text-base md:text-sm tracking-wide">
                                    {{ $item->nama }}
                                </td>
                                <!-- Category -->
                                <td class="block md:table-cell px-6 pb-4 md:py-4">
                                    <span class="bg-neulavender border-2 border-black px-2 py-0.5 text-xs font-black tracking-wide">
                                        {{ $item->kategori->nama }}
                                    </span>
                                </td>
                                <!-- Stock -->
                                <td class="flex justify-between md:table-cell px-6 py-3 border-t border-dashed border-gray-300 md:border-t-0 md:text-center font-black text-sm">
                                    <span class="md:hidden font-black text-xs uppercase text-gray-500">Stok</span>
                                    <span>
                                        @if($item->stok > 0)
                                            <span class="text-black">{{ $item->stok }}</span>
                                        @else
                                            <span class="bg-red-400 border-2 border-black px-2 py-0.5 text-xs font-black uppercase tracking-wider text-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                                                HABIS
                                            </span>
                                        @endif
                                    </span>
                                </td>
                                <!-- Price -->
                                <td class="flex justify-between md:table-cell px-6 py-3 border-t border-dashed border-gray-300 md:border-t-0 md:text-right font-black text-sm text-black">
                                    <span class="md:hidden font-black text-xs uppercase text-gray-500">Harga</span>
                                    <span>Rp {{ number_format($item->harga, 2, ',', '.') }}</span>
                                </td>
                                <!-- Actions -->
                                <td class="block md:table-cell px-6 pt-3 pb-4 border-t border-solid border-black md:border-t-0 bg-gray-50 md:bg-transparent text-center">
                                    <div class="flex flex-col sm:flex-row sm:justify-center items-center gap-2">
                                        <!-- Show -->
                                        <a href="{{ route('barang.show', $item->id) }}" 
                                           class="bg-neublue border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wide shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 w-full sm:w-auto text-center">
                                            Detail
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('barang.edit', $item->id) }}" 
                                           class="bg-neupurple border-2 border-black px-3 py-1 text-xs font-black uppercase tracking-wide shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 w-full sm:w-auto text-center">
                                            Edit
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('barang.destroy', $item->id) }}" method="POST" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')"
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
                                <td colspan="6" class="block md:table-cell px-6 py-12 text-center w-full">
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

    <!-- ===== PERUBAHAN 1: Image Preview Overlay ===== -->
    <div id="image-preview-overlay"
         class="fixed inset-0 z-50 hidden items-center justify-center"
         style="background: rgba(0,0,0,0.85);"
         onclick="tutupPreviewGambar(event)">
        <!-- Tombol Tutup -->
        <button type="button"
                onclick="tutupPreviewGambar()"
                class="absolute top-4 right-4 bg-white border-4 border-black w-12 h-12 flex items-center justify-center font-black text-xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:bg-red-400 hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer z-60"
                title="Tutup">
            ✕
        </button>
        <!-- Gambar Preview -->
        <div class="relative flex flex-col items-center" onclick="event.stopPropagation()">
            <img id="preview-gambar-img"
                 src=""
                 alt=""
                 class="max-w-[90vw] max-h-[85vh] object-contain border-4 border-white shadow-[8px_8px_0px_0px_rgba(255,255,255,0.3)]"
                 style="display:block;" />
            <p id="preview-gambar-nama"
               class="mt-4 text-white font-black uppercase tracking-wider text-sm bg-black border-2 border-white px-4 py-1"></p>
        </div>
    </div>

    <script>
        function bukaPreviewGambar(src, nama) {
            const overlay = document.getElementById('image-preview-overlay');
            const img = document.getElementById('preview-gambar-img');
            const label = document.getElementById('preview-gambar-nama');
            img.src = src;
            img.alt = nama;
            label.textContent = nama;
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function tutupPreviewGambar(event) {
            // Jika dipanggil dari klik overlay (bukan gambar), tutup
            if (event && event.target && event.target.id !== 'image-preview-overlay') {
                // Hanya tutup jika klik langsung di overlay (bukan children)
                if (event.currentTarget && event.currentTarget.id === 'image-preview-overlay') {
                    // ok
                } else {
                    return;
                }
            }
            const overlay = document.getElementById('image-preview-overlay');
            overlay.classList.add('hidden');
            overlay.classList.remove('flex');
            document.body.style.overflow = '';
        }

        // Tutup dengan tombol Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') tutupPreviewGambar();
        });
    </script>
</x-app-layout>
