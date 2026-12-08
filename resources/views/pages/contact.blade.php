@extends('layout')

@section('title', 'Liên hệ | E-Shopper')

@section('content')
    <div class="contact-form">
        <h2 class="title text-center">Liên hệ với chúng tôi</h2>
        <div class="status alert alert-success" style="display: none"></div>
        <div class="row">
            <div class="col-sm-6">
                <h3>E-Shopper</h3>
                <p>Chúng tôi sẵn sàng hỗ trợ bạn về sản phẩm và dịch vụ.</p>
                <p><i class="fa fa-envelope"></i> info@eshopper.local</p>
                <p><i class="fa fa-phone"></i> Hỗ trợ khách hàng</p>
            </div>
            <div class="col-sm-6">
                <img class="img-responsive" src="{{ asset('frontend/images/home/map.png') }}" alt="Bản đồ liên hệ">
            </div>
        </div>
    </div>
@endsection
