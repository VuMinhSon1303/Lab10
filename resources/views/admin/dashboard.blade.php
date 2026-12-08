@extends('admin.layout')

@section('title', 'Dashboard | E-Shopper')

@section('content')
    <header class="admin-nav">
        <a class="brand" href="{{ route('admin.dashboard') }}">E-Shopper Admin</a>
        <div>
            <span>Xin chào, {{ session('admin_name') }}</span>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-default">Đăng xuất</button>
            </form>
        </div>
    </header>

    <main class="admin-content">
        <section class="content-card">
            <h1>Trang quản trị</h1>
            <p>Bạn đã đăng nhập thành công.</p>
            <p>
                <a class="btn btn-primary" href="{{ route('category-product.create') }}">Thêm danh mục sản phẩm</a>
                <a class="btn btn-default" href="{{ route('category-product.index') }}">Danh sách danh mục sản phẩm</a>
                <a class="btn btn-primary" href="{{ route('brand-product.create') }}">Thêm thương hiệu sản phẩm</a>
                <a class="btn btn-default" href="{{ route('brand-product.index') }}">Danh sách thương hiệu sản phẩm</a>
            </p>
        </section>
    </main>
@endsection
