<?php

namespace App\Http\Controllers;

use App\Models\Donat;
use Illuminate\Http\Request;

class DonatController extends Controller
{
    public function index()
    {
        $donat = Donat::latest()->get();
        return view('admin.donat.index', compact('donat'));
    }

    public function create()
    {
        return view('admin.donat.create');
    }

    public function store(Request $request)
    {
        dd($request->all());
        $validated = $request->validate([
            'nama_donat' => 'required|string|max:100',
            'harga'      => 'required|numeric',
            'stok'       => 'required|numeric',
            'foto'       => 'nullable|string',
        ]);

        Donat::create($validated);

        return redirect()->route('donat.index')
            ->with('success', 'Data donat berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $donat = Donat::findOrFail($id);
        return view('admin.donat.edit', compact('donat'));
    }

    public function update(Request $request, string $id)
    {
        $donat = Donat::findOrFail($id);

        $validated = $request->validate([
            'nama_donat' => 'required|string|max:100',
            'harga'      => 'required|numeric',
            'stok'       => 'required|numeric',
            'foto'       => 'nullable|string',
        ]);

        $donat->update($validated);

        return redirect()->route('donat.index')
            ->with('success', 'Data donat berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $donat = Donat::findOrFail($id);
        $donat->delete();

        return redirect()->route('donat.index')
            ->with('success', 'Data donat berhasil dihapus!');
    }
}