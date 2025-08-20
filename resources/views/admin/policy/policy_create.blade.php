@extends('layouts.admin')
@section('admin-content')
    <!-- policy create -->
    <main>
        <h1 class="title">Policy</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>
        <div class="title-btn">
            <div class="title">
                <a href="#">Policy create</a>
            </div>
            <div class="btnn">
                <a href="{{ route('policy.index') }}">+Policy View</a>
            </div>
        </div>

        <!-- Signup topic -->
        <div class="pages-body">
            <div class="pages-form-data">
                <h3>Policy Create</h3>

                <div class="pages">

                    <form action="{{ route('policy.store') }}" method="post">
                        @csrf


                        <div class="form-group pb-2">
                            <label for="">Policy Name</label><br />
                            <input class="form_shadow" type="text" name="policy_name" placeholder="Policy Name" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Policy Title</label><br />
                            <input class="form_shadow" type="text" name="policy_title" placeholder="Policy Title" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Policy Description</label><br />
                            <textarea class="form_shadow textarea" name="policy_description" maxlength="65535"></textarea>
                        </div>

                        <button class="sub-btn" type="submit">Policy Create</button>
                    </form>
                </div>
            </div>
        </div>
        <!--End Signup topic -->






    </main>
@endsection
