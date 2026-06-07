<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Buat Transaksi Penjualan') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">


        <form method="POST" action="{{ route('penjualan.store') }}" id="form-penjualan">
            @csrf

            <!-- Skeleton Placeholder Form Transaksi -->
            <div class="skeleton-placeholder grid grid-cols-1 lg:grid-cols-3 gap-8 animate-pulse">
                <!-- Left Column Skeleton -->
                <div class="bg-white border-4 border-black p-6 shadow-brutal rounded-none lg:col-span-1 space-y-6">
                    <div class="h-8 bg-gray-300 w-1/2 rounded-none mb-6 border border-black px-2 py-1"></div>
                    <div class="space-y-2">
                        <div class="h-3 bg-gray-200 w-12 rounded-none"></div>
                        <div class="h-10 bg-gray-300 w-full rounded-none border-4 border-black"></div>
                    </div>
                    <div class="space-y-2">
                        <div class="h-3 bg-gray-200 w-24 rounded-none"></div>
                        <div class="h-10 bg-gray-300 w-full rounded-none border-4 border-black"></div>
                    </div>
                    <div class="h-12 bg-gray-300 w-full rounded-none border-4 border-black mt-8"></div>
                    <div class="h-10 bg-gray-200 w-full rounded-none mt-4"></div>
                </div>

                <!-- Right Column Skeleton -->
                <div class="bg-white border-4 border-black p-6 shadow-brutal rounded-none lg:col-span-2 space-y-6">
                    <div class="flex justify-between items-center mb-6">
                        <div class="h-8 bg-gray-300 w-48 rounded-none border border-black px-2 py-1"></div>
                        <div class="h-8 bg-gray-300 w-28 rounded-none border border-black"></div>
                    </div>
                    <div class="border-4 border-black">
                        <div class="h-10 bg-black w-full"></div>
                        <div class="p-4 space-y-4">
                            @for($i = 0; $i < 2; $i++)
                                <div class="flex gap-4">
                                    <div class="h-8 bg-gray-300 flex-1 rounded-none"></div>
                                    <div class="h-8 bg-gray-300 w-28 rounded-none"></div>
                                    <div class="h-8 bg-gray-300 w-20 rounded-none"></div>
                                    <div class="h-8 bg-gray-300 w-24 rounded-none"></div>
                                    <div class="h-8 bg-gray-300 w-12 rounded-none"></div>
                                </div>
                            @endfor
                        </div>
                    </div>
                    <div class="h-16 bg-black w-full rounded-none"></div>
                </div>
            </div>

            <!-- Real Content for Form Transaksi -->
            <div class="real-content grid grid-cols-1 lg:grid-cols-3 gap-8" style="display:none">
                <!-- Left Column: Transaction Details Header -->
                <div class="bg-white border-4 border-black p-6 shadow-brutal rounded-none lg:col-span-1">
                    <h3 class="font-black text-xl uppercase tracking-tight mb-6 bg-neuyellow border-2 border-black px-3 py-1.5 inline-block shadow-brutal">
                        Informasi Transaksi
                    </h3>

                    <!-- Cashier -->
                    <div class="mb-4">
                        <label class="block font-black text-xs uppercase mb-2">Kasir</label>
                        <input type="text" value="{{ Auth::user()->username }}" readonly 
                               class="w-full border-4 border-black bg-gray-100 px-4 py-2 text-sm font-bold focus:outline-none rounded-none cursor-not-allowed" />
                    </div>

                    <!-- Date Input -->
                    <div class="mb-6">
                        <label for="tanggal_pesan" class="block font-black text-xs uppercase mb-2">Tanggal Transaksi</label>
                        <input type="date" id="tanggal_pesan" name="tanggal_pesan" value="{{ old('tanggal_pesan', date('Y-m-d')) }}" required 
                               class="w-full border-4 {{ $errors->has('tanggal_pesan') ? 'border-red-500' : 'border-black' }} px-4 py-2 text-sm font-bold focus:outline-none focus:ring-0 focus:border-black rounded-none" />
                        @error('tanggal_pesan')
                            <p class="text-red-500 font-bold text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="btn-submit"
                            class="w-full bg-neugreen border-4 border-black py-3 font-black uppercase tracking-wider text-sm shadow-brutal hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-x-[3px] active:translate-y-[3px] active:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all duration-150 rounded-none cursor-pointer text-center">
                        Simpan Transaksi
                    </button>

                    <!-- Back Button -->
                    <a href="{{ route('penjualan.index') }}" 
                       class="block w-full text-center mt-4 bg-gray-200 border-4 border-black py-2.5 font-black uppercase tracking-wider text-xs shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100">
                        Batal
                    </a>
                </div>

                <!-- Right Column: Item List (Dynamic Form Rows) -->
                <div class="bg-white border-4 border-black p-6 shadow-brutal rounded-none lg:col-span-2">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-black text-xl uppercase tracking-tight bg-neupurple text-black border-2 border-black px-3 py-1.5 shadow-brutal">
                            Daftar Barang Belanjaan
                        </h3>
                        <button type="button" id="btn-add-row" 
                                class="bg-neuyellow border-4 border-black px-4 py-2 font-black uppercase text-xs tracking-wider shadow-brutal hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] transition-all duration-100 cursor-pointer">
                            + Tambah Item
                        </button>
                    </div>

                    <!-- Items Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse border-4 border-black mb-6 min-w-[650px]">
                            <thead>
                                <tr class="bg-black text-white border-b-4 border-black">
                                    <th class="px-4 py-3 text-xs font-black uppercase tracking-wider">Nama Barang</th>
                                    <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-36">Harga Satuan</th>
                                    <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-28 text-center">Jumlah</th>
                                    <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-36 text-right">Subtotal</th>
                                    <th class="px-4 py-3 text-xs font-black uppercase tracking-wider w-16 text-center">Hapus</th>
                                </tr>
                            </thead>
                            <tbody id="transaction-rows" class="divide-y-2 divide-black">
                                <!-- Dynamic rows go here -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Table Empty State Warning (Managed by JS) -->
                    <div id="empty-state-warning" class="border-4 border-dashed border-black p-8 text-center font-bold uppercase text-gray-500 tracking-wider mb-6 bg-gray-50">
                        Belum ada barang ditambahkan. Klik tombol "+ Tambah Item" di atas!
                    </div>

                    <!-- Grand Total Summary Row -->
                    <div class="border-4 border-black bg-black p-4 text-white flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 shadow-brutal-lg">
                        <span class="font-black text-lg uppercase tracking-wider">Total Pembayaran :</span>
                        <span id="grand-total-label" class="font-black text-2xl tracking-tight text-neuyellow">Rp 0,00</span>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- JavaScript code for interactive multi-item selection and stock validation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data dictionary for product prices and stock levels
            const products = {
                @foreach($barang as $item)
                    "{{ $item->id }}": {
                        name: "{{ addslashes($item->nama) }}",
                        price: {{ $item->harga }},
                        stock: {{ $item->stok }},
                        category: "{{ $item->kategori->nama }}"
                    },
                @endforeach
            };

            const rowsContainer = document.getElementById('transaction-rows');
            const btnAddRow = document.getElementById('btn-add-row');
            const btnSubmit = document.getElementById('btn-submit');
            const grandTotalLabel = document.getElementById('grand-total-label');
            const emptyStateWarning = document.getElementById('empty-state-warning');
            const formPenjualan = document.getElementById('form-penjualan');

            // Format number to Indonesian Rupiah currency format
            function formatRupiah(amount) {
                return 'Rp ' + Number(amount).toLocaleString('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            // Check if there are any rows in the list
            function checkEmptyState() {
                const rowCount = rowsContainer.children.length;
                if (rowCount === 0) {
                    emptyStateWarning.classList.remove('hidden');
                    btnSubmit.disabled = true;
                    btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    emptyStateWarning.classList.add('hidden');
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }

            // Recalculate subtotal for a specific row and total sum
            function updateTotals() {
                let grandTotal = 0;
                const rows = rowsContainer.querySelectorAll('.item-row');

                rows.forEach(row => {
                    const select = row.querySelector('.product-select');
                    const inputQty = row.querySelector('.qty-input');
                    const subtotalCell = row.querySelector('.subtotal-cell');
                    const priceCell = row.querySelector('.price-cell');
                    const stockWarning = row.querySelector('.stock-warning');

                    const productId = select.value;

                    if (productId && products[productId]) {
                        const product = products[productId];
                        const price = product.price;
                        const qty = parseInt(inputQty.value) || 0;
                        const subtotal = price * qty;

                        priceCell.textContent = formatRupiah(price);
                        subtotalCell.textContent = formatRupiah(subtotal);
                        grandTotal += subtotal;

                        // Display stock limit information
                        stockWarning.textContent = `Tersedia: ${product.stock}`;

                        // Prevent user input exceeding stock
                        if (qty > product.stock) {
                            inputQty.classList.add('bg-red-100', 'border-red-500');
                            row.classList.add('bg-red-50');
                            stockWarning.classList.add('text-red-600', 'font-black');
                            stockWarning.textContent = `Stok Kurang! Maks: ${product.stock}`;
                        } else {
                            inputQty.classList.remove('bg-red-100', 'border-red-500');
                            row.classList.remove('bg-red-50');
                            stockWarning.classList.remove('text-red-600', 'font-black');
                            stockWarning.classList.add('text-gray-500');
                        }
                    } else {
                        priceCell.textContent = formatRupiah(0);
                        subtotalCell.textContent = formatRupiah(0);
                        stockWarning.textContent = 'Pilih barang';
                    }
                });

                grandTotalLabel.textContent = formatRupiah(grandTotal);
            }

            // Add dynamic product selection row
            function addRow() {
                const rowId = 'row-' + Date.now();
                const tr = document.createElement('tr');
                tr.className = 'item-row hover:bg-gray-50 transition-colors duration-100';
                tr.id = rowId;

                tr.innerHTML = `
                    <td class="px-4 py-3 font-bold text-sm">
                        <select name="barang_id[]" class="product-select w-full border-2 border-black px-2 py-1 text-sm font-bold focus:outline-none focus:border-black rounded-none" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $item)
                                <option value="{{ $item->id }}" {{ $item->stok <= 0 ? 'disabled class=text-gray-400' : '' }}>
                                    {{ $item->nama }} [{{ $item->kategori->nama }}] (Stok: {{ $item->stok }})
                                </option>
                            @endforeach
                        </select>
                        <div class="stock-warning text-[10px] font-bold text-gray-500 mt-1">Pilih barang</div>
                    </td>
                    <td class="px-4 py-3 font-bold text-sm price-cell text-gray-700">
                        Rp 0,00
                    </td>
                    <td class="px-4 py-3 text-center">
                         <input type="number" name="jumlah[]" min="1" value="1" class="qty-input w-20 border-2 border-black px-2 py-1 text-sm font-black text-center focus:outline-none focus:border-black rounded-none" required
                                onkeydown="return blokirKarakterNegatif(event)" oninput="pastikanNonNegatif(this)" />
                    </td>
                    <td class="px-4 py-3 text-right font-black text-sm text-black subtotal-cell">
                        Rp 0,00
                    </td>
                    <td class="px-4 py-3 text-center">
                        <button type="button" class="btn-remove-row bg-red-400 border-2 border-black p-1 text-xs font-black shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] hover:bg-red-500 active:translate-x-[1px] active:translate-y-[1px] active:shadow-[1px_1px_0px_0px_rgba(0,0,0,1)] transition-all cursor-pointer">
                            ✕
                        </button>
                    </td>
                `;

                rowsContainer.appendChild(tr);

                const select = tr.querySelector('.product-select');
                const inputQty = tr.querySelector('.qty-input');
                const btnRemove = tr.querySelector('.btn-remove-row');

                // Attach event listeners for dynamic updates
                select.addEventListener('change', function() {
                    const productId = this.value;
                    if (productId && products[productId]) {
                        inputQty.max = products[productId].stock;
                        // Set value to 1 if it was 0 or empty
                        if (!inputQty.value || inputQty.value < 1) {
                            inputQty.value = 1;
                        }
                    }
                    updateTotals();
                });

                inputQty.addEventListener('input', updateTotals);
                inputQty.addEventListener('change', updateTotals);

                btnRemove.addEventListener('click', function() {
                    tr.remove();
                    updateTotals();
                    checkEmptyState();
                });

                checkEmptyState();
                updateTotals();
            }

            // Event listener for add button
            btnAddRow.addEventListener('click', addRow);

            // Add initial row automatically for convenience
            addRow();

            // Client-side validation before submit
            formPenjualan.addEventListener('submit', function(event) {
                const rows = rowsContainer.querySelectorAll('.item-row');
                
                if (rows.length === 0) {
                    event.preventDefault();
                    alert('Minimal harus ada 1 barang untuk disimpan!');
                    return false;
                }

                let hasError = false;
                let errorMsg = '';
                const selectedProducts = new Set();

                rows.forEach(row => {
                    const select = row.querySelector('.product-select');
                    const inputQty = row.querySelector('.qty-input');
                    const productId = select.value;

                    if (!productId) {
                        hasError = true;
                        errorMsg = 'Ada item barang yang belum dipilih!';
                    } else {
                        // Check for duplicates
                        if (selectedProducts.has(productId)) {
                            hasError = true;
                            errorMsg = 'Barang yang sama tidak boleh dimasukkan dua kali! Silakan gabungkan jumlahnya.';
                        }
                        selectedProducts.add(productId);

                        // Check stock limit
                        const product = products[productId];
                        const qty = parseInt(inputQty.value) || 0;
                        if (qty > product.stock) {
                            hasError = true;
                            errorMsg = `Jumlah barang '${product.name}' melebihi stok yang tersedia (${product.stock})!`;
                        }
                    }
                });

                if (hasError) {
                    event.preventDefault();
                    toastr.error(errorMsg);
                    return false;
                }
            });

            // ===== PERUBAHAN 3: Blokir Karakter Negatif =====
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
            // Expose globally for inline onkeydown/oninput handlers
            window.blokirKarakterNegatif = blokirKarakterNegatif;
            window.pastikanNonNegatif = pastikanNonNegatif;
        });
    </script>
</x-app-layout>
