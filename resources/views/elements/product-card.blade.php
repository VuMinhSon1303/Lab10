<div class="col-sm-4">
    <div class="product-image-wrapper">
        <div class="single-products">
            <div class="productinfo text-center">
                <img src="{{ asset('frontend/images/home/' . $product['image']) }}" alt="{{ $product['name'] }}">
                <h2>{{ $product['price'] }}</h2>
                <p>{{ $product['name'] }}</p>
                <a href="{{ route('product') }}" class="btn btn-default add-to-cart">
                    <i class="fa fa-shopping-cart"></i>Xem sản phẩm
                </a>
            </div>
            <div class="product-overlay">
                <div class="overlay-content">
                    <h2>{{ $product['price'] }}</h2>
                    <p>{{ $product['name'] }}</p>
                    <a href="{{ route('product') }}" class="btn btn-default add-to-cart">
                        <i class="fa fa-shopping-cart"></i>Xem sản phẩm
                    </a>
                </div>
            </div>
            @if (!empty($product['badge']))
                <img src="{{ asset('frontend/images/home/' . $product['badge']) }}" class="new" alt="">
            @endif
        </div>
        <div class="choose">
            <ul class="nav nav-pills nav-justified">
                <li><a href="{{ route('product') }}"><i class="fa fa-plus-square"></i>Chi tiết</a></li>
                <li><a href="{{ route('product') }}"><i class="fa fa-plus-square"></i>Sản phẩm</a></li>
            </ul>
        </div>
    </div>
</div>
