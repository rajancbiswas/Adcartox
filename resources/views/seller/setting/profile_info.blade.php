@extends('layouts.seller')
@section('seller-content')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/seller') }}/main/css/dropify.css">
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/intlTelInput/intlTelInput.css" />
    <!-- profile seller update -->
    <main>
        <h1 class="title">Profile Update</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('seller.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <!-- Signup topic -->
        <div class="signup-body">
            <div class="signup-form-data">
                <h3>Seller Profile Update</h3>
                <div class="sign-up">
                    <form action="{{ route('seller.profile.setting.update') }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="form-group pb-2">
                            <label for="">Owner Name</label><br />
                            <input class="form_shadow" type="text" placeholder="Name" name="owner_name"
                                value="{{ $data->owner_name }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Email</label><br />
                            <input class="form_shadow" type="email" placeholder="Email" name="email"
                                value="{{ $data->email }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Phone</label><br />
                            <input class="form_shadow" id="phone" type="tel" name="phone"
                                value="{{ $data->phone }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Address</label><br />
                            <input class="form_shadow" id="address" type="text" name="address" placeholder="Address"
                                value="{{ $data->address }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">City</label><br />
                            <input class="form_shadow" id="city" type="text" name="city" placeholder="City"
                                value="{{ $data->city }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">State</label><br />
                            <input class="form_shadow" id="state" type="text" name="state" placeholder="State"
                                value="{{ $data->state }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Country</label><br />
                            <input class="form_shadow" id="country" type="text" name="country" placeholder="Country"
                                value="{{ $data->country }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Shop Name</label><br />
                            <input class="form_shadow" id="shop_name" type="text" name="shop_name"
                                value="{{ $data->shop_name }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Shop Address</label><br />
                            <input class="form_shadow" id="shop_address" type="text" name="shop_address"
                                placeholder="Shop Address" value="{{ $data->shop_address }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Meta Title</label><br />
                            <input class="form_shadow" id="meta_title" type="text" name="meta_title"
                                placeholder="Meta Title" value="{{ $data->meta_title }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Meta Description</label><br />
                            <textarea class="form_shadow" name="meta_description" style="width:100%;" placeholder="Meta Description">{{ $data->meta_description }}</textarea>

                        </div>

                        <div class="form-group pb-3">
                            <label for="">Profile Photo</label><br />
                            @if (file_exists(Auth::guard('seller')->user()->shop_logo))
                                <img src="{{ asset(Auth::guard('seller')->user()->shop_logo) }}" alt="">
                            @else
                                <img class="" src="{{ asset('public/seller/image/avatar/profile.png') }}"
                                    alt="">
                            @endif

                            <input type="file" class="form_shadow dropify" data-height="100" name="shop_logo" />
                            <input type="hidden" name="old_shop_logo" value="{{ $data->shop_logo }}">

                        </div>
                        <button type="submit">Update</button>
                    </form>
                </div>
            </div>
        </div>
        <!--End Signup topic -->







    </main>
    <script src="{{ asset('public/seller') }}/main/js/intlTelInput/intlTelInput.min.js"></script>

    <script type="text/javascript" src="{{ asset('public/seller') }}/main/js/dropify.min.js"></script>
    <script>
        $('.dropify').dropify({
            messages: {
                'default': 'Upload File',
                'replace': 'Drug',
            }

        });
    </script>
    <script>
        const phoneInputField = document.querySelector("#phone");
        const phoneInput = window.intlTelInput(phoneInputField, {
            utilsScript: "{{ asset('public/seller') }}/main/js/intlTelInput/intlTelInput/utils.js",
        });
    </script>
@endsection
