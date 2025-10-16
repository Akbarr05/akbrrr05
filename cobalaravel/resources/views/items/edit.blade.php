@extends('layouts.app')
@section('title', 'Edit Produk')

@section('content')
<h2 class="fw-bold text-primary mb-4">Edit Produk</h2>

<form action="{{ route('items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="NamaProduk" class="form-control" value="{{ old('NamaProduk', $item->NamaProduk) }}" required>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Jenis</label>
            <input type="text" name="Jenis" class="form-control" value="{{ $item->Jenis }}" required>
        </div>
        <div class="col-md-4 mb-3">
            <label>Satuan</label>
            <input type="text" name="Satuan" class="form-control" value="{{ $item->Satuan }}" required>
        </div>
        <div class="col-md-4 mb-3">
            <label>Jumlah Produk</label>
            <input type="number" name="JumlahProduk" class="form-control" value="{{ $item->JumlahProduk }}" required>
        </div>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="Harga" class="form-control" value="{{ $item->Harga }}" required>
    </div>

    <div class="mb-3">
        <label>Gambar Produk (opsional)</label><br>
        <img src="{{ asset('storage/'.$item->cover) }}" alt="cover" width="100" class="rounded mb-2">
        <input type="file" name="cover" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Perbarui</button>
    <a href="{{ route('items.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
