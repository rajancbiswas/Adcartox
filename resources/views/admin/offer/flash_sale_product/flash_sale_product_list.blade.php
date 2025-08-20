@extends('layouts.admin')
@section('admin-content')
    <!-- Flash sale product add  -->
    <main>
        <h1 class="title">Flash Sale</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">flash sale</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Flash Sale</a>
            </div>
            <div class="btnn">
                <a href="">Added Product List</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Code</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>


                @foreach ($products as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->name }}</td>
                        <td><img src="{{ asset('public/backend/image/products/' . $row->thumbnail) }}" height="32"
                                width="32"></td>
                        <td>{{ $row->code }}</td>
                        <td>{{ $row->price }}</td>
                        <td>
                            <a href="{{ route('flash_sale.product.remove', $row->id) }}" class="data-delete"
                                id="delete"><i class="fa-solid fa-trash-can"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
@endsection
