<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table = 'tbl_brand';

    protected $primaryKey = 'brand_id';

    protected $fillable = [
        'brand_name',
        'brand_slug',
        'brand_desc',
        'brand_status',
    ];

    protected function casts(): array
    {
        return [
            'brand_status' => 'boolean',
        ];
    }
}
