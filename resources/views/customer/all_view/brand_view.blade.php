@extends('layouts.customer')
@section('customer-content')
    <!-- Brand  -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('customer.ecommerce') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                All Brand
            </li>
        </ol>
    </nav>
    <div class="all-brand-section">
        <div class="all-brands">
            <h4>All Brand</h4>
            <div class="all-brands_item">
                @foreach ($all_brand as $brand)
                    <a href="{{ route('brand.product.view', $brand->brand_slug) }}"><img class="img-fluid"
                            src="{{ asset($brand->brand_logo) }}" alt="{{ $brand->brand_name }}" /></a>
                @endforeach

            </div>
        </div>
    </div>
    <!--End brand  -->
@endsection
