@extends('adminlte::page')

@section('title', 'Edit Kategori')

@section('content_header')
    <h1>Edit Kategori</h1>
@stop

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif



@section('content')
<form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
    @csrf

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi Kesalahan</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

        @method('PUT')
        <div class="mb-3">
            <label>Kode</label>
            <input type="text" name="kode" value="{{ $kategori->kode }}" class="form-control" required maxlength="10">  
        </div>
        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}" class="form-control" required>  
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
    @stop 