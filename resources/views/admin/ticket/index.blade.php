@extends('layouts.admin')
@section('admin-content')
    <!-- ticket -->
    <main>
        <h1 class="title">Ticket List</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Ticket List</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Ticket List</a>
            </div>
            <div class="btnn">
                <a href="#">Ticket</a>
            </div>
        </div>
        <div class="search-filter">
            <div class="form-group search-select">
                <label for="">Ticket Type</label>
                <select class="form-control form_shadow form-select submitable" name="type" id="type">
                    <option value="">All</option>
                    <option value="Technical">Technical</option>
                    <option value="Payment">Payment</option>
                    <option value="Affiliate">Affiliate</option>
                    <option value="Return">Return</option>
                    <option value="Refund">Refund</option>
                </select>

            </div>
            <div class="form-group search-select">
                <label for="">Status</label>
                <select class="form-control form_shadow form-select submitable" name="status" id="status">
                    <option value="0">Pending</option>
                    <option value="1">Replied</option>
                    <option value="2">Closed</option>
                </select>

            </div>
            <div class="form-group search-select">
                <label for="">Date</label>
                <input type="date" name="date" id="date"
                    class="form-control form_shadow form-select submitable_input">


            </div>

        </div>
        <table id="table" class="display nowrap ytable responsive" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>User</th>
                    <th>Subject</th>
                    <th>Service</th>
                    <th>Priority</th>
                    <th>Date</th>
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





    <script src="{{ asset('public/backend') }}/main/js/jquery-3.7.0.js"></script>

    <script type="text/javascript">
        $(function products() {
            table = $('.ytable').DataTable({
                "processing": true,
                "serverSide": true,
                "searching": true,
                "ajax": {
                    "url": "{{ route('admin.ticket.index') }}",
                    "data": function(e) {
                        e.type = $("#type").val();
                        e.status = $("#status").val();
                        e.date = $("#date").val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'subject',
                        name: 'subject'
                    },
                    {
                        data: 'service',
                        name: 'service'
                    },
                    {
                        data: 'priority',
                        name: 'priority'
                    },
                    {
                        data: 'date',
                        name: 'date'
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


        $(document).ready(function() {
            $(document).on('click', '#delete_ticket', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                $("#deleted_form").attr('action', url);
                swal({
                        title: "Are you Want to delete?",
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
                var url = $(this).attr('action');
                var request = $(this).serialize();
                $.ajax({
                    url: url,
                    type: 'post',
                    async: false,
                    data: request,
                    success: function(data) {
                        toastr.success(data);
                        $('#deleted_form')[0].reset();
                        window.location.reload();

                    }
                });
            });
        });





        //submitable class call for every change
        $(document).on('change', '.submitable', function() {
            $('.ytable').DataTable().ajax.reload();
        });

        $(document).on('change', '.submitable_input', function() {
            $('.ytable').DataTable().ajax.reload();
        });
    </script>
@endsection
