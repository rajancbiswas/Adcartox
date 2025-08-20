<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset($setting->favicon) }}" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- dropify -->
    <link rel="stylesheet" type="text/css" href="{{ asset('public/seller') }}/main/css/dropify/dropify.min.css" />
    <!-- include summernote css/js -->
    <link href="{{ asset('public/seller') }}/main/css/summernote/summernote.min.css" rel="stylesheet" />

    <!-- font awesome -->
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/all.min.css" />


    <!-- bootstrap -->
    <link href="{{ asset('public/seller') }}/main/css/bootstrap/bootstrap.min.css" rel="stylesheet" />
    <!-- tag -->
    <link href="{{ asset('public/seller') }}/main/css/tagify/tagify.css" rel="stylesheet" type="text/css" />
    <!-- dataTable css -->
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/dataTable/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/dataTable/rowReorder.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/dataTable/responsive.dataTables.min.css">

    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('public/seller') }}/vendor/summernote/summernote-bs4.css" />
    <!-- toastr -->
    <link rel="stylesheet" href="{{ asset('public/seller') }}/vendor/toastr/iziToast.min.css" />
    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('public/seller') }}/main/css/main.css" />

    <title>{{ $setting->top_title }}</title>
</head>

<body>

    <!-- SIDEBAR -->
    @include('layouts.seller_partial.sidebar')
    <!-- SIDEBAR -->


    <section id="content">
        <!-- NAVBAR -->
        @include('layouts.seller_partial.navbar')
        <!-- NAVBAR -->

        <!-- MAIN -->
        @yield('seller-content')
        <!-- MAIN -->

    </section>
    <!-- NAVBAR -->

    <!-- bootstrap js -->
    <script src="{{ asset('public/seller') }}/main/js/jquery-3.4.1.slim.min.js"></script>

    <script src="{{ asset('public/seller') }}/main/js/popper.min.js"></script>
    <script src="{{ asset('public/seller') }}/main/js/bootstrap.min.js"></script>

    <!-- apexchartjs -->
    <script src="{{ asset('public/seller') }}/main/js/apexcharts.js"></script>
    <!-- dropify -->
    <script type="text/javascript" src="{{ asset('public/seller') }}/main/js/dropify.min.js"></script>
    <!-- jquery js -->
    <script src="{{ asset('public/seller') }}/main/js/jquery-3.7.0.js"></script>
    <!-- datatable -->
    <script src="{{ asset('public/seller') }}/main/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('public/seller') }}/main/js/dataTables.rowReorder.min.js"></script>
    <script src="{{ asset('public/seller') }}/main/js/dataTables.responsive.min.js"></script>

    <!-- sweetalert -->
    <script src="{{ asset('public/seller') }}/vendor/sweetalert/sweetalert.min.js"></script>
    <!-- summernote -->
    <script src="{{ asset('public/seller') }}/vendor/summernote/summernote-bs4.min.js"></script>
    <!-- toastr -->
    <script src="{{ asset('public/seller') }}/vendor/toastr/iziToast.min.js"></script>
    <!-- script -->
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
                color: 'green',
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
                icon: 'fa-regular fa-circle-check',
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
    <script>
        new DataTable('#example', {
            responsive: true,
            rowReorder: {
                selector: 'td:nth-child(2)'
            }
        });
    </script>

    <script>
        $('.dropify').dropify({
            messages: {
                'default': 'Upload File',
                'replace': 'Drug',
            }

        });
    </script>
    <!-- tag -->
    <script src="{{ asset('public/seller') }}/main/js/tagify.min.js"></script>
    <script src="{{ asset('public/seller') }}/main/js/tagify.polyfills.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var input = document.querySelector('input[name=tags]');
            var inpu = document.querySelector('input[name=color]');
            var inp = document.querySelector('input[name=size]');

            if (input && inpu && inp) {
                new Tagify(input);
                new Tagify(inpu);
                new Tagify(inp);
            }
        });
    </script>
</body>

</html>
