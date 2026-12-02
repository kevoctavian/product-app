@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Tambah Produk</h1>

    <form action="{{ route('products.store') }}" method="POST" class="rounded bg-white p-6 shadow">
        @include('products._form')
    </form>
@endsection
