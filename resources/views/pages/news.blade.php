@extends('layout')

@section('title', 'Tin tức | E-Shopper')

@section('content')
    <div class="blog-post-area">
        <h2 class="title text-center">Tin tức mới nhất</h2>
        @foreach ([
            ['image' => 'blog-one.jpg', 'title' => 'Bộ sưu tập thời trang mới', 'date' => '02/12/2026'],
            ['image' => 'blog-two.jpg', 'title' => 'Gợi ý phong cách cho bạn', 'date' => '28/11/2026'],
            ['image' => 'blog-three.jpg', 'title' => 'Cập nhật xu hướng mùa này', 'date' => '20/11/2026'],
        ] as $article)
            <div class="single-blog-post">
                <h3>{{ $article['title'] }}</h3>
                <div class="post-meta">
                    <ul>
                        <li><i class="fa fa-calendar"></i> {{ $article['date'] }}</li>
                    </ul>
                </div>
                <a href="{{ route('news') }}">
                    <img src="{{ asset('frontend/images/blog/' . $article['image']) }}" alt="{{ $article['title'] }}">
                </a>
                <p>Khám phá thêm những sản phẩm và phong cách mới tại E-Shopper.</p>
                <a class="btn btn-primary" href="{{ route('product') }}">Xem sản phẩm</a>
            </div>
        @endforeach
    </div>
@endsection
