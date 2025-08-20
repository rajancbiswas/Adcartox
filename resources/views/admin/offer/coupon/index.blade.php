@extends('layouts.admin')
@section('admin-content')
    <!-- Coupon set -->
    <main>
        <h1 class="title">Coupon</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Coupon</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Coupon List</a>
            </div>
            <div class="btnn">
                <a href="#" data-bs-toggle="modal" data-bs-target="#addModal">+Add New</a>
            </div>
        </div>

        <table id="table" class="display nowrap ytable responsive" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Coupon Code</th>
                    <th>Coupon Type</th>
                    <th>Coupon Amount</th>
                    <th>Coupon Date</th>
                    <th>Status</th>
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Coupon</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('coupon.store') }}" method="post" id="add_form">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Coupon Code</label><br />
                            <input class="modal-input form_shadow" type="text" name="coupon_code"
                                placeholder="Coupon Code" required />
                            <small class="instructor">You will set coupon name</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Coupon Type</label><br />
                            <select class="modal-select form_shadow" name="type" required>
                                <option value="Fixed">Fixed</option>
                                <option value="Percentage">Percentage</option>
                            </select>
                        </div>

                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Coupon Amount</label><br />
                            <input class="modal-input form_shadow" type="text" name="coupon_amount"
                                placeholder="Fixed Amount" required />
                            <small class="instructor">How much fixed amount discount to set it</small>

                        </div>
                        <div>
                            <label for="" class="pb-1">Coupon Date</label><br />
                            <input class="modal-input form_shadow" type="date" name="valid_date" required />
                            <small class="instructor">Valid date set otherwise expired</small>

                        </div>
                        <div>
                            <label for="" class="pb-1">Coupon Status</label><br />
                            <select class="modal-select form_shadow" name="status" required>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Coupon</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="modal_body">

                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('public/backend') }}/main/js/jquery.min.js"></script>
    <script type="text/javascript">
        $(function coupon() {
            var table = $('.ytable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('coupon.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'coupon_code',
                        name: 'coupon_code'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'coupon_amount',
                        name: 'coupon_amount'
                    },
                    {
                        data: 'valid_date',
                        name: 'valid_date'
                    },
                    {
                        data: 'status',
                        name: 'status'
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
            $.get("coupon/edit/" + id, function(data) {
                $("#modal_body").html(data);
            });
        });






        $(document).ready(function() {
            $(document).on('click', '#delete_coupon', function(e) {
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
