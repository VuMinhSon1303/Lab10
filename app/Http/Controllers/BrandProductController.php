<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BrandProductController extends Controller
{
    public function index(): View
    {
        return view('admin.all_brand_product', [
            'brands' => Brand::orderByDesc('brand_id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.brand_product_form', [
            'brand' => new Brand,
            'editing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Brand::create($this->validatedData($request));

        return redirect()
            ->route('brand-product.index')
            ->with('success', 'Đã thêm thương hiệu sản phẩm.');
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brand_product_form', [
            'brand' => $brand,
            'editing' => true,
        ]);
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $brand->update($this->validatedData($request, $brand));

        return redirect()
            ->route('brand-product.index')
            ->with('success', 'Đã cập nhật thương hiệu sản phẩm.');
    }

    public function toggleStatus(Brand $brand): RedirectResponse
    {
        $brand->update([
            'brand_status' => ! $brand->brand_status,
        ]);

        return redirect()
            ->route('brand-product.index')
            ->with('success', 'Đã cập nhật trạng thái thương hiệu.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $brand->delete();

        return redirect()
            ->route('brand-product.index')
            ->with('success', 'Đã xóa thương hiệu sản phẩm.');
    }

    private function validatedData(Request $request, ?Brand $brand = null): array
    {
        $slugRule = Rule::unique('tbl_brand', 'brand_slug');

        if ($brand) {
            $slugRule->ignore($brand->brand_id, 'brand_id');
        }

        return $request->validate([
            'brand_name' => ['required', 'string', 'max:255'],
            'brand_slug' => ['required', 'string', 'max:255', $slugRule],
            'brand_desc' => ['required', 'string'],
            'brand_status' => ['required', 'boolean'],
        ], [
            'brand_name.required' => 'Vui lòng nhập tên thương hiệu.',
            'brand_slug.required' => 'Vui lòng nhập slug thương hiệu.',
            'brand_slug.unique' => 'Slug này đã được sử dụng.',
            'brand_desc.required' => 'Vui lòng nhập mô tả thương hiệu.',
            'brand_status.required' => 'Vui lòng chọn trạng thái thương hiệu.',
        ]);
    }
}
