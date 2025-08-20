@extends('layouts.admin')
@section('admin-content')
    <!-- Campagin three add product-->
    <main>
        <h1 class="title">Campagin three</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Campagin three</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Campaign Three</a>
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
                            <a href="{{ route('campaign_three.product.remove', $row->id) }}" class="data-delete"
                                id="delete"><i class="fa-solid fa-trash-can"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
    <script src="{{ asset('public/backend') }}/main/js/jquery.min.js"></script>
@endsection
