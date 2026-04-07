<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        return view('karyawan.barang.index', compact('barang'));
    }

    public function create()
    {
        return view('karyawan.barang.create');
    }

    public function store(Request $request)
    {
        Barang::create($request->all());
        return redirect()->route('karyawan.barang.index');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('karyawan.barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->update($request->all());
        return redirect()->route('karyawan.barang.index');
    }

    public function destroy($id)
    {
        Barang::destroy($id);
        return redirect()->route('karyawan.barang.index');
    }
}
