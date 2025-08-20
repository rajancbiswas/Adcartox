<section id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <img src="{{ asset($setting->dashboard_logo) }}" alt="" />{{ $setting->ecommerce_name }}</a>
    <ul class="side-menu">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="active"><i class="fa-brands fa-slack icon"></i> Dashboard</a>
        </li>
        <!-- <li class="divider" data-text="main">Main</li> -->
        @if (Auth::guard('admin')->user()->category == 1)
            <li class="side-item">
                <a href="#"><i class="fa-brands fa-elementor icon"></i>All Category
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li class="child-menu">
                        <a class="child-link" href="{{ route('category.index') }}" onclick="handleItemClick(this)"><i
                                class="fa-solid fa-circle-dot"></i>Category</a>
                    </li>
                    <li class="child-menu">
                        <a class="child-link" href="{{ route('subcategory.index') }}" onclick="handleItemClick(this)"><i
                                class="fa-solid fa-circle-dot"></i>Subcategory</a>
                    </li>
                    <li>
                        <a href="{{ route('childcategory.index') }}"><i
                                class="fa-solid fa-circle-dot"></i>Childcategory</a>
                    </li>
                    <li>
                        <a href="{{ route('brand.index') }}"><i class="fa-solid fa-circle-dot"></i>Brand</a>
                    </li>
                    <li>
                        <a href="{{ route('warehouse.index') }}"><i class="fa-solid fa-circle-dot"></i>Warehouse</a>
                    </li>
                    <li>
                        <a href="{{ route('pickup.point.index') }}"><i class="fa-solid fa-circle-dot"></i>Pickup
                            Point</a>
                    </li>
                </ul>
            </li>
        @endif
        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fa-regular fa-credit-card icon"></i> Product
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('product.create') }}"><i class="fa-solid fa-circle-dot"></i>Add Product</a>
                    </li>
                    <li>
                        <a href="{{ route('product.index') }}"><i class="fa-solid fa-circle-dot"></i>Manage Product</a>
                    </li>
                    <li>
                        <a href="{{ route('bulk.product') }}"><i class="fa-solid fa-circle-dot"></i>Bulk Upload</a>
                    </li>

                </ul>
            </li>
        @endif
        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fa-solid fa-circle-plus icon"></i> Orders
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('admin.orders.index') }}"><i class="fa-solid fa-circle-dot"></i>All Order</a>
                    </li>

                </ul>
            </li>
        @endif
        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fa-solid fa-circle-plus icon"></i>Seller Orders
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('seller.orders.index') }}"><i class="fa-solid fa-circle-dot"></i>All Seller
                            Order</a>
                    </li>

                </ul>
            </li>
        @endif
        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fas fa-mask icon"></i> Hero Banner
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('left_right_hero_ads.index') }}"><i class="fa-solid fa-circle-dot"></i>Left
                            Right Hero Ads</a>
                    </li>
                    <li>
                        <a href="{{ route('left_hero_slider.index') }}"><i class="fa-solid fa-circle-dot"></i>Left Hero
                            Slider</a>
                    </li>

                    <li>
                        <a href="{{ route('main_hero.index') }}"><i class="fa-solid fa-circle-dot"></i>Main Hero</a>
                    </li>

                    <li>
                        <a href="{{ route('right_hero_slider.index') }}"><i class="fa-solid fa-circle-dot"></i>Right
                            Hero Slider</a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#"><i class="fab fa-buysellads icon"></i> Ads Banner
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('portrait.index') }}"><i class="fa-solid fa-circle-dot"></i>Portrait</a>
                    </li>
                    <li>
                        <a href="{{ route('banner_ads.index') }}"><i class="fa-solid fa-circle-dot"></i>Banner Ads</a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#"><i class="fa-solid fa-scale-balanced icon"></i> Shop Sale
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('shop_sale.index') }}"><i class="fa-solid fa-circle-dot"></i>Shop Sale</a>
                    </li>

                </ul>
            </li>

            <li>
                <a href="#"><i class="fas fa-map-signs icon"></i> Offer/Campaign
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>

                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('coupon.index') }}"><i class="fa-solid fa-circle-dot"></i>Coupon</a>
                    </li>
                    <li>
                        <a href="{{ route('campaign_one.index') }}"><i class="fa-solid fa-circle-dot"></i>Campaign
                            One</a>
                    </li>
                    <li>
                        <a href="{{ route('campaign_two.index') }}"><i class="fa-solid fa-circle-dot"></i>Campaign
                            Two</a>
                    </li>
                    <li>
                        <a href="{{ route('campaign_three.index') }}"><i class="fa-solid fa-circle-dot"></i>Campaign
                            Three</a>
                    </li>
                    <li>
                        <a href="{{ route('campaign_four.index') }}"><i class="fa-solid fa-circle-dot"></i>Campaign
                            Four</a>
                    </li>
                    <li>
                        <a href="{{ route('flash_sale.index') }}"><i class="fa-solid fa-circle-dot"></i>Flash Sale</a>
                    </li>
                </ul>

            </li>
        @endif

        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fas fa-shipping-fast icon"></i> Shipping Charges
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('shipping.charges.index') }}"><i class="fa-solid fa-circle-dot"></i>All
                            Charges</a>
                    </li>

                </ul>
            </li>
        @endif
        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fas fa-clipboard-check icon"></i> Seller Manage
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('all.seller') }}"><i class="fa-solid fa-circle-dot"></i>All Seller</a>
                    </li>
                    <li>
                        <a href="{{ route('inactive.seller') }}"><i class="fa-solid fa-circle-dot"></i>Inactive
                            Seller</a>
                    </li>
                    <li>
                        <a href="{{ route('active.seller') }}"><i class="fa-solid fa-circle-dot"></i>Active
                            Seller</a>
                    </li>

                </ul>
            </li>
        @endif
        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fas fa-money-check icon"></i> Payemnt Gateway
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('payment.gateway') }}"><i class="fa-solid fa-circle-dot"></i>PG Update</a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#"><i class="far fa-comment icon"></i> Review
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('admin.review') }}"><i class="fa-solid fa-circle-dot"></i>All Review</a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#"><i class="fas fa-search icon"></i> Seo Service
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('seo.service') }}"><i class="fa-solid fa-circle-dot"></i>Seo Update</a>
                    </li>

                </ul>
            </li>

            <li>
                <a href="#"><i class="fa-solid fa-file icon"></i> Pages
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('page.index') }}"><i class="fa-solid fa-circle-dot"></i>Page Index</a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="#"><i class="fas fa-shield-alt icon"></i> Policy
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('policy.index') }}"><i class="fa-solid fa-circle-dot"></i>Policy Index</a>
                    </li>
                </ul>
            </li>
        @endif

        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fas fa-tools icon"></i>Website Setup
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('websetting.index') }}"><i
                                class="fa-solid fa-circle-dot"></i>Websetting</a>
                    </li>

                </ul>
            </li>
        @endif
        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fas fa-people-carry icon"></i> All Customer
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('all.customer.index') }}"><i class="fa-solid fa-circle-dot"></i>All
                            Customer</a>
                    </li>

                </ul>
            </li>
        @endif

        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fas fa-key icon"></i> Admin Access
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('admin.access.index') }}"><i class="fa-solid fa-circle-dot"></i>All
                            Admin</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.role.index') }}"><i class="fa-solid fa-circle-dot"></i>Role
                            Admin</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.role.create') }}"><i class="fa-solid fa-circle-dot"></i>Role
                            Create</a>
                    </li>

                </ul>
            </li>
        @endif





        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fas fa-paper-plane icon"></i> Ticket
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('admin.ticket.index') }}"><i class="fa-solid fa-circle-dot"></i>Ticket</a>
                    </li>

                </ul>
            </li>
        @endif
        @if (Auth::guard('admin')->user()->orders == 1)
            <li>
                <a href="#"><i class="fas fa-sign-in-alt icon"></i> Subscriber
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('all.newsletter.index') }}"><i
                                class="fa-solid fa-circle-dot"></i>Subscriber </a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#"><i class="fas fa-sign-in-alt icon"></i> Blog
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('blogs.index') }}"><i class="fa-solid fa-circle-dot"></i>Blog List </a>
                    </li>

                </ul>
            </li>
        @endif

    </ul>


    <p class="text-center font-italic font-weight-bold py-3 bg-secondary text-white">version 1.0</p>


</section>
