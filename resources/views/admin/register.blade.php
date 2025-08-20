<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset($setting->favicon) }}" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- dropify -->
    <link rel="stylesheet" type="text/css" href="{{ asset('public/backend') }}/main/css/dropify/dropify.min.css" />
    <!-- include summernote css/js -->
    <link href="{{ asset('public/backend') }}/main/css/summernote/summernote.min.css" rel="stylesheet" />

    <!-- fontawesome -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/main/css/all.min.css" />


    <!-- bootstrap -->
    <link href="{{ asset('public/backend') }}/main/css/bootstrap/bootstrap.min.css" rel="stylesheet" />
    <!-- tag -->
    <link href="{{ asset('public/backend') }}/main/css/tagify/tagify.css" rel="stylesheet" type="text/css" />
    <!-- datatable -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/main/css/dataTable/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/backend') }}/main/css/dataTable/rowReorder.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/backend') }}/main/css/dataTable/responsive.dataTables.min.css">
    <!-- phone js -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/main/css/intlTelInput/intlTelInput.css" />

    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/vendor/summernote/summernote-bs4.css" />
    <!-- toastr -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/vendor/toastr/iziToast.min.css" />
    <!-- main style css -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/main/css/main.css" />
    <title>{{ $setting->top_title }}</title>
</head>

<body>


    @if (Session::has('error'))
        <div class="alert alert-warning alert-dismissible fade show m-5" role="alert">
            <strong>{{ session::get('error') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    <!-- register topic -->
    <div class="signup-body">
        <div class="signup-form">
            <img src="{{ asset('public/backend') }}/image/matrix-logo.png" alt="">
            <h3>Admin Registration</h3>
            <div class="sign-up">
                <form action="{{ route('admin.register.create') }}" method = "post">
                    @csrf
                    <div class="form-group pb-2">
                        <label for="">Full Name</label><br />
                        <input class="form_shadow" type="text" name="name" placeholder="Full Name" required />
                    </div>
                    <div class="form-group pb-2">
                        <label for="">Email</label><br />
                        <input class="form_shadow" type="email" name="email" placeholder="Email" required />
                    </div>
                    <div class="form-group pb-2">
                        <label for="">Phone</label><br />
                        <input class="form_shadow" id="phone" name="phone" type="tel" required />

                    </div>
                    <div class="form-group pb-2">
                        <label for="">Password</label><br />
                        <input class="form_shadow" type="password" name="password" placeholder="Password" required />
                        @error('password')
                            <p class="emsg">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group pb-2">
                        <label for="">Confirm Password</label><br />
                        <input class="form_shadow" type="password" placeholder="Confirm Password"
                            name="password_confirmation" required />
                    </div>

                    <div class="check-term-condition">
                        <input type="checkbox" id="terms" name="checkbox" value="1" />
                        <label for="check">I agree to the terms and conditions</label><br>
                    </div>
                    @error('checkbox')
                        <p class="emsg">{{ $message }}</p>
                    @enderror

                    <button type="submit">Create Account</button>

                    <p>
                        Already have an account?
                        <a class="already-login" href="{{ route('login_form') }}">Log In</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
    <!--End register topic -->

    <!-- bootstrap js -->
    <script src="{{ asset('public/backend') }}/main/js/jquery-3.4.1.slim.min.js"></script>

    <script src="{{ asset('public/backend') }}/main/js/popper.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/bootstrap.min.js"></script>
    <!-- apexchart js -->
    <script src="{{ asset('public/backend') }}/main/js/apexcharts.js"></script>
    <!-- dropify -->
    <script type="text/javascript" src="{{ asset('public/backend') }}/main/js/dropify.min.js"></script>
    <!-- jquery -->
    <script src="{{ asset('public/backend') }}/main/js/jquery-3.7.0.js"></script>
    <!-- datatable js -->
    <script src="{{ asset('public/backend') }}/main/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/dataTables.rowReorder.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/dataTables.responsive.min.js"></script>
    <!-- phone js -->
    <script src="{{ asset('public/backend') }}/main/js/intlTelInput/intlTelInput.min.js"></script>
    <!-- sweetalert -->
    <script src="{{ asset('public/backend') }}/vendor/sweetalert/sweetalert.min.js"></script>
    <!-- summernote -->
    <script src="{{ asset('public/backend') }}/vendor/summernote/summernote-bs4.min.js"></script>
    <!-- toastr -->
    <script src="{{ asset('public/backend') }}/vendor/toastr/iziToast.min.js"></script>
    <!-- scripts -->
    <script src="{{ asset('public/backend') }}/main/js/script.js"></script>
    <script>
        $(function() {
            // Summernote
            $(".textarea").summernote();
        });
    </script>
    <script>
        const phoneInputField = document.querySelector("#phone");
        const phoneInput = window.intlTelInput(phoneInputField, {
            utilsScript: "{{ asset('public/backend') }}/main/js/intlTelInput/intlTelInput/utils.js",
        });
    </script>


</body>

</html>
