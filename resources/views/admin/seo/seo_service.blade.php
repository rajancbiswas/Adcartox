@extends('layouts.admin')
@section('admin-content')
    <!-- seo website -->
    <main>
        <h1 class="title">SEO Service</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <!-- Signup topic -->
        <div class="seo-body">
            <div class="seo-form-data">
                <h3>Seo Update</h3>

                <div class="seo">

                    <form action="{{ route('seo.service.update', $data->id) }}" method="post">
                        @csrf

                        <div class="form-group pb-2">
                            <label for="">Meta Title</label><br />
                            <input class="form_shadow" type="text" name="meta_title" value="{{ $data->meta_title }}" />

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Meta Author</label><br />
                            <input class="form_shadow" type="text" name="meta_author" value="{{ $data->meta_author }}" />
                        </div>


                        <div class="form-group pb-2">
                            <label for="">Meta Tag</label><br />
                            <input class="form_shadow" type="text" name="meta_tag" value="{{ $data->meta_tag }}" />
                        </div>

                        <div class="form-group pb-2">
                            <label for="">Meta Description</label><br />
                            <textarea class="textarea" name="meta_description">{{ $data->meta_description }}</textarea>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Meta Keyword</label><br />
                            <textarea class="textarea" name="meta_keyword">{{ $data->meta_keyword }}</textarea>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Google Verification</label><br />
                            <textarea class="textarea" name="google_verification">{{ $data->google_verification }}</textarea>

                        </div>
                        <div class="form-group pb-2">
                            <label for="">Google Analytics</label><br />
                            <textarea class="textarea" name="google_analytics">{{ $data->google_analytics }}</textarea>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Alexa Verification</label><br />
                            <textarea class="textarea" name="alexa_verification">{{ $data->alexa_verification }}</textarea>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Google Adsense</label><br />
                            <textarea class="textarea" name="google_adsense">{{ $data->google_adsense }}</textarea>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Product SEO</label><br />
                            <textarea class="textarea" name="product_seo">{{ $data->product_seo }}</textarea>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Website SEO</label><br />
                            <textarea class="textarea" name="website_seo">{{ $data->website_seo }}</textarea>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Canonical SEO</label><br />
                            <textarea class="textarea" name="canonical_seo">{{ $data->canonical_seo }}</textarea>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Robots SEO</label><br />
                            <textarea class="textarea" name="robots_seo">{{ $data->robots_seo }}</textarea>
                        </div>
                        <div class="form-group pb-2">
                            <label for="">SEO One</label><br />
                            <textarea class="textarea" name="seo_one">{{ $data->seo_one }}</textarea>
                        </div>

                        <div class="form-group pb-2">
                            <label for="">SEO Two</label><br />
                            <textarea class="textarea" name="seo_two">{{ $data->seo_two }}</textarea>
                        </div>

                        <div class="form-group pb-2">
                            <label for="">SEO Third</label><br />
                            <textarea class="textarea" name="seo_third">{{ $data->seo_third }}</textarea>
                        </div>

                        <div class="form-group pb-2">
                            <label for="">SEO Fourth</label><br />
                            <textarea class="textarea" name="seo_fourth">{{ $data->seo_fourth }}</textarea>
                        </div>
                        <button class="sub-btn" type="submit">Update</button>
                    </form>
                </div>
            </div>
        </div>
        <!--End Signup topic -->






    </main>
@endsection
