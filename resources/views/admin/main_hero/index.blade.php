@extends('layouts.admin')
@section('admin-content')
    <!-- Main hero slider -->
    <main>
        <h1 class="title">Main Hero Slider</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Main Hero Slider</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Main Hero Slider List</a>
            </div>
            <div class="btnn">
                <a href="#" data-bs-toggle="modal" data-bs-target="#matrixModal">+Add New</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Main Hero Name</th>
                    <th>Main Hero Slug</th>
                    <th>Main Hero Image</th>
                    <th>Main Hero Link</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($data as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->main_hero_name }}</td>
                        <td>{{ $row->main_hero_slug }}</td>
                        <td><img src="{{ asset($row->main_hero_image) }}" height="52" width="82"></td>
                        <td>{{ Str::limit(strip_tags($row->main_hero_link), 15) }}</td>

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
                                    {{-- {{ route('main_hero.delete', $row->id) }} --}}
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Main Hero</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('main_hero.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Main Hero Name</label><br />
                            <input class="modal-input form_shadow" type="text" name="main_hero_name"
                                placeholder="main Hero Name" required />
                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Main Hero Image</label><br />
                            <input class="modal-input form_shadow dropify" type="file" name="main_hero_image" required />
                            <small class="instructor">This Banner image size is 900px x 400px</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Main Hero Link</label><br />
                            <input class="modal-input form_shadow" type="text" name="main_hero_link"
                                placeholder="main Hero Link" required />
                            <small class="instructor">Use related product url.
                                Example:https://example.com/mens/details/...</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="" class="pb-1 ">Main Hero Status</label><br />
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Main Hero</h1>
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
            $.get("main-hero/edit/" + matrix_id, function(data) {
                $("#modal_body").html(data);
            });
        });
    </script>
@endsection
