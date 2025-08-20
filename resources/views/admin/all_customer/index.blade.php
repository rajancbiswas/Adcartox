@extends('layouts.admin')
@section('admin-content')
    <!-- all customer list -->

    <main>
        <h1 class="title">Customer</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Customer</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Customer List</a>
            </div>
            <div class="btnn">
                <a href="#">All Customer</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($all_customer as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->email }}</td>
                        <td>{{ $row->phone }}</td>
                        <td>{{ $row->address }}</td>
                        <td>{{ $row->city }}</td>
                        <td>{{ $row->created_at }}</td>


                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
@endsection
