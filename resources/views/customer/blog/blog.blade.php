@extends('layouts.customer')
@section('customer-content')


<div class="blog_introduce" data-aos="fade-up" data-aos-duration="1000">
  <!-- <h6>Contact</h6> -->
  <h5 class="title">Know Our Discover Things</h5>
  <p class="sub_title">
    We hold nothing back! These are our best insights on how to maintain a
    product feature and services for customer growth.
  </p>
</div>

<div class="blog">
  <div class="blog_section">

    @foreach($blogs as $row)

    <div class="blog_content" data-aos="fade-up" data-aos-duration="1000">
      <a href="{{ route('blog.details',$row->slug) }}"><img class="img-fluid" src="{{ asset($row->image) }}" alt="" /></a>
      <div class="blog_tagtime">
        <p class="tag">Tag: <span>{{$row->tag}}</span></p>
        <p class="date">{{$row->date}}</p>
      </div>
      <a href="{{ route('blog.details',$row->slug) }}" class="blog_title"
        >{{$row->title}}</a
      >
    </div>

    @endforeach


  </div>
</div>


@endsection