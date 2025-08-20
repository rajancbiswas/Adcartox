<section id="sidebar">
    <a href="{{ route('seller.dashboard') }}" class="brand">
        <img src="{{ asset($setting->dashboard_logo) }}" alt="" />{{ $setting->ecommerce_name }}</a>
    <ul class="side-menu">
        <li>
            <a href="{{ route('seller.dashboard') }}" class="active"><i class="fa-brands fa-slack icon"></i> Dashboard</a>
        </li>
        <!-- <li class="divider" data-text="main">Main</li> -->

        @php
            $id = Auth::guard('seller')->user()->id;
            $verdorId = DB::table('sellers')->find($id);
            $status = $verdorId->status;
        @endphp



        @if ($status == '1')
            <li>
                <a href="#"><i class="fa-regular fa-credit-card icon"></i>Product
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('seller.product.index') }}"><i class="fa-solid fa-circle-dot"></i>Product
                            Manage</a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#"><i class="fa-solid fa-circle-plus icon"></i>Order
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('sellers.orders.index') }}"><i class="fa-solid fa-circle-dot"></i>All
                            Order</a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#"><i class="far fa-comment icon"></i>Review
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('sellers.review') }}"><i class="fa-solid fa-circle-dot"></i>Manage</a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#"><i class="fas fa-money-check-alt icon"></i>Payout
                    <i class="fa-solid fa-chevron-right icon-right"></i></a>
                <ul class="side-dropdown">
                    <li>
                        <a href="{{ route('sellers.payout.list') }}"><i class="fa-solid fa-circle-dot"></i>Payout
                            Request</a>
                    </li>
                    <li>
                        <a href="{{ route('sellers.payout.complete') }}"><i
                                class="fa-solid fa-circle-dot"></i>Payout</a>
                    </li>
                    <li>
                        <a href="{{ route('sellers.bank.index') }}"><i class="fa-solid fa-circle-dot"></i>Bank
                            Setting</a>
                    </li>

                </ul>
            </li>
        @else
        @endif


    </ul>

</section>
