@extends('adminlte::page')

@section('title', 'Tambah Catatan')

@section('content_header')
    <h1>Tambah Catatan</h1>
@stop

<!-- menampilkan error validasi jika ada -->
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi Kesalahan!</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- form untuk menambah catatan baru -->
@section('content')
<!--  mengirim data ke route catatan.store -->
<form action="{{ route('catatan.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Kategori:</label>
        <!-- dropdown untuk memilih kategori -->
        <select name="kategori_id" class="form-control" required> 
            <option value=""> Pilih Kategori </option>
            <!-- menampilkan semua kategori yang ada -->
            @foreach($kategoris as $kategori) 
                <!-- mempertahankan pilihan lama jika validasi gagal -->
                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}> 
                    
                <!-- menampilkan nama kategori -->
                {{ $kategori->nama_kategori }} 
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Judul</label>
        <!-- input untuk judul catatan dengan nilai lama jika validasi gagal -->
        <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required> 
    </div>
    <div class="mb-3">
        <label>Tanggal</label>
        <!-- input untuk tanggal catatan dengan nilai lama jika validasi gagal -->
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
    </div>
    <div class="mb-3">
        <label>Isi</label>
        <!-- textarea untuk isi catatan dengan nilai lama jika validasi gagal -->
        <textarea name="isi" class="form-control">{{ old('isi') }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('catatan.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@stop
