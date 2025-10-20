<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'category_id',
        'stock', // thêm dòng này
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
