@extends('admin.layout')

@section('title', 'Danh sách danh mục sản phẩm | E-Shopper')

@section('content')
    <header class="admin-nav">
        <a class="brand" href="{{ route('admin.dashboard') }}">E-Shopper Admin</a>
        <div>
            <a class="btn btn-primary" href="{{ route('category-product.create') }}">Thêm danh mục</a>
            <span>Xin chào, {{ session('admin_name') }}</span>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-default">Đăng xuất</button>
            </form>
        </div>
    </header>

    <main class="admin-content">
        <section class="content-card">
            <h1>Danh sách danh mục sản phẩm</h1>

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Tên danh mục</th>
                            <th>Slug</th>
                            <th>Hiển thị</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $category->category_product_name }}</td>
                                <td>{{ $category->slug_category_product }}</td>
                                <td>{{ $category->category_product_status ? 'Có' : 'Không' }}</td>
                                <td>
                                    <a class="btn btn-default btn-sm" href="{{ route('category-product.edit', $category) }}">Sửa</a>
                                    <form action="{{ route('category-product.toggle-status', $category) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-default btn-sm">
                                            {{ $category->category_product_status ? 'Ẩn' : 'Hiển thị' }}
                                        </button>
                                    </form>
                                    <form
                                        action="{{ route('category-product.destroy', $category) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Chưa có danh mục sản phẩm.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection
