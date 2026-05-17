@extends('layouts/layout')
@section('title', 'PT Londo Bell | Edit Barang')
@section('content')
    <h1>Edit Barang</h1>
    <x-barang-form :action="route('admin.update', $barang->id)" :barang="$barang" method="PUT" />
@endsection
