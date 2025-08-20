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
    <!-- phone -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/intlTelInput/intlTelInput.css" />

    <!-- toastr -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/vendor/toastr/iziToast.min.css" />
    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/main.css" />


</head>

<body>


    @if (Session::has('error'))
        <div class="alert alert-warning alert-dismissible fade show m-5" role="alert">
            <strong>{{ session::get('error') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Signup topic -->
    <div class="signup-body">
        <div class="signup-form">
            <img src="{{ asset($setting->logo) }}" alt="">
            <h3>Create An Account</h3>
            <div class="sign-up">
                <form action="{{ route('customer.register.create') }}" method="Post">
                    @csrf
                    <div class="form-group pb-2">
                        <label for="">Full Name</label><br />
                        <input class="form_shadow" type="text" name="name" placeholder="Full Name" />
                    </div>
                    <div class="form-group pb-2">
                        <label for="">Email</label><br />
                        <input class="form_shadow" type="email" name="email" placeholder="Email" />
                        @error('email')
                            <p class="emsg">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group pb-2">
                        <label for="">Phone</label><br />
                        <input class="form_shadow phone" id="phone" type="tel" name="phone" />

                    </div>
                    <div class="form-group pb-2">
                        <label for="">Password</label><br />
                        <input class="form_shadow" type="password" name="password" placeholder="Password" />
                        @error('password')
                            <p class="emsg">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group pb-2">
                        <label for="">Confirm Password</label><br />
                        <input class="form_shadow" type="password" name="password_confirmation"
                            placeholder="Confirm Password" />
                    </div>


                    <div class="check-term-condition">
                        <input type="checkbox" id="check" name="checkbox" value="1" />
                        <label for="check">I agree to the terms and conditions</label>
                    </div>
                    @error('checkbox')
                        <p class="emsg">{{ $message }}</p>
                    @enderror
                    <button type="submit">Create Account</button>

                    <p>
                        Already have an account?
                        <a class="already-login" href="{{ route('customer_login_form') }}">Log In</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
    <!--End Signup topic -->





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
    <!-- phone -->
    <script src="{{ asset('public/customer') }}/js/intlTelInput/intlTelInput.min.js"></script>

    <!-- main js -->
    <script src="{{ asset('public/customer') }}/js/app.js"></script>



    <script>
        AOS.init();
    </script>

    <script>
        const phoneInputField = document.querySelector("#phone");
        const phoneInput = window.intlTelInput(phoneInputField, {
            utilsScript: "{{ asset('public/customer') }}/js/intlTelInput/utils.js",
        });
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
