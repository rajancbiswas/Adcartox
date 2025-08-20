@extends('layouts.admin')
@section('admin-content')
    <!-- Top Left & Right Hero Banner Ads Update -->
    <link rel="stylesheet" type="text/css" href="{{ asset('public/backend') }}/main/css/dropify.css">
    <main>
        <h1 class="title">Top Left & Right Hero Banner Ads Update </h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <!-- Signup topic -->
        <div class="web-body">
            <div class="web-form-data">

                <div class="web">

                    <form action="{{ route('left_right_hero_ads.update', $data->id) }}" method="post"
                        enctype="multipart/form-data">
                        @csrf

                        <h6 class="left-right-hero-ads">Left Hero Ads</h6>
                        <div class="form-group pb-2">
                            <label for="">Left Ads Name</label><br />
                            <input class="form_shadow" type="text" name="left_ads_name"
                                value="{{ $data->left_ads_name }}" />
                        </div>

                        <div class="form-group pb-2">
                            <label for="">Left Ads Image</label><br />
                            <input class="form_shadow dropify" type="file" name="left_ads_image" />
                            <input type="hidden" name="old_left_ads_image" value="{{ $data->left_ads_image }}">
                            <small class="instructor">This Banner image size is 400px x 200px</small><br>
                            <span style="font-size:12px; padding:10px 0">Preview:<img
                                    src="{{ asset($data->left_ads_image) }}"
                                    style="width: 80px; height: 40px; object-fit:cover; border:1px solid #ddd"></span>

                        </div>

                        <div class="form-group pb-2">
                            <label for="">Left Ads Link</label><br />
                            <input class="form_shadow" type="text" name="left_ads_link"
                                value="{{ $data->left_ads_link }}" />
                            <small class="instructor">Use related product url.
                                Example:https://example.com/mens/details/...</small>
                        </div>
                        <h6 class="left-right-hero-ads">Right Hero Ads</h6>
                        <div class="form-group pb-2">
                            <label for="">Right Ads Name</label><br />
                            <input class="form_shadow" type="text" name="right_ads_name"
                                value="{{ $data->right_ads_name }}" />
                        </div>

                        <div class="form-group pb-2">
                            <label for="">Right Ads Image</label><br />
                            <input class="form_shadow dropify" type="file" name="right_ads_image" />
                            <input type="hidden" name="old_right_ads_image" value="{{ $data->right_ads_image }}">
                            <small class="instructor">This Banner image size is 400px x 200px</small> <br>
                            <span style="font-size:12px; padding:10px 0">Preview:<img
                                    src="{{ asset($data->right_ads_image) }}"
                                    style="width: 80px; height: 40px; object-fit:cover; border:1px solid #ddd"></span>
                        </div>

                        <div class="form-group pb-2">
                            <label for="">Right Ads Link</label><br />
                            <input class="form_shadow" type="text" name="right_ads_link"
                                value="{{ $data->right_ads_link }}" />
                            <small class="instructor">Use related product url.
                                Example:https://example.com/mens/details/...</small>
                        </div>
                        <button class="sub-btn" type="submit" id="updateBtn">Update</button>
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
