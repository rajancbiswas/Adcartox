<div class="left_sidebar  pricing-range card">
    <!--category left sidebar  -->
    <div class="sidebar_category">
        <nav class="sidebar">
            <ul class="nav flex-column" id="nav_accordion">
                <li class="nav-item has-submenu">
                    <a class="nav-link" href="#">
                        Category
                        <i class="fa-solid fa-chevron-down"></i>
                    </a>
                    <ul class="submenu">

                        @foreach ($catwise as $row)
                            <li class="child">
                                <a class="nav-child" href="{{ route('category.product.view', $row->category_slug) }}"><i
                                        class="fa-regular fa-square-check"></i>{{ $row->category_name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</div>
<script src="{{ asset('public/customer') }}/js/jquery/jquery.min.js"></script>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>
<script>
    $(document).ready(function(e) {
        $('.range_slider').on('change', function() {
            let left_value = $('#input_left').val();
            let right_value = $('#input_right').val();
            //alert(left_value+right_value);
            $.ajax({
                url: "{{ route('price.range') }}",
                method: "GET",
                data: {
                    left_value: left_value,
                    right_value: right_value
                },
                success: function(res) {
                    $('.pricing-range').html(res);
                }
            });
        });

        $('#sort_by').on('change', function() {
            let sort_by = $('#sort_by').val();
            //alert(sort_by);
            $.ajax({
                url: "{{ route('sort.by') }}",
                method: "GET",
                data: {
                    sort_by: sort_by
                },
                success: function(res) {
                    $('.leftside_product').html(res);
                }
            });
        });
    })
</script>
