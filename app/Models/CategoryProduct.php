<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryProduct extends Model
{
    protected $table = 'tbl_category_product';

    protected $primaryKey = 'category_id';

    protected $fillable = [
        'category_product_name',
        'slug_category_product',
        'category_product_desc',
        'category_product_keywords',
        'category_product_status',
    ];

    protected function casts(): array
    {
        return [
            'category_product_status' => 'boolean',
        ];
    }
}
