@extends('layouts.admin')
@section('admin-content')
    <!-- Page edit -->
    <main>
        <h1 class="title">Pages</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Page Edit</a>
            </div>
            <div class="btnn">
                <a href="{{ route('page.index') }}">Page View</a>
            </div>
        </div>
        <!-- Signup topic -->
        <div class="pages-body">
            <div class="pages-form-data">
                <h3>Page Update</h3>

                <div class="pages">

                    <form action="{{ route('page.update', $page->id) }}" method="post">
                        @csrf

                        <div class="form-group pb-2">
                            <label for="">Page Position</label><br />
                            <select class="modal-select form_shadow" name="page_position" id="">
                                <option value="1" @if ($page->page_position == 1) selected @endif>Page One</option>
                                <option value="2" @if ($page->page_position == 2) selected @endif>Page Two</option>
                            </select>
                            <small class="instructor">Select any one page which show this page list</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Page Name</label><br />
                            <input class="form_shadow" type="text" name="page_name" value="{{ $page->page_name }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Page Link</label><br />
                            <input class="form_shadow" type="text" name="page_link" value="{{ $page->page_link }}" />
                            <small class="instructor">Use related page url.
                                Example:https://example.com/mens/details/...</small>

                        </div>


                        <button class="sub-btn" type="submit">Page Update</button>
                    </form>
                </div>
            </div>
        </div>
        <!--End Signup topic -->

    </main>
@endsection
