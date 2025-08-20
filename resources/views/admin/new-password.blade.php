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

    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/vendor/summernote/summernote-bs4.css" />
    <!-- toastr -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/vendor/toastr/iziToast.min.css" />
    <!-- style -->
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

    <!-- new password topic -->
    <div class="signup-body">
        <div class="signup-form">
            <h5 style="text-align: center">Forget Password</h5>
            <p style="text-align: center">We will send a link to your email, use that link to reset password</p>
            <div class="sign-up">
                <form action="{{ route('admin.resets.password.post') }}" method = "post">
                    @csrf
                    <input type="text" name="token" hidden value="{{ $token }}">
                    <div class="form-group pb-2">
                        <label for="">Email</label><br />
                        <input class="form_shadow" type="email" name="email" placeholder="Email" />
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

                    <button type="submit">Submit</button>

                </form>
            </div>
        </div>
    </div>
    <!--End password topic -->


    <!-- bootstrap js -->
    <script src="{{ asset('public/backend') }}/main/js/jquery-3.4.1.slim.min.js"></script>

    <script src="{{ asset('public/backend') }}/main/js/popper.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/bootstrap.min.js"></script>

    <!-- apexchartjs -->
    <script src="{{ asset('public/backend') }}/main/js/apexcharts.js"></script>
    <!-- dropify -->
    <script type="text/javascript" src="{{ asset('public/backend') }}/main/js/dropify.min.js"></script>
    <!-- jquery -->
    <script src="{{ asset('public/backend') }}/main/js/jquery-3.7.0.js"></script>
    <!-- datatable js -->
    <script src="{{ asset('public/backend') }}/main/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/dataTables.rowReorder.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/dataTables.responsive.min.js"></script>
    <!-- sweetalert -->
    <script src="{{ asset('public/backend') }}/vendor/sweetalert/sweetalert.min.js"></script>
    <!-- summernote -->
    <script src="{{ asset('public/backend') }}/vendor/summernote/summernote-bs4.min.js"></script>
    <!-- toastr -->
    <script src="{{ asset('public/backend') }}/vendor/toastr/iziToast.min.js"></script>
    <!-- script -->
    <script src="{{ asset('public/backend') }}/main/js/script.js"></script>
    <script>
        $(function() {
            // Summernote
            $(".textarea").summernote();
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
                title: '',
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




</body>

</html>
