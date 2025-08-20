@extends('layouts.admin')
@section('admin-content')
    <!-- Pickup point -->
    <main>
        <h1 class="title">Pickup-Point</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Pickup-Point</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Pickup-Point List</a>
            </div>
            <div class="btnn">
                <a href="#" data-bs-toggle="modal" data-bs-target="#addModal">+Add New</a>
            </div>
        </div>

        <table id="table" class="display nowrap ytable responsive" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Pickup Point</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Phone 2</th>
                    <th>Action</th>
                </tr>

            </thead>
            <tbody>

            </tbody>

        </table>
        <form id="deleted_form" action="" method="post">
            @method('DELETE')
            @csrf
        </form>




    </main>

    <!-- Modal -->
    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Pickup Point</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('pickup.point.store') }}" method="post" id="add_form">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Pickup Point Name</label><br />
                            <input class="modal-input form_shadow" type="text" name="pickup_point_name"
                                placeholder="Pickup Point Name" required />
                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Pickup Point Address</label><br />
                            <input class="modal-input form_shadow" type="text" name="pickup_point_address"
                                placeholder="Pickup Point Address" required />
                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Pickup Point Phone</label><br />
                            <input class="modal-input form_shadow" type="text" name="pickup_point_phone"
                                placeholder="Pickup Point Phone" required />
                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Pickup Point Phone 2</label><br />
                            <input class="modal-input form_shadow" type="text" name="pickup_point_phone_two"
                                placeholder="Pickup Point 2" required />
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Pickup Point</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="modal_body">

                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('public/backend') }}/main/js/jquery.min.js"></script>

    <script type="text/javascript">
        $(function pickuppoint() {
            var table = $('.ytable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('pickup.point.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'pickup_point_name',
                        name: 'pickup_point_name'
                    },
                    {
                        data: 'pickup_point_address',
                        name: 'pickup_point_address'
                    },
                    {
                        data: 'pickup_point_phone',
                        name: 'pickup_point_phone'
                    },
                    {
                        data: 'pickup_point_phone_two',
                        name: 'pickup_point_phone_two'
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


        //store coupon ajax call
        $('#add_form').submit(function(e) {
            e.preventDefault();
            var url = $(this).attr('action');
            var request = $(this).serialize();
            $.ajax({
                url: url,
                type: 'post',
                async: false,
                data: request,
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Inserted!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });
                    $('#add_form')[0].reset();
                    $('#addModal').modal('hide');
                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        $('body').on('click', '.edit', function() {
            let id = $(this).data('id');
            $.get("pickup-point/edit/" + id, function(data) {
                $("#modal_body").html(data);
            });
        });






        $(document).ready(function() {
            $(document).on('click', '#delete_pickuppoint', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                $("#deleted_form").attr('action', url);
                swal({
                        title: "Are you sure?",
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    })
                    .then((willDelete) => {
                        if (willDelete) {
                            $("#deleted_form").submit();
                        } else {
                            swal("Data is safe!");
                        }
                    });
            });

            //data passed through here
            $('#deleted_form').submit(function(e) {
                e.preventDefault();
                var url = $(this).attr('action');
                var request = $(this).serialize();
                $.ajax({
                    url: url,
                    type: 'post',
                    async: false,
                    data: request,
                    success: function(data) {
                        iziToast.error({
                            message: 'Successfully Deleted!',
                            position: 'topRight',
                            color: 'red',
                            progressBarColor: 'red',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                            icon: 'fa-regular fa-circle-check',
                        });
                        $('#deleted_form')[0].reset();
                        $('#table').DataTable().ajax.reload()
                    }
                });
            });
        });
    </script>
@endsection
