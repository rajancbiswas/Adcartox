@extends('layouts.admin')
@section('admin-content')
    <!-- admin profile view -->
    <main>
        <h1 class="title">Profile View</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>
        <div class="title-btn">
            <div class="title">
                <a href="#">Profile View</a>
            </div>
            <div class="btnn">
                <a href="{{ route('profile.setting') }}">Profile Update</a>
            </div>
        </div>
        <!-- Signup topic -->
        <div class="signup-body">
            <div class="signup-form-data">
                <h3>Admin Profile View</h3>

                @if (file_exists(Auth::guard('admin')->user()->avatar))
                    <img src="{{ asset(Auth::guard('admin')->user()->avatar) }}" alt="">
                @else
                    <img class="" src="{{ asset('public/backend/image/avatar/profile.png') }}" alt="">
                @endif

                <div class="form-group pb-2">
                    <label class="pro-label"><span>Name:</span> {{ Auth::guard('admin')->user()->name }}</label>
                </div>


                <div class="form-group pb-2">
                    <label class="pro-label"><span>Email:</span> {{ Auth::guard('admin')->user()->email }}</label>

                </div>
                <div class="form-group pb-2">
                    <label class="pro-label"><span>Phone:</span> {{ Auth::guard('admin')->user()->phone }}</label>

                </div>



            </div>
        </div>
        <!--End Signup topic -->






    </main>
@endsection
