@extends('layouts.admin')
@section('admin-content')
    <!-- policy edit -->
    <main>
        <h1 class="title">Policy</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Policy Edit</a>
            </div>
            <div class="btnn">
                <a href="{{ route('policy.index') }}">Policy View</a>
            </div>
        </div>
        <!-- Signup topic -->
        <div class="pages-body">
            <div class="pages-form-data">
                <h3>Policy Update</h3>

                <div class="pages">

                    <form action="{{ route('policy.update', $policy->id) }}" method="post">
                        @csrf


                        <div class="form-group pb-2">
                            <label for="">Policy Name</label><br />
                            <input class="form_shadow" type="text" name="policy_name"
                                value="{{ $policy->policy_name }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Policy Title</label><br />
                            <input class="form_shadow" type="text" name="policy_title"
                                value="{{ $policy->policy_title }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Policy Description</label><br />
                            <textarea class="form_shadow textarea" name="policy_description" maxlength="65535">{{ $policy->policy_description }}</textarea>

                        </div>


                        <button class="sub-btn" type="submit" id="updateBtn">Policy Update</button>
                    </form>
                </div>
            </div>
        </div>
        <!--End Signup topic -->






    </main>
@endsection
