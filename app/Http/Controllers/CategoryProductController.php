<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryProductController extends Controller
{
    public function showBySlug(string $slug): View
    {
        $category = CategoryProduct::query()
            ->where('slug_category_product', $slug)
            ->where('category_product_status', true)
            ->firstOrFail();

        return view('pages.product', [
            'categoryName' => $category->category_product_name,
        ]);
    }

    public function index(): View
    {
        return view('admin.all_category_product', [
            'categories' => CategoryProduct::orderByDesc('category_id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.category_product_form', [
            'category' => new CategoryProduct(),
            'editing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        CategoryProduct::create($this->validatedData($request));

        return redirect()
            ->route('category-product.index')
            ->with('success', 'Đã thêm danh mục sản phẩm.');
    }

    public function edit(CategoryProduct $categoryProduct): View
    {
        return view('admin.category_product_form', [
            'category' => $categoryProduct,
            'editing' => true,
        ]);
    }

    public function update(Request $request, CategoryProduct $categoryProduct): RedirectResponse
    {
        $categoryProduct->update($this->validatedData($request, $categoryProduct));

        return redirect()
            ->route('category-product.index')
            ->with('success', 'Đã cập nhật danh mục sản phẩm.');
    }

    public function toggleStatus(CategoryProduct $categoryProduct): RedirectResponse
    {
        $categoryProduct->update([
            'category_product_status' => !$categoryProduct->category_product_status,
        ]);

        return redirect()
            ->route('category-product.index')
            ->with('success', 'Đã cập nhật trạng thái danh mục.');
    }

    public function destroy(CategoryProduct $categoryProduct): RedirectResponse
    {
        $categoryProduct->delete();

        return redirect()
            ->route('category-product.index')
            ->with('success', 'Đã xóa danh mục sản phẩm.');
    }

    private function validatedData(Request $request, ?CategoryProduct $categoryProduct = null): array
    {
        $slugRule = Rule::unique('tbl_category_product', 'slug_category_product');

        if ($categoryProduct) {
            $slugRule->ignore($categoryProduct->category_id, 'category_id');
        }

        return $request->validate([
            'category_product_name' => ['required', 'string', 'max:255'],
            'slug_category_product' => ['required', 'string', 'max:255', $slugRule],
            'category_product_desc' => ['nullable', 'string'],
            'category_product_keywords' => ['nullable', 'string', 'max:255'],
            'category_product_status' => ['required', 'boolean'],
        ], [
            'category_product_name.required' => 'Vui lòng nhập tên danh mục.',
            'slug_category_product.required' => 'Vui lòng nhập slug danh mục.',
            'slug_category_product.unique' => 'Slug này đã được sử dụng.',
            'category_product_status.required' => 'Vui lòng chọn trạng thái danh mục.',
        ]);
    }
}
