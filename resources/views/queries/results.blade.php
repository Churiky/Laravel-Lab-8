@extends('layouts.app') {{-- Kế thừa layout chung của bạn --}}

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-6">Kết Quả Bài Tập Eloquent Nâng Cao</h1>

        {{-- ---------------------------------------------------- --}}
        {{-- Yêu cầu 1: Sản phẩm có giá > 100000 --}}
        {{-- ---------------------------------------------------- --}}
        <div class="mb-8 p-4 border rounded shadow-md">
            <h2 class="text-2xl font-semibold mb-3">1. Sản phẩm có giá lớn hơn 100.000 ({{ $productsExpensive->count() }} sản phẩm)</h2>
            <ul class="list-disc pl-5">
                @forelse ($productsExpensive->take(5) as $product)
                    <li>ID: {{ $product->id }} | Tên: **{{ $product->name }}** | Giá: {{ number_format($product->price, 0, ',', '.') }} VNĐ</li>
                @empty
                    <li>Không tìm thấy sản phẩm nào.</li>
                @endforelse
                @if ($productsExpensive->count() > 5)
                    <li>... và {{ $productsExpensive->count() - 5 }} sản phẩm khác.</li>
                @endif
            </ul>
        </div>
        
        {{-- ---------------------------------------------------- --}}
        {{-- Yêu cầu 2: Đếm số sản phẩm mỗi danh mục (withCount) --}}
        {{-- ---------------------------------------------------- --}}
        <div class="mb-8 p-4 border rounded shadow-md">
            <h2 class="text-2xl font-semibold mb-3">2. Số lượng Sản phẩm theo Danh mục (dùng `withCount`)</h2>
            <table class="min-w-full border-collapse border border-gray-400">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border border-gray-400 px-4 py-2 text-left">Danh mục</th>
                        <th class="border border-gray-400 px-4 py-2 text-left">Số lượng Sản phẩm</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categoriesWithProductCount as $category)
                        <tr>
                            <td class="border border-gray-400 px-4 py-2">{{ $category->name }} (ID: {{ $category->id }})</td>
                            {{-- Truy cập thuộc tính tự động tạo: products_count --}}
                            <td class="border border-gray-400 px-4 py-2 font-bold text-center">{{ $category->products_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- ---------------------------------------------------- --}}
        {{-- Yêu cầu 3: Sinh viên kèm số lượng môn học (withCount) --}}
        {{-- ---------------------------------------------------- --}}
        <div class="mb-8 p-4 border rounded shadow-md">
            <h2 class="text-2xl font-semibold mb-3">3. Sinh viên và Số lượng Môn học đã đăng ký (dùng `withCount`)</h2>
            <table class="min-w-full border-collapse border border-gray-400">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border border-gray-400 px-4 py-2 text-left">Sinh viên</th>
                        <th class="border border-gray-400 px-4 py-2 text-left">Số Môn học</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($studentsWithCourseCount as $student)
                        <tr>
                            <td class="border border-gray-400 px-4 py-2">{{ $student->name }} (Mã SV: {{ $student->id }})</td>
                            {{-- Truy cập thuộc tính tự động tạo: courses_count --}}
                            <td class="border border-gray-400 px-4 py-2 font-bold text-center">{{ $student->courses_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
@endsection