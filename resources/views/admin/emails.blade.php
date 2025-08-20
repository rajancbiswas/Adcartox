<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset($setting->favicon) }}" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- drofify -->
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
    <!-- toaster -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/vendor/toastr/iziToast.min.css" />
    <!-- main style css -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/main/css/main.css" />
    <title>{{ $setting->top_title }}</title>
</head>

<body>

    <!-- password reset email -->
    <div class="signup-body">
        <div class="password-reset">
            <h5 class="title">Password Reset</h5>
            <div class="pass-up">
                <p class="subinfo">If you've lost your password or wish to reset it,
                    use the link below to get started.</p>

                <a class="reset" href="{{ route('admin.resets.password', $token) }}">Reset Password</a>

                <p class="downinfo">If you did not request a password reset, you can safely ignore this email. Only a
                    person with access to your email can reset your account password.</p>
            </div>
        </div>
    </div>




    <!-- bootstrap js -->
    <script src="{{ asset('public/backend') }}/main/js/jquery-3.4.1.slim.min.js"></script>

    <script src="{{ asset('public/backend') }}/main/js/popper.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/bootstrap.min.js"></script>
    <!-- appexchartjs -->
    <script src="{{ asset('public/backend') }}/main/js/apexcharts.js"></script>
    <!-- drofify js -->
    <script type="text/javascript" src="{{ asset('public/backend') }}/main/js/dropify.min.js"></script>
    <!-- jquery js -->
    <script src="{{ asset('public/backend') }}/main/js/jquery-3.7.0.js"></script>
    <!-- datatable js -->
    <script src="{{ asset('public/backend') }}/main/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/dataTables.rowReorder.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/dataTables.responsive.min.js"></script>

    <!-- sweetalert js -->
    <script src="{{ asset('public/backend') }}/vendor/sweetalert/sweetalert.min.js"></script>
    <!-- summernote -->
    <script src="{{ asset('public/backend') }}/vendor/summernote/summernote-bs4.min.js"></script>
    <!-- toaster -->
    <script src="{{ asset('public/backend') }}/vendor/toastr/iziToast.min.js"></script>
    <!-- js script -->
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
