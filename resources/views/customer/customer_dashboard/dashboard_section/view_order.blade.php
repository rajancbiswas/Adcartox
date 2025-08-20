@extends('customer.customer_dashboard.dashboard_main')
@section('customer-dashboard-content')
    <!-- order view -->
    <main>
        <h6 class="order_details_title">Order Details</h6>


        <div class="view-order-info">
            <div class="view-address-type">
                <div class="view-order-address">
                    <p><span>Name: </span>{{ $order->c_first_name }} {{ $order->c_last_name }}</p>
                    <p><span>Email: </span>{{ $order->c_email }}</p>
                    <p><span>Phone: </span>{{ $order->c_phone }}</p>
                    <p><span>Address: </span>{{ $order->c_address }}</p>
                    <p><span>Area: </span>{{ $order->c_area }}</p>
                    <p><span>City: </span>{{ $order->c_city }}</p>
                    <p><span>State: </span>{{ $order->c_state }}</p>
                    <p><span>Country: </span>{{ $order->c_country }}</p>
                </div>

                <div class="view-order-type">
                    <p><span>Order ID: </span><span class="badge badge-black">{{ $order->order_id }}</span></p>
                    <p><span>Payment-Type: </span><span class="badge badge-pink">{{ $order->payment_type }}</span></p>
                    <p><span>Status: </span>
                        @if ($order->status == 0)
                            <span class="badge badge-danger">Order Pending</span>
                        @elseif($order->status == 1)
                            <span class="badge badge-info">Order Recieved</span>
                        @elseif($order->status == 2)
                            <span class="badge badge-primary">Order Shipped</span>
                        @elseif($order->status == 3)
                            <span class="badge badge-success">Order Done</span>
                        @elseif($order->status == 4)
                            <span class="badge badge-warning">Order Return</span>
                        @elseif($order->status == 5)
                            <span class="badge badge-danger">Order Cancel</span>
                        @endif
                    </p>

                    <p><span>Sub Total: </span>{{ $order->subtotal }}</p>
                    <p><span>Total: </span>{{ $order->total }}</p>
                    <p><span>Date: </span>{{ date('d F, Y', strtotime($order->date)) }}</p>
                    <p><span>Time: </span>{{ $order->time }}</p>
                </div>
            </div>
        </div>





        <table id="example2" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Product Name</th>
                    <th>Product</th>
                    <th>Color</th>
                    <th>Size</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>SubTotal</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($order_details as $key => $order_detail)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $order_detail->product_name }}</td>
                        <td><img src="{{ asset('public/backend/image/products/' . $order_detail->product_image) }}"
                                height="52" width="42"></td>
                        <td>{{ $order_detail->color }}</td>
                        <td>{{ $order_detail->size }}</td>
                        <td>{{ $order_detail->quantity }}</td>
                        <td>{{ $setting->currency }}{{ $order_detail->single_price }}</td>
                        <td>{{ $setting->currency }}{{ $order_detail->subtotal_price }}</td>

                    </tr>
                @endforeach
            </tbody>

        </table>



    </main>
@endsection
