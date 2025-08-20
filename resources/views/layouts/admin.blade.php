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

    <!-- font awesome -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/main/css/all.min.css" />


    <!-- bootstap -->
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
    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('public/backend') }}/main/css/main.css" />

    <title>{{ $setting->top_title }}</title>
</head>

<body>

    <!-- SIDEBAR -->
    @include('layouts.admin_partial.sidebar')
    <!-- SIDEBAR -->


    <section id="content">
        <!-- NAVBAR -->
        @include('layouts.admin_partial.navbar')
        <!-- NAVBAR -->

        <!-- MAIN -->
        @yield('admin-content')
        <!-- MAIN -->

    </section>
    <!-- NAVBAR -->
    <!-- bootstrap js -->
    <script src="{{ asset('public/backend') }}/main/js/jquery-3.4.1.slim.min.js"></script>

    <script src="{{ asset('public/backend') }}/main/js/popper.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/bootstrap.min.js"></script>

    <!-- apexchart js -->
    <script src="{{ asset('public/backend') }}/main/js/apexcharts.js"></script>
    <!-- dropify js -->
    <script type="text/javascript" src="{{ asset('public/backend') }}/main/js/dropify.min.js"></script>
    <!-- jquery -->
    <script src="{{ asset('public/backend') }}/main/js/jquery-3.7.0.js"></script>
    <!-- datatable -->
    <script src="{{ asset('public/backend') }}/main/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/dataTables.rowReorder.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/dataTables.responsive.min.js"></script>
    <!-- sweetalert -->
    <script src="{{ asset('public/backend') }}/vendor/sweetalert/sweetalert.min.js"></script>
    <!-- summernote -->
    <script src="{{ asset('public/backend') }}/vendor/summernote/summernote-bs4.min.js"></script>
    <!-- toastr -->
    <script src="{{ asset('public/backend') }}/vendor/toastr/iziToast.min.js"></script>
    <!-- main script js -->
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
    <!-- diiferent datatable -->
    <script>
        new DataTable('#example', {
            responsive: true,
            rowReorder: {
                selector: 'td:nth-child(2)'
            }
        });
    </script>
    <script>
        new DataTable('#example1', {
            responsive: true,
            rowReorder: {
                selector: 'td:nth-child(2)'
            }
        });
    </script>
    <script>
        new DataTable('#example2', {
            responsive: true,
            rowReorder: {
                selector: 'td:nth-child(2)'
            }
        });
    </script>
    <script>
        new DataTable('#example3', {
            responsive: true,
            rowReorder: {
                selector: 'td:nth-child(2)'
            }
        });
    </script>
    <script>
        new DataTable('#example4', {
            responsive: true,
            rowReorder: {
                selector: 'td:nth-child(2)'
            }
        });
    </script>
    <script>
        new DataTable('#example5', {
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
    <!-- tag  -->
    <script src="{{ asset('public/backend') }}/main/js/tagify.min.js"></script>
    <script src="{{ asset('public/backend') }}/main/js/tagify.polyfills.min.js"></script>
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
    
<script>
    const btn = document.getElementById('updateBtn');

    btn.addEventListener('click', function (e) {
        e.preventDefault();
        alert("This is demo mode. Update not allowed.");
    });

    // Even though disabled, we'll use a trick to simulate the click
    btn.disabled = false;
    btn.classList.add('disabled-demo');

    btn.addEventListener('mouseenter', function () {
        btn.style.cursor = 'not-allowed';
    });

    btn.addEventListener('click', function () {
        alert("🚫 This is demo mode. Update is disabled.");
    });
</script>

</body>

</html>
