@extends('layouts.app')
@section('title', 'Daftar Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary">Daftar Produk</h2>
    <a href="{{ route('items.create') }}" class="btn btn-success">+ Tambah Produk</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($items->count())
<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $i => $item)
            <tr>
                <td>{{ $i + $items->firstItem() }}</td>
                <td>
                    <img src="{{ asset('storage/'.$item->cover) }}" alt="{{ $item->NamaProduk }}" width="60" class="rounded">
                </td>
                <td>{{ $item->NamaProduk }}</td>
                <td>{{ $item->Jenis }}</td>
                <td>{{ $item->JumlahProduk }}</td>
                <td>Rp {{ number_format($item->Harga, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus produk ini?')" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $items->links() }}
</div>
@else
<div class="alert alert-info">Belum ada produk.</div>
@endif
@endsection
