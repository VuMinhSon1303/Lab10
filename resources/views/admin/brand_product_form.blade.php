@extends('admin.layout')

@section('title', ($editing ? 'Sửa' : 'Thêm') . ' thương hiệu sản phẩm | E-Shopper')

@section('content')
    <header class="admin-nav">
        <a class="brand" href="{{ route('admin.dashboard') }}">E-Shopper Admin</a>
        <div>
            <a class="btn btn-default" href="{{ route('brand-product.index') }}">Thương hiệu sản phẩm</a>
            <span>Xin chào, {{ session('admin_name') }}</span>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-default">Đăng xuất</button>
            </form>
        </div>
    </header>

    <main class="admin-content">
        <section class="content-card">
            <h1>{{ $editing ? 'Sửa thương hiệu sản phẩm' : 'Thêm thương hiệu sản phẩm' }}</h1>

            <form
                action="{{ $editing ? route('brand-product.update', $brand) : route('brand-product.store') }}"
                method="POST">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="brand_name">Tên thương hiệu</label>
                    <input
                        id="brand_name"
                        type="text"
                        name="brand_name"
                        class="form-control"
                        value="{{ old('brand_name', $brand->brand_name) }}"
                        required>
                    @error('brand_name')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="brand_slug">Slug</label>
                    <input
                        id="brand_slug"
                        type="text"
                        name="brand_slug"
                        class="form-control"
                        value="{{ old('brand_slug', $brand->brand_slug) }}"
                        required>
                    @error('brand_slug')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="brand_desc">Mô tả thương hiệu</label>
                    <textarea
                        id="brand_desc"
                        name="brand_desc"
                        class="form-control"
                        rows="4"
                        required>{{ old('brand_desc', $brand->brand_desc) }}</textarea>
                    @error('brand_desc')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="brand_status">Trạng thái</label>
                    <select id="brand_status" name="brand_status" class="form-control" required>
                        <option value="1" @selected((string) old('brand_status', $editing ? (int) $brand->brand_status : 1) === '1')>Hiển thị</option>
                        <option value="0" @selected((string) old('brand_status', $editing ? (int) $brand->brand_status : 1) === '0')>Ẩn</option>
                    </select>
                    @error('brand_status')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">{{ $editing ? 'Cập nhật' : 'Thêm thương hiệu' }}</button>
                <a class="btn btn-default" href="{{ route('brand-product.index') }}">Hủy</a>
            </form>
        </section>
    </main>
@endsection
