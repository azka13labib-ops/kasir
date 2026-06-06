<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Eager load relationships to optimize query performance (NFR-04)
        $penjualan = Penjualan::with(['kasir', 'details.barang'])
            ->when($search, function ($query, $search) {
                return $query->where('id', $search)
                    ->orWhereHas('kasir', function ($q) use ($search) {
                        $q->where('username', 'like', "%{$search}%");
                    });
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('tanggal_pesan', [$startDate, $endDate]);
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('penjualan.index', compact('penjualan', 'search', 'startDate', 'endDate'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get all products to allow cashier to see available items and stock levels
        $barang = Barang::with('kategori')->get();
        return view('penjualan.create', compact('barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Automatically inject current authenticated cashier ID
        $request->merge(['kasir_id' => Auth::id()]);

        // Validate the request data (FR-48, NFR-05)
        $request->validate([
            'kasir_id'      => 'required|exists:login,id',
            'tanggal_pesan' => 'required|date',
            'barang_id'     => 'required|array|min:1',
            'barang_id.*'   => 'required|exists:barang,id',
            'jumlah'        => 'required|array',
            'jumlah.*'      => 'required|integer|min:1',
        ]);

        $barangIds = $request->input('barang_id');
        $jumlahs = $request->input('jumlah');

        // Validate stock levels before proceeding with any DB modifications
        foreach ($barangIds as $index => $barangId) {
            $barang = Barang::find($barangId);
            $qtyRequested = $jumlahs[$index];

            if ($barang->stok < $qtyRequested) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Stok barang '{$barang->nama}' tidak mencukupi! Tersedia: {$barang->stok}, Diminta: {$qtyRequested}");
            }
        }

        try {
            // Wrap DB transaction to maintain ACID principles (ACID)
            DB::transaction(function () use ($request, $barangIds, $jumlahs) {
                // 1. Create sale record
                $penjualan = Penjualan::create([
                    'kasir_id'      => $request->kasir_id,
                    'tanggal_pesan' => $request->tanggal_pesan,
                ]);

                // 2. Loop and record details while deducting stock
                foreach ($barangIds as $index => $barangId) {
                    // Lock product row for update to prevent race conditions
                    $barang = Barang::lockForUpdate()->findOrFail($barangId);
                    $qty = $jumlahs[$index];

                    // Double-check stock inside locked transaction block
                    if ($barang->stok < $qty) {
                        throw new \Exception("Stok barang '{$barang->nama}' tidak mencukupi!");
                    }

                    $totalHarga = $qty * $barang->harga;

                    // Create DetailPenjualan record
                    DetailPenjualan::create([
                        'penjualan_id' => $penjualan->id,
                        'barang_id'    => $barang->id,
                        'jumlah'       => $qty,
                        'total_harga'  => $totalHarga,
                    ]);

                    // Deduct stock (FR-32)
                    $barang->decrement('stok', $qty);
                }
            });

            return redirect()->route('penjualan.index')
                ->with('success', 'Transaksi penjualan berhasil disimpan!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $penjualan = Penjualan::with(['kasir', 'details.barang.kategori'])->findOrFail($id);
        
        // Calculate grand total for easy presentation
        $grandTotal = $penjualan->details->sum('total_harga');

        return view('penjualan.show', compact('penjualan', 'grandTotal'));
    }

    /**
     * Export sales report to PDF.
     */
    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $penjualan = Penjualan::with(['kasir', 'details.barang'])
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('tanggal_pesan', [$startDate, $endDate]);
            })
            ->orderBy('id', 'asc')
            ->get();

        $pdf = Pdf::loadView('penjualan.pdf', compact('penjualan', 'startDate', 'endDate'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-penjualan-' . date('Y-m-d') . '.pdf');
    }
}
