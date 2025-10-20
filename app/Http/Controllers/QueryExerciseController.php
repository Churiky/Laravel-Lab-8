<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Student;
use Illuminate\Http\Request;

class QueryExerciseController extends Controller
{
    public function advancedQueries()
    {
        // ----------------------------------------------------
        // 1. Tìm tất cả sản phẩm có giá > 100000
        // ----------------------------------------------------
        $productsExpensive = Product::query()
            ->where('price', '>', 100000)
            ->get();

        // ----------------------------------------------------
        // 2. Đếm số sản phẩm mỗi danh mục (withCount)
        // ----------------------------------------------------
        $categoriesWithProductCount = Category::query()
            ->withCount('products')
            ->get();

        // ----------------------------------------------------
        // 3. Lấy danh sách sinh viên kèm số lượng môn học đã đăng ký
        // ----------------------------------------------------
        $studentsWithCourseCount = Student::query()
            ->withCount('courses')
            ->get();
        
        // Trả về view và truyền tất cả dữ liệu đã truy vấn
        return view('queries.results', [
            'productsExpensive' => $productsExpensive,
            'categoriesWithProductCount' => $categoriesWithProductCount,
            'studentsWithCourseCount' => $studentsWithCourseCount,
        ]);
    }
}   