@extends('layouts.admin')
@section('admin-content')
    <!-- Newsletter subscriber -->

    <main>
        <h1 class="title">Newsletter Subscriber</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Newsletter Subscriber</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Newsletter Subscriber List</a>
            </div>
            <div class="btnn">
                <a href="#">All Newsletter Subscriber</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Email</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($subsciber as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->email }}</td>
                        <td>{{ $row->created_at }}</td>


                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
@endsection
