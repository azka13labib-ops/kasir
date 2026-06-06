<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $supplier = Supplier::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                ->orWhere('alamat', 'like', "%{$search}%")
                ->orWhere('kode_pos', 'like', "%{$search}%");
        })->paginate(10)->withQueryString();

        return view('supplier.index', compact('supplier', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('supplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:150',
            'alamat'   => 'required|string',
            'kode_pos' => 'required|numeric',
        ]);

        Supplier::create([
            'nama'     => $request->nama,
            'alamat'   => $request->alamat,
            'kode_pos' => $request->kode_pos,
        ]);

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('supplier.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'     => 'required|string|max:150',
            'alamat'   => 'required|string',
            'kode_pos' => 'required|numeric',
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update([
            'nama'     => $request->nama,
            'alamat'   => $request->alamat,
            'kode_pos' => $request->kode_pos,
        ]);

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);

        // Prevent deletion if supplier has purchase records
        if ($supplier->pembelian()->exists()) {
            return redirect()->route('supplier.index')
                ->with('error', 'Supplier tidak dapat dihapus karena memiliki riwayat pembelian!');
        }

        $supplier->delete();

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil dihapus!');
    }
}
