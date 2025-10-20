{{-- filepath: resources/views/products/create.blade.php --}}
@extends('layouts.app')
@section('content')
    <h2>Thêm sản phẩm mới</h2>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <x-input label="Tên sản phẩm" name="name" :required="true"/>
        <x-input label="Giá" name="price" type="number" :required="true"/>
        <x-input label="Tồn kho" name="stock" type="number" :required="true"/>
        <x-input label="Danh mục" name="category_id" type="number" :required="true"/>
        <button type="submit">Lưu</button>
    </form>
@endsection