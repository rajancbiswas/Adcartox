@extends('layouts.admin')
@section('admin-content')
    <!-- policy list -->
    <main>
        <h1 class="title">Policy</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Policy</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Policy List</a>
            </div>
            <div class="btnn">
                <a href="{{ route('policy.create') }}">+Add New</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Policy Name</th>
                    <th>Policy Slug</th>
                    <th>Policy Title</th>
                    <th>Policy Description</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($policy as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->policy_name }}</td>
                        <td>{{ $row->policy_slug }}</td>
                        <td>{{ $row->policy_title }}</td>
                        <td>{!! $row->policy_description !!}</td>
                        <td>
                            <a href="{{ route('policy.edit', $row->id) }}" class="data-edit"><i
                                    class="fa-regular fa-pen-to-square"></i></a>
                            <a href="{{ route('policy.delete', $row->id) }}" class="data-delete" id="delete"><i
                                    class="fa-solid fa-trash-can"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
@endsection
