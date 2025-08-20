@extends('layouts.admin')
@section('admin-content')
    <!-- Page edit -->
    <main>
        <h1 class="title">Blog</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Blog Edit</a>
            </div>
            <div class="btnn">
                <a href="{{ route('blogs.index') }}">Blog View</a>
            </div>
        </div>
        <!-- Signup topic -->
        <div class="pages-body">
            <div class="pages-form-data">
                <h3>Blog Update</h3>

                <div class="pages">

                    <form action="{{ route('blogs.update', $data->id) }}" method="Post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">


                            <div class="form-group">
                                <label for="image">Image</label><br>
                                <input type="file" class="dropify" id="image" name="image">
                                <input type="hidden" name="old_image" value="{{ $data->image }}">
                                <span style="font-size:12px; padding:10px 0">Preview:
                                    <img src="{{ asset($data->image) }}"
                                        style="width: 80px; height: 40px; object-fit:cover; border:1px solid #ddd"></span>
                            </div>


                            <div class="form-group">
                                <label for="tag">Tag</label>
                                <input type="text" class="form-control" id="tag" name="tag" required=""
                                    value="{{ $data->tag }}">
                            </div>

                            <div class="form-group">
                                <label for="date">Date</label>
                                <input type="date" class="form-control" id="date" name="date" required=""
                                    value="{{ $data->date }}">
                            </div>

                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" class="form-control" id="title" name="title" required=""
                                    value="{{ $data->title }}">
                            </div>


                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control textarea" name="description">{{ $data->description }}
                    </textarea>
                            </div>

                            <div class="form-group">
                                <label for="home_page">Active</label>
                                <select class="form-control" name="home_page">
                                    <option value="1" @if ($data->home_page == 1) selected @endif>Yes</option>
                                    <option value="0" @if ($data->home_page == 0) selected @endif>No</option>
                                </select>
                            </div>

                            <br>
                            <button class="sub-btn" type="submit">Update</button>
                    </form>
                </div>
            </div>
        </div>
        <!--End Signup topic -->






    </main>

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
@endsection
