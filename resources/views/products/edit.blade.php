@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Edit Produk</h1>

    <form action="{{ route('products.update', $product) }}" method="POST" class="rounded bg-white p-6 shadow">
        @method('PUT')
        @include('products._form')
    </form>
@endsection
