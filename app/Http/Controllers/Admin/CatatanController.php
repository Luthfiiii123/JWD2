<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Catatan;
use App\Models\Kategori;

class CatatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $catatans = Catatan::with('kategori')->get(); // Mengambil semua catatan beserta kategori terkait
        return view('admin.catatan.index', compact('catatans')); // Mengirim data catatan ke view
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all(); // Mengambil semua kategori untuk dropdown
        return view('admin.catatan.create', compact('kategoris')); // Mengirim data kategori ke view
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([ // validasi input
            'kategori_id' => 'required|exists:kategoris,id', // pastikan kategori_id ada di tabel kategoris
            'judul' => 'required|string|max:255', // judul wajib diisi
            'isi' => 'required|string', // isi wajib diisi
            'tanggal' => 'required|date',// tanggal wajib diisi dengan format tanggal
        ]);

        Catatan::create($validate); // menyimpan data catatan baru
        return redirect()->route('catatan.index')->with('success', 'Catatan berhasil ditambahkan!');// redirect ke halaman index catatan dengan pesan sukses
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $catatan = Catatan::with('kategori')->findOrFail($id); // Mengambil catatan berdasarkan ID beserta kategori terkait
        return view('admin.catatan.show', compact('catatan')); // Mengirim data catatan ke view
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $catatan = Catatan::findOrFail($id); // Mengambil catatan berdasarkan ID
        $kategoris = Kategori::all(); // Mengambil semua kategori untuk dropdown
        return view('admin.catatan.edit', compact('catatan', 'kategoris')); // Mengirim data catatan dan kategori ke view
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validate = $request->validate([ // validasi input
            'kategori_id' => 'required|exists:kategoris,id', // pastikan kategori_id ada di tabel kategoris
            'judul' => 'required|string|max:255', // judul wajib diisi
            'isi' => 'required|string', // isi wajib diisi
            'tanggal' => 'required|date', // tanggal wajib diisi dengan format tanggal
        ]);

        $catatan = Catatan::findOrFail($id); // Mengambil catatan berdasarkan ID
        $catatan->update($validate); // memperbarui data catatan
        return redirect()->route('catatan.index')->with('success', 'Catatan berhasil diupdate!'); // redirect ke halaman index catatan dengan pesan sukses
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $catatan = Catatan::findOrFail($id); // Mengambil catatan berdasarkan ID
        $catatan->delete(); // menghapus catatan
        return redirect()->route('catatan.index')->with('success', 'Catatan berhasil dihapus!'); // redirect ke halaman index catatan dengan pesan sukses
    }
}
