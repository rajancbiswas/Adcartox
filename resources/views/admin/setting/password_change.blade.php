@extends('layouts.admin')
@section('admin-content')
    <!--admin password change -->
    <main>
        <h1 class="title">Admin Password Change</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <!-- Signup topic -->
        <div class="signup-body">
            <div class="signup-form-data">
                <h3>Password Change</h3>
                <div class="sign-up">
                    <form action="{{ route('profile.password.update') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group pb-2">
                            <label for="">Current Password</label><br />
                            <input class="form_shadow" type="password" name="old_password" placeholder="Current Password" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">New Password</label><br />
                            <input class="form_shadow" type="password" name="password" placeholder="New Password" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Confirm Password</label><br />
                            <input class="form_shadow" type="password" name="password_confirmation"
                                placeholder="Confirm Password" />
                        </div>

                        <button id="updateBtn" type="submit" disabled>Update</button>
                    </form>
                </div>
            </div>
        </div>
        <!--End Signup topic -->






    </main>
    
@endsection
