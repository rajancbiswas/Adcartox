@extends('layouts.customer')
@section('customer-content')
    <!-- all seller -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('customer.ecommerce') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                All Seller
            </li>
        </ol>
    </nav>
    <div class="all_seller">
        <div class="title">
            <h6>All Seller</h6>
        </div>
        <div class="product_sections">

            @foreach ($sellers as $seller)
                <div class="product_item">
                    <a href="{{ route('seller.wise.product', $seller->seller->id) }}">
                        @if (!empty($seller->seller->shop_logo))
                            <img src="{{ asset($seller->seller->shop_logo) }}" alt="matrix" />
                        @else
                            <img src="{{ asset('public/customer/image/seller/profile.png') }}" alt="matrixaio" />
                        @endif
                    </a>

                    <div class="review_point">

                        <p class="review_start">
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                            <span class="fa fa-star checked"></span>
                        </p>


                    </div>
                    <a class="product_name"
                        href="{{ route('seller.wise.product', $seller->seller->id) }}">{{ $seller->seller->shop_name }}
                    </a>

                </div>
            @endforeach

        </div>
    </div>
@endsection
