<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset($setting->favicon) }}" />
    <title>{{ $setting->top_title }}</title>

    <!-- font-awesome -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/fontawesome/all.min.css" />
    <!-- bootstrap -->
    <link href="{{ asset('public/customer') }}/css/bootstrap 5.3.0/bootstrap.min.css" rel="stylesheet" />
    <!-- fontawesome -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/font-awesome 6.4.0/all.min.css" />
    <!-- aos -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/vendor/aos/aos.css" />
    <!-- Link Swiper's CSS -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/swiper/swiper-bundle.min.css" />
    <!--datatable jquery -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/dataTable/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/dataTable/rowReorder.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/dataTable/responsive.dataTables.min.css">
    <!-- ajax jquery -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/ajax/jquery-ui.css" type="text/css"
        media="all" />

    <!-- toastr -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/vendor/toastr/iziToast.min.css" />
    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/main.css" />

</head>

<body>
    <!-- Signin topic -->
    <div class="signup-body">
        <div class="signup-form">
            <img src="{{ asset($setting->logo) }}" alt="">
            <p style="text-align: center">Login to your account</p>
            <div class="sign-up">
                <form action="{{ route('customer.login') }}" method = "post">
                    @csrf
                    <div class="form-group pb-2">
                        <label for="">Email</label><br />
                        <input class="form_shadow" type="email" name="email" placeholder="Email"
                            @if (isset($_COOKIE['email'])) value="{{ $_COOKIE['email'] }}" @endif />
                    </div>
                    <div class="form-group pb-2">
                        <label for="">Password</label><br />
                        <input class="form_shadow" type="password" name="password" placeholder="Password"
                            @if (isset($_COOKIE['password'])) value="{{ $_COOKIE['password'] }}" @endif />
                    </div>

                    <div class="remember-forgot">
                        <div class="check-term-condition">
                            <input type="checkbox" id="check" name="remember"
                                @if (isset($_COOKIE['email'])) checked="" @endif />
                            <label for="check">Remember me</label>
                        </div>
                        <p><a class="" href="{{ route('forget.password') }}">Forgot Password?</a></p>
                    </div>

                    <button type="submit">Login</button>

                    <p>
                        Not have an account?
                        <a class="already-login" href="{{ route('customer.register') }}">Register</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
    <!--End Signin topic -->





    <!-- bootstrap js -->
    <script src="{{ asset('public/customer') }}/js/jquery/jquery-3.4.1.slim.min.js"></script>
    <script src="{{ asset('public/customer') }}/js/bootstrap/popper.min.js"></script>
    <script src="{{ asset('public/customer') }}/js/bootstrap/bootstrap.min.js"></script>

    <!-- Swiper JS -->
    <script src="{{ asset('public/customer') }}/js/swiper/swiper-bundle.min.js"></script>
    <!-- aos -->
    <script src="{{ asset('public/customer') }}/vendor/aos/aos.js"></script>
    <!-- sweetalert JS -->
    <script src="{{ asset('public/customer') }}/vendor/sweetalert/sweetalert.min.js"></script>
    <!-- jquery -->
    <script src="{{ asset('public/customer') }}/js/jquery/jquery.min.js"></script>
    <!-- toastr -->
    <script src="{{ asset('public/customer') }}/vendor/toastr/iziToast.min.js"></script>
    <!-- fontawesome -->
    <script src="{{ asset('public/customer') }}/js/fontawesome/all.min.js"></script>
    <!-- address js -->
    <script src="{{ asset('public/customer') }}/js/address.js"></script>
    <!-- image zoom js -->
    <script src="{{ asset('public/customer') }}/js/zoom/jquery.js"></script>
    <script src="{{ asset('public/customer') }}/js/zoom/zoom.js"></script>
    <script src="{{ asset('public/customer') }}/js/zoom/script.js"></script>
    <!-- datatable js -->
    <script src="{{ asset('public/customer') }}/js/dataTable/jquery.dataTables.min.js"></script>
    <script src="{{ asset('public/customer') }}/js/dataTable/dataTables.rowReorder.min.js"></script>
    <script src="{{ asset('public/customer') }}/js/dataTable/dataTables.responsive.min.js"></script>
    <script src="{{ asset('public/customer') }}/js/ajax/jquery-ui.min.js" type="text/javascript"></script>
    <!-- main js -->
    <script src="{{ asset('public/customer') }}/js/app.js"></script>
    <script>
        AOS.init();
    </script>

    <!-- Toastr Notification -->
    @if (session()->get('success'))
        <script>
            iziToast.show({
                position: 'topRight',
                color: 'green', // blue, red, green, yellow
                progressBarColor: 'green',
                transitionIn: 'bounceInLeft',
                timeout: 3000,
                icon: 'fa-regular fa-circle-check',
                message: '{{ session()->get('success') }}'
            });
        </script>
    @endif

    @if (session()->get('error'))
        <script>
            iziToast.show({
                position: 'topRight',
                color: 'red',
                progressBarColor: 'red',
                transitionIn: 'bounceInLeft',
                timeout: 3000,
                icon: 'fa-solid fa-triangle-exclamation',
                message: '{{ session()->get('error') }}'
            });
        </script>
    @endif
    <!--End Toastr Notification -->

    <!-- SweetAlert -->
    <script>
        $(document).on("click", "#logout", function(e) {
            e.preventDefault();
            var link = $(this).attr("href");
            swal({
                    title: "Are you Want to logout?",
                    text: "",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        window.location.href = link;
                    } else {
                        swal("Not Logout!");
                    }
                });
        });
    </script>
    <!--End SweetAlert -->
    <!-- SweetAlert Delete -->
    <script>
        $(document).on("click", "#delete", function(e) {
            e.preventDefault();
            var link = $(this).attr("href");
            swal({
                    title: "Are you Want to Delete?",
                    text: "",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        window.location.href = link;
                    } else {
                        swal("Not Delete!");
                    }
                });
        });
    </script>
    <!--End SweetAlert -->

</body>

</html>
