@extends('layouts/layout')
@section('title', 'PT Londo Bell | User Dashboard')
@section('content')
    <h1>Daftar Barang</h1>
    <x-logout />
    <table class="table table-striped">
        <thead>
            <tr>
            <th scope="col">ID</th>
            <th scope="col">Kategori</th>
            <th scope="col">Nama</th>
            <th scope="col">Harga</th>
            <th scope="col">Jumlah</th>
            <th scope="col">Foto</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($barangs as $barang)
            <x-barang-table :barang="$barang" />
        @endforeach
    </tbody>
</table>
<button class="btn btn-warning">Lihat Keranjang</button>
