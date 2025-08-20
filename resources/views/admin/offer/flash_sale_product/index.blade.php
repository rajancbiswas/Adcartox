@extends('layouts.admin')
@section('admin-content')
    <!-- Flash sale list -->
    <main>
        <h1 class="title">Flash Sale</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">flash sale</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Flash Sale Product List</a>
            </div>
            <div class="btnn">
                <a href="{{ route('flash_sale.product.list', $flash_id) }}">+Show List</a>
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
                        $exist = DB::table('flash_sale_products')
                            ->where('flash_id', $flash_id)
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
                                <a href="{{ route('add.product.to.flash_sale', [$row->id, $flash_id]) }}"
                                    class="btn btn-success btn-sm"><i class="fas fa-plus"></i></a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
@endsection
