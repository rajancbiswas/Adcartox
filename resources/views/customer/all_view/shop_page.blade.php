@extends('layouts.customer')
@section('customer-content')
    <!-- filter product -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                Shop Products
            </li>
        </ol>
    </nav>
    <div class="all_product">
        <div class="found_shortby">
            <p><span>{{ count($productx) }}</span> Products Found</p>
            <div class="shortby">
                <label for="service_category">Short By: </label>
                <form action="{{ route('shop.page') }}" method="GET">
                    <select id="service_category" name="sort_by" class="form-control form_shadow form-select"
                        onchange="this.form.submit()">
                        <option value="newest" {{ request('sort_by') == 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="old" {{ request('sort_by') == 'old' ? 'selected' : '' }}>Old</option>
                        <option value="most_rating" {{ request('sort_by') == 'most_rating' ? 'selected' : '' }}>Most Rating
                        </option>
                        <option value="lowest_rating" {{ request('sort_by') == 'lowest_rating' ? 'selected' : '' }}>Lowest
                            Rating</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="leftside_product">
            <div class="left_sidebar  pricing-range ">

                <form method="post" action="{{ route('shop.filter') }}">
                    @csrf


                    <div class="price_ranger">
                        <p>Price Range :</p>
                        <div class="price-input" id="slider-range">
                            <div class="field">
                                <span>Min</span>
                                <input type="number" class="input-min" name="min_price" value="2500" />
                            </div>
                            <div class="separator">-</div>
                            <div class="field">
                                <span>Max</span>
                                <input type="number" class="input-max" name="max_price" value="7500" />
                            </div>
                        </div>
                        <div class="slider">
                            <div class="progress"></div>
                        </div>
                        <div class="range-input">
                            <input type="range" class="range-min range_slider" min="0" max="10000"
                                value="2500" step="100" id="input_left" name="min_price" />
                            <input type="range" class="range-max range_slider" min="0" max="10000"
                                value="7500" step="100" id="input_right" name="max_price" />
                        </div>
                        <button type="submit" class="btn-price-range">Filter Price</button>

                    </div>



                    <div class="sidebar_category">
                        <nav class="sidebar">
                            <ul class="nav flex-column" id="nav_accordion">
                                <li class="nav-item has-submenu">
                                    <a class="nav-link" href="#">
                                        Category
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </a>
                                    <ul class="submenu">

                                        @if (!empty($_GET['category']))
                                            @php
                                                $filterCat = explode(',', $_GET['category']);
                                            @endphp
                                        @endif

                                        @foreach ($categoriesx as $category)
                                            @php
                                                $product = App\Models\Product::where(
                                                    'category_id',
                                                    $category->id,
                                                )->get();

                                            @endphp

                                            <li class="child">
                                                <div class="checkxbox">
                                                    <input class="form-check-input" type="checkbox" name="category[]"
                                                        id="exampleCheckbox{{ $category->id }}"
                                                        value="{{ $category->category_slug }}"
                                                        @if (!empty($filterCat) && in_array($category->category_slug, $filterCat)) checked @endif
                                                        onchange="this.form.submit()" />
                                                    <label class="form-check-label"
                                                        for="exampleCheckbox{{ $category->id }}"><span>{{ substr($category->category_name, 0, 14) }}
                                                            ({{ count($product) }})
                                                        </span></label>
                                                </div>
                                            </li>
                                        @endforeach

                                    </ul>
                                </li>
                                <li class="nav-item has-submenu">
                                    <a class="nav-link" href="#">
                                        Brands
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </a>
                                    <ul class="submenu">

                                        @if (!empty($_GET['brand']))
                                            @php
                                                $filterBrand = explode(',', $_GET['brand']);
                                            @endphp
                                        @endif


                                        @foreach ($brandx as $brand)
                                            <li class="child">
                                                <div class="checkxbox">
                                                    <input class="form-check-input" type="checkbox" name="brand[]"
                                                        id="exampleBrand{{ $brand->id }}"
                                                        value="{{ $brand->brand_slug }}"
                                                        @if (!empty($filterBrand) && in_array($brand->brand_slug, $filterBrand)) checked @endif
                                                        onchange="this.form.submit()" />
                                                    <label class="form-check-label"
                                                        for="exampleBrand{{ $brand->id }}"><span>{{ $brand->brand_name }}
                                                        </span></label>

                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li class="nav-item has-submenu">
                                    <a class="nav-link" href="#">
                                        Size
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </a>
                                    <ul class="submenu">

                                        @if (!empty($_GET['size']))
                                            @php
                                                $filterSize = explode(',', $_GET['size']);
                                            @endphp
                                        @endif

                                        <li class="child">
                                            <div class="checkxbox">
                                                <input class="form-check-input" type="checkbox" name="size[]"
                                                    id="exampleSizeS" value="S"
                                                    @if (!empty($filterSize) && in_array('S', $filterSize)) checked @endif
                                                    onchange="this.form.submit()" />
                                                <label class="form-check-label" for="exampleSizeS"><span>S</span></label>
                                            </div>
                                        </li>

                                        <!-- Add similar code for other sizes (M, L, XL, XXL, etc.) -->
                                        <!-- Example for 'M' -->
                                        <li class="child">
                                            <div class="checkxbox">
                                                <input class="form-check-input" type="checkbox" name="size[]"
                                                    id="exampleSizeM" value="M"
                                                    @if (!empty($filterSize) && in_array('M', $filterSize)) checked @endif
                                                    onchange="this.form.submit()" />
                                                <label class="form-check-label" for="exampleSizeM"><span>M</span></label>
                                            </div>
                                        </li>
                                        <li class="child">
                                            <div class="checkxbox">
                                                <input class="form-check-input" type="checkbox" name="size[]"
                                                    id="exampleSizeL" value="L"
                                                    @if (!empty($filterSize) && in_array('L', $filterSize)) checked @endif
                                                    onchange="this.form.submit()" />
                                                <label class="form-check-label" for="exampleSizeL"><span>L</span></label>
                                            </div>
                                        </li>
                                        <li class="child">
                                            <div class="checkxbox">
                                                <input class="form-check-input" type="checkbox" name="size[]"
                                                    id="exampleSizeXL" value="XL"
                                                    @if (!empty($filterSize) && in_array('XL', $filterSize)) checked @endif
                                                    onchange="this.form.submit()" />
                                                <label class="form-check-label"
                                                    for="exampleSizeXL"><span>XL</span></label>
                                            </div>
                                        </li>
                                        <li class="child">
                                            <div class="checkxbox">
                                                <input class="form-check-input" type="checkbox" name="size[]"
                                                    id="exampleSizeXXL" value="XXL"
                                                    @if (!empty($filterSize) && in_array('XXL', $filterSize)) checked @endif
                                                    onchange="this.form.submit()" />
                                                <label class="form-check-label"
                                                    for="exampleSizeXXL"><span>XXL</span></label>
                                            </div>
                                        </li>

                                        <!-- Repeat for other sizes -->






                                    </ul>
                                </li>
                                <li class="nav-item has-submenu">
                                    <a class="nav-link" href="#">
                                        Color
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </a>
                                    <ul class="submenu">

                                        @if (!empty($_GET['color']))
                                            @php
                                                $filterColor = explode(',', $_GET['color']);
                                            @endphp
                                        @endif

                                        <li class="child">
                                            <div class="checkxbox">
                                                <input class="form-check-input" type="checkbox" name="color[]"
                                                    id="exampleColorGrey" value="Grey"
                                                    @if (!empty($filterColor) && in_array('Grey', $filterColor)) checked @endif
                                                    onchange="this.form.submit()" />
                                                <label class="form-check-label"
                                                    for="exampleColorGrey"><span>Grey</span></label>
                                            </div>
                                        </li>
                                        <li class="child">
                                            <div class="checkxbox">
                                                <input class="form-check-input" type="checkbox" name="color[]"
                                                    id="exampleColorYellow" value="Yellow"
                                                    @if (!empty($filterColor) && in_array('Yellow', $filterColor)) checked @endif
                                                    onchange="this.form.submit()" />
                                                <label class="form-check-label"
                                                    for="exampleColorYellow"><span>Yellow</span></label>
                                            </div>
                                        </li>
                                        <li class="child">
                                            <div class="checkxbox">
                                                <input class="form-check-input" type="checkbox" name="color[]"
                                                    id="exampleColorRed" value="Red"
                                                    @if (!empty($filterColor) && in_array('Red', $filterColor)) checked @endif
                                                    onchange="this.form.submit()" />
                                                <label class="form-check-label"
                                                    for="exampleColorRed"><span>Red</span></label>
                                            </div>
                                        </li>
                                        <li class="child">
                                            <div class="checkxbox">
                                                <input class="form-check-input" type="checkbox" name="color[]"
                                                    id="exampleColorGreen" value="Green"
                                                    @if (!empty($filterColor) && in_array('Green', $filterColor)) checked @endif
                                                    onchange="this.form.submit()" />
                                                <label class="form-check-label"
                                                    for="exampleColorGreen"><span>Green</span></label>
                                            </div>
                                        </li>
                                        <li class="child">
                                            <div class="checkxbox">
                                                <input class="form-check-input" type="checkbox" name="color[]"
                                                    id="exampleColorPurple" value="Purple"
                                                    @if (!empty($filterColor) && in_array('Purple', $filterColor)) checked @endif
                                                    onchange="this.form.submit()" />
                                                <label class="form-check-label"
                                                    for="exampleColorPurple"><span>Purple</span></label>
                                            </div>
                                        </li>
                                        <li class="child">
                                            <div class="checkxbox">
                                                <input class="form-check-input" type="checkbox" name="color[]"
                                                    id="exampleColorPink" value="Pink"
                                                    @if (!empty($filterColor) && in_array('Pink', $filterColor)) checked @endif
                                                    onchange="this.form.submit()" />
                                                <label class="form-check-label"
                                                    for="exampleColorPink"><span>Pink</span></label>
                                            </div>
                                        </li>

                                        <!-- Repeat for other sizes -->






                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </form>
            </div>

            <div class="product_section">

                @foreach ($productx as $rows)
                    <div class="product_item">
                        <a href="{{ route('product.details', $rows->slug) }}">
                            <img src="{{ asset('public/backend/image/products/' . $rows->thumbnail) }}" alt="matrix"
                                onmouseover="this.src='{{ asset('public/backend/image/products/' . $rows->hover) }}'"
                                onmouseout="this.src='{{ asset('public/backend/image/products/' . $rows->thumbnail) }}'"
                                class="fluid-img" />
                        </a>
                        <div class="product_details">
                            @if ($rows->discount_price == null)
                                <p class="price">
                                    Price:<span>{{ $setting->currency }}{{ $rows->selling_price }}</span>
                                </p>
                            @else
                                <p class="price">
                                    Price: <del> {{ $setting->currency }}{{ $rows->selling_price }}</del>
                                    <span>{{ $setting->currency }}{{ $rows->discount_price }}</span>
                                </p>
                            @endif
                            <div class="review_point">
                                @php
                                    $averageRatings = App\Models\Review::where('product_id', $rows->id)->avg('rating');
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
                                    <i class="fa-solid fa-coins"></i><span>{{ $rows->point_score }}</span>
                                </p>
                            </div>
                            <a class="product_name"
                                href="{{ route('product.details', $rows->slug) }}">{{ substr($rows->name, 0, 40) }}...
                            </a>
                        </div>
                        @if ($rows->discount_percentage > 0)
                            <div class="discount">
                                <p>OFF {{ $rows->discount_percentage }}%</p>
                            </div>
                        @endif
                        <div class="wishcart">
                            <a id="{{ $rows->id }}" onclick="addToWishList(this.id)"><i
                                    class="fa-regular fa-heart wishitem"></i></a>

                            <a id="{{ $rows->id }}" onclick="addToCompare(this.id)"><i
                                    class="fa-solid fa-code-compare wishitem"></i></a>

                            <a aria-label="Quick view" class="quick_view" id="{{ $rows->id }}"
                                data-bs-toggle="modal" data-bs-target="#example2Modal" onclick="productView(this.id)"><i
                                    class="fa-solid fa-cart-shopping wishitem"></i></a>
                        </div>
                    </div>
                @endforeach

                @if (count($productx) === 0)
                    <div class="empty_product">
                        <img src="{{ asset('public/backend/image/avatar/empty.jpg') }}" alt="">

                    </div>
                @endif


            </div>
        </div>
    </div>
    <!-- End Product For You -->
    @include('customer.product.quick_view')
@endsection
