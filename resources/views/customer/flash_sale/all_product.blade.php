@extends('layouts.customer')
@section('customer-content')
    <!-- flash sale prodcut list -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('customer.ecommerce') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                Flash Sale Product
            </li>
        </ol>
    </nav>
    <div class="all_product">
        <div class="found_shortby">
            <p><span>{{ count($products_flash) }}</span> Products Found</p>
            <div class="shortby">
                <label for="service_category">Short By: </label>

                <select id="service_category" class="form-control form_shadow form-select">
                    <option selected>Newest</option>

                </select>
            </div>
        </div>

        <div class="leftside_product">
            @include('customer.all_view.category_left_sidebar')
            <div class="product_section">

                @foreach ($products_flash as $row)
                    <div class="product_item">
                        <a href="">
                            <img src="{{ asset('public/backend/image/products/' . $row->thumbnail) }}" alt="matrix"
                                onmouseover="this.src='{{ asset('public/backend/image/products/' . $row->hover) }}'"
                                onmouseout="this.src='{{ asset('public/backend/image/products/' . $row->thumbnail) }}'"
                                class="fluid-img" />
                        </a>
                        <div class="product_details">
                            <p class="price">Price: <span>{{ $setting->currency }}{{ $row->price }}</span> <del>
                                    {{ $setting->currency }}{{ $row->selling_price }}</del></p>

                            <a class="product_name" href="">{{ substr($row->name, 0, 40) }}...
                            </a>
                        </div>

                        <div class="wishcart">
                            <a aria-label="Quick view" class="quick_view" id="{{ $row->id }}" data-bs-toggle="modal"
                                data-bs-target="#flashModal" onclick="flashproductView(this.id)"><i
                                    class="fa-solid fa-cart-shopping wishitem"></i></a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- End Product For You -->
    @include('customer.flash_sale.flash_product_view')
@endsection
