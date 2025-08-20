@extends('layouts.admin')
@section('admin-content')
    <!-- Page list -->
    <main>
        <h1 class="title">Page</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Page</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Page List</a>
            </div>
            <div class="btnn">
                <a href="{{ route('page.create') }}">+Add New</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Page Position</th>
                    <th>Page Name</th>
                    <th>Page Slug</th>
                    <th>Page Link</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($page as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->page_position }}</td>
                        <td>{{ $row->page_name }}</td>
                        <td>{{ $row->page_slug }}</td>
                        <td>{{ $row->page_link }}</td>
                        <td>
                            <a href="{{ route('page.edit', $row->id) }}" class="data-edit"><i
                                    class="fa-regular fa-pen-to-square"></i></a>
                            <a href="{{ route('page.delete', $row->id) }}" class="data-delete" id="delete"><i
                                    class="fa-solid fa-trash-can"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
@endsection
