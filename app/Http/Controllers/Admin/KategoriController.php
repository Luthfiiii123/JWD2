<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategoris = Kategori::all(); // mengambil semua data kategori
        return view('admin.kategori.index', compact('kategoris')); // mengirim data kategori ke view
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('admin.kategori.create'); // menampilkan form create kategori
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([ // validasi input
            'nama_kategori' => 'required|string|max:255', // nama_kategori wajib diisi
            'kode'=>'required', // kode wajib diisi
        ]);

        Kategori::create($validate); // menyimpan data kategori baru
        return redirect()->route('kategori.index')->with('success', 'Data berhasil ditambahkan!'); // redirect ke halaman index kategori dengan pesan sukses
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kategori = Kategori::findOrFail($id); // mengambil data kategori berdasarkan id
        return view('admin.kategori.show', compact('kategori')); // mengirim data kategori ke view
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kategori=Kategori::findOrFail($id); // mengambil data kategori berdasarkan id
        return view('admin.kategori.edit', compact('kategori')); // mengirim data kategori ke view
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validate = $request->validate([ // validasi input
            'nama_kategori' => 'required|string|max:255', // nama_kategori wajib diisi
            'kode'=>'required', // kode wajib diisi
        ]);

        $kategori=Kategori::findOrFail($id); // mengambil data kategori berdasarkan id
        $kategori->update($request->all()); // mengupdate data kategori

        return redirect()->route('kategori.index')->with('success', 'Data berhasil diubah!'); // redirect ke halaman index kategori dengan pesan sukses
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategori=Kategori::findOrFail($id); // 
        $kategori->delete(); // menghapus data kategori

        return redirect()->route('kategori.index')->with('success', 'Data berhasil dihapus!'); // redirect ke halaman index kategori dengan pesan sukses
    }
}
