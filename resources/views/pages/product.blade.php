@extends('layout')

@section('title', 'Sản phẩm | E-Shopper')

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
        <h2 class="title text-center">
            {{ isset($categoryName) ? 'Sản phẩm thuộc danh mục: ' . $categoryName : 'Danh sách sản phẩm' }}
        </h2>
        @foreach ($products as $product)
            @include('elements.product-card', ['product' => $product])
        @endforeach
    </div>
@endsection
