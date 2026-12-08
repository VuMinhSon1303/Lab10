@extends('layout')

@section('title', 'Trang chủ | E-Shopper')

@section('content')
    @php
        $products = [
            ['image' => 'product1.jpg', 'name' => 'Easy Polo Black Edition', 'price' => '$56'],
            ['image' => 'product2.jpg', 'name' => 'Regular Fit Cotton Shirt', 'price' => '$56'],
            ['image' => 'product3.jpg', 'name' => 'Printed Summer Dress', 'price' => '$56'],
            ['image' => 'product4.jpg', 'name' => 'Sleeveless Top', 'price' => '$56', 'badge' => 'new.png'],
            ['image' => 'product5.jpg', 'name' => 'Short Sleeve T-Shirt', 'price' => '$56', 'badge' => 'sale.png'],
            ['image' => 'product6.jpg', 'name' => 'Cotton T-Shirt', 'price' => '$56'],
        ];
    @endphp

    <div class="features_items">
        <h2 class="title text-center">Sản phẩm nổi bật</h2>
        @foreach ($products as $product)
            @include('elements.product-card', ['product' => $product])
        @endforeach
    </div>

    <div class="category-tab">
        <div class="col-sm-12">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tshirt" data-toggle="tab">T-Shirt</a></li>
                <li><a href="#blazers" data-toggle="tab">Blazers</a></li>
                <li><a href="#sunglass" data-toggle="tab">Sunglass</a></li>
                <li><a href="#kids" data-toggle="tab">Kids</a></li>
                <li><a href="#poloshirt" data-toggle="tab">Polo shirt</a></li>
            </ul>
        </div>
        <div class="tab-content">
            @foreach (['tshirt', 'blazers', 'sunglass', 'kids', 'poloshirt'] as $index => $tab)
                <div class="tab-pane fade {{ $index === 0 ? 'active in' : '' }}" id="{{ $tab }}">
                    @foreach (array_slice($products, 0, 3) as $product)
                        @include('elements.product-card', ['product' => $product])
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <div class="recommended_items">
        <h2 class="title text-center">Sản phẩm đề xuất</h2>
        <div id="recommended-item-carousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="item active">
                    @foreach ([
                        ['image' => 'recommend1.jpg', 'name' => 'Sản phẩm đề xuất 1', 'price' => '$56'],
                        ['image' => 'recommend2.jpg', 'name' => 'Sản phẩm đề xuất 2', 'price' => '$56'],
                        ['image' => 'recommend3.jpg', 'name' => 'Sản phẩm đề xuất 3', 'price' => '$56'],
                    ] as $product)
                        @include('elements.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
            <a class="left recommended-item-control" href="#recommended-item-carousel" data-slide="prev" aria-label="Trước">
                <i class="fa fa-angle-left"></i>
            </a>
            <a class="right recommended-item-control" href="#recommended-item-carousel" data-slide="next" aria-label="Tiếp theo">
                <i class="fa fa-angle-right"></i>
            </a>
        </div>
    </div>
@endsection
