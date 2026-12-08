<footer id="footer">
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-sm-3">
                    <div class="companyinfo">
                        <h2><span>e</span>-shopper</h2>
                        <p>Website giới thiệu sản phẩm thời trang và phụ kiện.</p>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="row">
                        @foreach (['iframe1.png', 'iframe2.png', 'iframe3.png'] as $image)
                            <div class="col-sm-4">
                                <div class="video-gallery text-center">
                                    <a href="{{ route('product') }}">
                                        <div class="iframe-img">
                                            <img src="{{ asset('frontend/images/home/' . $image) }}" alt="Bộ sưu tập E-Shopper">
                                        </div>
                                    </a>
                                    <p>Bộ sưu tập mới</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="address">
                        <img src="{{ asset('frontend/images/home/map.png') }}" alt="Bản đồ">
                        <p>Liên hệ với chúng tôi để được hỗ trợ.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-widget">
        <div class="container">
            <div class="row">
                <div class="col-sm-3">
                    <div class="single-widget">
                        <h2>Dịch vụ</h2>
                        <ul class="nav nav-pills nav-stacked">
                            <li><a href="{{ route('contact') }}">Trợ giúp trực tuyến</a></li>
                            <li><a href="{{ route('contact') }}">Liên hệ</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="single-widget">
                        <h2>Mua sắm</h2>
                        <ul class="nav nav-pills nav-stacked">
                            <li><a href="{{ route('product') }}">Sản phẩm</a></li>
                            <li><a href="{{ route('news') }}">Tin tức</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="single-widget">
                        <h2>Thông tin</h2>
                        <ul class="nav nav-pills nav-stacked">
                            <li><a href="{{ route('home') }}">Trang chủ</a></li>
                            <li><a href="{{ route('contact') }}">Địa chỉ cửa hàng</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="single-widget">
                        <h2>Quản trị</h2>
                        <ul class="nav nav-pills nav-stacked">
                            <li><a href="{{ route('admin.login') }}">Đăng nhập quản trị</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <p class="pull-left">E-Shopper - Bài thực hành Laravel</p>
            </div>
        </div>
    </div>
</footer>
