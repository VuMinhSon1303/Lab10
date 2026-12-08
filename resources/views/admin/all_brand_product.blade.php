@extends('admin.layout')

@section('title', 'Danh sách thương hiệu sản phẩm | E-Shopper')

@section('content')
    <header class="admin-nav">
        <a class="brand" href="{{ route('admin.dashboard') }}">E-Shopper Admin</a>
        <div>
            <a class="btn btn-primary" href="{{ route('brand-product.create') }}">Thêm thương hiệu</a>
            <span>Xin chào, {{ session('admin_name') }}</span>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-default">Đăng xuất</button>
            </form>
        </div>
    </header>

    <main class="admin-content">
        <section class="content-card">
            <h1>Liệt kê thương hiệu sản phẩm</h1>

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Tên thương hiệu</th>
                            <th>Brand slug</th>
                            <th>Hiển thị</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($brands as $brand)
                            <tr>
                                <td>{{ $brand->brand_name }}</td>
                                <td>{{ $brand->brand_slug }}</td>
                                <td>{{ $brand->brand_status ? 'Có' : 'Không' }}</td>
                                <td>
                                    <a class="btn btn-default btn-sm" href="{{ route('brand-product.edit', $brand) }}">Sửa</a>
                                    <form action="{{ route('brand-product.toggle-status', $brand) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-default btn-sm">
                                            {{ $brand->brand_status ? 'Ẩn' : 'Hiển thị' }}
                                        </button>
                                    </form>
                                    <form
                                        action="{{ route('brand-product.destroy', $brand) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Bạn có chắc muốn xóa thương hiệu này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Chưa có thương hiệu sản phẩm.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection
