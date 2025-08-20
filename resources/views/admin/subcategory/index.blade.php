@extends('layouts.admin')
@section('admin-content')
    <!-- subcategory add and list -->
    <main>
        <h1 class="title">Subcategory</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">subcategory</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Subcategory List</a>
            </div>
            <div class="btnn">
                <a href="#" data-bs-toggle="modal" data-bs-target="#subcategoryModal">+Add New</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Subcategory Name</th>
                    <th>Subcategory Slug</th>
                    <th>category Name</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($data as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->subcategory_name }}</td>
                        <td>{{ $row->subcategory_slug }}</td>
                        <!-- <td>{{ $row->category_name }}</td> -->
                        <td>{{ $row->category->category_name }}</td>
                        <td>
                            <a href="#" class="data-edit edit" data-id="{{ $row->id }}" data-bs-toggle="modal"
                                data-bs-target="#editModal"><i class="fa-regular fa-pen-to-square"></i></a>
                            <a href="{{ route('subcategory.delete', $row->id) }}" class="data-delete" id="delete"><i
                                    class="fa-solid fa-trash-can"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
    <!-- Modal -->
    <div class="modal fade" id="subcategoryModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Subcategory</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('subcategory.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Category Name</label><br />
                            <select class="modal-select form_shadow" name="category_id" id="" required>
                                @foreach ($category as $row)
                                    <option value="{{ $row->id }}">{{ $row->category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Subcategory Name</label><br />
                            <input class="modal-input form_shadow" type="text" name="subcategory_name"
                                placeholder="Subcategory Name" required />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn bt-submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Subcategory</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="modal_body">

                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('public/backend') }}/main/js/jquery-3.7.0.js"></script>
    <script type="text/javascript">
        $('body').on('click', '.edit', function() {
            let subcategory_id = $(this).data('id');
            $.get("subcategory/edit/" + subcategory_id, function(data) {
                $("#modal_body").html(data);
            });
        });
    </script>
@endsection
