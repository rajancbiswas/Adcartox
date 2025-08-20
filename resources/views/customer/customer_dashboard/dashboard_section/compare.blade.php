@extends('customer.customer_dashboard.dashboard_main')
@section('customer-dashboard-content')
    <main>

        <!-- compare product view -->
        <div class="wish_product">
            <div class="product_section">
                @foreach ($compare as $row)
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
                                    $averageRatings = App\Models\Review::where('product_id', $row->id)->avg('rating');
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
                                href="{{ route('product.details', $row->slug) }}">{{ substr($row->name, 0, 50) }}...
                            </a>
                        </div>

                        @if ($row->discount_percentage > 0)
                            <div class="discount">
                                <p>OFF {{ $row->discount_percentage }}%</p>
                            </div>
                        @endif
                        <div class="wishcart">
                            <a id="{{ $row->product_id }}" data-bs-toggle="modal" data-bs-target="#example3Modal"
                                onclick="CompareProductView(this.id)"><i class="fa-solid fa-cart-shopping wishitem"></i></a>
                        </div>
                        <a href="{{ route('compare.remove', $row->id) }}"><i class="fa-solid fa-trash-can remove"></i></a>
                    </div>
                @endforeach
            </div>
        </div>
        <!-- End Product For You -->
        @include('customer.product.compare_quick_view')


    </main>
@endsection
