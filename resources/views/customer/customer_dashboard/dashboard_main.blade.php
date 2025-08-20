@extends('layouts.customer')
@section('customer-content')
    <!-- user sidebar -->
    <div class="user-pro-dashboard">

        <!-- Customer sidebar -->
        @include('customer.customer_dashboard.dashboard_partial.dashboard_sidebar')
        <!--End Customer sidebar -->

        <!-- content -->
        <section id="content">
            <!-- MAIN -->
            @yield('customer-dashboard-content')

            <!-- MAIN -->
        </section>
        <!-- content -->
    </div>
    <!--End user sidebar -->
@endsection
