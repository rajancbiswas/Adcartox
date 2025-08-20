@extends('layouts.admin')
@section('admin-content')
    <!-- warehouse list -->
    <main>
        <h1 class="title">Warehouse</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Warehouse</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Warehouse List</a>
            </div>
            <div class="btnn">
                <a href="#" data-bs-toggle="modal" data-bs-target="#warehouseModal">+Add New</a>
            </div>
        </div>

        <table id="" class="display nowrap ytable responsive" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Warehouse Name</th>
                    <th>Warehouse Address</th>
                    <th>Warehouse Phone</th>
                    <th>Action</th>
                </tr>

            </thead>
            <tbody>

            </tbody>

        </table>




    </main>
    <!-- Modal -->
    <div class="modal fade" id="warehouseModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Warehouse</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('warehouse.store') }}" method="post" id="add-form">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Warehouse Name</label><br />
                            <input class="modal-input form_shadow" type="text" name="warehouse_name" placeholder="Name"
                                required />
                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Warehouse Address</label><br />
                            <input class="modal-input form_shadow" type="text" name="warehouse_address"
                                placeholder="Address" required />
                        </div>
                        <div>
                            <label for="" class="pb-1">Warehouse Phone</label><br />
                            <input class="modal-input form_shadow" type="tel" name="warehouse_phone" placeholder="Phone"
                                required />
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Warehouse</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="modal_body">

                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('public/backend') }}/main/js/jquery-3.7.0.js"></script>

    <script type="text/javascript">
        $(function warehouse() {
            var table = $('.ytable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('warehouse.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'warehouse_name',
                        name: 'warehouse_name'
                    },
                    {
                        data: 'warehouse_address',
                        name: 'warehouse_address'
                    },
                    {
                        data: 'warehouse_phone',
                        name: 'warehouse_phone'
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
            let warehouse_id = $(this).data('id');
            $.get("warehouse/edit/" + warehouse_id, function(data) {
                $("#modal_body").html(data);
            });
        });
    </script>
@endsection
