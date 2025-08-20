@extends('layouts.admin')
@section('admin-content')
    <!-- Campaign three product list -->
    <main>
        <h1 class="title">Campaign Three</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Campaign Three</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Campaign Three Product List</a>
            </div>
            <div class="btnn">
                <a href="{{ route('campaign_three.product.list', $campaign_id) }}">+Show List</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Code</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($products as $key => $row)
                    @php
                        $exist = DB::table('campaign_three_products')
                            ->where('campaign_id', $campaign_id)
                            ->where('product_id', $row->id)
                            ->first();
                    @endphp
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->name }}</td>
                        <td><img src="{{ asset('public/backend/image/products/' . $row->thumbnail) }}" height="32"
                                width="32"></td>

                        <td>{{ $row->code }}</td>
                        <td>{{ $row->category_name }}</td>
                        <td>{{ $row->brand_name }}</td>
                        <td>{{ $row->selling_price }}</td>
                        <td>
                            @if ($exist)
                            @else
                                <a href="{{ route('add.product.to.campaign_three', [$row->id, $campaign_id]) }}"
                                    class="btn btn-success btn-sm"><i class="fas fa-plus"></i></a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
    <script src="{{ asset('public/backend') }}/main/js/jquery.min.js"></script>
@endsection
