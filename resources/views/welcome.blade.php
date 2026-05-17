@extends('layouts/layout')
@section('title', 'PT Londo Bell | Home')
@section('content')
    <h1>Pendataan Barang PT Londo Bell</h1>
    <p>Silakan login terlebih dahulu untuk mendapatkan akses</p>
    <p>Untuk mendapatkan role admin, pakai email admin@gmail.com dan password 12345678</p>
    <p>Untuk mendapatkan role user, pakai email user@gmail.com dan password 12345678</p>
    <button class="btn btn-primary"><a href="{{ route('login') }}" style="color: white; text-decoration: none;">Login</a></button>
