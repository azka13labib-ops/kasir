<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Tambah Barang') }}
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
        <div class="bg-white border-4 border-black p-4 sm:p-6 md:p-8 shadow-brutal-lg rounded-none">
            <form method="POST" action="{{ route('barang.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Form Errors (dihapus - error kini tampil di bawah masing-masing field) -->


                <div class="space-y-6">
                    <!-- Nama Barang -->
                    <div>
                        <label for="nama" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Nama Barang</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required autofocus
                               class="w-full border-4 {{ $errors->has('nama') ? 'border-red-500' : 'border-black' }} px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none" />
                        @error('nama')
                            <p class="text-red-600 font-black text-xs uppercase mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="kategori_id" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Kategori</label>
                        <select id="kategori_id" name="kategori_id" required
                                class="w-full border-4 {{ $errors->has('kategori_id') ? 'border-red-500' : 'border-black' }} px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none bg-white">
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            @foreach($kategori as $cat)
                                <option value="{{ $cat->id }}" {{ old('kategori_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p class="text-red-600 font-black text-xs uppercase mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Harga -->
                    <div>
                        <label for="harga" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Harga Satuan (Rp)</label>
                        <input type="number" id="harga" name="harga" value="{{ old('harga') }}" min="0" step="0.01" required
                               class="w-full border-4 {{ $errors->has('harga') ? 'border-red-500' : 'border-black' }} px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none"
                               onkeydown="return blokirKarakterNegatif(event)" oninput="pastikanNonNegatif(this)" />
                        @error('harga')
                            <p class="text-red-600 font-black text-xs uppercase mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Gambar Barang -->
                    <div>
                        <label for="gambar" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Gambar Barang (Max 2MB)</label>
                        <input type="file" id="gambar" name="gambar" accept="image/*"
                               class="w-full border-4 {{ $errors->has('gambar') ? 'border-red-500' : 'border-black' }} px-4 py-3 text-sm font-bold focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none bg-white cursor-pointer" />
                        <p class="text-[10px] font-black text-gray-500 uppercase mt-2">Format: JPG, JPEG, PNG</p>
                        @error('gambar')
                            <p class="text-red-600 font-black text-xs uppercase mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-4 mt-8 pt-6 border-t-4 border-dashed border-black">
                    <a href="{{ route('barang.index') }}" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-gray-200 border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-full sm:w-auto">
                        Batal
                    </a>
                    
                    <button type="submit" 
                            class="inline-flex items-center justify-center px-6 py-3 bg-neugreen border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none cursor-pointer w-full sm:w-auto">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===== PERUBAHAN 3: Blokir Karakter Negatif ===== -->
    <script>
        function blokirKarakterNegatif(e) {
            if (e.key === '-' || e.key === '+' || e.key === 'e' || e.key === 'E') {
                e.preventDefault();
                return false;
            }
            return true;
        }
        function pastikanNonNegatif(input) {
            if (parseFloat(input.value) < 0 || input.value === '-') {
                input.value = '';
            }
        }
    </script>
</x-app-layout>
