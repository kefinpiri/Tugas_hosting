<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Barang;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{

    public function index()
    {
        $penjualan = Penjualan::with('barang')->get();
        return view('kasir.penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $barangs = Barang::all();
        return view('kasir.penjualan.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah'    => 'required|integer|min:1',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $total  = $barang->harga * $request->jumlah;

        Penjualan::create([
            'barang_id'   => $request->barang_id,
            'jumlah'      => $request->jumlah,
            'total_harga' => $total,
        ]);

        return redirect()->route('kasir.penjualan.index')->with('success', 'Penjualan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $barangs   = Barang::all();
        return view('kasir.penjualan.edit', compact('penjualan', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah'    => 'required|integer|min:1',
        ]);

        $penjualan = Penjualan::findOrFail($id);
        $barang    = Barang::findOrFail($request->barang_id);
        $total     = $barang->harga * $request->jumlah;

        $penjualan->update([
            'barang_id'   => $request->barang_id,
            'jumlah'      => $request->jumlah,
            'total_harga' => $total,
        ]);

        return redirect()->route('kasir.penjualan.index')->with('success', 'Penjualan berhasil diupdate');
    }

    public function destroy($id)
    {
        Penjualan::destroy($id);
        return redirect()->route('kasir.penjualan.index')->with('success', 'Penjualan berhasil dihapus');
    }
}
