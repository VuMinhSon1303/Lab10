@extends('admin.layout')

@section('title', 'Đăng nhập quản trị | E-Shopper')

@section('content')
    <main class="admin-page">
        <section class="admin-card">
            <a class="brand" href="{{ route('home') }}">E-Shopper</a>
            <h1>Đăng nhập quản trị</h1>
            <p class="help-text">Đăng nhập để tiếp tục tới trang quản trị.</p>

            <form action="{{ route('admin.authenticate') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="admin_email">Email</label>
                    <input
                        id="admin_email"
                        type="email"
                        name="admin_email"
                        class="form-control"
                        value="{{ old('admin_email') }}"
                        autocomplete="username"
                        required
                        autofocus>
                    @error('admin_email')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="admin_password">Mật khẩu</label>
                    <input
                        id="admin_password"
                        type="password"
                        name="admin_password"
                        class="form-control"
                        autocomplete="current-password"
                        required>
                    @error('admin_password')
                        <span class="field-error" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
            </form>
        </section>
    </main>
@endsection
