@extends('layouts.customer')
@section('customer-content')


    <!-- hero section -->
    <div class="hero_section">
        <div class="left_hero">
            <!-- left hero ads -->
            <div class="left_hero_ads">
                <a href="{{ $left_right_hero_ads->left_ads_link }}"><img
                        src="{{ asset($left_right_hero_ads->left_ads_image) }}"
                        alt="{{ $left_right_hero_ads->left_ads_name }}" /></a>
            </div>

            <!-- left hero slider -->
            <div class="left_hero_slider">
                <div class="swiper leftSwiper">
                    <div class="swiper-wrapper">
                        @foreach ($left_hero_slider as $row)
                            <div class="swiper-slide">

                                <a href="{{ $row->left_hero_link }}"><img class="img-fluid"
                                        src="{{ asset($row->left_hero_image) }}" alt="{{ $row->left_hero_name }}" /></a>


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
        <!-- main hero slider -->
        <div class="main_hero">
            <!-- Swiper -->
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @foreach ($main_hero as $row)
                        <div class="swiper-slide">
                            <a href="{{ $row->main_hero_link }}"><img class="img-fluid"
                                    src="{{ asset($row->main_hero_image) }}" alt="{{ $row->main_hero_name }}" /></a>
                        </div>
                    @endforeach

                </div>
                <div class="swiper-pagination"></div>
                <!-- Add Arrows -->
                <!-- <div class="swiper-button-next"></div>
              <div class="swiper-button-prev"></div> -->
            </div>
        </div>
        <!-- right hero ads -->
        <div class="right_hero">
            <div class="right_hero_ads">
                <a href="{{ $left_right_hero_ads->right_ads_link }}"><img
                        src="{{ asset($left_right_hero_ads->right_ads_image) }}"
                        alt="{{ $left_right_hero_ads->right_ads_name }}" /></a>
            </div>

            <!-- right hero slider -->
            <div class="right_hero_slider">
                <div class="swiper rightSwiper">
                    <div class="swiper-wrapper">
                        @foreach ($right_hero_slider as $row)
                            <div class="swiper-slide">

                                <a href="{{ $row->right_hero_link }}"><img class="img-fluid"
                                        src="{{ asset($row->right_hero_image) }}" alt="{{ $row->right_hero_name }}" /></a>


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

    <!-- End hero section -->
    <!-- scroll category -->
    <div class="scrollable-category">
        <div class="scrollable-tabs-container">
            <div class="left-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </div>

            <ul>
                <li>
                    <a href="{{ route('all.category') }}" class="active">
                        <img class="img-fluid" src="{{ asset('public/customer/image/category/category.png') }}"
                            alt="" />
                        <p>All</p>
                    </a>
                </li>
                @foreach ($category_scroll as $row)
                    <li>
                        <a href="{{ route('category.product.view', $row->category_slug) }}" class="active">
                            <img class="img-fluid" src="{{ asset($row->category_logo) }}" alt="" />
                            <p>{{ substr($row->category_name, 0, 16) }}.</p>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="right-arrow active">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </div>
        </div>
    </div>
    <!--end Category topic -->


    <!-- campaign  -->
    <div class="campaign">
        <div class="campaign_section">
            <!-- First Campaign -->
            <div class="campaign_item">
                @if ($campaign_one && now() >= $campaign_one->start_date && now() <= $campaign_one->end_date)
                    @if ($campaign_one->image)
                        <img id="campaignImage1" src="{{ asset($campaign_one->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus1">Campaign starts in</p>
                    <div id="countdown1">
                        <div id="days1">00</div>
                        :
                        <div id="hours1">00</div>
                        :
                        <div id="minutes1">00</div>
                        :
                        <div id="seconds1">00</div>
                    </div>
                @elseif($campaign_one && now() > $campaign_one->end_date && now() <= $campaign_one->end_date)
                    @if ($campaign_one->image)
                        <img id="campaignImage1" src="{{ asset($campaign_one->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus1">Campaign Live</p>
                    <a href="{{ route('campaign.one.product') }}">View Products</a>
                @else
                    @if ($campaign_one && $campaign_one->image)
                        <img id="campaignImage1" src="{{ asset($campaign_one->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus1">Live Ended</p>
                @endif
            </div>


            <!-- Second Campaign -->

            <div class="campaign_item">
                @if ($campaign_two && now() >= $campaign_two->start_date && now() <= $campaign_two->end_date)
                    @if ($campaign_two->image)
                        <img id="campaignImage2" src="{{ asset($campaign_two->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus2">Campaign starts in</p>
                    <div id="countdown2">
                        <div id="days2">00</div>
                        :
                        <div id="hours2">00</div>
                        :
                        <div id="minutes2">00</div>
                        :
                        <div id="seconds2">00</div>
                    </div>
                @elseif($campaign_two && now() > $campaign_two->end_date && now() <= $campaign_two->end_date)
                    @if ($campaign_two->image)
                        <img id="campaignImage2" src="{{ asset($campaign_two->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus2">Campaign Live</p>
                    <a href="{{ route('campaign.two.product') }}">View Products</a>
                @else
                    @if ($campaign_two && $campaign_two->image)
                        <img id="campaignImage2" src="{{ asset($campaign_two->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus2">Live Ended</p>
                @endif
            </div>

            <!-- Three Campaign -->

            <div class="campaign_item">
                @if ($campaign_three && now() >= $campaign_three->start_date && now() <= $campaign_three->end_date)
                    @if ($campaign_three->image)
                        <img id="campaignImage3" src="{{ asset($campaign_three->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus3">Campaign starts in</p>
                    <div id="countdown3">
                        <div id="days3">00</div>
                        :
                        <div id="hours3">00</div>
                        :
                        <div id="minutes3">00</div>
                        :
                        <div id="seconds3">00</div>
                    </div>
                @elseif($campaign_three && now() > $campaign_three->end_date && now() <= $campaign_three->end_date)
                    @if ($campaign_three->image)
                        <img id="campaignImage3" src="{{ asset($campaign_three->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus3">Campaign Live</p>
                    <a href="{{ route('campaign.three.product') }}">View Products</a>
                @else
                    @if ($campaign_three && $campaign_three->image)
                        <img id="campaignImage3" src="{{ asset($campaign_three->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus3">Live Ended</p>
                @endif
            </div>


            <!-- Four Campaign -->

            <div class="campaign_item">
                @if ($campaign_four && now() >= $campaign_four->start_date && now() <= $campaign_four->end_date)
                    @if ($campaign_four->image)
                        <img id="campaignImage4" src="{{ asset($campaign_four->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus4">Campaign starts in</p>
                    <div id="countdown4">
                        <div id="days4">00</div>
                        :
                        <div id="hours4">00</div>
                        :
                        <div id="minutes4">00</div>
                        :
                        <div id="seconds4">00</div>
                    </div>
                @elseif($campaign_four && now() > $campaign_four->end_date && now() <= $campaign_four->end_date)
                    @if ($campaign_four->image)
                        <img id="campaignImage4" src="{{ asset($campaign_four->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus4">Campaign Live</p>
                    <a href="{{ route('campaign.four.product') }}">View Products</a>
                @else
                    @if ($campaign_four && $campaign_four->image)
                        <img id="campaignImage4" src="{{ asset($campaign_four->image) }}" alt="" />
                    @endif
                    <p id="campaignStatus4">Live Ended</p>
                @endif
            </div>

        </div>
    </div>

    <!-- Product Slider -->
    <div class="popular_product">
        <div class="shop_link">
            <p>Shop Product</p>
            <a href="{{ route('shop.page') }}">View Shop</a>
        </div>
        <div class="product_sections">
            <div class="products_slider">
                <div class="swiper popularSwiper">
                    <div class="swiper-wrapper">

                        @foreach ($shop_product as $shop)
                            <div class="swiper-slide">
                                <div class="product_item">
                                    <a href="{{ route('product.details', $shop->slug) }}">
                                        <img src="{{ asset('public/backend/image/products/' . $shop->thumbnail) }}"
                                            alt="matrix"
                                            onmouseover="this.src='{{ asset('public/backend/image/products/' . $shop->hover) }}'"
                                            onmouseout="this.src='{{ asset('public/backend/image/products/' . $shop->thumbnail) }}'"
                                            class="fluid-img" />
                                    </a>

                                    <div class="product_details">
                                        @if ($shop->discount_price == null)
                                            <p class="price">
                                                Price:<span>{{ $setting->currency }}{{ $shop->selling_price }}</span>
                                            </p>
                                        @else
                                            <p class="price">
                                                Price: <del> {{ $setting->currency }}{{ $shop->selling_price }}</del>
                                                <span>{{ $setting->currency }}{{ $shop->discount_price }}</span>
                                            </p>
                                        @endif

                                        <div class="review_point">
                                            @php
                                                $averageRatings = App\Models\Review::where(
                                                    'product_id',
                                                    $shop->id,
                                                )->avg('rating');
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
                                                <i class="fa-solid fa-coins"></i><span>{{ $shop->point_score }}</span>
                                            </p>
                                        </div>
                                        <a class="product_name"
                                            href="{{ route('product.details', $shop->slug) }}">{{ substr($shop->name, 0, 40) }}...
                                        </a>
                                    </div>

                                    @if ($shop->discount_percentage > 0)
                                        <div class="discount">
                                            <p>OFF {{ $shop->discount_percentage }}%</p>
                                        </div>
                                    @endif
                                    <div class="wishcart">
                                        <a id="{{ $shop->id }}" onclick="addToWishList(this.id)"><i
                                                class="fa-regular fa-heart wishitem"></i></a>

                                        <a id="{{ $shop->id }}" onclick="addToCompare(this.id)"><i
                                                class="fa-solid fa-code-compare wishitem"></i></a>

                                        <a aria-label="Quick view" class="quick_view" id="{{ $shop->id }}"
                                            data-bs-toggle="modal" data-bs-target="#example2Modal"
                                            onclick="productView(this.id)"><i
                                                class="fa-solid fa-cart-shopping wishitem"></i></a>

                                    </div>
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
    <!-- End Product Slider -->

    <!-- Portrait Ads -->
    <div class="portrait">
        <div class="portrait_ads">
            @foreach ($portrait as $row)
                <a href="{{ $row->portrait_link }}"><img class="img-fluid" src="{{ asset($row->portrait_image) }}"
                        alt="{{ $row->portrait_name }}" /></a>
            @endforeach
        </div>
    </div>
    <!--End Portrait Ads -->

    <!-- Banner Ads -->
    <div class="banner_ads">
        <div class="banner_item">
            @foreach ($banner_ads as $row)
                <a href="{{ $row->ads_link }}"><img src="{{ asset($row->ads_image) }}"
                        alt="{{ $row->ads_name }}" /></a>
            @endforeach
        </div>
    </div>
    <!-- End Banner Ads -->

    <!-- Product Slider -->
    <div class="popular_product">
        <div class="title_link">
            <p>Popular Product</p>
            <a href="{{ route('popular.product.all') }}">View All</a>
        </div>
        <div class="product_sections">
            <div class="products_slider">
                <div class="swiper popularSwiper">
                    <div class="swiper-wrapper">

                        @foreach ($popular_product as $popular)
                            <div class="swiper-slide">
                                <div class="product_item">
                                    <a href="{{ route('product.details', $popular->slug) }}">
                                        <img src="{{ asset('public/backend/image/products/' . $popular->thumbnail) }}"
                                            alt="matrix"
                                            onmouseover="this.src='{{ asset('public/backend/image/products/' . $popular->hover) }}'"
                                            onmouseout="this.src='{{ asset('public/backend/image/products/' . $popular->thumbnail) }}'"
                                            class="fluid-img" />
                                    </a>

                                    <div class="product_details">
                                        @if ($popular->discount_price == null)
                                            <p class="price">
                                                Price:<span>{{ $setting->currency }}{{ $popular->selling_price }}</span>
                                            </p>
                                        @else
                                            <p class="price">
                                                Price: <del> {{ $setting->currency }}{{ $popular->selling_price }}</del>
                                                <span>{{ $setting->currency }}{{ $popular->discount_price }}</span>
                                            </p>
                                        @endif

                                        <div class="review_point">
                                            @php
                                                $averageRatings = App\Models\Review::where(
                                                    'product_id',
                                                    $popular->id,
                                                )->avg('rating');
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
                                                <i class="fa-solid fa-coins"></i><span>{{ $popular->point_score }}</span>
                                            </p>
                                        </div>
                                        <a class="product_name"
                                            href="{{ route('product.details', $popular->slug) }}">{{ substr($popular->name, 0, 50) }}...
                                        </a>
                                    </div>

                                    @if ($popular->discount_percentage > 0)
                                        <div class="discount">
                                            <p>OFF {{ $popular->discount_percentage }}%</p>
                                        </div>
                                    @endif
                                    <div class="wishcart">
                                        <a id="{{ $popular->id }}" onclick="addToWishList(this.id)"><i
                                                class="fa-regular fa-heart wishitem"></i></a>

                                        <a id="{{ $popular->id }}" onclick="addToCompare(this.id)"><i
                                                class="fa-solid fa-code-compare wishitem"></i></a>

                                        <a aria-label="Quick view" class="quick_view" id="{{ $popular->id }}"
                                            data-bs-toggle="modal" data-bs-target="#example2Modal"
                                            onclick="productView(this.id)"><i
                                                class="fa-solid fa-cart-shopping wishitem"></i></a>

                                    </div>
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
    <!-- End Product Slider -->

    <!-- Flash Sale -->

    @php
        $id = $flash_sale ? $flash_sale->id : null;

        if ($id) {
            $products_flash = DB::table('flash_sale_products')
                ->leftJoin('products', 'flash_sale_products.product_id', 'products.id')
                ->select('products.*', 'flash_sale_products.*')
                ->where('flash_sale_products.flash_id', $id)
                ->paginate(32);
        } else {
            $products_flash = collect(); // or set it to an empty array or any default value
        }
    @endphp


    <div class="flash_products" id="flash_products">
        <div class="title_link">
            <!-- <p>Flash Sale</p> -->

            <div id="countdown">
                <p
                    style="
							color: rgb(240, 38, 38);
							font-size: 16px;
							font-weight: 700;
							margin: 0 !important;
							line-height: 20px;
						">
                    Sale
                </p>
                <div id="days">00</div>
                :
                <div id="hours">00</div>
                :
                <div id="minutes">00</div>
                :
                <div id="seconds">00</div>
            </div>
            <a href="{{ $flash_sale ? route('flash.sale.product', ['id' => $flash_sale->id]) : '#' }}">View All</a>
        </div>

        <div class="product_sections">
            <div class="products_slider">
                <div class="swiper flashSwiper">
                    <div class="swiper-wrapper">

                        @foreach ($products_flash as $row)
                            <div class="swiper-slide">


                                <div class="product_item">
                                    <a href="">
                                        <img src="{{ asset('public/backend/image/products/' . $row->thumbnail) }}"
                                            alt="matrix"
                                            onmouseover="this.src='{{ asset('public/backend/image/products/' . $row->hover) }}'"
                                            onmouseout="this.src='{{ asset('public/backend/image/products/' . $row->thumbnail) }}'"
                                            class="fluid-img" />
                                    </a>
                                    <div class="product_details">
                                        <p class="price">Price: <span>{{ $setting->currency }}{{ $row->price }}</span>
                                            <del> {{ $setting->currency }}{{ $row->selling_price }}</del>
                                        </p>

                                        <a class="product_name" href="">{{ substr($row->name, 0, 50) }}...
                                        </a>
                                    </div>

                                    <div class="wishcart">

                                        <a aria-label="Quick view" class="quick_view" id="{{ $row->id }}"
                                            data-bs-toggle="modal" data-bs-target="#flashModal"
                                            onclick="flashproductView(this.id)"><i
                                                class="fa-solid fa-cart-shopping wishitem"></i></a>
                                    </div>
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
    <!-- End Flash Sale -->







    @if (count($seller_product) > 0)
        <!-- Seller Product -->
        <div class="products">
            <div class="title_link">
                <p>Seller Product</p>
                <a href="{{ route('sellers.product.all') }}">View All</a>
            </div>
            <div class="product_sections">
                <div class="products_slider">
                    <div class="swiper productSwiper">
                        <div class="swiper-wrapper">
                            @foreach ($seller_product as $seller)
                                <div class="swiper-slide">
                                    <div class="product_item">
                                        <a href="{{ route('product.details', $seller->slug) }}">
                                            <img src="{{ asset('public/backend/image/products/' . $seller->thumbnail) }}"
                                                alt="matrix"
                                                onmouseover="this.src='{{ asset('public/backend/image/products/' . $seller->hover) }}'"
                                                onmouseout="this.src='{{ asset('public/backend/image/products/' . $seller->thumbnail) }}'"
                                                class="fluid-img" />
                                        </a>

                                        <div class="product_details">
                                            @if ($seller->discount_price == null)
                                                <p class="price">
                                                    Price:<span>{{ $setting->currency }}{{ $seller->selling_price }}</span>
                                                </p>
                                            @else
                                                <p class="price">
                                                    Price: <del>
                                                        {{ $setting->currency }}{{ $seller->selling_price }}</del>
                                                    <span>{{ $setting->currency }}{{ $seller->discount_price }}</span>
                                                </p>
                                            @endif

                                            <div class="review_point">
                                                @php
                                                    $averageRatings = App\Models\Review::where(
                                                        'product_id',
                                                        $seller->id,
                                                    )->avg('rating');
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
                                                    <i
                                                        class="fa-solid fa-coins"></i><span>{{ $seller->point_score }}</span>
                                                </p>
                                            </div>
                                            <a class="product_name"
                                                href="{{ route('product.details', $seller->slug) }}">{{ substr($seller->name, 0, 50) }}...
                                            </a>
                                            <a class="seller-item"
                                                href="{{ route('seller.wise.product', $seller->seller->id) }}">By:<span
                                                    class="product_seller">{{ substr($seller->seller->shop_name, 0, 20) }}</span>
                                            </a>
                                        </div>


                                        @if ($seller->discount_percentage > 0)
                                            <div class="discount">
                                                <p>OFF {{ $seller->discount_percentage }}%</p>
                                            </div>
                                        @endif



                                        <div class="wishcart">
                                            <a id="{{ $seller->id }}" onclick="selleraddToWishList(this.id)"><i
                                                    class="fa-regular fa-heart wishitem"></i></a>

                                            <a id="{{ $seller->id }}" onclick="selleraddToCompare(this.id)"><i
                                                    class="fa-solid fa-code-compare wishitem"></i></a>

                                            <a aria-label="Quick view" class="quick_view" id="{{ $seller->id }}"
                                                data-bs-toggle="modal" data-bs-target="#sellerModal"
                                                onclick="sellerproductView(this.id)"><i
                                                    class="fa-solid fa-cart-shopping wishitem"></i></a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination"></div>

                    </div>
                </div>
            </div>
        </div>
        <!-- End Sellers  -->
    @endif



    <!-- Featured Product -->
    <div class="products">
        <div class="title_link">
            <p>Featured Product</p>
            <a href="{{ route('featured.product.all') }}">View All</a>
        </div>
        <div class="product_sections">
            <div class="products_slider">
                <div class="swiper productSwiper">
                    <div class="swiper-wrapper">
                        @foreach ($features_sale as $features)
                            <div class="swiper-slide">
                                <div class="product_item">
                                    <a href="{{ route('product.details', $features->slug) }}">
                                        <img src="{{ asset('public/backend/image/products/' . $features->thumbnail) }}"
                                            alt="matrix"
                                            onmouseover="this.src='{{ asset('public/backend/image/products/' . $features->hover) }}'"
                                            onmouseout="this.src='{{ asset('public/backend/image/products/' . $features->thumbnail) }}'"
                                            class="fluid-img" />
                                    </a>

                                    <div class="product_details">
                                        @if ($features->discount_price == null)
                                            <p class="price">
                                                Price:<span>{{ $setting->currency }}{{ $features->selling_price }}</span>
                                            </p>
                                        @else
                                            <p class="price">
                                                Price: <del>
                                                    {{ $setting->currency }}{{ $features->selling_price }}</del>
                                                <span>{{ $setting->currency }}{{ $features->discount_price }}</span>
                                            </p>
                                        @endif

                                        <div class="review_point">
                                            @php
                                                $averageRatings = App\Models\Review::where(
                                                    'product_id',
                                                    $features->id,
                                                )->avg('rating');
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
                                                <i
                                                    class="fa-solid fa-coins"></i><span>{{ $features->point_score }}</span>
                                            </p>
                                        </div>
                                        <a class="product_name"
                                            href="{{ route('product.details', $features->slug) }}">{{ substr($features->name, 0, 50) }}...
                                        </a>
                                    </div>

                                    @if ($features->discount_percentage > 0)
                                        <div class="discount">
                                            <p>OFF {{ $features->discount_percentage }}%</p>
                                        </div>
                                    @endif
                                    <div class="wishcart">
                                        <a id="{{ $features->id }}" onclick="addToWishList(this.id)"><i
                                                class="fa-regular fa-heart wishitem"></i></a>

                                        <a id="{{ $features->id }}" onclick="addToCompare(this.id)"><i
                                                class="fa-solid fa-code-compare wishitem"></i></a>

                                        <a aria-label="Quick view" class="quick_view" id="{{ $features->id }}"
                                            data-bs-toggle="modal" data-bs-target="#example2Modal"
                                            onclick="productView(this.id)"><i
                                                class="fa-solid fa-cart-shopping wishitem"></i></a>
                                    </div>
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
    <!-- End Mens Fashion -->

    <!-- Category Home Page Show -->

    @foreach ($home_category as $row)
        @php
            $cat_products = DB::table('products')
                ->where('category_id', $row->id)
                ->orderBy('id', 'DESC')
                ->limit(24)
                ->get();
        @endphp
        <div class="products">
            <div class="title_link">
                <p>{{ $row->category_name }}</p>
                <a href="{{ route('category.product.view', $row->category_slug) }}">View All</a>
            </div>
            <div class="product_sections">
                <div class="products_slider">
                    <div class="swiper productSwiper">
                        <div class="swiper-wrapper">
                            @foreach ($cat_products as $row)
                                <div class="swiper-slide">
                                    <div class="product_item">
                                        <a href="{{ route('product.details', $row->slug) }}">
                                            <img src="{{ asset('public/backend/image/products/' . $row->thumbnail) }}"
                                                alt="matrix"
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
                                                    $averageRatings = App\Models\Review::where(
                                                        'product_id',
                                                        $row->id,
                                                    )->avg('rating');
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
                                                data-bs-toggle="modal" data-bs-target="#example2Modal"
                                                onclick="productView(this.id)"><i
                                                    class="fa-solid fa-cart-shopping wishitem"></i></a>
                                        </div>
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
    @endforeach
    <!--End Category Home Page Show -->





    <!-- Product For You -->
    <div class="random_product">
        <div class="title_link">
            <p>Product For You</p>
            <a href="{{ route('random.product.all') }}">View All</a>
        </div>
        <div class="product_section">

            @foreach ($random_product as $random)
                <div class="product_item">
                    <a href="{{ route('product.details', $random->slug) }}">
                        <img src="{{ asset('public/backend/image/products/' . $random->thumbnail) }}" alt="matrix"
                            onmouseover="this.src='{{ asset('public/backend/image/products/' . $random->hover) }}'"
                            onmouseout="this.src='{{ asset('public/backend/image/products/' . $random->thumbnail) }}'"
                            class="fluid-img" />
                    </a>
                    <div class="product_details">
                        @if ($random->discount_price == null)
                            <p class="price">
                                Price:<span>{{ $setting->currency }}{{ $random->selling_price }}</span>
                            </p>
                        @else
                            <p class="price">
                                Price: <del> {{ $setting->currency }}{{ $random->selling_price }}</del>
                                <span>{{ $setting->currency }}{{ $random->discount_price }}</span>
                            </p>
                        @endif
                        <div class="review_point">
                            @php
                                $averageRatings = App\Models\Review::where('product_id', $random->id)->avg('rating');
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
                                <i class="fa-solid fa-coins"></i><span>{{ $random->point_score }}</span>
                            </p>
                        </div>
                        <a class="product_name"
                            href="{{ route('product.details', $random->slug) }}">{{ substr($random->name, 0, 50) }}...
                        </a>
                    </div>
                    @if ($random->discount_percentage > 0)
                        <div class="discount">
                            <p>OFF {{ $random->discount_percentage }}%</p>
                        </div>
                    @endif
                    <div class="wishcart">
                        <a id="{{ $random->id }}" onclick="addToWishList(this.id)"><i
                                class="fa-regular fa-heart wishitem"></i></a>

                        <a id="{{ $random->id }}" onclick="addToCompare(this.id)"><i
                                class="fa-solid fa-code-compare wishitem"></i></a>

                        <a aria-label="Quick view" class="quick_view" id="{{ $random->id }}" data-bs-toggle="modal"
                            data-bs-target="#example2Modal" onclick="productView(this.id)"><i
                                class="fa-solid fa-cart-shopping wishitem"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- End Product For You -->


    <!-- Seller Profile -->

    @if (count($seller_product) > 0)
        <!-- Seller Product -->
        <div class="seller">
            <div class="title_link">
                <p>Seller</p>
                <a href="{{ route('all.seller.view') }}">View All</a>
            </div>
            <div class="product_sections">
                <div class="products_slider">
                    <div class="swiper sellerSwiper">
                        <div class="swiper-wrapper">

                            @foreach ($sellers as $seller)
                                <div class="swiper-slide">
                                    <div class="product_item">
                                        <a href="{{ route('seller.wise.product', $seller->seller->id) }}">

                                            @if (!empty($seller->seller->shop_logo))
                                                <img src="{{ asset($seller->seller->shop_logo) }}" alt="matrix" />
                                            @else
                                                <img src="{{ asset('public/customer/image/seller/profile.png') }}"
                                                    alt="matrixaio" />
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

                                </div>
                            @endforeach


                        </div>
                        <div class="swiper-pagination"></div>

                    </div>
                </div>
            </div>
        </div>
        <!-- End Sellers  -->
    @endif
    <!-- Seller Profile -->









    <!-- Brand  -->

    <div class="brands">
        <div class="title_link">
            <p>Brands</p>
            <a href="{{ route('brand.all') }}">View All</a>
        </div>
        <div class="brands_item">
            @foreach ($brands as $brand)
                <a href="{{ route('brand.product.view', $brand->brand_slug) }}"><img class="img-fluid"
                        src="{{ asset($brand->brand_logo) }}" alt="{{ $brand->brand_name }}" /></a>
            @endforeach
        </div>
    </div>
    <!--End brand  -->

    @include('customer.product.quick_view')
    @include('customer.flash_sale.flash_product_view')
    @include('customer.product.seller_product_view')


    <script>
        // Campaign One
        @if ($campaign_one && now() >= $campaign_one->start_date && now() <= $campaign_one->end_date)
            var countdownEndTime1 = new Date("{{ $campaign_one->end_date }}").getTime();

            var x = setInterval(function() {
                var now1 = new Date().getTime();
                var timeDiff1 = countdownEndTime1 - now1;

                var days1 = Math.floor(timeDiff1 / (1000 * 60 * 60 * 24));
                var hours1 = Math.floor((timeDiff1 % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes1 = Math.floor((timeDiff1 % (1000 * 60 * 60)) / (1000 * 60));
                var seconds1 = Math.floor((timeDiff1 % (1000 * 60)) / 1000);

                document.getElementById("days1").innerHTML = days1 + "d";
                document.getElementById("hours1").innerHTML = hours1 + "h";
                document.getElementById("minutes1").innerHTML = minutes1 + "m";
                document.getElementById("seconds1").innerHTML = seconds1 + "s";

                if (timeDiff1 <= 0) {
                    clearInterval(x);
                    document.getElementById("countdown1").innerHTML =
                        "<a href='{{ route('campaign.one.product', ['id' => $campaign_one->id]) }}'>Live Products</a>";
                    document.getElementById("campaignImage1").src =
                        "{{ asset('public/customer/image/campaign/live-now.png') }}";
                    document.getElementById("campaignStatus1").innerHTML = "Campaign Live";
                }
            }, 1000);
        @endif
    </script>

    <script>
        // Campaign Two
        @if ($campaign_two && now() >= $campaign_two->start_date && now() <= $campaign_two->end_date)

            var countdownEndTime2 = new Date("{{ $campaign_two->end_date }}").getTime();

            var y = setInterval(function() {
                var now2 = new Date().getTime();
                var timeDiff2 = countdownEndTime2 - now2;

                var days2 = Math.floor(timeDiff2 / (1000 * 60 * 60 * 24));
                var hours2 = Math.floor((timeDiff2 % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes2 = Math.floor((timeDiff2 % (1000 * 60 * 60)) / (1000 * 60));
                var seconds2 = Math.floor((timeDiff2 % (1000 * 60)) / 1000);

                document.getElementById("days2").innerHTML = days2 + "d";
                document.getElementById("hours2").innerHTML = hours2 + "h";
                document.getElementById("minutes2").innerHTML = minutes2 + "m";
                document.getElementById("seconds2").innerHTML = seconds2 + "s";

                if (timeDiff2 <= 0) {
                    clearInterval(y);
                    document.getElementById("countdown2").innerHTML =
                        "<a href='{{ route('campaign.two.product', ['id' => $campaign_two->id]) }}'>Live Products</a>";
                    document.getElementById("campaignImage2").src =
                        "{{ asset('public/customer/image/campaign/live-now.png') }}";
                    document.getElementById("campaignStatus2").innerHTML = "Campaign Live";
                }
            }, 1000);
        @endif
    </script>


    <script>
        // Campaign Three
        @if ($campaign_three && now() >= $campaign_three->start_date && now() <= $campaign_three->end_date)

            var countdownEndTime3 = new Date("{{ $campaign_three->end_date }}").getTime();

            var z = setInterval(function() {
                var now3 = new Date().getTime();
                var timeDiff3 = countdownEndTime3 - now3;

                var days3 = Math.floor(timeDiff3 / (1000 * 60 * 60 * 24));
                var hours3 = Math.floor((timeDiff3 % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes3 = Math.floor((timeDiff3 % (1000 * 60 * 60)) / (1000 * 60));
                var seconds3 = Math.floor((timeDiff3 % (1000 * 60)) / 1000);

                document.getElementById("days3").innerHTML = days3 + "d";
                document.getElementById("hours3").innerHTML = hours3 + "h";
                document.getElementById("minutes3").innerHTML = minutes3 + "m";
                document.getElementById("seconds3").innerHTML = seconds3 + "s";

                if (timeDiff3 <= 0) {
                    clearInterval(z);
                    document.getElementById("countdown3").innerHTML =
                        "<a href='{{ route('campaign.three.product', ['id' => $campaign_three->id]) }}'>Live Products</a>";
                    document.getElementById("campaignImage3").src =
                        "{{ asset('public/customer/image/campaign/live-now.png') }}";
                    document.getElementById("campaignStatus3").innerHTML = "Campaign Live";
                }
            }, 1000);
        @endif
    </script>

    <script>
        // Campaign Four
        @if ($campaign_four && now() >= $campaign_four->start_date && now() <= $campaign_four->end_date)

            var countdownEndTime4 = new Date("{{ $campaign_four->end_date }}").getTime();

            var w = setInterval(function() {
                var now4 = new Date().getTime();
                var timeDiff4 = countdownEndTime4 - now4;

                var days4 = Math.floor(timeDiff4 / (1000 * 60 * 60 * 24));
                var hours4 = Math.floor((timeDiff4 % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes4 = Math.floor((timeDiff4 % (1000 * 60 * 60)) / (1000 * 60));
                var seconds4 = Math.floor((timeDiff4 % (1000 * 60)) / 1000);

                document.getElementById("days4").innerHTML = days4 + "d";
                document.getElementById("hours4").innerHTML = hours4 + "h";
                document.getElementById("minutes4").innerHTML = minutes4 + "m";
                document.getElementById("seconds4").innerHTML = seconds4 + "s";

                if (timeDiff4 <= 0) {
                    clearInterval(w);
                    document.getElementById("countdown4").innerHTML =
                        "<a href='{{ route('campaign.four.product', ['id' => $campaign_four->id]) }}'>Live Products</a>";
                    document.getElementById("campaignImage4").src =
                        "{{ asset('public/customer/image/campaign/live-now.png') }}";
                    document.getElementById("campaignStatus4").innerHTML = "Campaign Live";
                }
            }, 1000);
        @endif
    </script>


    <script>
        // flash sale
        @if ($flash_sale)
            var flashSaleStartDate = new Date("{{ $flash_sale->start_date }}").getTime();
            var flashSaleEndDate = new Date("{{ $flash_sale->end_date }}").getTime();

            function updateCountdown() {
                var now = new Date().getTime();

                if (now >= flashSaleStartDate && now <= flashSaleEndDate) {
                    var timeDiff = flashSaleEndDate - now;

                    var days = Math.floor(timeDiff / (1000 * 60 * 60 * 24));
                    var hours = Math.floor((timeDiff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    var minutes = Math.floor((timeDiff % (1000 * 60 * 60)) / (1000 * 60));
                    var seconds = Math.floor((timeDiff % (1000 * 60)) / 1000);

                    document.getElementById("days").innerHTML = days + "d";
                    document.getElementById("hours").innerHTML = hours + "h";
                    document.getElementById("minutes").innerHTML = minutes + "m";
                    document.getElementById("seconds").innerHTML = seconds + "s";
                } else {
                    document.getElementById("flash_products").style.display = "none";
                }
            }

            updateCountdown();

            var countdownInterval = setInterval(updateCountdown, 1000);
        @endif
    </script>



@endsection
