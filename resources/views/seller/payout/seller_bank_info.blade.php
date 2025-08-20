@extends('layouts.seller')
@section('seller-content')
    <!-- seller bank info -->
    <main>
        <h1 class="title">Seller Bank</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('seller.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>
        <div class="title-btn">
            <div class="title">
                <a href="{{ route('sellers.bank.create') }}">Bank Create</a>
            </div>
            <div class="btnn">
                <a href="{{ route('sellers.bank.setting') }}">Bank Update</a>
            </div>
        </div>
        <!-- Signup topic -->
        <div class="signup-body">
            <div class="signup-form-data">
                <h3>Seller Bank Info</h3>
                @if ($data)
                    <div class="form-group pb-2">
                        <label class="pro-label"><span> Bank Name :</span>{{ $data->bank_name }}</label>
                    </div>


                    <div class="form-group pb-2">
                        <label class="pro-label"><span>Branch Name :</span>{{ $data->branch_name }}</label>

                    </div>
                    <div class="form-group pb-2">
                        <label class="pro-label"><span>Beneficiary Name :</span>{{ $data->beneficiary_name }}</label>

                    </div>
                    <div class="form-group pb-2">
                        <label class="pro-label"><span>Account Number :</span>{{ $data->account_number }}</label>

                    </div>
                    <div class="form-group pb-2">
                        <label class="pro-label"><span>Branch Code :</span>{{ $data->branch_code }}</label>

                    </div>
                    <div class="form-group pb-2">
                        <label class="pro-label"><span>Swift Code :</span>{{ $data->swift_code }}</label>

                    </div>
                    <div class="form-group pb-2">
                        <label class="pro-label"><span>Routing Number :</span>{{ $data->routing_number }}</label>

                    </div>
                    <div class="form-group pb-2">
                        <label class="pro-label"><span>Mobile Banking :</span>{{ $data->mobile_banking }}</label>

                    </div>
                @else
                    <p>No bank information found.</p>
                @endif


            </div>
        </div>
        <!--End Signup topic -->






    </main>
@endsection
