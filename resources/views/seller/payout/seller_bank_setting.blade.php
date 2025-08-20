@extends('layouts.seller')
@section('seller-content')
    <!-- bank info -->

    <main>
        <h1 class="title">Bank Information Update</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('seller.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">bank</a></li>
        </ul>

        <!-- Signup topic -->
        <div class="signup-body">
            <div class="signup-form-data">
                <h3>Bank Information Update</h3>
                <div class="sign-up">
                    <form action="{{ route('sellers.update.bank.setting') }}" method="post">
                        @csrf

                        <div class="form-group pb-2">
                            <label for="">Bank Name</label><br />
                            <input class="form_shadow" type="text" placeholder="Bank Name" name="bank_name"
                                value="{{ $data->bank_name }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Branch Name</label><br />
                            <input class="form_shadow" type="text" placeholder="Branch Name" name="branch_name"
                                value="{{ $data->branch_name }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Beneficiary Name</label><br />
                            <input class="form_shadow" type="text" placeholder="Beneficiary Name" name="beneficiary_name"
                                value="{{ $data->beneficiary_name }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Account Number</label><br />
                            <input class="form_shadow" type="text" name="account_number" placeholder="Account Number"
                                value="{{ $data->account_number }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Branch Code</label><br />
                            <input class="form_shadow" type="text" name="branch_code" placeholder="Branch Code"
                                value="{{ $data->branch_code }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Swift Code</label><br />
                            <input class="form_shadow" type="text" name="swift_code" placeholder="Swift Code"
                                value="{{ $data->swift_code }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Routing Number</label><br />
                            <input class="form_shadow" type="text" name="routing_number" placeholder="Routing Number"
                                value="{{ $data->routing_number }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Mobile Banking</label><br />
                            <input class="form_shadow" type="text" name="mobile_banking"
                                placeholder="Mobile Banking(Bkash)" value="{{ $data->mobile_banking }}" />

                        </div>


                        <button type="submit">Update</button>
                    </form>
                </div>
            </div>
        </div>
        <!--End Signup topic -->






    </main>
@endsection
