@extends('layouts.admin')
@section('admin-content')
    <!-- Active seller details -->
    <main>
        <h1 class="title">Active Seller Details</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('seller.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <!-- Signup topic -->
        <div class="signup-body">
            <div class="signup-form-data">
                <h3>Active Seller Details</h3>
                <div class="sign-up">
                    <form action="{{ route('inactive.seller.approve') }}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{ $activeSellerDetails->id }}">

                        <div class="form-group pb-2">
                            <label for="">Owner Name</label><br />
                            <input class="form_shadow" type="text" placeholder="Name" name="owner_name"
                                value="{{ $activeSellerDetails->owner_name }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Email</label><br />
                            <input class="form_shadow" type="email" placeholder="Email" name="email"
                                value="{{ $activeSellerDetails->email }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Phone</label><br />
                            <input class="form_shadow" id="phone" type="tel" name="phone"
                                value="{{ $activeSellerDetails->phone }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Address</label><br />
                            <input class="form_shadow" id="address" type="text" name="address" placeholder="Address"
                                value="{{ $activeSellerDetails->address }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">City</label><br />
                            <input class="form_shadow" id="city" type="text" name="city" placeholder="City"
                                value="{{ $activeSellerDetails->city }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">State</label><br />
                            <input class="form_shadow" id="state" type="text" name="state" placeholder="State"
                                value="{{ $activeSellerDetails->state }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Country</label><br />
                            <input class="form_shadow" id="country" type="text" name="country" placeholder="Country"
                                value="{{ $activeSellerDetails->country }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Shop Name</label><br />
                            <input class="form_shadow" id="shop_name" type="text" name="shop_name"
                                value="{{ $activeSellerDetails->shop_name }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Shop Address</label><br />
                            <input class="form_shadow" id="shop_address" type="text" name="shop_address"
                                placeholder="Shop Address" value="{{ $activeSellerDetails->shop_address }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Meta Title</label><br />
                            <input class="form_shadow" id="meta_title" type="text" name="meta_title"
                                placeholder="Meta Title" value="{{ $activeSellerDetails->meta_title }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Meta Description</label><br />
                            <textarea class="form_shadow" name="meta_description" style="width:100%;" placeholder="Meta Description">{{ $activeSellerDetails->meta_description }}</textarea>

                        </div>

                        <div class="form-group pb-3">
                            <label for="">Profile Photo</label><br />

                            @if (isset($activeSellerDetails->shop_logo))
                                <img class="" src="{{ asset($activeSellerDetails->shop_logo) }}" alt="">
                            @else
                                <img class="" src="{{ asset('public/backend/image/shop_logo/profile.png') }}"
                                    alt="">
                            @endif

                        </div>
                        <button type="submit">Inactive Seller</button>
                    </form>
                </div>
            </div>
        </div>
        <!--End Signup topic -->






    </main>
@endsection
