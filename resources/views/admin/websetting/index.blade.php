@extends('layouts.admin')
@section('admin-content')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/backend') }}/main/css/dropify.css">
    <!-- website setup/setting -->
    <main>
        <h1 class="title">Web Setting</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <!-- Signup topic -->
        <div class="web-body">
            <div class="web-form-data">
                <h3>Web Setting Update</h3>

                <div class="web">

                    <form action="{{ route('websetting.update', $data->id) }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group pb-2">
                            <label for="">Currency</label><br />
                            <select class="modal-select form_shadow" name="currency">
                                <option value="$" {{ $data->currency == '$' ? 'selected' : '' }}>USD ($)</option>
                                <option value="Tk" {{ $data->currency == 'Tk' ? 'selected' : '' }}>Taka (৳)</option>

                            </select>
                            <small class="instructor">The currency you select will be set on the Currency whole website.
                                Customer will order in that currency.</small>

                        </div>

                        <div class="form-group pb-2">
                            <label for="">Language</label><br />
                            <select class="modal-select form_shadow" name="language">
                                <option value="English" {{ $data->language == 'English' ? 'selected' : '' }}>English
                                </option>

                            </select>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Ecommerce Name</label><br />
                            <input class="form_shadow" type="text" name="ecommerce_name"
                                value="{{ $data->ecommerce_name }}" />
                            <small class="instructor">Type your ecommerce business name</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Top Title</label><br />
                            <input class="form_shadow" type="text" name="top_title" value="{{ $data->top_title }}" />
                            <small class="instructor">Website title name</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Phone One</label><br />
                            <input class="form_shadow" type="text" name="phone_one" value="{{ $data->phone_one }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Phone Two</label><br />
                            <input class="form_shadow" type="text" name="phone_two" value="{{ $data->phone_two }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Main Email</label><br />
                            <input class="form_shadow" type="text" name="main_email" value="{{ $data->main_email }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Support Email</label><br />
                            <input class="form_shadow" type="text" name="support_email"
                                value="{{ $data->support_email }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Dashboard Logo</label><br />
                            <input class="form_shadow dropify" type="file" name="dashboard_logo" />
                            <input type="hidden" name="old_dashboard_logo" value="{{ $data->dashboard_logo }}">
                            <span style="font-size:12px; padding:10px 0">Preview:
                                <img src="{{ asset($data->dashboard_logo) }}"
                                    style="width: 40px; height: 40px; object-fit:cover; border:1px solid #ddd"></span>
                            <small class="instructor">Dashboard Logo transparent size is 300px x 300px</small>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Main Logo (Top)</label><br />
                            <input class="form_shadow dropify" type="file" name="logo" />
                            <input type="hidden" name="old_logo" value="{{ $data->logo }}">
                            <span style="font-size:12px; padding:10px 0">Preview:
                                <img src="{{ asset($data->logo) }}"
                                    style="width: 80px; height: 30px; object-fit:cover; border:1px solid #ddd"></span>
                            <small class="instructor">Main Logo transparent size is 150px x 50px</small>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Black Logo (Bottom)</label><br />
                            <input class="form_shadow dropify" type="file" name="white_logo" />
                            <input type="hidden" name="old_white_logo" value="{{ $data->white_logo }}">
                            <span style="font-size:12px; padding:10px 0">Preview:
                                <img src="{{ asset($data->white_logo) }}"
                                    style="width: 80px; height: 30px; object-fit:cover; border:1px solid #ddd"></span>
                            <small class="instructor">Black Logo transparent size is 150px x 50px</small>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Description</label><br />
                            <textarea class="textarea" name="description">{{ $data->description }}</textarea>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Location</label><br />
                            <input class="form_shadow" type="text" name="location" value="{{ $data->location }}" />
                            <small class="instructor">Type your office location see customer</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Favicon</label><br />
                            <input class="form_shadow dropify" type="file" name="favicon" />
                            <input type="hidden" name="old_favicon" value="{{ $data->favicon }}">
                            <span style="font-size:12px; padding:10px 0">Preview:
                                <img src="{{ asset($data->favicon) }}"
                                    style="width: 40px; height: 40px; object-fit:cover; border:1px solid #ddd"></span>
                            <small class="instructor">Favicon Logo transparent size is 32px x 32px</small>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Stamp</label><br />
                            <input class="form_shadow dropify" type="file" name="stamp" />
                            <input type="hidden" name="old_stamp" value="{{ $data->stamp }}">
                            <span style="font-size:12px; padding:10px 0">Preview:
                                <img src="{{ asset($data->stamp) }}"
                                    style="width: 40px; height: 40px; object-fit:cover; border:1px solid #ddd"></span>
                            <small class="instructor">Stamp Logo transparent size is 300px x 300px</small>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Address</label><br />
                            <input class="form_shadow" type="text" name="address" value="{{ $data->address }}" />
                            <small class="instructor">Type your office address see customer</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Facebook</label><br />
                            <input class="form_shadow" type="text" name="facebook" value="{{ $data->facebook }}" />
                            <small class="instructor">Use related product url.
                                Example:https://example.com/mens/details/...</small>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Twitter</label><br />
                            <input class="form_shadow" type="text" name="twitter" value="{{ $data->twitter }}" />
                            <small class="instructor">Use related product url.
                                Example:https://example.com/mens/details/...</small>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Instagram</label><br />
                            <input class="form_shadow" type="text" name="instagram"
                                value="{{ $data->instagram }}" />
                            <small class="instructor">Use related product url.
                                Example:https://example.com/mens/details/...</small>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Linkedin</label><br />
                            <input class="form_shadow" type="text" name="linkedin" value="{{ $data->linkedin }}" />
                            <small class="instructor">Use related product url.
                                Example:https://example.com/mens/details/...</small>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Youtube</label><br />
                            <input class="form_shadow" type="text" name="youtube" value="{{ $data->youtube }}" />
                            <small class="instructor">Use related product url.
                                Example:https://example.com/mens/details/...</small>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Whatsapp</label><br />
                            <input class="form_shadow" type="text" name="whatsapp" value="{{ $data->whatsapp }}" />
                            <small class="instructor">Use related product url.
                                Example:https://example.com/mens/details/...</small>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Copyright</label><br />
                            <input class="form_shadow" type="text" name="copyright"
                                value="{{ $data->copyright }}" />
                            <small class="instructor">copyright 2025 Your Company Name. All Rights Reserved</small>

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Newsletter Image</label><br />
                            <input class="form_shadow dropify" type="file" name="newsletter_image" />
                            <input type="hidden" name="old_newsletter_image" value="{{ $data->newsletter_image }}">
                            <span style="font-size:12px; padding:10px 0">Preview:
                                <img src="{{ asset($data->newsletter_image) }}"
                                    style="width: 80px; height: 40px; object-fit:cover; border:1px solid #ddd"></span>
                            <small class="instructor">Newsletter Image size is 650px x 400px</small>
                        </div>

                        <button class="sub-btn" id="updateBtn" type="submit">Update</button>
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
