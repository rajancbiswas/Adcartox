<div class="mobile-bar">
    <ul class="app-nav">
        <li class="app-link">
            <a href="{{ route('customer.ecommerce') }}" class="active">
                <i class="fa-solid fa-house-chimney icon"></i>
                <span class="label">Home</span>
            </a>
        </li>
        <li class="app-link">
            <a href="{{ route('all.category') }}">
                <i class="fa-solid fa-qrcode icon"></i>
                <span class="label">Category</span>
            </a>
        </li>
        <li class="app-link">
            <a href="{{ route('mycart') }}">
                <i class="fa-solid fa-cart-plus icon"></i>
                <span class="label">Cart</span>
            </a>
        </li>
        <li class="app-link">
            <a href="{{ route('customer.wishlist') }}">
                <i class="fa-regular fa-heart icon"></i>
                <span class="label">Wishlist</span>
            </a>
        </li>
        <li class="app-link app-account">
            <a href="#">
                <i class="fa-solid fa-user icon"></i>
                <span class="label">Account</span>
            </a>
        </li>
    </ul>
</div>
<!-- category section -->
<div class="category">
    <!-- Maximum 10 category -->
    <ul class="category_ul">
        @foreach ($maincategory as $cat)
            @php
                $subcategory = DB::table('subcategories')
                    ->where('category_id', $cat->id)
                    ->get();
            @endphp
            <li class="cat_item">
                <a href="#">{{ $cat->category_name }} <i class="fa-solid fa-caret-down"></i></a>

                <div class="mega_box">
                    <div class="mega_menu">
                        @foreach ($subcategory as $sub)
                            @php
                                $childcategory = DB::table('childcategories')
                                    ->where('subcategory_id', $sub->id)
                                    ->get();
                            @endphp
                            <div class="mega_item">
                                <h6>{{ $sub->subcategory_name }}</h6>
                                <ul>
                                    @foreach ($childcategory as $child)
                                        <li><a
                                                href="{{ route('child.product.view', $child->childcategory_slug) }}">{{ $child->childcategory_name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach

                        <div class="mega_item">
                            <a href="{{ $cat->image_link }}"><img class="img-fluid"
                                    src="{{ asset($cat->category_image) }}" alt="" /></a>
                        </div>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
</div>
<!-- End category section -->
