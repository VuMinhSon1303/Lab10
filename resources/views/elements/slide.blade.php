<section id="slider">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div id="slider-carousel" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#slider-carousel" data-slide-to="0" class="active"></li>
                        <li data-target="#slider-carousel" data-slide-to="1"></li>
                        <li data-target="#slider-carousel" data-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner">
                        <div class="item active">
                            <div class="col-sm-6">
                                <h1><span>E</span>-SHOPPER</h1>
                                <h2>Phong cách dành cho bạn</h2>
                                <p>Khám phá bộ sưu tập thời trang mới nhất.</p>
                                <a href="{{ route('product') }}" class="btn btn-default get">Xem sản phẩm</a>
                            </div>
                            <div class="col-sm-6">
                                <img src="{{ asset('frontend/images/home/girl1.jpg') }}" class="girl img-responsive" alt="Bộ sưu tập E-Shopper">
                                <img src="{{ asset('frontend/images/home/pricing.png') }}" class="pricing" alt="Giá ưu đãi">
                            </div>
                        </div>
                        <div class="item">
                            <div class="col-sm-6">
                                <h1><span>E</span>-SHOPPER</h1>
                                <h2>Phong cách hiện đại</h2>
                                <p>Lựa chọn sản phẩm phù hợp cho mọi ngày.</p>
                                <a href="{{ route('product') }}" class="btn btn-default get">Mua sắm ngay</a>
                            </div>
                            <div class="col-sm-6">
                                <img src="{{ asset('frontend/images/home/girl2.jpg') }}" class="girl img-responsive" alt="Thời trang E-Shopper">
                                <img src="{{ asset('frontend/images/home/pricing.png') }}" class="pricing" alt="Giá ưu đãi">
                            </div>
                        </div>
                        <div class="item">
                            <div class="col-sm-6">
                                <h1><span>E</span>-SHOPPER</h1>
                                <h2>Bộ sưu tập nổi bật</h2>
                                <p>Cập nhật xu hướng với những sản phẩm mới.</p>
                                <a href="{{ route('product') }}" class="btn btn-default get">Khám phá</a>
                            </div>
                            <div class="col-sm-6">
                                <img src="{{ asset('frontend/images/home/girl3.jpg') }}" class="girl img-responsive" alt="Sản phẩm mới">
                                <img src="{{ asset('frontend/images/home/pricing.png') }}" class="pricing" alt="Giá ưu đãi">
                            </div>
                        </div>
                    </div>
                    <a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev" aria-label="Trước">
                        <i class="fa fa-angle-left"></i>
                    </a>
                    <a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next" aria-label="Tiếp theo">
                        <i class="fa fa-angle-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
