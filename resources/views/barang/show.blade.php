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

        <!-- Skeleton Placeholder Detail Card -->
        <div class="skeleton-placeholder bg-white border-4 border-black p-4 sm:p-6 md:p-8 shadow-brutal-lg rounded-none animate-pulse">
            <div class="flex flex-col md:flex-row gap-8">
                <!-- Product Image Skeleton -->
                <div class="w-full md:w-1/3 flex-shrink-0">
                    <div class="w-full aspect-square bg-gray-300 border-4 border-gray-400 rounded-none"></div>
                </div>

                <!-- Product Information Skeleton -->
                <div class="w-full md:w-2/3 flex flex-col justify-between">
                    <div>
                        <!-- Category Badge Skeleton -->
                        <div class="h-6 bg-gray-300 w-24 rounded-none mb-4 inline-block"></div>

                        <!-- Product Name Skeleton -->
                        <div class="h-8 bg-gray-300 w-3/4 rounded-none mb-6"></div>

                        <!-- Details Grid Skeleton -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pb-6 border-b-4 border-dashed border-gray-200">
                            <div>
                                <div class="h-3 bg-gray-200 w-1/2 mb-2 rounded-none"></div>
                                <div class="h-6 bg-gray-300 w-1/3 rounded-none"></div>
                            </div>
                            <div>
                                <div class="h-3 bg-gray-200 w-1/2 mb-2 rounded-none"></div>
                                <div class="h-6 bg-gray-300 w-1/2 rounded-none"></div>
                            </div>
                        </div>

                        <!-- Extra Info Skeleton -->
                        <div class="mt-6 space-y-2">
                            <div class="h-3 bg-gray-200 w-1/2 rounded-none"></div>
                            <div class="h-3 bg-gray-200 w-1/2 rounded-none"></div>
                        </div>
                    </div>

                    <!-- Action Buttons Skeleton -->
                    <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-4 mt-8 pt-6">
                        <div class="h-12 bg-gray-300 w-24 rounded-none"></div>
                        <div class="h-12 bg-gray-300 w-28 rounded-none"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Card -->
        <div class="real-content bg-white border-4 border-black p-4 sm:p-6 md:p-8 shadow-brutal-lg rounded-none" style="display:none">
            <div class="flex flex-col md:flex-row gap-8">
                <!-- Product Image -->
                <div class="w-full md:w-1/3 flex-shrink-0">
                    @if($barang->gambar)
                        <img src="{{ asset($barang->gambar) }}" alt="{{ $barang->nama }}" 
                             class="w-full h-auto aspect-square object-cover border-4 border-black shadow-brutal rounded-none cursor-pointer hover:opacity-80 transition-opacity duration-150"
                             onclick="bukaPreviewGambar('{{ asset($barang->gambar) }}', '{{ addslashes($barang->nama) }}')"
                             title="Klik untuk melihat gambar lebih besar" />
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
                        <span class="inline-block bg-neulavender border-2 border-black px-3 py-1 text-xs font-black tracking-wide mb-4 shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">
                            {{ $barang->kategori->nama }}
                        </span>

                        <!-- Product Name -->
                        <h1 class="font-black text-2xl sm:text-3xl md:text-4xl tracking-tight text-black mb-6 leading-none">
                            {{ $barang->nama }}
                        </h1>

                        <!-- Details Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pb-6 border-b-4 border-dashed border-black">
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
                        <div class="mt-6 space-y-2 text-xs font-bold text-gray-600">
                            <p>Ditambahkan pada: {{ $barang->created_at->format('d F Y, H:i') }}</p>
                            <p>Terakhir diupdate: {{ $barang->updated_at->format('d F Y, H:i') }}</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-4 mt-8 pt-6">
                        <a href="{{ route('barang.index') }}" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-gray-200 border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-full sm:w-auto">
                            Kembali
                        </a>
                        
                        <a href="{{ route('barang.edit', $barang->id) }}" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-neupurple border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-full sm:w-auto text-center">
                            Edit Barang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== PERUBAHAN 1: Image Preview Overlay ===== -->
    <div id="image-preview-overlay"
         class="fixed inset-0 z-50 hidden items-center justify-center"
         style="background: rgba(0,0,0,0.85);"
         onclick="tutupPreviewGambar(event)">
        <button type="button"
                onclick="tutupPreviewGambar()"
                class="absolute top-4 right-4 bg-white border-4 border-black w-12 h-12 flex items-center justify-center font-black text-xl shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:bg-red-400 hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer"
                title="Tutup">
            &#10005;
        </button>
        <div class="relative flex flex-col items-center" onclick="event.stopPropagation()">
            <img id="preview-gambar-img" src="" alt=""
                 class="max-w-[90vw] max-h-[85vh] object-contain border-4 border-white shadow-[8px_8px_0px_0px_rgba(255,255,255,0.3)]" />
            <p id="preview-gambar-nama"
               class="mt-4 text-white font-black uppercase tracking-wider text-sm bg-black border-2 border-white px-4 py-1"></p>
        </div>
    </div>

    <script>
        function bukaPreviewGambar(src, nama) {
            const overlay = document.getElementById('image-preview-overlay');
            document.getElementById('preview-gambar-img').src = src;
            document.getElementById('preview-gambar-nama').textContent = nama;
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
        function tutupPreviewGambar(event) {
            if (event && event.currentTarget && event.currentTarget.id === 'image-preview-overlay') {
                // klik di overlay
            } else if (event) {
                return;
            }
            const overlay = document.getElementById('image-preview-overlay');
            overlay.classList.add('hidden');
            overlay.classList.remove('flex');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') tutupPreviewGambar();
        });
    </script>
</x-app-layout>
