@extends('layouts.seller')
@section('seller-content')
    <!-- profile view -->
    <main>
        <h1 class="title">Profile View</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('seller.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>
        <div class="title-btn">
            <div class="title">
                <a href="#">Profile View</a>
            </div>
            <div class="btnn">
                <a href="{{ route('seller.profile.setting') }}">Profile Update</a>
            </div>
        </div>
        <!-- Signup topic -->
        <div class="signup-body">
            <div class="signup-form-data">
                <h3>Seller Profile View</h3>


                @if (file_exists(Auth::guard('seller')->user()->shop_logo))
                    <img src="{{ asset(Auth::guard('seller')->user()->shop_logo) }}" alt="">
                @else
                    <img class="" src="{{ asset('public/seller/image/avatar/profile.png') }}" alt="">
                @endif


                <div class="form-group pb-2">
                    <label class="pro-label"><span>Owner Name:</span>
                        {{ Auth::guard('seller')->user()->owner_name }}</label>
                </div>


                <div class="form-group pb-2">
                    <label class="pro-label"><span>Email:</span> {{ Auth::guard('seller')->user()->email }}</label>

                </div>
                <div class="form-group pb-2">
                    <label class="pro-label"><span>Phone:</span> {{ Auth::guard('seller')->user()->phone }}</label>

                </div>
                <div class="form-group pb-2">
                    <label class="pro-label"><span>Address:</span> {{ Auth::guard('seller')->user()->address }}</label>

                </div>
                <div class="form-group pb-2">
                    <label class="pro-label"><span>City:</span> {{ Auth::guard('seller')->user()->city }}</label>

                </div>
                <div class="form-group pb-2">
                    <label class="pro-label"><span>State:</span> {{ Auth::guard('seller')->user()->state }}</label>

                </div>
                <div class="form-group pb-2">
                    <label class="pro-label"><span>Country:</span> {{ Auth::guard('seller')->user()->country }}</label>

                </div>
                <div class="form-group pb-2">
                    <label class="pro-label"><span>Shop Name:</span> {{ Auth::guard('seller')->user()->shop_name }}</label>

                </div>
                <div class="form-group pb-2">
                    <label class="pro-label"><span>Shop Address:</span>
                        {{ Auth::guard('seller')->user()->shop_address }}</label>

                </div>



            </div>
        </div>
        <!--End Signup topic -->






    </main>

    <script>
        $('.dropify').dropify({
            messages: {
                'default': 'Upload File',
                'replace': 'Drug',
            }

        });
    </script>
@endsection
