@extends('layouts.seller')
@section('seller-content')
    <!-- product list -->
    <main>
        <h1 class="title">Seller Product</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('seller.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Product</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Product List</a>
            </div>
            <div class="btnn">
                <a href="{{ route('seller.product.create') }}">+Add New</a>
            </div>
        </div>

        <div class="search-filter">
            <div class="form-group search-select">
                <label for="">Category</label>
                <select class="form-control form_shadow form-select submitable" name="category_id" id="category_id">
                    <option value="">All</option>
                    @foreach ($category as $row)
                        <option value="{{ $row->id }}">{{ $row->category_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group search-select">
                <label for="">Brand</label>
                <select class="form-control form_shadow form-select submitable" name="brand_id" id="brand_id">
                    <option value="">All</option>
                    @foreach ($brand as $row)
                        <option value="{{ $row->id }}">{{ $row->brand_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group search-select">
                <label for="">Warehouse</label>
                <select class="form-control form_shadow form-select submitable" name="warehouse" id="warehouse">
                    <option value="">All</option>
                    @foreach ($warehouses as $row)
                        <option value="{{ $row->warehouse_name }}">{{ $row->warehouse_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group search-select">
                <label for="">Status</label>
                <select class="form-control form_shadow form-select submitable" name="status" id="status">
                    <option value="1">All</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
        </div>

        <table id="table" class="display nowrap ytable responsive" style="width:100%">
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
                    <th>Features</th>
                    <th>Status</th>
                    <th>Action</th>
                    <th>Flash Sale</th>
                    <th>Shop Sale</th>
                    <th>Today</th>
                    <th>Trendy</th>
                    <th>Slider</th>
                    <th>Campaign 1</th>
                    <th>Campaign 2</th>
                    <th>Campaign 3</th>
                    <th>Campaign 4</th>
                    <th>Sku</th>
                    <th>Meta-Image</th>
                    <th>Images</th>
                    <th>Seller</th>
                    <th>Create</th>

                </tr>

            </thead>
            <tbody>

            </tbody>

        </table>

    </main>

    <script src="{{ asset('public/seller') }}/main/js/jquery-3.7.0.js"></script>

    <script type="text/javascript">
        $(function products() {
            table = $('.ytable').DataTable({
                "processing": true,
                "serverSide": true,
                "searching": true,
                "ajax": {
                    "url": "{{ route('seller.product.index') }}",
                    "data": function(e) {
                        e.category_id = $("#category_id").val();
                        e.brand_id = $("#brand_id").val();
                        e.status = $("#status").val();
                        e.warehouse = $("#warehouse").val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'thumbnail',
                        name: 'thumbnail'
                    },
                    {
                        data: 'hover',
                        name: 'hover'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'code',
                        name: 'code'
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
                        data: 'brand_name',
                        name: 'brand_name'
                    },
                    {
                        data: 'features_sale',
                        name: 'features_sale'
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
                    {
                        data: 'flash_sale',
                        name: 'flash_sale'
                    },
                    {
                        data: 'shop_sale',
                        name: 'shop_sale'
                    },
                    {
                        data: 'today_sale',
                        name: 'today_sale'
                    },
                    {
                        data: 'trendy_sale',
                        name: 'trendy_sale'
                    },
                    {
                        data: 'slider_sale',
                        name: 'slider_sale'
                    },
                    {
                        data: 'campaign_one',
                        name: 'campaign_one'
                    },
                    {
                        data: 'campaign_two',
                        name: 'campaign_two'
                    },
                    {
                        data: 'campaign_three',
                        name: 'campaign_three'
                    },
                    {
                        data: 'campaign_four',
                        name: 'campaign_four'
                    },

                    {
                        data: 'sku',
                        name: 'sku'
                    },
                    {
                        data: 'meta_image',
                        name: 'meta_image'
                    },
                    {
                        data: 'images',
                        name: 'images'
                    },
                    {
                        data: 'seller_id',
                        name: 'seller_id'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },


                ]
            });
        });

        //deactive featured
        $('body').on('click', '.deactive_featurd', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/not-featured') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Deactive!',
                        position: 'topRight',
                        color: 'red',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //Active featured
        $('body').on('click', '.active_featurd', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/active-featured') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Active!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //deactive Flash
        $('body').on('click', '.deactive_flash', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/not-flash') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Deactive!',
                        position: 'topRight',
                        color: 'red',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //Active Flash
        $('body').on('click', '.active_flash', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/active-flash') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Active!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //deactive SHOP sale
        $('body').on('click', '.deactive_shop', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/not-shop') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Deactive!',
                        position: 'topRight',
                        color: 'red',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //Active Shop
        $('body').on('click', '.active_shop', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/active-shop') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Active!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });


        //deactive today deal
        $('body').on('click', '.deactive_deal', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/not-deal') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Deactive!',
                        position: 'topRight',
                        color: 'red',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //Active today deal
        $('body').on('click', '.active_deal', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/active-deal') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Active!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });
        //deactive Trendy Sale
        $('body').on('click', '.deactive_trendy', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/not-trendy') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Deactive!',
                        position: 'topRight',
                        color: 'red',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //Active Trendy Sale
        $('body').on('click', '.active_trendy', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/active-trendy') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Active!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });
        //deactive Slider Sale
        $('body').on('click', '.deactive_slider', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/not-slider') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Deactive!',
                        position: 'topRight',
                        color: 'red',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //Active Slider Sale
        $('body').on('click', '.active_slider', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/active-slider') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Active!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });
        //deactive Campaign 1
        $('body').on('click', '.deactive_campaign_one', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/not-campaign-one') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Deactive!',
                        position: 'topRight',
                        color: 'red',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //Active Campaign 1
        $('body').on('click', '.active_campaign_one', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/active-campaign-one') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Active!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });
        //deactive Campaign 2
        $('body').on('click', '.deactive_campaign_two', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/not-campaign-two') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Deactive!',
                        position: 'topRight',
                        color: 'red',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //Active campaign 2
        $('body').on('click', '.active_campaign_two', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/active-campaign-two') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Active!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });
        //deactive Campaign 3
        $('body').on('click', '.deactive_campaign_three', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/not-campaign-three') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Deactive!',
                        position: 'topRight',
                        color: 'red',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //Active campaign 3
        $('body').on('click', '.active_campaign_three', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/active-campaign-three') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Active!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });
        //deactive Campaign 4
        $('body').on('click', '.deactive_campaign_four', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/not-campaign-four') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Deactive!',
                        position: 'topRight',
                        color: 'red',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //Active campaign 3
        $('body').on('click', '.active_campaign_four', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/active-campaign-four') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Active!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //deactive status
        $('body').on('click', '.deactive_status', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/not-status') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Deactive!',
                        position: 'topRight',
                        color: 'red',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });

        //Active status
        $('body').on('click', '.active_status', function() {
            var id = $(this).data('id');
            var url = "{{ url('seller/active-status') }}/" + id;
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    iziToast.success({
                        message: 'Successfully Active!',
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'red',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                        icon: 'fa-regular fa-circle-check',
                    });

                    $('#table').DataTable().ajax.reload();
                }
            });
        });



        //submitable class call for every change
        $(document).on('change', '.submitable', function() {
            $('.ytable').DataTable().ajax.reload();
        });
    </script>
@endsection
