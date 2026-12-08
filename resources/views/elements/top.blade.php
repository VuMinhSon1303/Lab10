<header id="header">
    <div class="header_top">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="contactinfo">
                        <ul class="nav nav-pills">
                            <li><a href="{{ route('contact') }}"><i class="fa fa-phone"></i> Hỗ trợ khách hàng</a></li>
                            <li><a href="{{ route('contact') }}"><i class="fa fa-envelope"></i> Liên hệ</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="social-icons pull-right">
                        <ul class="nav navbar-nav">
                            <li><a href="#" aria-label="Facebook"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#" aria-label="Twitter"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="header-middle">
        <div class="container">
            <div class="row">
                <div class="col-sm-4">
                    <div class="logo pull-left">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('frontend/images/home/logo.png') }}" alt="E-Shopper">
                        </a>
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="shop-menu pull-right">
                        <ul class="nav navbar-nav">
                            <li><a href="{{ route('admin.login') }}"><i class="fa fa-user"></i> Quản trị</a></li>
                            <li><a href="{{ route('product') }}"><i class="fa fa-star"></i> Sản phẩm</a></li>
                            <li><a href="{{ route('news') }}"><i class="fa fa-file-text"></i> Tin tức</a></li>
                            <li><a href="{{ route('contact') }}"><i class="fa fa-envelope"></i> Liên hệ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="header-bottom">
        <div class="container">
            <div class="row">
                <div class="col-sm-9">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#main-menu">
                            <span class="sr-only">Mở menu</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                    </div>
                    <div id="main-menu" class="mainmenu pull-left navbar-collapse collapse">
                        <ul class="nav navbar-nav">
                            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home', 'trang-chu') ? 'active' : '' }}">Trang chủ</a></li>
                            <li><a href="{{ route('product') }}" class="{{ request()->routeIs('product') ? 'active' : '' }}">Sản phẩm</a></li>
                            <li><a href="{{ route('news') }}" class="{{ request()->routeIs('news') ? 'active' : '' }}">Tin tức</a></li>
                            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Liên hệ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
