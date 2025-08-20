@extends('layouts.customer')
@section('customer-content')
    <!-- Order Tracking  -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('customer.ecommerce') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                Order Tracking
            </li>
        </ol>
    </nav>

    <div class="order-track">
        <form action="{{ route('order.checking') }}" method="post">
            @csrf

            <div class="order-track-section">
                <div class="form-group">
                    <label>Order ID</label>
                    <input type="text" name="order_id" class="form-control form_shadow" placeholder="Enter Your Order ID"
                        required>
                    <button class="">Track Now</button>
                </div>
            </div>
        </form>
    </div>







    <!--Order Tracking  -->
@endsection
