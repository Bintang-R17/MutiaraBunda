<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index(Request $request)
    {
    $query = Obat::query();

    if ($request->has('search')) {
        $query->where('nama', 'like', '%' . $request->search . '%');
    }

    $obat = $query->paginate(10);

    return view('obat.index', compact('obat'));
    }


    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'jenis_obat' => 'required|string|max:100',
        'harga' => 'required|numeric|min:0',
    ]);

    \App\Models\Obat::create($request->all());

    return redirect()->route('obat.index')->with('success', 'Obat berhasil ditambahkan');
}

    public function edit($id)
    {
        $obat = Obat::findOrFail($id);
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, $id)
    {
        $obat = Obat::findOrFail($id);
        $obat->update($request->all());
        return redirect()->route('obat.index');
    }

    public function destroy($id)
    {
        Obat::destroy($id);
        return redirect()->route('obat.index');
    }
}
