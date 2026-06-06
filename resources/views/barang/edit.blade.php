<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Edit Barang') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Link -->
        <div class="mb-6">
            <a href="{{ route('barang.index') }}" class="inline-flex items-center text-xs font-black uppercase tracking-wider text-black hover:text-neupurple transition-colors duration-150">
                ← Kembali ke Daftar
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white border-4 border-black p-8 shadow-brutal-lg rounded-none">
            <form method="POST" action="{{ route('barang.update', $barang->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Form Errors -->
                @if ($errors->any())
                    <div class="border-4 border-black bg-red-100 p-4 mb-6 shadow-brutal">
                        <p class="font-black text-sm uppercase text-red-700 mb-2">Terjadi Kesalahan Input:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-xs font-extrabold text-red-700 uppercase">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-6">
                    <!-- Nama Barang -->
                    <div>
                        <label for="nama" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Nama Barang</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $barang->nama) }}" required autofocus
                               class="w-full border-4 border-black px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none" />
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="kategori_id" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Kategori</label>
                        <select id="kategori_id" name="kategori_id" required
                                class="w-full border-4 border-black px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none bg-white">
                            @foreach($kategori as $cat)
                                <option value="{{ $cat->id }}" {{ old('kategori_id', $barang->kategori_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Stok -->
                        <div>
                            <label for="stok" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Stok</label>
                            <input type="number" id="stok" name="stok" value="{{ old('stok', $barang->stok) }}" min="0" required
                                   class="w-full border-4 border-black px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none" />
                        </div>

                        <!-- Harga -->
                        <div>
                            <label for="harga" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Harga Satuan (Rp)</label>
                            <input type="number" id="harga" name="harga" value="{{ old('harga', $barang->harga) }}" min="0" step="0.01" required
                                   class="w-full border-4 border-black px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none" />
                        </div>
                    </div>

                    <!-- Gambar Barang -->
                    <div>
                        <label for="gambar" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Gambar Barang (Max 2MB)</label>
                        
                        @if($barang->gambar)
                            <div class="mb-4 flex items-center gap-4 p-4 border-2 border-black bg-gray-50">
                                <img src="{{ asset($barang->gambar) }}" alt="{{ $barang->nama }}" class="w-20 h-20 object-cover border-2 border-black shadow-brutal" />
                                <div>
                                    <p class="text-[10px] font-black text-gray-500 uppercase">Gambar Saat Ini</p>
                                    <p class="text-xs font-bold text-gray-700 uppercase">Akan digantikan jika Anda mengunggah file baru.</p>
                                </div>
                            </div>
                        @endif

                        <input type="file" id="gambar" name="gambar" accept="image/*"
                               class="w-full border-4 border-black px-4 py-3 text-sm font-bold focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none bg-white cursor-pointer" />
                        <p class="text-[10px] font-black text-gray-500 uppercase mt-2">Format: JPG, JPEG, PNG (Kosongkan jika tidak ingin mengubah)</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t-4 border-dashed border-black">
                    <a href="{{ route('barang.index') }}" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-gray-200 border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none">
                        Batal
                    </a>
                    
                    <button type="submit" 
                            class="inline-flex items-center justify-center px-6 py-3 bg-neupurple border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none cursor-pointer">
                        Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
