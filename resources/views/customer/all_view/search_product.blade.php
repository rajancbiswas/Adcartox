<!-- search product -->
<div class="search-boxx">
    @if ($products->isEmpty())
        <p class="text-center">Product Not Found</p>
    @else
        @foreach ($products as $item)
            <div class="search-list">
                <a href="{{ route('product.details', $item->slug) }}">
                    <img src="{{ asset('public/backend/image/products/' . $item->thumbnail) }}">
                    <div class="search-name-price">
                        <p class="name">{{ substr($item->name, 0, 40) }}...</p>
                        <p class="price">{{ $setting->currency }}{{ $item->selling_price }}</p>

                    </div>
                </a>
            </div>
        @endforeach


</div>


@endif
