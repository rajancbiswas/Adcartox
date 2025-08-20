@extends('layouts.admin')
@section('admin-content')
    <!-- shop sale product list -->
    <main>
        <h1 class="title">Shop Sale</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Shop sale</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Shop Sale Product List</a>
            </div>
            <div class="btnn">
                <a href="{{ route('shop_sale.product.list', $shop_id) }}">+Show List</a>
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
                        $exist = DB::table('shop_sale_products')
                            ->where('shop_id', $shop_id)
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
                                <a href="{{ route('add.product.to.shop_sale', [$row->id, $shop_id]) }}"
                                    class="btn btn-success btn-sm"><i class="fas fa-plus"></i></a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>

    <script src="{{ asset('public/backend') }}/main/js/jquery-3.7.0.js"></script>
@endsection
