@extends('layouts.customer')
@section('customer-content')
    <div class="blog_details" data-aos="fade-up" data-aos-duration="2000">
        <div class="details_content">
            <img class="img-fluid" src="{{ asset($blog_description->image) }}" alt="" />
            <div class="tagtime">
                <p class="tag">Tag: <span>{{ $blog_description->tag }}</span></p>
                <p class="date">{{ $blog_description->date }}</p>
            </div>
            <h5 class="details_title">
                {{ $blog_description->title }}
            </h5>
            <br /><br />

            <p class="write_para">
                {!! $blog_description->description !!}
            </p>


        </div>
    </div>
    <hr />
@endsection
