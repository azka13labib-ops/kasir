<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl uppercase tracking-tight text-black">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Welcome Banner -->
        <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none mb-8 rotate-1">
            <h1 class="font-black text-3xl tracking-tight mb-2">
                Selamat Datang, <span class="text-neupurple font-black">{{ Auth::user()->displayName }}</span>
            </h1>
            <p class="font-bold text-gray-700 text-xs tracking-wider leading-relaxed">
                Aplikasi Kasir POS • Login Sebagai <span class="underline decoration-neupurple decoration-4">Kasir</span>
            </p>
        </div>

        <!-- 1. Summary Cards Section (Top) -->
        <!-- Skeleton Placeholder for Summary Cards -->
        <div class="skeleton-placeholder grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 font-sans">
            <!-- Card 1 Skeleton -->
            <div class="bg-white border-[3px] border-black p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none -rotate-1 flex flex-col justify-between h-36 animate-pulse">
                <div class="h-3.5 bg-gray-300 w-2/3 rounded-none"></div>
                <div class="flex flex-col items-end mt-4 space-y-2">
                    <div class="h-8 bg-gray-300 w-1/3 rounded-none"></div>
                    <div class="h-3 bg-gray-300 w-1/2 rounded-none"></div>
                </div>
            </div>
            <!-- Card 2 Skeleton -->
            <div class="bg-white border-[3px] border-black p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none rotate-1 flex flex-col justify-between h-36 animate-pulse">
                <div class="h-3.5 bg-gray-300 w-2/3 rounded-none"></div>
                <div class="flex flex-col items-end mt-4 space-y-2">
                    <div class="h-8 bg-gray-300 w-3/4 rounded-none"></div>
                    <div class="h-3 bg-gray-300 w-1/2 rounded-none"></div>
                </div>
            </div>
            <!-- Card 3 Skeleton -->
            <div class="bg-white border-[3px] border-black p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none -rotate-1 flex flex-col justify-between h-36 animate-pulse">
                <div class="h-3.5 bg-gray-300 w-2/3 rounded-none"></div>
                <div class="flex flex-col items-end mt-4 space-y-2">
                    <div class="h-8 bg-gray-300 w-3/4 rounded-none"></div>
                    <div class="h-3 bg-gray-300 w-1/2 rounded-none"></div>
                </div>
            </div>
            <!-- Card 4 Skeleton -->
            <div class="bg-white border-[3px] border-black p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none rotate-1 flex flex-col justify-between h-36 animate-pulse">
                <div class="h-3.5 bg-gray-300 w-2/3 rounded-none"></div>
                <div class="flex flex-col items-end mt-4 space-y-2">
                    <div class="h-8 bg-gray-300 w-1/3 rounded-none"></div>
                    <div class="h-3 bg-gray-300 w-1/2 rounded-none"></div>
                </div>
            </div>
        </div>

        <!-- Real Content for Summary Cards -->
        <div class="real-content grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 font-sans" style="display:none">
            <!-- Card 1: Total Transaksi Hari Ini -->
            <div class="bg-neupurple border-[3px] border-black p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none -rotate-1 flex flex-col justify-between h-36">
                <div>
                    <h3 class="font-black text-xs uppercase tracking-wider text-black">Transaksi Hari Ini</h3>
                </div>
                <div class="text-right mt-4">
                    <p class="font-black text-4xl tracking-tight text-black">{{ $totalTransaksiHariIni }}</p>
                    <p class="font-bold text-[10px] uppercase text-black">TRANSAKSI</p>
                </div>
            </div>

            <!-- Card 2: Total Pendapatan Hari Ini -->
            <div class="bg-neulavender border-[3px] border-black p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none rotate-1 flex flex-col justify-between h-36">
                <div>
                    <h3 class="font-black text-xs uppercase tracking-wider text-black">Pendapatan Hari Ini</h3>
                </div>
                <div class="text-right mt-4">
                    <p class="font-black text-2xl tracking-tight text-black">
                        Rp {{ number_format($totalPendapatanHariIni, 0, ',', '.') }}
                    </p>
                    <p class="font-bold text-[10px] uppercase text-black">RUPIAH</p>
                </div>
            </div>

            <!-- Card 3: Total Pendapatan Bulan Ini -->
            <div class="bg-neublue border-[3px] border-black p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none -rotate-1 flex flex-col justify-between h-36">
                <div>
                    <h3 class="font-black text-xs uppercase tracking-wider text-black">Pendapatan Bulan Ini</h3>
                </div>
                <div class="text-right mt-4">
                    <p class="font-black text-2xl tracking-tight text-black">
                        Rp {{ number_format($totalPendapatanBulanIni, 0, ',', '.') }}
                    </p>
                    <p class="font-bold text-[10px] uppercase text-black">RUPIAH</p>
                </div>
            </div>

            <!-- Card 4: Pembelian Pending -->
            <div class="bg-neupurple border-[3px] border-black p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none rotate-1 flex flex-col justify-between h-36">
                <div>
                    <h3 class="font-black text-xs uppercase tracking-wider text-black">Pembelian Pending</h3>
                </div>
                <div class="text-right mt-4">
                    <p class="font-black text-4xl tracking-tight text-black">{{ $jumlahPembelianPending }}</p>
                    <p class="font-bold text-[10px] uppercase text-black">DARI SUPPLIER</p>
                </div>
            </div>
        </div>

        <!-- 4. Quick Action Buttons -->
        <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none mb-8">
            <h3 class="font-black text-sm uppercase tracking-wider text-black mb-4">Tindakan Cepat</h3>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('penjualan.create') }}" 
                   class="flex-1 text-center bg-neupurple border-[3px] border-black py-3 font-black uppercase tracking-wider text-xs shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_rgba(0,0,0,1)] transition-all">
                    Buat Transaksi Baru
                </a>
                <a href="{{ route('penjualan.export.pdf') }}" 
                   class="flex-1 text-center bg-neulavender border-[3px] border-black py-3 font-black uppercase tracking-wider text-xs shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_rgba(0,0,0,1)] transition-all">
                    Ekspor PDF Laporan
                </a>
            </div>
        </div>
        <!-- Main Grid Layout Skeleton -->
        <div class="skeleton-placeholder grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left 2 Columns Skeleton -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Sales Chart Skeleton -->
                <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none animate-pulse">
                    <div class="h-4 bg-gray-300 w-1/3 mb-6 rounded-none"></div>
                    <div class="h-64 flex items-end justify-between space-x-2 pt-4 border-l-2 border-b-2 border-gray-200">
                        <div class="h-12 bg-gray-300 w-1/12 rounded-none"></div>
                        <div class="h-24 bg-gray-300 w-1/12 rounded-none"></div>
                        <div class="h-36 bg-gray-300 w-1/12 rounded-none"></div>
                        <div class="h-16 bg-gray-300 w-1/12 rounded-none"></div>
                        <div class="h-48 bg-gray-300 w-1/12 rounded-none"></div>
                        <div class="h-28 bg-gray-300 w-1/12 rounded-none"></div>
                        <div class="h-40 bg-gray-300 w-1/12 rounded-none"></div>
                    </div>
                </div>

                <!-- Recent Activity Grid Skeleton -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Last 5 Sales Skeleton -->
                    <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none animate-pulse">
                        <div class="h-5 bg-gray-300 w-1/2 mb-6 rounded-none border border-black px-2 py-1"></div>
                        <div class="space-y-4">
                            @for($i = 0; $i < 5; $i++)
                                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                    <div class="h-3 bg-gray-300 w-1/4 rounded-none"></div>
                                    <div class="h-3 bg-gray-300 w-1/4 rounded-none"></div>
                                    <div class="h-3 bg-gray-300 w-1/4 rounded-none"></div>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Pending Purchases Skeleton -->
                    <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none animate-pulse">
                        <div class="h-5 bg-gray-300 w-1/2 mb-6 rounded-none border border-black px-2 py-1"></div>
                        <div class="space-y-4">
                            @for($i = 0; $i < 5; $i++)
                                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                    <div class="h-3 bg-gray-300 w-1/4 rounded-none"></div>
                                    <div class="h-3 bg-gray-300 w-1/3 rounded-none"></div>
                                    <div class="h-3 bg-gray-300 w-1/6 rounded-none"></div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column Skeleton -->
            <div class="space-y-6">
                <!-- Out of Stock Skeleton -->
                <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none animate-pulse">
                    <div class="h-5 bg-gray-300 w-1/2 mb-4 rounded-none border border-black px-2 py-1"></div>
                    <div class="space-y-3">
                        @for($i = 0; $i < 3; $i++)
                            <div class="border border-black p-3 bg-gray-50 flex justify-between items-center rounded-none">
                                <div class="space-y-2 w-2/3">
                                    <div class="h-3 bg-gray-300 w-3/4 rounded-none"></div>
                                    <div class="h-2 bg-gray-300 w-1/2 rounded-none"></div>
                                </div>
                                <div class="h-4 bg-gray-300 w-1/4 rounded-none"></div>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Low Stock Skeleton -->
                <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none animate-pulse">
                    <div class="h-5 bg-gray-300 w-1/2 mb-4 rounded-none border border-black px-2 py-1"></div>
                    <div class="space-y-3">
                        @for($i = 0; $i < 3; $i++)
                            <div class="border border-black p-3 bg-gray-50 flex justify-between items-center rounded-none">
                                <div class="space-y-2 w-2/3">
                                    <div class="h-3 bg-gray-300 w-3/4 rounded-none"></div>
                                    <div class="h-2 bg-gray-300 w-1/2 rounded-none"></div>
                                </div>
                                <div class="h-4 bg-gray-300 w-1/4 rounded-none"></div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>

        <!-- Real Content for Main Grid Layout -->
        <div class="real-content grid grid-cols-1 lg:grid-cols-3 gap-8" style="display:none">
            
            <!-- Left 2 Columns: Chart & Recent Activity -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Sales Chart -->
                <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none">
                    <h3 class="font-black text-sm uppercase tracking-wider text-black mb-4">Grafik Penjualan (7 Hari Terakhir)</h3>
                    <div class="h-64 relative">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>

                <!-- Recent Activity Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Last 5 Sales -->
                    <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none">
                        <h4 class="font-black text-xs uppercase tracking-wider text-black mb-4 bg-neulavender border-2 border-black px-2 py-1 inline-block">
                            Penjualan Terakhir
                        </h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse min-w-[400px]">
                                <thead>
                                    <tr class="border-b-2 border-black">
                                        <th class="py-2 font-black uppercase">Invoice</th>
                                        <th class="py-2 font-black uppercase">Tanggal</th>
                                        <th class="py-2 font-black uppercase text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse($recentSales as $sale)
                                        <tr>
                                            <td class="py-2 font-bold"><a href="{{ route('penjualan.show', $sale->id) }}" class="underline">#{{ $sale->id }}</a></td>
                                            <td class="py-2 text-gray-600">{{ \Carbon\Carbon::parse($sale->tanggal_pesan)->format('d M y') }}</td>
                                            <td class="py-2 text-right font-black">Rp {{ number_format($sale->details->sum('total_harga'), 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-4 text-center text-gray-500 uppercase font-bold">Data kosong</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pending Purchases -->
                    <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none">
                        <h4 class="font-black text-xs uppercase tracking-wider text-black mb-4 bg-[#FFB3B3] border-2 border-black px-2 py-1 inline-block">
                            Pembelian Pending
                        </h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse min-w-[400px]">
                                <thead>
                                    <tr class="border-b-2 border-black">
                                        <th class="py-2 font-black uppercase">Supplier</th>
                                        <th class="py-2 font-black uppercase">Barang</th>
                                        <th class="py-2 font-black uppercase text-center">Qty</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse($pendingPurchases as $purchase)
                                        <tr>
                                            <td class="py-2 font-bold">{{ $purchase->supplier->nama }}</td>
                                            <td class="py-2 text-gray-600">{{ $purchase->barang->nama }}</td>
                                            <td class="py-2 text-center font-black">{{ $purchase->jumlah }} pcs</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-4 text-center text-gray-500 uppercase font-bold">Data kosong</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Stock Warning Section -->
            <div class="space-y-6">
                <!-- Out of Stock (Stock = 0) -->
                <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none">
                    <h3 class="font-black text-xs uppercase tracking-wider text-black mb-4 bg-[#FFB3B3] border-2 border-black px-2 py-1 inline-block">
                        ⚠️ STOK HABIS (0)
                    </h3>
                    <div class="space-y-3">
                        @forelse($outOfStockProducts as $prod)
                            <div class="border-2 border-black p-3 bg-red-50 flex justify-between items-center rounded-none">
                                <div>
                                    <h4 class="font-black text-xs tracking-wide text-black">{{ $prod->nama }}</h4>
                                    <span class="text-[10px] font-bold text-gray-500">{{ $prod->kategori->nama }}</span>
                                </div>
                                <span class="bg-[#FFB3B3] border border-black px-2 py-0.5 text-[10px] font-black uppercase shadow-[1px_1px_0px_0px_rgba(0,0,0,1)]">
                                    KOSONG
                                </span>
                            </div>
                        @empty
                            <p class="text-xs font-bold text-gray-500 uppercase text-center py-4">TIDAK ADA BARANG KOSONG</p>
                        @endforelse
                    </div>
                </div>

                <!-- Low Stock (0 < Stock <= 5) -->
                <div class="bg-white border-[3px] border-black p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] rounded-none">
                    <h3 class="font-black text-xs uppercase tracking-wider text-black mb-4 bg-neublue border-2 border-black px-2 py-1 inline-block">
                        ⚠️ STOK KRITIS (<= 5)
                    </h3>
                    <div class="space-y-3">
                        @forelse($lowStockProducts as $prod)
                            <div class="border-2 border-black p-3 bg-yellow-50 flex justify-between items-center rounded-none">
                                <div>
                                    <h4 class="font-black text-xs tracking-wide text-black">{{ $prod->nama }}</h4>
                                    <span class="text-[10px] font-bold text-gray-500">{{ $prod->kategori->nama }}</span>
                                </div>
                                <span class="bg-neublue border border-black px-2.5 py-0.5 text-xs font-black shadow-[1px_1px_0px_0px_rgba(0,0,0,1)]">
                                    Sisa: {{ $prod->stok }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs font-bold text-gray-500 uppercase text-center py-4">TIDAK ADA STOK KRITIS</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>    </div>

    <!-- Chart.js CDN & Initialization Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            
            // Data received from Laravel Controller
            const labels = {!! json_encode($chartLabels) !!};
            const dataValues = {!! json_encode($chartData) !!};

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'PENDAPATAN HARIAN',
                        data: dataValues,
                        backgroundColor: '#9FA1FF', // neupurple neobrutalism bar
                        borderColor: '#000000', // Black borders
                        borderWidth: 2,
                        barPercentage: 0.6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)',
                                drawBorder: true,
                                borderColor: '#000000',
                                borderWidth: 2
                            },
                            ticks: {
                                font: {
                                    family: 'Figtree, sans-serif',
                                    weight: 'bold',
                                    size: 10
                                },
                                color: '#000000'
                            }
                        },
                        y: {
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)',
                                drawBorder: true,
                                borderColor: '#000000',
                                borderWidth: 2
                            },
                            ticks: {
                                font: {
                                    family: 'Figtree, sans-serif',
                                    weight: 'bold',
                                    size: 10
                                },
                                color: '#000000',
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#000000',
                            titleFont: {
                                family: 'Figtree, sans-serif',
                                weight: 'black',
                                size: 12
                            },
                            bodyFont: {
                                family: 'Figtree, sans-serif',
                                weight: 'bold',
                                size: 11
                            },
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += 'Rp ' + context.parsed.y.toLocaleString('id-ID', { minimumFractionDigits: 2 });
                                    }
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
