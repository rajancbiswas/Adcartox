<section id="sidebar">
    <div class="brand-pic">
        @if (file_exists(Auth::guard('customer')->user()->avatar))
            <img src="{{ asset(Auth::guard('customer')->user()->avatar) }}" alt="">
        @else
            <img class="" src="{{ asset('public/customer/image/user_pic/profile.png') }}" alt="">
        @endif

        <p>{{ Auth::guard('customer')->user()->name }}</p>
    </div>
    <ul class="side-menu">
        <li>
            <a href="{{ route('customer.dashboard') }}" class="active"><i class="fa-solid fa-gauge icon"></i>
                Dashboard</a>
        </li>

        <li>
            <a href="{{ route('customer.wishlist') }}"><i class="fa-regular fa-heart icon"></i>Wishlist</a>
        </li>
        <li>
            <a href="{{ route('customer.compare') }}"><i class="fa-solid fa-code-compare icon"></i>Compare</a>
        </li>
        <li>
            <a href="{{ route('order.history') }}"><i class="fa-solid fa-chart-column icon"></i>Order History</a>
        </li>

        <li>
            <a href="{{ route('open.ticket') }}"><i class="fas fa-paper-plane icon"></i>Ticket</a>
        </li>

        <li>
            <a href="{{ route('customer.dashboard.setting') }}"><i class="fas fa-tools icon"></i>Setting</a>
        </li>
        <li>
            <a href="{{ route('dashboard.password.change') }}"><i class="fas fa-key icon"></i>Password</a>
        </li>
        <li>
            <a href="{{ route('customer.logout') }}"><i
                    class="fa-solid fa-arrow-right-from-bracket icon"></i>Logout</a>
        </li>
    </ul>

</section>
