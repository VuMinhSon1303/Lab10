<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'category' => CategoryProduct::query()
                ->where('category_product_status', true)
                ->orderByDesc('category_id')
                ->get(),
        ]);
    }
}
