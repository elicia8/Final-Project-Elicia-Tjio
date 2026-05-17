@extends('layouts/layout')
@section('title', 'PT Londo Bell | Login')

    <h2>Login</h2>

    @if (session('error'))
        <div style="color:red;">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <x-form />

        <button type="submit" class="btn btn-primary">Login</button>
    </form>
