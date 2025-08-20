@extends('layouts.admin')
@section('admin-content')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/backend') }}/main/css/dropify.css">
    <!-- Campaign Four dashboard  -->
    <main>
        <h1 class="title">Campaign Four</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Campaign Four</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Campaign</a>
            </div>
            <div class="btnn">
                <a href="#" data-bs-toggle="modal" data-bs-target="#campaignModal">+Add New</a>
            </div>
        </div>

        <table id="" class="display nowrap ytable responsive" style="width:100%">
            <thead>
                <tr>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Discount(%)</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>
            <tbody>

            </tbody>

        </table>




    </main>
    <!-- Modal -->
    <div class="modal fade" id="campaignModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Campaign Four</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('campaign_four.store') }}" method="post" enctype="multipart/form-data"
                    id="add-form">
                    @csrf
                    <div class="modal-body">

                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Title</label><br />
                            <input class="modal-input form_shadow" type="text" name="title"
                                placeholder="Campaign Title" required />
                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Start Date</label><br />
                            <input class="modal-input form_shadow" type="datetime-local" name="start_date" required />
                            <small class="instructor">Set start date and time from current date before 1 day</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Start Date</label><br />
                            <input class="modal-input form_shadow" type="datetime-local" name="end_date" required />
                            <small class="instructor">Set End date and time after start campaign LIVE</small>

                        </div>

                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Image</label><br />
                            <input class="modal-input form_shadow dropify" type="file" data-height="200"
                                id="input-file-now" name="image" />
                            <small class="instructor">This image size is 323px x 120px</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Discount (%)</label><br />
                            <input class="modal-input form_shadow" type="number" name="discount" placeholder="Percentage %"
                                required />
                            <small class="instructor">How much percentage discount to set it</small>

                        </div>

                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Status</label><br />
                            <select class="modal-select form_shadow" name="status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Campaign Four</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="modal_body">

                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('public/backend') }}/main/js/jquery.min.js"></script>

    <script type="text/javascript" src="{{ asset('public/backend') }}/main/js/dropify.min.js"></script>

    <script>
        $('.dropify').dropify({
            messages: {
                'default': 'Upload File',
                'replace': 'Drug',
            }

        });
    </script>

    <script type="text/javascript">
        $(function campaign() {
            var table = $('.ytable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('campaign_four.index') }}",
                columns: [{
                        data: 'start_date',
                        name: 'start_date'
                    },
                    {
                        data: 'end_date',
                        name: 'end_date'
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'image',
                        name: 'image',
                        render: function(data, type, full, meta) {
                            return "<img src=\"" + data + "\"  height=\"30\" />";
                        }
                    },
                    {
                        data: 'discount',
                        name: 'discount'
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

        $('body').on('click', '.edit', function() {
            let campaign_id = $(this).data('id');
            $.get("campaign-four/edit/" + campaign_id, function(data) {
                $("#modal_body").html(data);
            });
        });
    </script>
@endsection
