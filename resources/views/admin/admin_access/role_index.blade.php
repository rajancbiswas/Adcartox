@extends('layouts.admin')
@section('admin-content')
    <!-- admin access role list -->

    <main>
        <h1 class="title">All Role Admin</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Admin</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Admin Role List</a>
            </div>
            <div class="btnn">
                <a href="{{ route('admin.role.create') }}">Role Create</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role (permission)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($role_access as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->email }}</td>
                        <td>
                            @if ($row->category == 1)
                                <span class="badge badge-success">category</span>
                            @endif
                            @if ($row->product == 1)
                                <span class="badge badge-success">product</span>
                            @endif
                            @if ($row->offer == 1)
                                <span class="badge badge-success">offer</span>
                            @endif
                            @if ($row->orders == 1)
                                <span class="badge badge-success">order</span>
                            @endif
                            @if ($row->customer == 1)
                                <span class="badge badge-success">customer</span>
                            @endif
                            @if ($row->ticket == 1)
                                <span class="badge badge-success">ticket</span>
                            @endif
                            @if ($row->report == 1)
                                <span class="badge badge-success">report</span>
                            @endif
                            @if ($row->setting == 1)
                                <span class="badge badge-success">setting</span>
                            @endif
                            @if ($row->userrole == 1)
                                <span class="badge badge-success">userrole</span>
                            @endif
                        </td>

                        <td>

                            <a href="{{ route('admin.role.edit', $row->id) }}" class="data-edit edit"><i
                                    class="fa-regular fa-pen-to-square"></i></a>
                            <a href="" class="data-delete" id="delete"><i
                                    class="fa-solid fa-trash-can"></i></a>
                                    {{-- {{ route('admin.role.delete', $row->id) }} --}}
                        </td>
                    </tr>

                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
@endsection
