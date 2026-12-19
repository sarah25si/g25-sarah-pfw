<?php

namespace App\Http\Controllers;

use App\Models\Donat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonatController extends Controller
{
    public function index()
    {
        $data['dataDonat'] = Donat::with('gambar')->get();

        return view('admin.donat.index', $data);
    }

    public function create()
    {
        return view('admin.donat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        $donat = Donat::create([
            'nama_donat' => $validated['nama_donat'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
        ]);

        // Upload MULTIPLE FILE: simpan semua gambar yang dipilih
        $this->simpanGambar($request, $donat);

        return redirect()->route('donat.index')
            ->with('success', 'Data donat berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $donat = Donat::with('gambar')->findOrFail($id);
        return view('admin.donat.edit', compact('donat'));
    }

    public function update(Request $request, string $id)
    {
        $donat = Donat::findOrFail($id);

        $validated = $request->validate(
            $this->rules() + [
                'hapus_gambar' => 'nullable|array',
                'hapus_gambar.*' => 'integer',
            ],
            $this->messages()
        );

        $donat->update([
            'nama_donat' => $validated['nama_donat'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
        ]);

        // Hapus gambar lama yang dicentang (file di storage + barisnya di database)
        $idHapus = $request->input('hapus_gambar', []);

        if (! empty($idHapus)) {
            $donat->gambar()->whereIn('gambar_id', $idHapus)->get()->each(function ($gambar) {
                Storage::disk('public')->delete($gambar->path);
                $gambar->delete();
            });
        }

        // Tambahkan gambar baru (jika ada)
        $this->simpanGambar($request, $donat);

        return redirect()->route('donat.index')
            ->with('success', 'Data donat berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $donat = Donat::with('gambar')->findOrFail($id);

        // Hapus semua file gambarnya dari storage (barisnya ikut terhapus oleh cascade)
        foreach ($donat->gambar as $gambar) {
            Storage::disk('public')->delete($gambar->path);
        }

        $donat->delete();

        return redirect()->route('donat.index')->with('success', 'Data donat berhasil dihapus!');
    }

    /**
     * Aturan validasi. 'gambar' berupa array (name="gambar[]"),
     * dan setiap file di dalamnya divalidasi satu per satu lewat 'gambar.*'.
     */
    private function rules(): array
    {
        return [
            'nama_donat' => 'required|string|max:100',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|array|max:5',
            'gambar.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'gambar.max' => 'Maksimal 5 gambar sekali upload.',
            'gambar.*.image' => 'Setiap file harus berupa gambar.',
            'gambar.*.mimes' => 'Gambar harus berformat jpeg, png, jpg, atau webp.',
            'gambar.*.max' => 'Ukuran setiap gambar maksimal 2 MB.',
        ];
    }

    /**
     * Simpan setiap file ke storage/app/public/donat, lalu catat path-nya di tabel donat_gambar.
     */
    private function simpanGambar(Request $request, Donat $donat): void
    {
        foreach ($request->file('gambar', []) as $file) {
            $path = $file->store('donat', 'public');

            $donat->gambar()->create(['path' => $path]);
        }
    }
}
