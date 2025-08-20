@extends('layouts.admin')
@section('admin-content')
    <!-- inactive seller  -->
    <main>
        <h1 class="title">Inactive Seller</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Inactive Seller</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Inactive List</a>
            </div>
            <div class="btnn">
                <a href="#" data-bs-toggle="modal" data-bs-target="#categoryModal">Inactive Seller</a>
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
                @foreach ($inActiveSeller as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->owner_name }}</td>
                        <td>{{ $row->email }}</td>
                        <td>{{ Str::limit(strip_tags($row->shop_name), 15) }}</td>
                        <td>
                            @if (isset($row->shop_logo))
                                <img src="{{ asset($row->shop_logo) }}"
                                    style="object-fit: cover; height: 52px; width: 42px;">
                            @else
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
                            <a href="{{ route('inactive.seller.details', $row->id) }}" class="data-view">View Seller</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
@endsection
