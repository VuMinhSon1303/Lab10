@extends('admin.layout')

@section('title', ($editing ? 'Sửa' : 'Thêm') . ' danh mục sản phẩm | E-Shopper')

@section('content')
    <header class="admin-nav">
        <a class="brand" href="{{ route('admin.dashboard') }}">E-Shopper Admin</a>
        <div>
            <a class="btn btn-default" href="{{ route('category-product.index') }}">Danh mục sản phẩm</a>
            <span>Xin chào, {{ session('admin_name') }}</span>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-default">Đăng xuất</button>
            </form>
        </div>
    </header>

    <main class="admin-content">
        <section class="content-card">
            <h1>{{ $editing ? 'Sửa danh mục sản phẩm' : 'Thêm danh mục sản phẩm' }}</h1>

            <form
                action="{{ $editing ? route('category-product.update', $category) : route('category-product.store') }}"
                method="POST">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="category_product_name">Tên danh mục</label>
                    <input
                        id="category_product_name"
                        type="text"
                        name="category_product_name"
                        class="form-control"
                        value="{{ old('category_product_name', $category->category_product_name) }}"
                        required>
                    @error('category_product_name')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="slug_category_product">Slug</label>
                    <input
                        id="slug_category_product"
                        type="text"
                        name="slug_category_product"
                        class="form-control"
                        value="{{ old('slug_category_product', $category->slug_category_product) }}"
                        required>
                    @error('slug_category_product')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="category_product_desc">Mô tả</label>
                    <textarea
                        id="category_product_desc"
                        name="category_product_desc"
                        class="form-control"
                        rows="4">{{ old('category_product_desc', $category->category_product_desc) }}</textarea>
                    @error('category_product_desc')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="category_product_keywords">Từ khóa</label>
                    <input
                        id="category_product_keywords"
                        type="text"
                        name="category_product_keywords"
                        class="form-control"
                        value="{{ old('category_product_keywords', $category->category_product_keywords) }}">
                    @error('category_product_keywords')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="category_product_status">Trạng thái</label>
                    <select id="category_product_status" name="category_product_status" class="form-control" required>
                        <option value="1" @selected((string) old('category_product_status', $editing ? (int) $category->category_product_status : 1) === '1')>Hiển thị</option>
                        <option value="0" @selected((string) old('category_product_status', $editing ? (int) $category->category_product_status : 1) === '0')>Ẩn</option>
                    </select>
                    @error('category_product_status')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">{{ $editing ? 'Cập nhật' : 'Thêm danh mục' }}</button>
                <a class="btn btn-default" href="{{ route('category-product.index') }}">Hủy</a>
            </form>
        </section>
    </main>
@endsection
