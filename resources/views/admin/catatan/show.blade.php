@extends('adminlte::page')

@section('title', 'Detail Catatan')

@section('content_header')
    <h1>Detail Catatan</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $catatan->judul }}</h3>
    </div>
    <div class="card-body">
        <p><strong>Kategori:</strong> {{ $catatan->kategori->nama_kategori ?? '-' }}</p>
        <p><strong>Tanggal:</strong> {{ $catatan->tanggal }}</p>
        <p><strong>Isi:</strong></p>
        <p>{{ $catatan->isi }}</p>
    </div>
    <div class="card-footer">
        <a href="{{ route('catatan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

@stop
