@extends('layouts/layout')
@section('title', 'PT Londo Bell | Admin Dashboard')
@section('content')
    <h1>Daftar Barang</h1>
    <a href="{{ route('admin.create') }}" class="btn btn-primary">Tambah Barang</a>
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
                <x-barang-table :barang="$barang"/>
            @endforeach
        </tbody>
    </table>