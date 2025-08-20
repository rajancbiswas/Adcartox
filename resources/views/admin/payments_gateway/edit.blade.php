@extends('layouts.admin')
@section('admin-content')
    <!-- payment gateway -->
    <main>
        <h1 class="title">Payment Gateway</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <!-- Signup topic -->
        <div class="web-body">
            <div class="web-form-data">
                <h3>Payment Gateway Update</h3>

                <div class="payments-gateway">

                    <form action="{{ route('payment.gate.update') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $paygate->id }}">

                        <div class="pg-section">
                            <h6 class="title">AamerPay</h6>

                            <div class="form-group pb-2">
                                <label for="">StoreID</label><br />
                                <input class="form_shadow" type="text" name="store_id" value="{{ $paygate->store_id }}"
                                    required />
                                <small class="instructor">Type aamarpay gateway store ID</small>

                            </div>
                            <div class="form-group pb-2">
                                <label for="">Signature KEY</label><br />
                                <input class="form_shadow" type="text" name="signature_key"
                                    value="{{ $paygate->signature_key }}" required />
                                <small class="instructor">Paste aamarpay gateway Signature KEY</small>

                            </div>
                            <div class="check-term-condition pb-2">
                                <input type="checkbox" id="check" name="status" value="1"
                                    @if ($paygate->status == 1) checked @endif />
                                <label for="check">Live Server</label>
                                <small class="instructor">(If check then Live payment gateway)</small>

                            </div>
                        </div>


                        <div class="pg-section">
                            <h6 class="title">Stripe</h6>

                            <div class="form-group pb-2">
                                <label for="">Publisher Key</label><br />
                                <input class="form_shadow" type="text" name="stripe_publisher_key"
                                    value="{{ $paygate->stripe_publisher_key }}" required />
                                <small class="instructor">Paste Stripe gateway Publisher KEY</small>

                            </div>
                            <div class="form-group pb-2">
                                <label for="">Secret KEY</label><br />
                                <input class="form_shadow" type="text" name="stripe_secret_key"
                                    value="{{ $paygate->stripe_secret_key }}" required />
                                <small class="instructor">Paste Stripe gateway Secret KEY</small>

                            </div>
                            <div class="check-term-condition2 pb-2">
                                <input type="checkbox" id="check2" name="stripe_status" value="1"
                                    @if ($paygate->stripe_status == 1) checked @endif />
                                <label for="check2">Live Server</label>
                                <small class="instructor">(If check then Live payment gateway)</small>

                            </div>

                            <button class="sub-btn" id="updateBtn" type="submit">Update</button>
                        </div>
                    </form>
                </div>



            </div>
        </div>
        <!--End Signup topic -->

    </main>
@endsection
