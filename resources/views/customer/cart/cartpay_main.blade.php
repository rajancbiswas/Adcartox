@extends('layouts.customer')
@section('customer-content')
    <!-- ================ Multi Form Process ===================== -->

    <div class="multi_progress">

        <h1 class="text-center cart-to-process">Cart To Payment Process</h1>
        <!--With progress -->
        <!-- Steps cart -->
        @yield('cartpay-content')

        <!-- End Steps cart -->


    </div>




    <!-- ================ End Multi Form Process ===================== -->
@endsection
