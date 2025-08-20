@extends('layouts.seller')
@section('seller-content')
    <!-- all payout -->
    <main>
        <h1 class="title">All Payout</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('seller.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Payout</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Payout</a>
            </div>
            <div class="btnn">

                <a href="#">Payout</a>

            </div>

        </div>
        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Request Date</th>
                    <th>Payment Date</th>
                    <th>Amount</th>
                    <th>Paid by(trxID)</th>
                    <th>Description</th>


                </tr>
            </thead>
            <tbody>
                @foreach ($withdraw_review as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->created_at }}</td>
                        <td>{{ $row->updated_at }}</td>
                        <td>${{ $row->amount }}</td>
                        <td>{{ $row->transaction_by }}</td>
                        <td>{{ Str::limit(strip_tags($row->admin_description), 15) }}</td>

                    </tr>
                @endforeach


            </tbody>

        </table>


    </main>
@endsection
