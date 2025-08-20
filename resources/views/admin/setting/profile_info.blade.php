@extends('layouts.admin')
@section('admin-content')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/backend') }}/main/css/dropify.css">
    <link rel="stylesheet" href="{{ asset('public/backend') }}/main/css/intlTelInput/intlTelInput.css" />
    <!-- admin profile update -->
    <main>
        <h1 class="title">Profile Update</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <!-- Signup topic -->
        <div class="signup-body">
            <div class="signup-form-data">
                <h3>Admin Profile Update</h3>
                <div class="sign-up">
                    <form action="{{ route('profile.setting.update') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group pb-2">
                            <label for="">Name</label><br />
                            <input class="form_shadow" type="text" placeholder="Name" name="name"
                                value="{{ $data->name }}" />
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

                        <div class="form-group pb-3">
                            <label for="">Profile Photo</label><br />
                            @if (file_exists(Auth::guard('admin')->user()->avatar))
                                <img src="{{ asset(Auth::guard('admin')->user()->avatar) }}" alt="">
                            @else
                                <img class="" src="{{ asset('public/admin/image/avatar/profile.png') }}"
                                    alt="">
                            @endif

                            <input type="file" class="form_shadow dropify" data-height="100" name="avatar" />
                            <input type="hidden" name="old_avatar" value="{{ $data->avatar }}">
                        </div>
                        <button type="submit" id="updateBtn">Update</button>
                    </form>
                </div>
            </div>
        </div>
        <!--End Signup topic -->






    </main>

    <script src="{{ asset('public/backend') }}/main/js/intlTelInput/intlTelInput.min.js"></script>

    <script type="text/javascript" src="{{ asset('public/backend') }}/main/js/dropify.min.js"></script>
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
            utilsScript: "{{ asset('public/backend') }}/main/js/intlTelInput/intlTelInput/utils.js",
        });
    </script>
@endsection
