@extends('layouts.customer')
@section('customer-content')

<div class="policy-viewer">
    <div class="policy-bg">
    <div class="policy-view-title">
        <h6>{{ $policyview->policy_title }}</h6>
    </div>
    <div class="policy-view-description">
    {!! $policyview->policy_description !!}
    </div>
    </div>
</div>







 


@endsection
