@extends('layouts.customer')
@section('customer-content')

    <!-- child product view -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('customer.ecommerce') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ $childwise->childcategory_name }}
            </li>
        </ol>
    </nav>
    <div class="all_product">
        <div class="found_shortby">
            <p><span>{{ count($child_products) }}</span> Products Found</p>
            <p>{{ $childwise->childcategory_name }}</p>
            <div class="shortby">
                <label for="service_category">Short By: </label>

                <select id="service_category" class="form-control form_shadow form-select">
                    <option selected>Newest</option>

                </select>
            </div>
        </div>

        <div class="leftside_product">
            @include('customer.all_view.childcategory_left_sidebar')



            @if ($child_products->count() >= 1)
                <div class="product_section">
                    @foreach ($child_products as $row)
                        <div class="product_item">
                            <a href="{{ route('product.details', $row->slug) }}">
                                <img src="{{ asset('public/backend/image/products/' . $row->thumbnail) }}" alt="matrix"
                                    onmouseover="this.src='{{ asset('public/backend/image/products/' . $row->hover) }}'"
                                    onmouseout="this.src='{{ asset('public/backend/image/products/' . $row->thumbnail) }}'"
                                    class="fluid-img" />
                            </a>
                            <div class="product_details">
                                @if ($row->discount_price == null)
                                    <p class="price">
                                        Price:<span>{{ $setting->currency }}{{ $row->selling_price }}</span>
                                    </p>
                                @else
                                    <p class="price">
                                        Price: <del> {{ $setting->currency }}{{ $row->selling_price }}</del>
                                        <span>{{ $setting->currency }}{{ $row->discount_price }}</span>
                                    </p>
                                @endif
                                <div class="review_point">
                                    @php
                                        $averageRatings = App\Models\Review::where('product_id', $row->id)->avg(
                                            'rating',
                                        );
                                    @endphp
                                    @if ($averageRatings > 0)
                                        <p class="review_start">
                                            @for ($i = 1; $i <= $averageRatings; $i++)
                                                <span class="fa fa-star checked"></span>
                                            @endfor
                                        </p>
                                    @else
                                        <p class="not_review_start">
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                            <span class="fa fa-star checked"></span>
                                        </p>
                                    @endif

                                    <p class="point">
                                        <i class="fa-solid fa-coins"></i><span>{{ $row->point_score }}</span>
                                    </p>
                                </div>
                                <a class="product_name"
                                    href="{{ route('product.details', $row->slug) }}">{{ substr($row->name, 0, 40) }}...
                                </a>
                            </div>
                            @if ($row->discount_percentage > 0)
                                <div class="discount">
                                    <p>OFF {{ $row->discount_percentage }}%</p>
                                </div>
                            @endif
                            <div class="wishcart">
                                <a id="{{ $row->id }}" onclick="addToWishList(this.id)"><i
                                        class="fa-regular fa-heart wishitem"></i></a>

                                <a id="{{ $row->id }}" onclick="addToCompare(this.id)"><i
                                        class="fa-solid fa-code-compare wishitem"></i></a>

                                <a aria-label="Quick view" class="quick_view" id="{{ $row->id }}"
                                    data-bs-toggle="modal" data-bs-target="#example2Modal" onclick="productView(this.id)"><i
                                        class="fa-solid fa-cart-shopping wishitem"></i></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="product_section">
                    <div class="empty_product">
                        <img src="{{ asset('public/backend/image/avatar/empty.jpg') }}" alt="">

                    </div>
                </div>
            @endif
        </div>

    </div>
    @include('customer.product.quick_view')

    <!-- End Product For You -->
@endsection
