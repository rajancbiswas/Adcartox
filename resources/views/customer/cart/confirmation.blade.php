@extends('customer.cart.cartpay_main')
@section('cartpay-content')
    <!-- order confirmation -->
    <div class="progressbar">
        <div class="progresss" id="progresss"></div>

        <div class="progress-step progress-step-active" data-title="Cart"></div>
        <div class="progress-step progress-step-active" data-title="Payment Process"></div>
        <div class="progress-step progress-step-active" data-title="Confirmation"></div>
    </div>


    <div class="form-step form-step-active">
        <div class="order-confirm-page mt-3">
            <div class="order-page border">
                <div class="logo-order-confirm">
                    <img src="{{ asset($setting->logo) }}" alt="" />

                    <h5>Thanks For Puchasing Product</h5>
                    <p>
                        Hey <a href="">{{ $order['c_first_name'] }}{{ $order['c_last_name'] }}</a>, We've got your
                        order! Your world is
                        about to look a whole lot better.We'll drop you another email when
                        your order ships.
                    </p>
                </div>


                <div class="order-confirm-history">
                    <div class="order-no-due">
                        <h6 class="order-no">Order No: <span>Matrix-{{ $order['order_id'] }}</span></h6>
                        <h6 class="order-date">Order Date: <span>{{ $order['date'] }}
                                <small>{{ $order['time'] }}</small></span></h6>
                    </div>


                    <div class="order-puchasing-item">
                        <p>Purchasing Item</p>
                        <div class="purchasing-item">
                            <table class="table border table-width">
                                <thead>
                                    <tr>
                                        <th class="purchase_head" scope="col ">Product</th>
                                        <th class="purchase_head" scope="col">Name</th>
                                        <th class="purchase_head" scope="col">Price</th>
                                        <th class="purchase_head" scope="col">Size</th>
                                        <th class="purchase_head" scope="col">Color</th>
                                        <th class="purchase_head" scope="col">Quantity</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($content as $item)
                                        <tr>
                                            <td class="purchase_data">
                                                <img src="{{ asset('public/backend/image/products/' . $item->options['thumbnail']) }}"
                                                    alt="" height="52" width="42" />
                                            </td>
                                            <td class="purchase_data">
                                                <a href="">{{ $item->name }}</a>
                                            </td>
                                            <td class="purchase_data">{{ $item->price }}</td>
                                            <td class="purchase_data">{{ $item->options['size'] }}</td>
                                            <td class="purchase_data">{{ $item->options['color'] }}</td>
                                            <td class="purchase_data">{{ $item->qty }}</td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="order-purchasing-payment">
                        <p>Payment History</p>
                        <div class="puchasing-payment-info border">

                            @if (isset($order['coupon_discount']) && $order['coupon_discount'] > 0)
                                <p>Discount: <span>-{{ $setting->currency }}{{ $order['coupon_discount'] }}</span></p>
                            @endif

                            <p>Sub-Total: <span>{{ $setting->currency }}{{ $order['subtotal'] }}</span></p>
                            <p>Total: <span>{{ $setting->currency }}{{ $order['total'] }}</span></p>

                            <div class="payment-card">
                                <h6>Payment Method:</h6>
                                <p>{{ $order['payment_type'] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="order-address">
                        <div class="billing-address">
                            <h6>Billing Address</h6>
                            <p>Name: <span>{{ $order['c_first_name'] }} {{ $order['c_last_name'] }}</span></p>
                            <p>Email: <span>{{ $order['c_email'] }}</span></p>
                            <p>Phone: <span>{{ $order['c_phone'] }}</span></p>
                            <p>Address: <span>{{ $order['c_address'] }}</span></p>
                            <p>Area: <span>{{ $order['c_area'] }}</span></p>
                            <p>City: <span>{{ $order['c_city'] }}</span></p>
                            <p>State: <span>{{ $order['c_state'] }}</span></p>
                            <p>Country: <span>{{ $order['c_country'] }}</span></p>
                        </div>

                        <div class="shipping-address">
                            <h6>Shipping Address</h6>
                            <p>Name: <span>{{ $order['c_first_name'] }} {{ $order['c_last_name'] }}</span></p>
                            <p>Email: <span>{{ $order['c_email'] }}</span></p>
                            <p>Phone: <span>{{ $order['c_phone'] }}</span></p>
                            <p>Address: <span>{{ $order['c_address'] }}</span></p>
                            <p>Area: <span>{{ $order['c_area'] }}</span></p>
                            <p>City: <span>{{ $order['c_city'] }}</span></p>
                            <p>State: <span>{{ $order['c_state'] }}</span></p>
                            <p>Country: <span>{{ $order['c_country'] }}</span></p>
                        </div>
                    </div>

                    <p class="notice">
                        If you need help with anything please don't hesitate to drop us an
                        email: <span>{{ $setting->main_email }}</span> &#128512;
                    </p>
                    <div class="printer-invoice">
                        <button class="btn btn-warning"><a href="{{ route('invoice.print') }}"><i
                                    class="fa-solid fa-download"></i> Invoice Download</a></button>

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
