@extends('layouts.admin')
@section('admin-content')
    <!-- Banner ads -->

    <main>
        <h1 class="title">Banner Ads</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">banner-ads</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Banner Ads List</a>
            </div>
            <div class="btnn">
                <a href="#" data-bs-toggle="modal" data-bs-target="#matrixModal">+Add New</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Ads Name</th>
                    <th>Ads Slug</th>
                    <th>Ads Image</th>
                    <th>Ads Link</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($data as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->ads_name }}</td>
                        <td>{{ $row->ads_slug }}</td>
                        <td><img src="{{ asset($row->ads_image) }}" height="42" width="82"></td>
                        <td>{{ Str::limit(strip_tags($row->ads_link), 15) }}</td>

                        <td>
                            @if ($row->status == 1)
                                <span style="color:green;"><i class="fa-solid fa-house"></i> Active</span>
                            @else
                                <span style="color:red;"><i class="fa-solid fa-house"></i> Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="#" class="data-edit edit" data-id="{{ $row->id }}" data-bs-toggle="modal"
                                data-bs-target="#editModal"><i class="fa-regular fa-pen-to-square"></i></a>
                            <a href="" class="data-delete" id="delete"><i
                                    class="fa-solid fa-trash-can"></i></a>
                                    {{-- {{ route('banner_ads.delete', $row->id) }} --}}
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
    <!-- Modal -->
    <div class="modal fade" id="matrixModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Banner Ads</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('banner_ads.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Ads Name</label><br />
                            <input class="modal-input form_shadow" type="text" name="ads_name" placeholder="Ads Name"
                                required />
                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Ads Image</label><br />
                            <input class="modal-input form_shadow dropify" type="file" name="ads_image" required />
                            <small class="instructor">This image size is 600px x 300px</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Ads Link</label><br />
                            <input class="modal-input form_shadow" type="text" name="ads_link" placeholder="Ads Link"
                                required />
                            <small class="instructor">Use related product url.
                                Example:https://example.com/mens/details/...</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1 ">Ads Status</label><br />
                            <select class="modal-select form_shadow" name="status" id="">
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Ads</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal_body">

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
        $('body').on('click', '.edit', function() {
            let matrix_id = $(this).data('id');
            $.get("banner-ads/edit/" + matrix_id, function(data) {
                $("#modal_body").html(data);
            });
        });
    </script>
@endsection
