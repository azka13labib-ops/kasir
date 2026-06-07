<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Edit Supplier') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Link -->
        <div class="mb-6">
            <a href="{{ route('supplier.index') }}" class="inline-flex items-center text-xs font-black uppercase tracking-wider text-black hover:text-neupurple transition-colors duration-150">
                ← Kembali ke Daftar
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white border-4 border-black p-4 sm:p-6 md:p-8 shadow-brutal-lg rounded-none">
            <form method="POST" action="{{ route('supplier.update', $supplier->id) }}">
                @csrf
                @method('PUT')

                <!-- Form Errors -->
                @if ($errors->any())
                    <div class="border-4 border-red-600 bg-red-50 p-4 mb-6 shadow-[4px_4px_0px_0px_rgba(220,38,38,1)] rounded-none">
                        <p class="font-black text-sm uppercase text-red-700 mb-2">Terjadi Kesalahan Input:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-xs font-extrabold text-red-700 uppercase">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-6">
                    <!-- Nama Supplier -->
                    <div>
                        <label for="nama" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Nama Supplier</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $supplier->nama) }}" required autofocus
                               class="w-full border-4 border-black px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none" />
                    </div>

                    <!-- Kode Pos -->
                    <div>
                        <label for="kode_pos" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Kode Pos</label>
                        <input type="text" id="kode_pos" name="kode_pos" value="{{ old('kode_pos', $supplier->kode_pos) }}" required
                               class="w-full border-4 border-black px-4 py-3 text-sm font-bold focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none" />
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="alamat" class="block text-xs font-black uppercase tracking-wider text-black mb-2">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" rows="4" required
                                  class="w-full border-4 border-black px-4 py-3 text-sm font-bold uppercase tracking-wide focus:outline-none focus:ring-0 focus:border-black shadow-brutal rounded-none">{{ old('alamat', $supplier->alamat) }}</textarea>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-4 mt-8 pt-6 border-t-4 border-dashed border-black">
                    <a href="{{ route('supplier.index') }}" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-gray-200 border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none w-full sm:w-auto">
                        Batal
                    </a>
                    
                    <button type="submit" 
                            class="inline-flex items-center justify-center px-6 py-3 bg-neupurple border-4 border-black font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none cursor-pointer w-full sm:w-auto">
                        Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
