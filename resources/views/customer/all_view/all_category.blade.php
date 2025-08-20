@extends('layouts.customer')
@section('customer-content')
    <!-- all category list -->

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('customer.ecommerce') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                All Category
            </li>
        </ol>
    </nav>
    <div class="all-category">
        <h4>All Category</h4>

        @foreach ($all_category as $cat)
            @php
                $subcategory = DB::table('subcategories')
                    ->where('category_id', $cat->id)
                    ->get();
            @endphp


            <div class="section-block">
                <div class="block-title">
                    <h5>{{ $cat->category_name }}</h5>
                </div>

                <div class="category-block">
                    @foreach ($subcategory as $sub)
                        @php
                            $childcategory = DB::table('childcategories')
                                ->where('subcategory_id', $sub->id)
                                ->get();
                        @endphp

                        <div class="topic-item">
                            <h6 class="topic-main-title">{{ $sub->subcategory_name }}</h6>
                            <ul class="topic-sub-item">
                                @foreach ($childcategory as $child)
                                    <li class="topic-child"><a
                                            href="{{ route('child.product.view', $child->childcategory_slug) }}">{{ $child->childcategory_name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach


    </div>
@endsection
