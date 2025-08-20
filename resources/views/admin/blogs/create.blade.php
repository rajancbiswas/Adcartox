@extends('layouts.admin')
@section('admin-content')
    <!-- Page create -->
    <main>
        <h1 class="title">Blog</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>
        <div class="title-btn">
            <div class="title">
                <a href="#">Blog create</a>
            </div>
            <div class="btnn">
                <a href="{{ route('blogs.index') }}">+Blog View</a>
            </div>
        </div>

        <!-- Signup topic -->
        <div class="pages-body">
            <div class="pages-form-data">

                <div class="pages">

                    <form action="{{ route('blogs.store') }}" method="Post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="image">Image</label>
                                <input type="file" class="dropify" id="image" name="image" required="">
                            </div>

                            <div class="form-group">
                                <label for="tag">Tag</label>
                                <input type="text" class="form-control" id="tag" name="tag" required="">
                            </div>
                            <div class="form-group">
                                <label for="date">Date</label>
                                <input type="date" class="form-control" id="date" name="date" required="">
                            </div>
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" class="form-control" id="title" name="title" required="">
                            </div>


                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control textarea" name="description">
                  </textarea>
                            </div>



                            <div class="form-group">
                                <label for="home_page">Active</label>
                                <select class="form-control" name="home_page">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>

                        </div>
                        <br>

                        <button class="sub-btn" type="submit">Post Create</button>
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
