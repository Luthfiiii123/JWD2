@extends('adminlte::page')

@section('title', 'Data Catatan')

@section('content_header')
    <h1>Data Catatan</h1>
@stop

@section('content')
<a href="{{ route('catatan.create') }}" class= "btn btn-primary mb-3"> + Tambah Catatan</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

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


<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Tanggal</th>
            <th>Isi</th>
            <th>Aksi</th>   
        </tr>
    </thead>
    <tbody>
        @foreach($catatans as $no => $catatan)
        <tr>
            <td>{{ $no+1 }}</td>
            <td>{{ $catatan->judul }}</td>
            <td>{{ $catatan->kategori->nama_kategori }}</td>
            <td>{{ $catatan->tanggal }}</td>
            <td>{{ $catatan->isi }}</td>
            <td>
                <a href="{{ route('catatan.edit', $catatan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('catatan.destroy', $catatan->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                </form>
                <a href="{{ route('catatan.show', $catatan->id) }}" class="btn btn-success btn-sm">Lihat Detail</a>
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="6" class="text-left small text-muted">
                Total: {{ $catatans->count() }} Catatan
            </td>
        </tr>
    </tfoot>
</table>
@stop