@extends('layouts.seller')
@section('seller-content')
    <!-- all seller order -->
    <main>
        <h1 class="title">All Seller Orders</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Orders</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Seller Order List</a>
            </div>
            <div class="btnn">
                <a href="#">Seller Order List</a>
            </div>
        </div>
        <div class="search-filter">

            <div class="form-group search-select">
                <label>Payment Type</label>
                <select class="form-control submitable form_shadow form-select" name="payment_type" id="payment_type">
                    <option value="">All</option>
                    <option value="Hand Cash">Hand Cash</option>
                    <option value="Aamarpay">Aamarpay</option>
                    <option value="Paypal">Paypal</option>
                </select>
            </div>
            <div class="form-group search-select">
                <label>Date</label>
                <input type="date" name="date" id="date" class="form-control submitable_input form_shadow ">
            </div>
            <div class="form-group search-select">
                <label>Status</label>
                <select class="form-control submitable form_shadow form-select" name="status" id="status">
                    <option>All</option>
                    <option value="0">Pending</option>
                    <option value="1">Recieved</option>
                    <option value="2">Shipped</option>
                    <option value="3">Completed</option>
                    <option value="4">Return</option>
                    <option value="5">Cancel</option>
                </select>
            </div>

        </div>



        <table id="table" class="display nowrap ytable responsive" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Phone</th>
                    <th>Subtotal ({{ $setting->currency }})</th>
                    <th>Payment Type</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                    <th>Email</th>
                </tr>

            </thead>
            <tbody>

            </tbody>

        </table>

    </main>


    <!--Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Order</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="modal_body">

                </div>
            </div>
        </div>
    </div>
    <!--view Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">View Order</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="view_modal_body">

                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('public/seller') }}/main/js/jquery-3.7.0.js"></script>




    <script type="text/javascript">
        $(function products() {
            table = $('.ytable').DataTable({
                "processing": true,
                "serverSide": true,
                "searching": true,
                "ajax": {
                    "url": "{{ route('sellers.orders.index') }}",
                    "data": function(e) {
                        e.status = $("#status").val();
                        e.date = $("#date").val();
                        e.payment_type = $("#payment_type").val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'c_first_name',
                        name: 'c_first_name'
                    },
                    {
                        data: 'c_last_name',
                        name: 'c_last_name'
                    },
                    {
                        data: 'c_phone',
                        name: 'c_phone'
                    },
                    {
                        data: 'subtotal',
                        name: 'subtotal'
                    },

                    {
                        data: 'payment_type',
                        name: 'payment_type',
                        render: function(data, type, row, meta) {
                            return '<span class="badge bg-primary">' + data + '</span>';
                        }
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },

                    {
                        data: 'status',
                        name: 'status',
                        render: function(data, type, row, meta) {
                            return '<span style="background-color:#fa2828; border-radius:10px; padding:0 0 2px 0;">' +
                                data + '</span>';
                        }
                    },

                    {
                        data: 'action',
                        name: 'action',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'c_email',
                        name: 'c_email'
                    },
                ]
            });
        });



        //order edit
        $('body').on('click', '.edit', function() {
            var id = $(this).data('id');
            var url = "{{ url('sellers-all-orders/edit/') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    $("#modal_body").html(data);
                }
            });
        });

        $('body').on('click', '.view', function() {
            var id = $(this).data('id');
            var url = "{{ url('sellers-all-orders/view/order/') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    $("#view_modal_body").html(data);
                }
            });
        });



        //submitable class call for every change
        $(document).on('change', '.submitable', function() {
            $('.ytable').DataTable().ajax.reload();
        });

        $(document).on('blur', '.submitable_input', function() {
            $('.ytable').DataTable().ajax.reload();
        });
    </script>


    <script>
        $(document).ready(function() {
            // Function to print PDF directly
            function printPDF(pdfUrl) {
                var iframe = document.createElement('iframe');
                iframe.style.visibility = 'hidden';
                iframe.src = pdfUrl;
                document.body.appendChild(iframe);

                iframe.onload = function() {
                    iframe.contentWindow.print();
                };
            }

            // Handle print action when clicking on print link/button
            $('body').on('click', '.data-print', function(e) {
                e.preventDefault();

                // Get the URL for generating the PDF
                var printUrl = $(this).attr('href');

                // Print the PDF directly on the current page
                printPDF(printUrl);
            });
        });
    </script>
@endsection
