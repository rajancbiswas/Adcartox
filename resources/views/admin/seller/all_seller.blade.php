@extends('layouts.admin')
@section('admin-content')
    <!-- all seller -->
    <main>
        <h1 class="title">All Seller</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">All Seller</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">All Seller</a>
            </div>
            <div class="btnn">
                <a href="#">All Seller</a>
            </div>
        </div>
        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Owner Name</th>
                    <th>Email</th>
                    <th>Shop Name</th>
                    <th>Shop Logo</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($all_seller as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->owner_name }}</td>
                        <td>{{ $row->email }}</td>
                        <td>{{ Str::limit(strip_tags($row->shop_name), 15) }}</td>
                        <td>
                            @if (isset($row->shop_logo))
                                <img class="" src="{{ asset($row->shop_logo) }}" alt=""
                                    style="object-fit: cover; height: 52px; width: 42px;">
                            @else
                                <img class="" src="{{ asset('public/backend/image/avatar/profile.png') }}"
                                    alt="" style="object-fit: cover; height: 52px; width: 42px;">
                            @endif
                        </td>
                        <td>
                            @if ($row->status == 1)
                                <h6 class="seller_active">Active</h6>
                            @else
                                <h6 class="seller_inactive">Inactive</h6>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('seller.details', $row->id) }}" class="data-view">Seller Details</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
@endsection
