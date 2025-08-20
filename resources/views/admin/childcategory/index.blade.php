@extends('layouts.admin')
@section('admin-content')
    <!-- all childcategory list -->
    <main>
        <h1 class="title">Childcategory</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Childcategory</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Childcategory List</a>
            </div>
            <div class="btnn">
                <a href="#" data-bs-toggle="modal" data-bs-target="#childcategoryModal">+Add New</a>
            </div>
        </div>

        <table id="" class="display nowrap ytable responsive" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Childcategory Name</th>
                    <th>Category Name</th>
                    <th>Subcategory Name</th>
                    <th>Action</th>
                </tr>

            </thead>
            <tbody>

            </tbody>

        </table>




    </main>
    <!-- Modal -->
    <div class="modal fade" id="childcategoryModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Childcategory</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('childcategory.store') }}" method="post" id="add-form">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Category/Subcategory</label><br />
                            <select class="modal-select form_shadow" name="subcategory_id" required>
                                @foreach ($category as $row)
                                    <option disabled="" style="color:red">{{ $row->category_name }}</option>
                                    @php
                                        $subcat = DB::table('subcategories')
                                            ->where('category_id', $row->id)
                                            ->get();
                                    @endphp
                                    @foreach ($subcat as $row)
                                        <option value="{{ $row->id }}">---{{ $row->subcategory_name }}</option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Childcategory Name</label><br />
                            <input class="modal-input form_shadow" type="text" name="childcategory_name"
                                placeholder="Childcategory Name" required />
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Childcategory</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="modal_body">

                </div>
            </div>
        </div>
    </div>



    <script src="{{ asset('public/backend') }}/main/js/jquery.min.js"></script>

    <script type="text/javascript">
        $(function childcategory() {
            var table = $('.ytable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('childcategory.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'childcategory_name',
                        name: 'childcategory_name'
                    },
                    {
                        data: 'category_name',
                        name: 'category_name'
                    },
                    {
                        data: 'subcategory_name',
                        name: 'subcategory_name'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: true,
                        searchable: true
                    },

                ]
            });
        });

        $('body').on('click', '.edit', function() {
            let childcategory_id = $(this).data('id');
            $.get("childcategory/edit/" + childcategory_id, function(data) {
                $("#modal_body").html(data);
            });
        });
    </script>
@endsection
