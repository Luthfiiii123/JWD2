<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // return view('layouts.adminlte');
        $data = DB::table('catatans') // mengambil dari tabel catatans
            ->join('kategoris', 'catatans.kategori_id', '=', 'kategoris.id') // join tabel kategori
            ->select('kategoris.nama_kategori', DB::raw('COUNT(catatans.id) as total')) // pilih kolom nama kategori + hitung jumlah catatan
            ->groupBy('kategoris.nama_kategori') // group by nama kategori
            ->orderBy('kategoris.nama_kategori', 'ASC') // urutkan berdasarkan nama kategori
            ->get();

        // mengambil nilai dari kolom nama_kategori kemudian diubah menjadi array
        $labels = $data->pluck('nama_kategori'); // mengambil nilai dari kolom total kemudian diubah menjadi array
        $totals = $data->pluck('total'); // mengirim data ke view

        $kategoriWithCount = $data->map(function($item) {
            return [
                'nama' => $item->nama_kategori,
                'total' => $item->total
            ];
        });

        return view('layouts.adminlte', compact('labels', 'totals'));
    }
}
