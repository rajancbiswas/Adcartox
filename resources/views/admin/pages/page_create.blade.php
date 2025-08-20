@extends('layouts.admin')
@section('admin-content')
    <!-- Page create -->
    <main>
        <h1 class="title">Pages</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>
        <div class="title-btn">
            <div class="title">
                <a href="#">Page create</a>
            </div>
            <div class="btnn">
                <a href="{{ route('page.index') }}">+Page View</a>
            </div>
        </div>

        <!-- Signup topic -->
        <div class="pages-body">
            <div class="pages-form-data">
                <h3>Page Create</h3>

                <div class="pages">

                    <form action="{{ route('page.store') }}" method="post">
                        @csrf

                        <div class="form-group pb-2">
                            <label for="">Page Position</label><br />
                            <select class="modal-select form_shadow" name="page_position" id="">
                                <option value="1">Page One</option>
                                <option value="2">Page Two</option>
                            </select>
                            <small class="instructor">Select any one page which show this page list</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Page Name</label><br />
                            <input class="form_shadow" type="text" name="page_name" placeholder="Page Name" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Page Link</label><br />
                            <input class="form_shadow" type="text" name="page_link" placeholder="Page Link" />
                            <small class="instructor">Use related page url.
                                Example:https://example.com/mens/details/...</small>
                        </div>

                        <button class="sub-btn" type="submit">Page Create</button>
                    </form>
                </div>
            </div>
        </div>
        <!--End Signup topic -->






    </main>
@endsection
