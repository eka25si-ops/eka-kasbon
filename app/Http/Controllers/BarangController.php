<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    private function rules()
    {
        return [
            'nama'         => 'required|string|max:100',
            'kategori'     => 'required|string|max:50',
            'harga_eceran' => 'required|integer|min:0',
            'harga_grosir' => 'required|integer|min:0',
            'stok'         => 'required|integer|min:0',

            // Validasi gambar
            'images'   => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages()
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer'  => ':attribute harus berupa angka.',
            'min'      => ':attribute tidak boleh kurang dari 0.',
            'max'      => ':attribute terlalu panjang.',
        ];
    }

    // Fungsi untuk menyimpan banyak gambar
    private function simpanGambar(Request $request, Barang $barang)
    {
        foreach ($request->file('images', []) as $file) {
            $path = $file->store('produk', 'public');

            $barang->images()->create([
                'path' => $path
            ]);
        }
    }

    public function index()
    {
        $barangs = Barang::with('images')->latest()->get();

        return view('admin.barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('admin.barang.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        unset($data['images']);

        $barang = Barang::create($data);

        $this->simpanGambar($request, $barang);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('admin.barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $request->validate($this->rules(), $this->messages());

        unset($data['images']);

        $barang->update($data);

        // Hapus gambar yang dicentang
        if ($request->filled('hapus_gambar')) {
            foreach ($barang->images()->whereIn('id', $request->hapus_gambar)->get() as $img) {
                Storage::disk('public')->delete($img->path);
                $img->delete();
            }
        }

        // Tambahkan gambar baru
        $this->simpanGambar($request, $barang);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        try {
            // Hapus file gambar dari storage
            foreach ($barang->images as $img) {
                Storage::disk('public')->delete($img->path);
            }

            $barang->delete();

            return redirect()->route('barang.index')
                ->with('success', 'Data barang berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('barang.index')
                ->with('error', 'Data barang gagal dihapus.');
        }
    }
}
