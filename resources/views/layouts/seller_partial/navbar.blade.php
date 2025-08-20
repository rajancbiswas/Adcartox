<nav>
    <i class="fa-solid fa-bars toggle-sidebar"></i>
    <form action="#">
        <div class="form-group search-bar">
            <input class="form_shadow" type="text" placeholder="Search..." />
            <i class="fa-solid fa-magnifying-glass icon"></i>
        </div>
    </form>
    @php
        $ncount = Auth::guard('seller')->user()->unreadNotifications()->count();
    @endphp
    <a href="#" class="nav-link notify-btn">
        <i class="fa-solid fa-bell icon"></i> <span class="badge">{{ $ncount }}</span>
    </a>

    @php
        $id = Auth::guard('seller')->user()->id;
        $sellerwise = App\Models\Product::where('admin_id', '=', null)->where('seller_id', $id)->first();
    @endphp
    @if ($sellerwise)
        <a href="{{ route('seller.wise.product', $sellerwise->seller_id) }}" class="nav-link">
            <i class="fa-solid fa-globe icon"></i>
        </a>
    @else
    @endif

    <span class="divider"></span>
    <div class="profile">

        @if (file_exists(Auth::guard('seller')->user()->shop_logo))
            <img src="{{ asset(Auth::guard('seller')->user()->shop_logo) }}" alt="">
        @else
            <img class="" src="{{ asset('public/seller/image/avatar/profile.png') }}" alt="">
        @endif

        <ul class="profile-link">
            <li>
                <a href="{{ route('seller.profile.view') }}"><i class="fa-solid fa-user"></i>
                    {{ Auth::guard('seller')->user()->owner_name }}</a>
            </li>
            <li>
                <a href="{{ route('seller.profile.setting') }}"><i class="fa-solid fa-gear icon"></i> Setting</a>
            </li>
            <li>
                <a href="{{ route('seller.profile.password.change') }}"><i class="fa-solid fa-key"></i> Password</a>
            </li>
            <li>
                <a href="{{ route('seller.logout') }}" id="logout"><i class="fa-solid fa-right-to-bracket icon"></i>
                    Logout</a>
            </li>
        </ul>
    </div>


</nav>
<div class="notify-bar">
    <div class="notify-title">
        <h6>Notification</h6>
    </div>

    <ul class="notification-list">
        @php
            $user = Auth::guard('seller')->user();
            $notifications = $user->notifications->take(6); // Take up to 6 notifications
        @endphp

        @forelse($notifications as $notification)
            <li class="notify-item"><a
                    href="">{{ $notification->data['message'] }}<span>{{ Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}</span></a>

            </li>
        @empty
        @endforelse
    </ul>
    <div class="more-notify">
        <a href="#">All notification</a>
    </div>
</div>
