<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Barang;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Eager load barang and supplier relationships to optimize query (NFR-04)
        $pembelian = Pembelian::with(['barang', 'supplier'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('barang', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                })->orWhereHas('supplier', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('pembelian.index', compact('pembelian', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::all();
        $supplier = Supplier::all();

        return view('pembelian.create', compact('barang', 'supplier'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input data (FR-48, NFR-05)
        $request->validate([
            'barang_id'   => 'required|exists:barang,id',
            'supplier_id' => 'required|exists:supplier,id',
            'jumlah'      => 'required|integer|min:1',
            'tanggal'     => 'required|date',
        ]);

        // Create purchase with status "pending" by default (FR-38)
        Pembelian::create([
            'barang_id'   => $request->barang_id,
            'supplier_id' => $request->supplier_id,
            'jumlah'      => $request->jumlah,
            'tanggal'     => $request->tanggal,
            'status'      => 'pending',
        ]);

        return redirect()->route('pembelian.index')
            ->with('success', 'Catatan pembelian berhasil ditambahkan dengan status PENDING!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $pembelian = Pembelian::with(['barang', 'supplier'])->findOrFail($id);
        return view('pembelian.show', compact('pembelian'));
    }

    /**
     * Update the status of the purchase order to completed and add to product stock.
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $pembelian = Pembelian::lockForUpdate()->findOrFail($id);

                if ($pembelian->status === 'selesai') {
                    throw new \Exception('Pembelian ini sudah diselesaikan!');
                }

                // Update status (FR-39)
                $pembelian->status = 'selesai';
                $pembelian->save();

                // Increment barang stock (FR-39)
                $barang = Barang::lockForUpdate()->findOrFail($pembelian->barang_id);
                $barang->increment('stok', $pembelian->jumlah);
            });

            return redirect()->route('pembelian.index')
                ->with('success', 'Pembelian telah diselesaikan. Stok barang otomatis bertambah!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memproses penyelesaian pembelian: ' . $e->getMessage());
        }
    }
}
