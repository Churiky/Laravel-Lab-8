{{-- filepath: resources/views/products/edit.blade.php --}}
@extends('layouts.app')
@section('content')
    <h2>Sửa sản phẩm</h2>
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        <x-input label="Tên sản phẩm" name="name" :value="$product->name" :required="true"/>
        <x-input label="Giá" name="price" type="number" :value="$product->price" :required="true"/>
        <x-input label="Tồn kho" name="stock" type="number" :value="$product->stock" :required="true"/>
        <x-input label="Danh mục" name="category_id" type="number" :value="$product->category_id" :required="true"/>
        <button type="submit">Cập nhật</button>
    </form>
@endsection