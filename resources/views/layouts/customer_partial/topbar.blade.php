<!-- topbar -->

<div class="topbar">
    <div class="topbar_left">
        <ul>
            <li>
                <span><i class="fa-regular fa-envelope"></i></span>
                {{ $setting->main_email }}
            </li>
            <li>
                <span><i class="fa-solid fa-phone-volume"></i></span> {{ $setting->phone_one }}
            </li>
        </ul>
    </div>
    <div class="topbar_middle">
        <ul>
            <li>{{ $setting->top_title }}</li>
        </ul>
    </div>
    <div class="topbar_right">
        <ul>
            @if (Auth::guard('customer')->user())
            @else
                <li><a href="{{ route('customer_login_form') }}">Login</a></li>

                <li><a href="{{ route('customer.register') }}">Register</a></li>
            @endif


            <!-- <li class="lang">
      <a href="#">
   @if ($setting->language == 'English')
English
@endif
   <i class="fa-solid fa-chevron-down"></i>
   </a>
      
     </li>

     <li class="currency">
    <a href="#">
      
            @if ($setting->currency == '$')
Dollar
@else
Taka
@endif
      
        <i class="fa-solid fa-chevron-down"></i>
    </a>
</li> -->

        </ul>
    </div>
</div>
<!--End topbar -->

<!-- logobar -->
<div class="logobar">
    <div class="logobar_left">
        <a href="{{ route('customer.ecommerce') }}"><img src="{{ asset($setting->logo) }}" alt="" /></a>
    </div>
    <div class="logobar_middle">
        <form action="{{ route('product.search') }}" method="post">
            @csrf

            <input class="form-control form_shadow" onfocus="search_result_show()" onblur="search_result_hide()"
                name="search" id="search" placeholder="Search products..." />
            <div id="searchProducts"></div>

            <button type="submit">
                <i class="fa fa-search"></i>
            </button>
        </form>
    </div>

    <div class="logobar_right">
        <div class="notific-bar">
            <ul>

                <li class="heart-btn">
                    <a class="lbage">
                        <i class="fa-regular fa-heart"></i>
                        <span class="badge" id="wishQty">0</span>
                    </a>
                </li>
                <li>
                    <a class="lbage" href="{{ route('customer.compare') }}"><i class="fa-solid fa-code-compare"></i>
                        <span class="badge" id="compareQty">0</span></a>
                </li>
                <li class="notify-btn">

                    @auth('customer')
                        @php
                            $ncount = Auth::guard('customer')->user()->unreadNotifications()->count();
                        @endphp
                        <a class="lbage" href="#"><i class="fa-regular fa-bell"></i>
                            <span class="badge">{{ $ncount }}</span></a>
                    @else
                        <a class="lbage" href="#"><i class="fa-regular fa-bell"></i>
                            <span class="badge">0</span></a>
                    @endauth

                </li>
            </ul>
        </div>


        <div class="cart-amount">
            @auth('customer')
                @if (Auth::guard('customer')->user())
                    <a href="#"><i class="fa-solid fa-cart-plus"></i><span class="cart_subtotal"
                            id="cartSubTotal">0.00</span> <span>(<span class="qty_item" id="cartQty">item</span>)</span>
                    </a>
                @endif
            @else
                <a href="#"><i class="fa-solid fa-cart-plus"></i>{{ $setting->currency }}0.00 <span>(0
                        item)</span></a>
            @endauth
        </div>



        <div class="profile">
            @auth('customer')
                @if (Auth::guard('customer')->user())
                    @php
                        $avatar = Auth::guard('customer')->user()->avatar;
                        if (empty($avatar)) {
                            $avatar = 'public/customer/image/user_pic/profile.png';
                        }
                    @endphp
                    <img src="{{ asset($avatar) }}" alt="" id="photo">
                    <ul class="profile-link">
                        <li>
                            <a href="{{ route('customer.dashboard') }}"><i class="fa-solid fa-user"></i>
                                {{ substr(Auth::guard('customer')->user()->name, 0, 10) }}</a>
                        </li>
                        <li>
                            <a href="{{ route('customer.dashboard') }}"><i class="fa-solid fa-table-columns"></i>
                                Dashboard</a>
                        </li>
                        <li>
                            <a href="{{ route('customer.dashboard.setting') }}"><i class="fa-solid fa-gear icon"></i>
                                Settings</a>
                        </li>
                        <li>
                            <a href="{{ route('customer.logout') }}" id="logout">
                                <i class="fa-solid fa-arrow-right-from-bracket icon"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                @endif
            @else
                <img src="{{ asset('public/customer/image/user_pic/profile.png') }}" id="photo" alt="">
            @endauth
        </div>

        <!-- <i class="fa-solid fa-bars"></i> -->
        <div class="toggle"><i class="fa-solid fa-bars"></i></div>
    </div>
</div>
<!--End logobar -->



<!-- Wishlist View -->
<div class="heart-counter">
    <div class="heart-title">
        <h6>Favourite Product</h6>
    </div>

    <div id="wishlist_rows">


    </div>


    <div class="heart-view">
        <a href="{{ route('customer.wishlist') }}">View all</a>
    </div>




</div>
<!-- End Wishlist View -->


@include('customer.product.wishlist_quick_view')

</div>



<div class="notify-bar">
    <div class="notify-title">
        <h6>Notification</h6>
    </div>

    <ul class="notification-list">
        @auth('customer')
            @php
                $user = Auth::guard('customer')->user();
                $notifications = $user->notifications->take(6); // Take up to 6 notifications

            @endphp
            @forelse($notifications as $notification)
                <!-- {{ route('view.order', $notification->id) }} -->
                <li class="notify-item"><a href="">{{ $notification->data['message'] }}</a></li>


            @empty
            @endforelse
        @else
        @endauth

    </ul>

    <div class="more-notify">
        <a href="#">All notification</a>
    </div>
</div>



<div class="cart-item-bar">
    <div class="cart-bar-title">
        <h6>Cart Item</h6>
    </div>

    <div class="cart-bar-element">

        <div id="miniCart">

        </div>

    </div>

    <div class="cart-subtotal">
        <h6>SubTotal</h6>
        <span class="cart_subtotal" id="cartSubTotal"></span>
    </div>
    <div class="view-cart">
        <a href="{{ route('mycart') }}">View Cart</a>
    </div>
</div>



<!-- ========================================== -->
<div class="app-user-profile">
    <div class="app-pic">
        @auth('customer')
            @if (file_exists(Auth::guard('customer')->user()->avatar))
                <img src="{{ asset(Auth::guard('customer')->user()->avatar) }}" alt="">
            @else
                <img class="" src="{{ asset('public/customer/image/user_pic/profile.png') }}" alt="">
            @endif

            <p>{{ Auth::guard('customer')->user()->name }}</p>
        @else
            <img class="" src="{{ asset('public/customer/image/user_pic/profile.png') }}" alt="">
            <p>Guest</p>
        @endauth
    </div>
    <ul class="app-user-item">
        <li class="app-item"><a href="{{ route('customer.dashboard') }}" class="active"><i
                    class="fa-solid fa-gauge icon"></i>Dashboard</a></li>
        <li class="app-item"><a href="{{ route('customer.wishlist') }}"><i
                    class="fa-solid fa-chart-column icon"></i>Wishlist</a></li>
        <li class="app-item"><a href="{{ route('customer.compare') }}"><i
                    class="fa-solid fa-chart-column icon"></i>Compare</a></li>
        <li class="app-item"> <a href="{{ route('order.history') }}"><i
                    class="fa-solid fa-chart-column icon"></i>Order History</a></li>
        <li class="app-item"><a href="{{ route('open.ticket') }}"><i
                    class="fa-solid fa-chart-column icon"></i>Ticket</a></li>
        <li class="app-item"> <a href="{{ route('customer.dashboard.setting') }}"><i
                    class="fa-solid fa-chart-column icon"></i>Setting</a></li>
        <li class="app-item"> <a href="{{ route('dashboard.password.change') }}"><i
                    class="fa-solid fa-chart-column icon"></i>Password</a></li>
    </ul>

    <div class="app-logout">
        <a href="{{ route('customer.logout') }}"><i class="fa-solid fa-arrow-right-from-bracket icon"></i>Logout</a>
    </div>

</div>
