@extends('layouts.customer')
@section('customer-content')

    <!-- Product Details -->

    <div class="product_viewer">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('customer.ecommerce') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    Product Details
                </li>
            </ol>
        </nav>

        <div class="view_section">
            <div class="product_view">
                @php
                    //multi images decode
                    $images = json_decode($product->images, true);

                    // Convert the JSON string to a PHP array
                    $colorsArray = json_decode($product->color, true);
                    $sizesArray = json_decode($product->size, true);

                    // Extract the values using array_column
                    $colorValues = array_column($colorsArray, 'value');
                    $sizesValues = array_column($sizesArray, 'value');
                @endphp
                <div class="xzoom-container">
                    <img src="{{ asset('public/backend/image/products/' . $product->thumbnail) }}" class="xzoom"
                        xoriginal="{{ asset('public/backend/image/products/' . $product->thumbnail) }}" />
                    <div class="xzoom-thumbs">
                        @isset($images)
                            @foreach ($images as $key => $image)
                                <a href="{{ asset('public/backend/image/products/' . $image) }}">
                                    <img class="xzoom-gallery" src="{{ asset('public/backend/image/products/' . $image) }}"
                                        xpreview="{{ asset('public/backend/image/products/' . $image) }}" />
                                </a>
                            @endforeach
                        @endisset

                    </div>
                </div>
            </div>
            <div class="product-info-delivery">

                <div class="product_info">


                    <div class="product_name">
                        <h1 id="dpname">{{ $product->name }}</h1>
                    </div>

                    <div class="product_catelog">
                        <p>Category: <span>{{ $product->category->category_name }} /
                                {{ $product->subcategory->subcategory_name }} /
                                {{ $product->childcategory->childcategory_name }}</span></p>
                    </div>
                    <div class="product_brand">
                        <p>Brands: <span>{{ $product->brand->brand_name }}</span></p>
                    </div>

                    <div class="rating_view">
                        @if ($review->count() > 0)
                            @for ($i = 1; $i <= $averageRating; $i++)
                                <span class="fa fa-star checked"></span>
                            @endfor
                            <a href="#" class="count-review">({{ $totalReviews }}
                                review{{ $totalReviews != 1 ? 's' : '' }})</a>
                        @else
                            <div class="zero_rating_view">
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <a href="#" class="zero_count-review">(0 Review)</a>
                            </div>
                        @endif
                    </div>


                    <div class="product_price">

                        @if ($product->discount_price == null)
                            <p class="price">
                                Price:<span>{{ $setting->currency }}{{ $product->selling_price }}</span>
                            </p>
                        @else
                            <p class="price">
                                Price: <del> {{ $setting->currency }}{{ $product->selling_price }}</del>
                                <span>{{ $setting->currency }}{{ $product->discount_price }}</span>
                                (-{{ $product->discount_percentage }}%)
                            </p>
                        @endif

                    </div>

                    @if ($product->stock_quantity < 1)
                        <div class="out_stock">
                            <h6><i class="fa-regular fa-square-check"></i> Out of Stock</h6>
                        </div>
                    @else
                        <div class="in_stock">
                            <h6><i class="fa-regular fa-square-check"></i> In Stock</h6>
                        </div>
                    @endif

                    <div class="buy_point">
                        <p>Point: <span>{{ $product->point_score }}</span></p>
                    </div>

                    @if (!empty($colorValues))
                        <div class="product_color">
                            <label for="product_label">Color: </label>

                            <select id="dcolor" class="form-control form_shadow form-select">

                                @foreach ($colorValues as $cv)
                                    <option value="{{ $cv }}">{{ $cv }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    @if (!empty($sizesValues))
                        <div class="product_size">
                            <label for="size_label">Size: </label>

                            <select id="dsize" class="form-control form_shadow form-select">
                                @foreach ($sizesValues as $sv)
                                    <option value="{{ $sv }}">{{ $sv }}</option>
                                @endforeach


                            </select>
                        </div>
                    @endif
                    <div class="count_quantity">
                        <h6>Quantity:</h6>
                        <div class="qty-container">
                            <button class="qty-btn-minus" type="button">
                                <i class="fa-solid fa-minus"></i>
                            </button>
                            <input type="text" name="qty" value="1" class="input-qty" id="dqty" />
                            <button class="qty-btn-plus" type="button">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="wish_compare">
                        <a id="{{ $product->id }}" onclick="addToWishList(this.id)" class="wishlist"><i
                                class="fa-solid fa-heart"></i> Wishlist</a>
                        <a id="{{ $product->id }}" onclick="addToCompare(this.id)" class="compare"><i
                                class="fa-solid fa-code-compare"></i> Compare</a>
                    </div>
                    <input type="hidden" id="dproduct_id" value="{{ $product->id }}">
                    <input type="hidden" id="vproduct_id" value="{{ $product->seller_id }}">

                    @if ($product->stock_quantity < 1)
                        <div class="product_cart">
                            <button type="submit" class="add_cart" disabled><i class="fa-solid fa-cart-plus"></i> Out of
                                Stock</button>
                        </div>
                    @else
                        @if (Auth::guard('customer')->user())
                            <div class="product_cart">
                                <button type="submit" class="add_cart" onclick="addToCartDetails()"><i
                                        class="fa-solid fa-cart-plus"></i> Add Cart</button>
                            </div>
                        @else
                            <div class="product_cart">
                                <a href="{{ route('customer_login_form') }}" class="add_cart"><i
                                        class="fa-solid fa-cart-plus"></i> Add Cart</a>
                            </div>
                        @endif
                    @endif

                    <div class="share_link">
                        <p>Share Via:</p>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                            target="_blank"><i class="fa-brands fa-facebook"></i></a>
                        <a href="https://www.linkedin.com/shareArticle?url={{ urlencode(request()->fullUrl()) }}"
                            target="_blank"><i class="fa-brands fa-linkedin"></i></a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($product->name) }}&url={{ urlencode(request()->fullUrl()) }}"
                            target="_blank"><i class="fa-brands fa-twitter"></i></a>
                        <a href="whatsapp://send?text={{ urlencode($product->name . ' - ' . request()->fullUrl()) }}"
                            target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="https://www.reddit.com/submit?url={{ urlencode(request()->fullUrl()) }}"
                            target="_blank"><i class="fa-brands fa-reddit"></i></a>
                        <a href="https://t.me/share/url?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($product->name) }}"
                            target="_blank"><i class="fa-brands fa-telegram"></i></a>
                    </div>


                </div>
                <div class="delivery_info">

                    <div class="delivery_date">
                        <p>Delivery Info:</p>
                    </div>
                    <div class="info_line">
                        <p class="t_info"><i class="fa-solid fa-clock"></i> {{ $product->shipping_day }} working days</p>
                        <p class="s_info"><i class="fa-solid fa-truck-fast"></i>
                            <span>{{ $setting->currency }}{{ $product->shipping_charge }}</span>
                            ({{ $setting->currency }}{{ $product->shipping_charge_two }} Outside Area)</p>

                        @if ($product->cash_on_delivery == 1)
                            <p>
                                <i class="fa-solid fa-wallet"></i> Cash on delivery
                            </p>
                    </div>
                    @endif

                    @if ($product->seller_id == null)
                        <div class="product-sellar-profile">
                            <h6>Sold By-</h6>
                            <div class="seller-dp">
                                <img src="{{ asset($setting->dashboard_logo) }}" alt="">
                                <a href="" class="seller-company">{{ $setting->ecommerce_name }}</a>
                            </div>
                        </div>
                    @else
                        <div class="product-sellar-profile">
                            <h6>Sold By-</h6>
                            <div class="seller-dp">
                                @if (file_exists($product->seller->shop_logo))
                                    <img src="{{ asset($product->seller->shop_logo) }}" alt="">
                                @else
                                    <img class="" src="{{ asset('public/customer/image/user_pic/profile.png') }}"
                                        alt="">
                                @endif

                                <a href="{{ route('seller.wise.product', $product->seller->id) }}"
                                    class="seller-company">{{ $product->seller->shop_name }}</a>
                                <div class="rating_seller">
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star"></span>
                                    <span class="fa fa-star"></span>
                                </div>
                                <p>{{ $product->seller->shop_address }}</p>

                            </div>
                        </div>
                    @endif


                </div>
            </div>
        </div>
    </div>
    <!-- End Product Details -->

    <div class="product_tab">
        <ul class="tabs">
            <li class="tab-link current" data-tab="tab-1">Description</li>
            <li class="tab-link" data-tab="tab-2">Video</li>
            <li class="tab-link" data-tab="tab-3">Review</li>
        </ul>

        <div id="tab-1" class="tab-content current">
            {!! $product->description !!}
        </div>

        @isset($product->embed_video)
            <div id="tab-2" class="tab-content">
                <iframe width="100%" height="500px" src="https://www.youtube.com/embed/{{ $product->embed_video }}"
                    title="YouTube video player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen></iframe>
            </div>
        @endisset


        <div id="tab-3" class="tab-content">
            <div class="rating-review-item">
                <div class="left-rating">
                    @if ($review->count() > 0)
                        <div class="star-rating">
                            <h3>{{ number_format($averageRating, 1) }}</h3>
                            <i class="fas fa-star"></i>
                            <span class="icon icon-rating-star"></span>
                        </div>
                        <div class="number-rating">
                            <span>{{ $totalRatings }} Ratings &</span>
                            <span>{{ $totalReviews }} Reviews</span>
                        </div>
                    @else
                        <div class="star-rating">
                            <h3>0</h3>
                            <i class="fas fa-star"></i>
                            <span class="icon icon-rating-star"></span>
                        </div>
                        <div class="number-rating">
                            <span>0 Ratings &</span>
                            <span>0 Reviews</span>
                        </div>
                    @endif
                </div>

                <div class="right-rating">
                    @if ($review->count() > 0)
                        <ul class="order-list">
                            @foreach (range(5, 1) as $rating)
                                <li>
                                    <div class="star-value">
                                        <h5>{{ $rating }}</h5>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" role="progressbar"
                                            style="width: {{ ($ratingDistribution[$rating] / $totalRatings) * 100 }}%"
                                            aria-valuenow="{{ ($ratingDistribution[$rating] / $totalRatings) * 100 }}"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="rating-hit">{{ $ratingDistribution[$rating] }}</div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <ul class="order-list">
                            <li>
                                <div class="star-value">
                                    <h5>5</h5>
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 0%"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="rating-hit">0</div>
                            </li>
                            <li>
                                <div class="star-value">
                                    <h5>4</h5>
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 0%"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="rating-hit">0</div>
                            </li>
                            <li>
                                <div class="star-value">
                                    <h5>3</h5>
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 0%"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="rating-hit">0</div>
                            </li>

                            <li>
                                <div class="star-value">
                                    <h5>2</h5>
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 0%"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="rating-hit">0</div>
                            </li>
                            <li>
                                <div class="star-value">
                                    <h5>1</h5>
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 0%"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="rating-hit">0</div>
                            </li>
                        </ul>
                    @endif
                </div>



                <div class="review_submit">
                    @auth('customer')
                        @if (Auth::guard('customer')->user())
                            @php
                                $avatar = Auth::guard('customer')->user()->avatar;
                                if (empty($avatar)) {
                                    $avatar = 'public/customer/image/user_pic/profile.png'; // Default image path
                                }
                            @endphp
                            <img src="{{ asset($avatar) }}" alt="" id="photo">
                        @endif
                    @else
                        <img src="{{ asset('public/customer/image/user_pic/profile.png') }}" id="photo" alt="">
                    @endauth

                    <div class="comment-box">
                        <h6>Add a review</h6>
                        <form action="{{ route('review.store') }}" method="post">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="rating">
                                <input type="radio" name="rating" value="5" id="5" /><label
                                    for="5">☆</label>
                                <input type="radio" name="rating" value="4" id="4" /><label
                                    for="4">☆</label>
                                <input type="radio" name="rating" value="3" id="3" /><label
                                    for="3">☆</label>
                                <input type="radio" name="rating" value="2" id="2" /><label
                                    for="2">☆</label>
                                <input type="radio" name="rating" value="1" id="1" /><label
                                    for="1">☆</label>
                            </div>

                            <div class="comment-area">
                                <textarea class="form-control form_shadow" name="review" placeholder="Write your product think?"></textarea>
                                @if (Auth::guard('customer')->user())
                                    <!-- <a class="submit_btn" type="submit">Submit</a> -->
                                    <button type="submit" class="submit_review_btn">Submit</button>
                                @else
                                    <a href="{{ route('customer_login_form') }}" class="submit_btn">Submit</a>
                                @endif
                                @error('rating')
                                    <p class="emsg">{{ $message }}</p>
                                @enderror
                                @error('review')
                                    <p class="emsg">{{ $message }}</p>
                                @enderror

                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="review_section">
                <h6>Customer Reviews ({{ $review->count() }})</h6>
                @foreach ($review as $rev)
                    <div class="customer_review">

                        @if ($customer = $rev->customer)
                            <!-- Check if the review has a customer -->
                            <img src="{{ asset($customer->avatar ?? 'public/customer/image/user_pic/profile.png') }}"
                                alt="">
                        @else
                            <img src="{{ asset('public/customer/image/user_pic/profile.png') }}" alt="">
                        @endif
                        <div class="name_review">
                            <div class="user-star">
                                <p class="user_name">{{ $rev->customer->name }}</p>
                                <div class="give_review">
                                    <div>
                                        @for ($i = 1; $i <= $rev->rating; $i++)
                                            <span class="fa fa-star checked"></span>
                                        @endfor
                                    </div>
                                </div>
                            </div>

                            <p class="user_comment">
                                {{ $rev->review }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Product Slider -->
    <div class="similar_product">
        <div class="title_link">
            <p>Similar Product</p>
            <a href="">View All</a>
        </div>
        <div class="product_sections">
            <div class="products_slider">
                <div class="swiper popularSwiper">
                    <div class="swiper-wrapper">

                        @foreach ($similar_product as $similar)
                            <div class="swiper-slide">
                                <div class="product_item">
                                    <a href="{{ route('product.details', $similar->slug) }}">
                                        <img src="{{ asset('public/backend/image/products/' . $similar->thumbnail) }}"
                                            alt="{{ $similar->name }}"
                                            onmouseover="this.src='{{ asset('public/backend/image/products/' . $similar->hover) }}'"
                                            onmouseout="this.src='{{ asset('public/backend/image/products/' . $similar->thumbnail) }}'"
                                            class="fluid-img" />
                                    </a>

                                    <div class="product_details">
                                        @if ($similar->discount_price == null)
                                            <p class="price">
                                                Price:<span>{{ $setting->currency }}{{ $similar->selling_price }}</span>
                                            </p>
                                        @else
                                            <p class="price">
                                                Price: <del> {{ $setting->currency }}{{ $similar->selling_price }}</del>
                                                <span>{{ $setting->currency }}{{ $similar->discount_price }}</span>
                                            </p>
                                        @endif
                                        <div class="review_point">
                                            <p class="review_start">
                                                @for ($i = 1; $i <= $averageRating; $i++)
                                                    <span class="fa fa-star checked"></span>
                                                @endfor
                                            </p>
                                            <p class="point">
                                                <i class="fa-solid fa-coins"></i><span>{{ $similar->point_score }}</span>
                                            </p>
                                        </div>
                                        <a class="product_name"
                                            href="{{ route('product.details', $similar->slug) }}">{{ substr($similar->name, 0, 50) }}...
                                        </a>
                                    </div>
                                    @if ($similar->discount_percentage > 0)
                                        <div class="discount">
                                            <p>OFF {{ $similar->discount_percentage }}%</p>
                                        </div>
                                    @endif

                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-pagination"></div>

                    <!-- Add Arrows -->
                    <!-- <div class="swiper-button-next"></div>
         <div class="swiper-button-prev"></div> -->
                </div>
            </div>
        </div>
    </div>

@endsection
