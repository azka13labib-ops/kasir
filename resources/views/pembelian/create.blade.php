<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Catat Pembelian Baru') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">


        <!-- Form Card -->
        <!-- Skeleton Placeholder Form Pembelian -->
        <div class="skeleton-placeholder bg-white border-4 border-black p-4 sm:p-6 md:p-8 shadow-brutal rounded-none animate-pulse">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Barang Selection Skeleton -->
                <div class="md:col-span-2 space-y-2">
                    <div class="h-3 bg-gray-200 w-24 rounded-none"></div>
                    <div class="h-10 bg-gray-300 w-full rounded-none border-4 border-black"></div>
                </div>

                <!-- Supplier Selection Skeleton -->
                <div class="md:col-span-2 space-y-2">
                    <div class="h-3 bg-gray-200 w-24 rounded-none"></div>
                    <div class="h-10 bg-gray-300 w-full rounded-none border-4 border-black"></div>
                </div>

                <!-- Jumlah Skeleton -->
                <div class="space-y-2">
                    <div class="h-3 bg-gray-200 w-28 rounded-none"></div>
                    <div class="h-10 bg-gray-300 w-full rounded-none border-4 border-black"></div>
                </div>

                <!-- Tanggal Skeleton -->
                <div class="space-y-2">
                    <div class="h-3 bg-gray-200 w-28 rounded-none"></div>
                    <div class="h-10 bg-gray-300 w-full rounded-none border-4 border-black"></div>
                </div>
            </div>

            <!-- Form Actions Skeleton -->
            <div class="mt-8 pt-6 border-t-4 border-gray-200 flex flex-col-reverse sm:flex-row gap-4">
                <div class="h-12 bg-gray-300 flex-1 rounded-none"></div>
                <div class="h-12 bg-gray-300 flex-1 rounded-none"></div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="real-content bg-white border-4 border-black p-4 sm:p-6 md:p-8 shadow-brutal rounded-none" style="display:none">
            <form method="POST" action="{{ route('pembelian.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Barang Selection -->
                    <div class="md:col-span-2">
                        <label for="barang_id" class="block font-black text-xs uppercase mb-2">Pilih Barang</label>
                        <select id="barang_id" name="barang_id" required 
                                class="w-full border-4 border-black px-4 py-2.5 text-sm font-bold focus:outline-none focus:ring-0 focus:border-black rounded-none">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $item)
                                <option value="{{ $item->id }}" {{ old('barang_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }} [Kategori: {{ $item->kategori->nama }}] (Stok Sekarang: {{ $item->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <p class="text-red-500 font-bold text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Supplier Selection -->
                    <div class="md:col-span-2">
                        <label for="supplier_id" class="block font-black text-xs uppercase mb-2">Pilih Supplier</label>
                        <select id="supplier_id" name="supplier_id" required 
                                class="w-full border-4 border-black px-4 py-2.5 text-sm font-bold focus:outline-none focus:ring-0 focus:border-black rounded-none">
                            <option value="">-- Pilih Supplier --</option>
                            @foreach($supplier as $item)
                                <option value="{{ $item->id }}" {{ old('supplier_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }} (Alamat: {{ $item->alamat }})
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id')
                            <p class="text-red-500 font-bold text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jumlah (Quantity) -->
                    <div>
                        <label for="jumlah" class="block font-black text-xs uppercase mb-2">Jumlah Pembelian</label>
                        <input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required 
                               class="w-full border-4 {{ $errors->has('jumlah') ? 'border-red-500' : 'border-black' }} px-4 py-2 text-sm font-black focus:outline-none focus:ring-0 focus:border-black rounded-none"
                               onkeydown="return blokirKarakterNegatif(event)" oninput="pastikanNonNegatif(this)" />
                        @error('jumlah')
                            <p class="text-red-500 font-bold text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal (Date) -->
                    <div>
                        <label for="tanggal" class="block font-black text-xs uppercase mb-2">Tanggal Pembelian</label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required 
                               class="w-full border-4 border-black px-4 py-2 text-sm font-bold focus:outline-none focus:ring-0 focus:border-black rounded-none" />
                        @error('tanggal')
                            <p class="text-red-500 font-bold text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-8 pt-6 border-t-4 border-black flex flex-col-reverse sm:flex-row gap-4">
                    <button type="submit" 
                            class="flex-1 bg-neugreen border-4 border-black py-3 font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-x-[3px] active:translate-y-[3px] active:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none cursor-pointer">
                        Simpan Catatan
                    </button>
                    <a href="{{ route('pembelian.index') }}" 
                       class="flex-1 text-center bg-gray-200 border-4 border-black py-3 font-black uppercase tracking-wider text-xs shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100">
                        Batal
                    </a>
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
