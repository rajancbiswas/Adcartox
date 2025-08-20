@extends('layouts.admin')
@section('admin-content')
    <!-- Page list -->
    <main>
        <h1 class="title">Blog</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Blog</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Blog List</a>
            </div>
            <div class="btnn">
                <a href="{{ route('blogs.create') }}">+Add New</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>


                    <th>SL</th>
                    <th>Image</th>
                    <th>Tag</th>
                    <th>Date</th>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Description</th>
                    <th>Active</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($data as $key => $row)
                    <tr>


                        <td>{{ $key + 1 }}</td>
                        <td>
                            <img src="{{ asset($row->image) }}" height="32" width="52">
                        </td>
                        <td>{{ Str::limit(strip_tags($row->tag), 15) }}</td>
                        <td>{{ Str::limit(strip_tags($row->date), 15) }}</td>
                        <td>{{ Str::limit(strip_tags($row->title), 15) }}</td>
                        <td>{{ Str::limit(strip_tags($row->slug), 15) }}</td>
                        <td>{{ Str::limit(strip_tags($row->description), 20) }}</td>

                        <td>
                            @if ($row->home_page == 1)
                                <span style="color:green;"><i class="fa-solid fa-house"></i> Active</span>
                            @else
                                <span style="color:red;"><i class="fa-solid fa-house"></i> Inactive</span>
                            @endif
                        </td>


                        <td>
                            <a href="{{ route('blogs.edit', $row->id) }}" class="data-edit"><i
                                    class="fa-regular fa-pen-to-square"></i></a>
                            <a href="{{ route('blogs.delete', $row->id) }}" class="data-delete" id="delete"><i
                                    class="fa-solid fa-trash-can"></i></a>



                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
@endsection
