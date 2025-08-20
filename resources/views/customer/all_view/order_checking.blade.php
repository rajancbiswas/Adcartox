@extends('layouts.customer')
@section('customer-content')
    <!-- order checking  -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('customer.ecommerce') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                Order Checking
            </li>
        </ol>
    </nav>
    <div class="order-checking">
        <h6 class="order-checking-title">Order Checking Information</h6>
        <div class="order-checking-section">
            <div class="order-checking-info">
                <p><span>Name :</span> {{ $order->c_first_name }} {{ $order->c_last_name }}</p>
                <p><span>Phone :</span> {{ $order->c_phone }}</p>
                <p><span>Email :</span> {{ $order->c_email }}</p>
                <p><span>Area :</span> {{ $order->c_area }}</p>
                <p><span>Address :</span> {{ $order->c_address }}</p>
                <p><span>City :</span> {{ $order->c_city }}</p>
                <p><span>Country :</span> {{ $order->c_country }}</p>
                <p><span>Zipcode :</span> {{ $order->c_zipcode }}</p>
            </div>
            <div class="order-checking-pay">
                <p><span>OrderID :</span> {{ $order->order_id }}</p>
                <p><span>Payment Type :</span> <span class="badge bg-primary">{{ $order->payment_type }}</span></p>

                <p><span>Status:</span>
                    @if ($order->status == 0)
                        <span class="badge bg-danger">Order Pending</span>
                    @elseif($order->status == 1)
                        <span class="badge bg-success">Order Recieved</span>
                    @elseif($order->status == 2)
                        <span class="badge bg-primary">Order Shipped</span>
                    @elseif($order->status == 3)
                        <span class="badge bg-success">Order Done</span>
                    @elseif($order->status == 4)
                        <span class="badge bg-warning">Order Return</span>
                    @elseif($order->status == 5)
                        <span class="badge bg-danger">Order Cancel</span>
                    @endif
                </p>
                <p><span>Subtotal :</span> {{ $setting->currency }}{{ $order->subtotal }} </p>
                <p><span>Total :</span> {{ $setting->currency }}{{ $order->total }} </p>
                <p><span>Date :</span> {{ $order->date }}</p>
                <p><span>Time :</span> {{ $order->time }}</p>

            </div>

        </div>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Product</th>
                    <th scope="col">Size</th>
                    <th scope="col">Color</th>
                    <th scope="col">QtyxPrice</th>
                    <th scope="col">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order_checking as $row)
                    <tr>
                        <td>{{ $row->product_name }}</td>
                        <td>{{ $row->size }}</td>
                        <td>{{ $row->color }}</td>
                        <td>{{ $row->quantity }} x {{ $setting->currency }}{{ $row->single_price }}</td>
                        <td>{{ $setting->currency }}{{ $row->subtotal_price }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
@endsection
