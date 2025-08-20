@extends('layouts.admin')
@section('admin-content')
    <!-- admin access role -->
    <main>
        <h1 class="title">All Admin</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Admin</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Admin List</a>
            </div>
            <div class="btnn">
                <a href="#">All Admin</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Admin Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Avatar</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($admin_access as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->email }}</td>
                        <td>{{ $row->phone }}</td>
                        <td><img src="{{ asset($row->avatar) }}" height="52" width="42"></td>
                        <td>{{ $row->created_at }}</td>


                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
@endsection
