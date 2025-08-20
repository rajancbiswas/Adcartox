@extends('layouts.seller')
@section('seller-content')
    <!-- all review -->
    <main>
        <h1 class="title">All Review</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('seller.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Orders</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Product Review List</a>
            </div>
            <div class="btnn">
                <a href="#">Product Review List</a>
            </div>
        </div>
        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Product Name</th>
                    <th>Customer</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Time</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($all_review as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->product->name }}</td>
                        <td>{{ $row->customer->name }}</td>
                        <td>{{ $row->rating }}</td>
                        <td>{{ $row->review }}</td>
                        <td>{{ $row->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </main>
@endsection
