<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset($setting->favicon) }}" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- drofify -->
    <link rel="stylesheet" type="text/css" href="{{ asset('public/seller') }}/main/css/dropify/dropify.min.css" />
    <!-- include summernote css/js -->
    <link href="{{ asset('public/seller') }}/main/css/summernote/summernote.min.css" rel="stylesheet" />


    <!-- fontawesome -->
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/all.min.css" />


    <!-- bootstrap -->
    <link href="{{ asset('public/seller') }}/main/css/bootstrap/bootstrap.min.css" rel="stylesheet" />
    <!-- tag -->
    <link href="{{ asset('public/seller') }}/main/css/tagify/tagify.css" rel="stylesheet" type="text/css" />
    <!-- datatable -->
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/dataTable/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/dataTable/rowReorder.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/dataTable/responsive.dataTables.min.css">
    <!-- phone -->
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/intlTelInput/intlTelInput.css" />

    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('public/seller') }}/vendor/summernote/summernote-bs4.css" />
    <!-- toastr -->
    <link rel="stylesheet" href="{{ asset('public/seller') }}/vendor/toastr/iziToast.min.css" />
    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/main.css" />

    <title>{{ $setting->top_title }}</title>
</head>

<body>
    <!-- password reset throw email -->

    <div class="signup-body">
        <div class="password-reset">
            <h5 class="title">Password Reset</h5>
            <div class="pass-up">
                <p class="subinfo">If you've lost your password or wish to reset it,
                    use the link below to get started.</p>

                <a class="reset" href="{{ route('seller.resets.password', $token) }}">Reset Password</a>

                <p class="downinfo">If you did not request a password reset, you can safely ignore this email. Only a
                    person with access to your email can reset your account password.</p>
            </div>
        </div>
    </div>


    <!-- bootstrap -->
    <script src="{{ asset('public/seller') }}/main/js/jquery-3.4.1.slim.min.js"></script>

    <script src="{{ asset('public/seller') }}/main/js/popper.min.js"></script>
    <script src="{{ asset('public/seller') }}/main/js/bootstrap.min.js"></script>

    <!-- apex chartjs -->
    <script src="{{ asset('public/seller') }}/main/js/apexcharts.js"></script>
    <!-- dropify -->
    <script type="text/javascript" src="{{ asset('public/seller') }}/main/js/dropify.min.js"></script>
    <!-- jquery -->
    <script src="{{ asset('public/seller') }}/main/js/jquery-3.7.0.js"></script>
    <!-- datatable -->
    <script src="{{ asset('public/seller') }}/main/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('public/seller') }}/main/js/dataTables.rowReorder.min.js"></script>
    <script src="{{ asset('public/seller') }}/main/js/dataTables.responsive.min.js"></script>
    <!-- phone -->
    <script src="{{ asset('public/seller') }}/main/js/intlTelInput/intlTelInput.min.js"></script>
    <!-- sweetalert -->
    <script src="{{ asset('public/seller') }}/vendor/sweetalert/sweetalert.min.js"></script>
    <!-- summernote -->
    <script src="{{ asset('public/seller') }}/vendor/summernote/summernote-bs4.min.js"></script>
    <!-- toastr -->
    <script src="{{ asset('public/seller') }}/vendor/toastr/iziToast.min.js"></script>
    <!-- main js -->
    <script src="{{ asset('public/seller') }}/main/js/script.js"></script>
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
