@extends('customer.cart.cartpay_main')
@section('cartpay-content')
    <!-- payment process -->
    <div class="progressbar">
        <div class="progresss" id="progresss"></div>

        <div class="progress-step progress-step-active" data-title="Cart"></div>
        <div class="progress-step progress-step-active" data-title="Payment Process"></div>
        <div class="progress-step" data-title="Confirmation"></div>
    </div>


    <div class="form-step form-step-active ">

        <div class="setaddress-cart">

            <div class="setup-address">
                <form action="{{ route('cart.orders.payment') }}" method="post">
                    @csrf
                    <h6>Order Information</h6>

                    <div class="form-flax">
                        <div class="form-group">
                            <input type="text" class="form-control form_shadow" placeholder="First name" id="first"
                                name="c_first_name" required />
                        </div>

                        <div class="form-group">
                            <input type="text" class="form-control form_shadow" placeholder="Last name" id="last"
                                name="c_last_name" required />
                        </div>
                    </div>

                    <div class="form-flax">
                        <div class="form-group">
                            <input type="email" class="form-control form_shadow" placeholder="Email Address"
                                id="email" name="c_email" required />
                        </div>

                        <div class="form-group">
                            <input type="number" class="form-control form_shadow" placeholder="Phone Number" id="phone"
                                name="c_phone" required />
                        </div>
                    </div>
                    <div class="form-flax">
                        <div class="form-group">
                            <input type="text" class="form-control form_shadow" placeholder="Address" id="first"
                                name="c_address" required />
                        </div>

                        <div class="form-group">
                            <div class="form-group">
                                <select class="form_shadow country_select" name="c_country" id="countySel" size="1"
                                    required>
                                    <option disabled selected>Select Country</option>
                                </select>
                                @error('c_country')
                                    <p class="emsg-warning">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                    </div>
                    <div class="form-flax">
                        <div class="form-group">
                            <input type="text" class="form-control form_shadow" placeholder="Area" id="first"
                                name="c_area" required />
                        </div>
                        <div class="form-group">
                            <select class="form_shadow country_select" name="c_state" id="stateSel" size="1"
                                required>
                                <option disabled selected>Select State</option>
                            </select>
                            @error('c_state')
                                <p class="emsg-warning">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="form-flax">


                        <div class="form-group">
                            <input type="text" class="form-control form_shadow" placeholder="Zip Code" id="first"
                                name="c_zipcode" required />
                        </div>

                        <div class="form-group">
                            <select class="form_shadow country_select" name="c_city" id="districtSel" size="1"
                                required>
                                <option disabled selected>Select City</option>
                            </select>
                            @error('c_city')
                                <p class="emsg-warning">{{ $message }}</p>
                            @enderror
                        </div>


                    </div>

                    <div class="payment-method">
                        <label>
                            <input type="radio" name="payment_type" value="Hand cash" checked>
                            <div class="method-item">
                                <img src="{{ asset('public/customer') }}/image/payment-method/cod.png" alt="" />
                                <p>Cash OD</p>
                            </div>
                        </label>

                        <label>
                            <input type="radio" name="payment_type" value="Aamarpay">
                            <div class="method-item">
                                <img src="{{ asset('public/customer') }}/image/payment-method/aamarpay.png"
                                    alt="" />
                                <p>AamarPay</p>
                            </div>
                        </label>

                        <label>
                            <input type="radio" name="payment_type" value="Stripe">
                            <div class="method-item">
                                <img src="{{ asset('public/customer') }}/image/payment-method/stripe.png" alt="" />
                                <p>Stripe</p>
                            </div>
                        </label>

                        <!-- <label>
      <input type="radio" name="payment_type" value="Paypal" disabled>
      <div class="method-item">
       <img src="{{ asset('public/customer') }}/image/payment-method/paypal.png" alt="" />
       <p>Paypal</p>
      </div>
      </label>
           
      <label>
      <input type="radio" name="payment_type" value="Paytm" disabled>
      <div class="method-item">
       <img src="{{ asset('public/customer') }}/image/payment-method/paytm.png" alt="" />
       <p>Paytm</p>
      </div>
      </label> -->

                    </div>






                    <div class="check-term-condition">
                        <input type="checkbox" id="check" name="checkbox" value="1" required />
                        <label for="check">I agree to the terms and conditions</label>
                    </div>
                    @error('checkbox')
                        <p class="emsg">{{ $message }}</p>
                    @enderror





                    <button type="submit" class="btn cinfo-btn">Confirm<i class="fa-solid fa-arrow-right"></i></button>
                </form>
            </div>


            <div class="setup-cart">
                <h6>Order Total</h6>
                <div class="cart-total">
                    <p>Product Item: <span class="cart_qty" id="cartQty1"></span></p>
                    <p>
                        Coin Point:
                        <span><i class="fa-solid fa-coins"></i>0</span>
                    </p>
                    <p>Tax: <span>{{ $setting->currency }}0.00</span></p>

                    <div>
                        <p>Shipping Amount: <span id="shippingAmount">{{ $setting->currency }}0.00</span></p>
                    </div>


                </div>


                @if (Session::has('coupon'))
                @else
                    <div id="couponField">
                        <div class="coupon-box coupon">
                            <input type="text" class="form-control form_shadow" placeholder="Coupon Code"
                                id="coupon_code" required />
                            <button type="submit" class="btn coupon-btn" onclick="applyCoupon()">Apply</button>

                        </div>
                    </div>
                @endif



                <div id="couponCalField">


                </div>


            </div>


        </div>
    </div>


    </div>
@endsection
