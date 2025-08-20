@extends('layouts.admin')
@section('admin-content')
    <!-- seller details -->
    <main>
        <h1 class="title">Seller Details</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Seller Details</a></li>
        </ul>



        <div class="seller-body">
            <div class="seller-form-data">
                <h3>Seller Profile View</h3>
                @if ($seller_details->status == 1)
                    <h6 class="active">Active</h6>
                @else
                    <h6 class="inactive">Inactive</h6>
                @endif

                @if (isset($seller_details->shop_logo))
                    <img class="" src="{{ asset($seller_details->shop_logo) }}" alt="">
                @else
                    <img class="" src="{{ asset('public/backend/image/avatar/profile.png') }}" alt="">
                @endif

                <div class="seller-info-bank">
                    <div class="seller-info">
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Shop Name:</span>{{ $seller_details->shop_name }}</label>
                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Seller ID:</span> {{ $seller_details->id }}</label>
                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Owner Name:</span> {{ $seller_details->owner_name }}</label>
                        </div>

                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Email:</span> {{ $seller_details->email }}</label>

                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Phone:</span> {{ $seller_details->phone }}</label>

                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Address:</span> {{ $seller_details->shop_address }}</label>

                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>City:</span> {{ $seller_details->city }}</label>

                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>State:</span> {{ $seller_details->state }}</label>

                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Districts:</span> {{ $seller_details->country }}</label>

                        </div>


                    </div>
                    <div class="seller-bank">
                        <div class="form-group pb-2">
                            <label class="pro-label"><span> Bank Name :</span>{{ $data->bank_name ?? '' }}</label>
                        </div>


                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Branch Name :</span>{{ $data->branch_name ?? '' }}</label>

                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Beneficiary Name
                                    :</span>{{ $data->beneficiary_name ?? '' }}</label>

                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Account Number :</span>{{ $data->account_number ?? '' }}</label>

                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Branch Code :</span>{{ $data->branch_code ?? '' }}</label>

                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Swift Code :</span>{{ $data->swift_code ?? '' }}</label>

                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Routing Number :</span>{{ $data->routing_number ?? '' }}</label>

                        </div>
                        <div class="form-group pb-2">
                            <label class="pro-label"><span>Mobile Banking :</span>{{ $data->mobile_banking ?? '' }}</label>

                        </div>
                    </div>
                </div>


            </div>
        </div>


        <div class="info-data">
            <div class="card1">
                <div class="head">
                    <div>
                        <h2>{{ $total_sell }}</h2>
                        <p>Total Sale</p>

                    </div>
                    <i class="fa-solid fa-arrow-trend-up icon"></i>

                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="#3993cf" fill-opacity="1"
                        d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>

            <div class="card2">
                <div class="head">
                    <div>
                        <h2>0</h2>
                        <p>Total Earning</p>
                    </div>
                    <i class="fa-solid fa-arrow-trend-up icon"></i>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="#913cca" fill-opacity="1"
                        d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>


            <div class="card3">
                <div class="head">
                    <div>
                        <h2>{{ $product }}</h2>
                        <p>Product</p>
                    </div>
                    <i class="fa-solid fa-arrow-trend-up icon"></i>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="#ce32c1" fill-opacity="1"
                        d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>
            <div class="card4">
                <div class="head">
                    <div>
                        <h2>{{ $order_pending }}</h2>
                        <p>Pending Order</p>
                    </div>
                    <i class="fa-solid fa-arrow-trend-up icon"></i>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="#a0cc39" fill-opacity="1"
                        d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>
        </div>

        <div class="info-data">
            <div class="card5">
                <div class="head">
                    <div>
                        <h2>{{ $complete_sale }}</h2>
                        <p>Complete Sale</p>
                    </div>
                    <i class="fa-solid fa-arrow-trend-up icon"></i>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="#c99432" fill-opacity="1"
                        d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>

            <div class="card6">
                <div class="head">
                    <div>
                        <h2>0</h2>
                        <p>Refund</p>
                    </div>
                    <i class="fa-solid fa-arrow-trend-up icon"></i>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="#bd4141" fill-opacity="1"
                        d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>
            <div class="card7">
                <div class="head">
                    <div>

                        <h2>0</h2>
                        <p>Withdraw</p>

                    </div>
                    <i class="fa-solid fa-arrow-trend-up icon"></i>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="#28aa49" fill-opacity="1"
                        d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>
            <div class="card8">
                <div class="head">
                    <div>
                        <h2>{{ $order_delivery }}</h2>
                        <p>Complete Order</p>
                    </div>
                    <i class="fa-solid fa-arrow-trend-up icon"></i>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                    <path fill="#b1bb2d" fill-opacity="1"
                        d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>
        </div>



        <!-- tab details -->

        <div class="product_tab">
            <ul class="tabs">
                <li class="tab-link current" data-tab="tab-1">Product</li>
                <li class="tab-link" data-tab="tab-2">Order</li>
                <li class="tab-link" data-tab="tab-4">Payout Request</li>
                <li class="tab-link" data-tab="tab-5">Payout</li>
                <li class="tab-link" data-tab="tab-6">Product Review</li>
            </ul>

            <div id="tab-1" class="tab-content current">
                <table id="example" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Thumbnail</th>
                            <th>Hover</th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Category</th>
                            <th>Subcategory</th>
                            <th>Brand</th>

                            <th>Status</th>
                            <th>Sku</th>

                            <th>Action</th>


                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($all_product as $key => $row)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td><img src="{{ asset('public/backend/image/products/' . $row->thumbnail) }}"
                                        height="52" width="42"></td>
                                <td><img src="{{ asset('public/backend/image/products/' . $row->hover) }}" height="52"
                                        width="42"></td>
                                <td>{{ Str::limit(strip_tags($row->name), 15) }}</td>
                                <td>{{ $row->code }}</td>
                                <td>{{ $row->category->category_name }}</td>
                                <td>{{ $row->subcategory->subcategory_name }}</td>
                                <td>{{ $row->brand->brand_name }}</td>
                                <td>
                                    @if ($row->status == 1)
                                        <h6 class="seller_active">Active</h6>
                                    @else
                                        <h6 class="seller_inactive">Inactive</h6>
                                    @endif
                                </td>

                                <td>{{ $row->sku }}</td>

                                <td>

                                    <a href="#" class="data-edit edit" data-id="{{ $row->id }}"
                                        data-bs-toggle="modal" data-bs-target="#editStatus"><i
                                            class="fa-regular fa-pen-to-square"></i></a>

                                    <a href="{{ route('seller.products.delete', $row->id) }}" class="data-delete"
                                        id="delete"><i class="fa-solid fa-trash-can"></i></a>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>


                <!--Edit Modal -->
                <div class="modal fade" id="editStatus" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Status</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div id="modal_body">

                            </div>
                        </div>
                    </div>
                </div>



            </div>
            <div id="tab-2" class="tab-content">
                <table id="example1" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>

                            <th>SL</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Phone</th>
                            <th>Subtotal ({{ $setting->currency }})</th>
                            <th>Total ({{ $setting->currency }})</th>
                            <th>Payment Type</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($all_order as $key => $row)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $row->c_first_name }}</td>
                                <td>{{ $row->c_last_name }}</td>
                                <td>{{ $row->c_phone }}</td>
                                <td>{{ $row->subtotal }}</td>
                                <td>{{ $row->total }}</td>
                                <td><span class="badge-info">{{ $row->payment_type }}</span></td>
                                <td>{{ $row->date }}</td>
                                <td>
                                    @if ($row->status == 0)
                                        <span class="badge-one-danger">Pending</span>
                                    @elseif($row->status == 1)
                                        <span class="badge-one-primary">Received</span>
                                    @elseif($row->status == 2)
                                        <span class="badge-one-info">Shipped</span>
                                    @elseif($row->status == 3)
                                        <span class="badge-one-success">Completed</span>
                                    @elseif($row->status == 4)
                                        <span class="badge-one-warning">Return</span>
                                    @elseif($row->status == 5)
                                        <span class="badge-one-danger">Cancel</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="#" class="data-view view" data-id="{{ $row->id }}"
                                        data-bs-toggle="modal" data-bs-target="#viewModal"><i
                                            class="fa-regular fa-eye"></i></a>

                                    <a href="" class="data-print"><i class="fa-solid fa-print"></i></a>

                                    <a href="{{ route('seller.order.delete', $row->id) }}" class="data-delete"
                                        id="delete"><i class="fa-solid fa-trash-can"></i></a>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>


                <!--view Modal -->
                <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">View Order</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div id="view_modal_body">

                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <div id="tab-4" class="tab-content">
                <table id="example3" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Date</th>
                            <th>Requested Amount</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($withdraw_request as $key => $row)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $row->created_at }}</td>
                                <td>${{ $row->amount }}</td>
                                <td>{{ Str::limit(strip_tags($row->seller_description), 15) }}</td>
                                <td>
                                    <p class="spending">{{ $row->status }}</p>
                                </td>
                                <td>
                                    <a href="#" class="data-view payout" data-id="{{ $row->id }}"
                                        data-bs-toggle="modal" data-bs-target="#payoutModal">Update</a>
                                </td>
                            </tr>
                        @endforeach


                    </tbody>

                </table>
                <!--view Modal -->
                <div class="modal fade" id="payoutModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">View Payout</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div id="view_modal_payout">

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="tab-5" class="tab-content">
                <table id="example4" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Request Date</th>
                            <th>Payment Date </th>
                            <th>Paid Amount</th>
                            <th>Paid By</th>
                            <th>Description</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($withdraw_review as $key => $row)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $row->created_at }}</td>
                                <td>{{ $row->updated_at }}</td>
                                <td>${{ $row->amount }}</td>
                                <td>{{ $row->transaction_by }}</td>
                                <td>{{ Str::limit(strip_tags($row->admin_description), 15) }}</td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
            <div id="tab-6" class="tab-content">
                <table id="example5" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Product Name</th>
                            <th>Customer</th>
                            <th>Rating</th>
                            <th>Review</th>
                            <th>Time</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($all_review as $key => $row)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $row->product->name }}</td>
                                <td>{{ $row->customer->name }}</td>
                                <td>{{ $row->rating }}</td>
                                <td>{{ $row->review }}</td>
                                <td>{{ $row->created_at }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>




    </main>
    <script src="{{ asset('public/backend') }}/main/js/jquery.min.js"></script>

    <script>
        //  seller view order
        $('body').on('click', '.view', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/view/order/') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    $("#view_modal_body").html(data);
                }
            });
        });

        //order edit
        $('body').on('click', '.edit', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/product/edit/') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    $("#modal_body").html(data);
                }
            });
        });

        // seller payout
        $('body').on('click', '.payout', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/view/payout/') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    $("#view_modal_payout").html(data);
                }
            });
        });
    </script>
@endsection
