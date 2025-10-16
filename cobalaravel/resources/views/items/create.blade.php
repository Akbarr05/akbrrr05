@extends('layouts.app')
@section('title', 'Tambah Produk')

@section('content')
<h2 class="fw-bold text-primary mb-4">Tambah Produk</h2>

<form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="NamaProduk" class="form-control" value="{{ old('NamaProduk') }}" required>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Jenis</label>
            <input type="text" name="Jenis" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
            <label>Satuan</label>
            <input type="text" name="Satuan" class="form-control" required>
        </div>
        <div class="col-md-4 mb-3">
            <label>Jumlah Produk</label>
            <input type="number" name="JumlahProduk" class="form-control" required>
        </div>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="Harga" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Gambar Produk</label>
        <input type="file" name="cover" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('items.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
