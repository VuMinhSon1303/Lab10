<div class="left-sidebar">
    <h2>Danh mục</h2>
    <div class="panel-group category-products" id="accordian">
        @forelse ($category as $cate)
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a href="{{ route('category-product.show', ['slug' => $cate->slug_category_product]) }}">
                            {{ $cate->category_product_name }}
                        </a>
                    </h4>
                </div>
            </div>
        @empty
            <p>Chưa có danh mục sản phẩm.</p>
        @endforelse
    </div>

    <div class="brands_products">
        <h2>Thương hiệu</h2>
        <div class="brands-name">
            <ul class="nav nav-pills nav-stacked">
                @forelse ($brands as $brand)
                    <li><a href="{{ route('product') }}">{{ $brand->brand_name }}</a></li>
                @empty
                    <li><span>Chưa có thương hiệu sản phẩm.</span></li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="price-range">
        <h2>Khoảng giá</h2>
        <div class="well text-center">
            <input type="text" class="span2" data-slider-min="0" data-slider-max="600" data-slider-step="5" data-slider-value="[250,450]" id="sl2">
            <br>
            <b class="pull-left">$ 0</b>
            <b class="pull-right">$ 600</b>
        </div>
    </div>

    <div class="shipping text-center">
        <img src="{{ asset('frontend/images/home/shipping.jpg') }}" alt="Ưu đãi giao hàng">
    </div>
</div>
