<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" href="{{ asset($setting->favicon) }}" />

    <title>{{ $setting->top_title }}</title>


    <meta content="" name="description" />
    <meta name="author" content="MatrixAio | E-Commerce Business {{ $seo->meta_author }}" />
    <meta name="title" content="{{ $seo->meta_title }}" />
    <meta name="keywords" content="{!! strip_tags($seo->meta_keyword) !!}" />
    <meta name="tag" content="{{ $seo->meta_tag }}" />
    <meta name="description" content="{!! strip_tags($seo->meta_description) !!}" />
    <meta name="google" content="{!! strip_tags($seo->google_verification) !!}" />
    <meta name="google" content="{!! strip_tags($seo->google_analytics) !!}" />
    <meta name="alexa" content="{!! strip_tags($seo->alexa_verification) !!}" />
    <meta name="google" content="{!! strip_tags($seo->google_adsense) !!}" />
    <meta name="key" content="{!! strip_tags($seo->product_seo) !!}" />
    <meta name="key" content="{!! strip_tags($seo->website_seo) !!}" />
    <meta name="key" content="{!! strip_tags($seo->robots_seo) !!}" />
    <meta name="key" content="{!! strip_tags($seo->seo_one) !!}" />
    <meta name="key" content="{!! strip_tags($seo->seo_two) !!}" />
    <meta name="key" content="{!! strip_tags($seo->seo_third) !!}" />
    <meta name="key" content="{!! strip_tags($seo->seo_fourth) !!}" />


    <meta name="keyword" content="MatrixAio-Create E-Commerce Business" />
    <meta name="description" content="The lab where a band of geeks and nerds actualize your business ideas." />

    <link rel="canonical" href="https://matrixaio.com/" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="MatrixAio - Build Business Solutions" />
    <meta property="og:description" content="The lab where a band of geeks and nerds actualize your business ideas." />
    <meta property="og:url" content="https://matrixaio.com/" />
    <meta property="og:site_name" content="MatrixAio" />








    <!-- font-awesome -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/fontawesome/all.min.css" />
    <!-- bootstrap -->
    <link href="{{ asset('public/customer') }}/css/bootstrap 5.3.0/bootstrap.min.css" rel="stylesheet" />
    <!-- fontawesome -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/font-awesome 6.4.0/all.min.css" />
    <!-- aos -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/vendor/aos/aos.css" />
    <!-- Link Swiper's CSS -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/swiper/swiper-bundle.min.css" />
    <!--datatable jquery -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/dataTable/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/dataTable/rowReorder.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/dataTable/responsive.dataTables.min.css">
    <!-- ajax jquery -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/ajax/jquery-ui.css" type="text/css"
        media="all" />

    <!-- toastr -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/vendor/toastr/iziToast.min.css" />
    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('public/customer') }}/css/main.css" />

</head>

<body>

    <!-- End Top LOGO Searchbar -->

    @include('layouts.customer_partial.topbar')

    <!-- End Top LOGO Searchbar -->

    <!-- =============CategoryBar================ -->

    @include('layouts.customer_partial.categorybar')
    <!-- =============End CategoryBar================ -->


    @yield('customer-content')


    <!-- Footer -->
    <!-- data-aos="fade-up" data-aos-duration="2000" -->
    <footer>
        <div class="footer_about">
            <img src="{{ asset($setting->white_logo) }}" alt="matrix" />
            <p class="footer_about_description">
                {!! $setting->description !!}
            </p>

            <p class="footer_location">
                <i class="fas fa-map-marker-alt"></i> {{ $setting->location }}
            </p>

            <p class="footer_phone">
                <i class="fas fa-phone-alt"></i> {{ $setting->phone_two }}
            </p>
            <p class="footer_email">
                <i class="far fa-envelope"></i> {{ $setting->support_email }}
            </p>

            <ul class="social_icon" style="padding-left: 0">
                <li>
                    <a href="{{ $setting->facebook }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                </li>
                <li>
                    <a href="{{ $setting->twitter }}" target="_blank"><i class="fa-brands fa-twitter"></i></a>
                </li>
                <li>
                    <a href="{{ $setting->instagram }}" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                </li>
                <li>
                    <a href="{{ $setting->whatsapp }}" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                </li>
                <li>
                    <a href="{{ $setting->linkedin }}"><i class="fa-brands fa-linkedin-in" target="_blank"></i></a>
                </li>
            </ul>
        </div>
        <!-- page for bottom -->
        @php
            $pages_one = DB::table('pages')->where('page_position', 1)->get();
            $pages_two = DB::table('pages')->where('page_position', 2)->get();
            $pages_three = DB::table('pages')->where('page_position', 3)->get();
            $policy = DB::table('policy')->limit(3)->get();

        @endphp

        <div class="usefull_link">
            <h5>Usefull Link</h5>
            <ul class="link" style="padding-left: 0">
                @foreach ($pages_one as $row)
                    <li>
                        <a href="{{ $row->page_link }}">{{ $row->page_name }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="important_link">
            <h5>Important Link</h5>
            <ul class="link" style="padding-left: 0">
                @foreach ($pages_two as $row)
                    <li>
                        <a href="{{ $row->page_link }}">{{ $row->page_name }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="usefull_link">
            <h5>Quick Link</h5>
            <ul class="link" style="padding-left: 0">
                <li>
                    <a href="{{ route('customer.ecommerce') }}">Home</a>
                </li>
                <li>
                    <a href="{{ route('order.tracking') }}">Order Tracking</a>
                </li>
                <li>
                    <a href="{{ route('blog.post') }}">Blog</a>
                </li>
                <li>
                    <a href="{{ route('seller.register') }}">Become a seller</a>
                </li>
                @foreach ($policy as $row)
                    <li>
                        <a href="{{ route('view.policy', $row->policy_slug) }}">{{ $row->policy_name }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </footer>
    <div class="footer_copyright mb-0">
        <h6>&copy; {{ $setting->copyright }}</h6>
        <br>
    </div>





    <div class="popup-newsletter" id="popupNewsletter">
        <div class="news-img">
            <img src="{{ asset($setting->newsletter_image) }}" alt="">
        </div>
        <div class="news-subscribe">
            <h6>Subscribe to Our Newsletter</h6>
            <p>Subscribe our newsletter for coupon, offer and exciting promotional discount..
            </p>
            <div class="subscribe-newsletter">
                <form action="{{ route('newsletter.store') }}" method="post">
                    @csrf
                    <input type="email" placeholder="Enter email" name="email">
                    <button type="submit"><i class="fa-regular fa-paper-plane"></i></button>
                </form>
            </div>

        </div>
        <div class="news-close" onclick="closeModal()">
            <i class="fa-solid fa-xmark"></i>
        </div>
    </div>

    <div class="cookies-wrapper">
        <header>
            <i class="fa-solid fa-cookie-bite"></i>
            <h2>Cookies Consent</h2>
        </header>
        <div class="data">
            <p>This website use cookies to help you have a superior and more relevant browsing experience on the
                website. <a href="#"> Read more...</a></p>
        </div>
        <div class="buttons">
            <button class="button" id="acceptBtn">Accept</button>
            <button class="button" id="declineBtn">Decline</button>
        </div>
    </div>





    <!-- bootstrap js -->
    <script src="{{ asset('public/customer') }}/js/jquery/jquery-3.4.1.slim.min.js"></script>
    <script src="{{ asset('public/customer') }}/js/bootstrap/popper.min.js"></script>
    <script src="{{ asset('public/customer') }}/js/bootstrap/bootstrap.min.js"></script>

    <!-- Swiper JS -->
    <script src="{{ asset('public/customer') }}/js/swiper/swiper-bundle.min.js"></script>
    <!-- aos -->
    <script src="{{ asset('public/customer') }}/vendor/aos/aos.js"></script>
    <!-- sweetalert JS -->
    <script src="{{ asset('public/customer') }}/vendor/sweetalert/sweetalert.min.js"></script>
    <!-- jquery -->
    <script src="{{ asset('public/customer') }}/js/jquery/jquery.min.js"></script>
    <!-- toastr -->
    <script src="{{ asset('public/customer') }}/vendor/toastr/iziToast.min.js"></script>
    <!-- fontawesome -->
    <script src="{{ asset('public/customer') }}/js/fontawesome/all.min.js"></script>
    <!-- address js -->
    <script src="{{ asset('public/customer') }}/js/address.js"></script>
    <!-- image zoom js -->
    <script src="{{ asset('public/customer') }}/js/zoom/jquery.js"></script>
    <script src="{{ asset('public/customer') }}/js/zoom/zoom.js"></script>
    <script src="{{ asset('public/customer') }}/js/zoom/script.js"></script>
    <!-- datatable js -->
    <script src="{{ asset('public/customer') }}/js/dataTable/jquery.dataTables.min.js"></script>
    <script src="{{ asset('public/customer') }}/js/dataTable/dataTables.rowReorder.min.js"></script>
    <script src="{{ asset('public/customer') }}/js/dataTable/dataTables.responsive.min.js"></script>
    <script src="{{ asset('public/customer') }}/js/ajax/jquery-ui.min.js" type="text/javascript"></script>
    <!-- main js -->
    <script src="{{ asset('public/customer') }}/js/app.js"></script>



    <script>
        AOS.init();
    </script>

    <!-- Toastr Notification -->
    @if (session()->get('success'))
        <script>
            iziToast.show({
                position: 'topRight',
                color: 'green', // blue, red, green, yellow
                progressBarColor: 'green',
                transitionIn: 'bounceInLeft',
                timeout: 3000,
                icon: 'fa-regular fa-circle-check',
                message: '{{ session()->get('success') }}'
            });
        </script>
    @endif

    @if (session()->get('error'))
        <script>
            iziToast.show({
                position: 'topRight',
                color: 'red',
                progressBarColor: 'red',
                transitionIn: 'bounceInLeft',
                timeout: 3000,
                icon: 'fa-solid fa-triangle-exclamation',
                message: '{{ session()->get('error') }}'
            });
        </script>
    @endif
    <!--End Toastr Notification -->

    <!-- SweetAlert -->
    <script>
        $(document).on("click", "#logout", function(e) {
            e.preventDefault();
            var link = $(this).attr("href");
            swal({
                    title: "Are you Want to logout?",
                    text: "",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        window.location.href = link;
                    } else {
                        swal("Not Logout!");
                    }
                });
        });
    </script>
    <!--End SweetAlert -->
    <!-- SweetAlert Delete -->
    <script>
        $(document).on("click", "#delete", function(e) {
            e.preventDefault();
            var link = $(this).attr("href");
            swal({
                    title: "Are you Want to Delete?",
                    text: "",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        window.location.href = link;
                    } else {
                        swal("Not Delete!");
                    }
                });
        });
    </script>
    <!--End SweetAlert -->
    <!-- datatable different wise -->
    <script>
        new DataTable('#example', {
            responsive: true,
            rowReorder: {
                selector: 'td:nth-child(2)'
            }
        });
    </script>
    <script>
        new DataTable('#example2', {
            responsive: true,
            lengthChange: false,
            bFilter: false,
            bPaginate: false,
            rowReorder: {
                selector: 'td:nth-child(2)'
            }
        });
    </script>


    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })




        /// Start product view with Modal ajax

        function productView(id) {
            //  alert(id)
            $.ajax({
                type: 'GET',
                url: '{{ url('/product/view/modal') }}/' + id,

                dataType: 'json',
                success: function(data) {
                    $('#pname').text(data.product.name);
                    $('#pprice').text(data.product.selling_price);
                    $('#pimage').attr('src', '{{ asset('public/backend/image/products/') }}/' + data.product
                        .thumbnail);
                    $('#product_id').val(id);
                    $('#pseller_id').text(data.product.seller_id);

                    $('#qty').val(1);
                    // multi image
                    var imageArea = $('#imageArea');
                    imageArea.empty();
                    $.each(data.images, function(key, value) {
                        var imgElement = $('<img>').attr('src',
                            '{{ asset('public/backend/image/products/') }}/' + value);
                        imageArea.append(imgElement);
                    });
                    if (data.images.length === 0) {
                        imageArea.hide();
                    } else {
                        imageArea.show();
                    }
                    //end multi image

                    //img-click
                    $('.img-click img').click(function() {
                        var src = $(this).attr('src');
                        $('.img-viewer img').attr('src', src);
                    });
                    //End img-click


                    // pricing
                    if (data.product.discount_price == null) {
                        $('#pprice').text('');
                        $('#oldprice').text('');
                        $('#pprice').text('{{ $setting->currency }}' + data.product.selling_price);
                    } else {
                        $('#pprice').text('{{ $setting->currency }}' + data.product.discount_price);
                        $('#oldprice').text('{{ $setting->currency }}' + data.product.selling_price);
                    }


                    // Start Stock Option
                    if (data.product.stock_quantity > 0) {
                        $('#available').text('available').show();
                        $('#stockout').hide();
                        // Enable the "Add Cart" button
                        $('.modal-cart').prop('disabled', false);
                    } else {
                        $('#stockout').text('stockout').show();
                        $('#available').hide();
                        // Disable the "Add Cart" button
                        $('.modal-cart').prop('disabled', true);
                    }
                    // End Stock Option

                    $('select[name="size"]').empty();
                    $.each(data.size, function(key, value) {
                        $('select[name="size"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.size == "") {
                            $('#sizeArea').hide();
                        } else {
                            $('#sizeArea').show();
                        }
                    }) // end size


                    //Color 
                    $('select[name="color"]').empty();
                    $.each(data.color, function(key, value) {
                        $('select[name="color"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.color == "") {
                            $('#colorArea').hide();
                        } else {
                            $('#colorArea').show();
                        }
                    }) // end size

                    //description
                    var maxLength = 250;
                    var truncatedDescription = data.product.description.length > maxLength ?
                        data.product.description.substring(0, maxLength) + '...' :
                        data.product.description;
                    $('#pdescription').html(truncatedDescription);
                    // end description




                }
            })
        }

        // End Product View With Modal 



        /// Start Add To Cart Product ajax

        function addToCart() {

            var product_name = $('#pname').text();
            var id = $('#product_id').val();
            var seller = $('#pseller_id').text();
            var color = $('#color option:selected').text();
            var size = $('#size option:selected').text();
            var quantity = $('#qty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                    seller: seller
                },
                url: '{{ url('cart/data/store') }}/' + id,

                success: function(data) {
                    miniCart();
                    $('#closeModal').click();
                    //console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }

        /// End Add To Cart Product 


        /// Start Details Page Add To Cart Product  ajax

        function addToCartDetails() {

            var product_name = $('#dpname').text();
            var id = $('#dproduct_id').val();
            var seller = $('#vproduct_id').val();

            var color = $('#dcolor option:selected').text();
            var size = $('#dsize option:selected').text();
            var quantity = $('#dqty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                    seller: seller
                },
                url: '{{ url('/dcart/data/store') }}/' + id,
                success: function(data) {
                    miniCart();

                    // console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }

        /// Eend Details Page Add To Cart Product 
    </script>

    <!-- ajax add to cart minicart -->
    <script type="text/javascript">
        function miniCart() {
            $.ajax({
                type: 'GET',
                url: '{{ url('product/mini/cart') }}',
                dataType: 'json',
                success: function(response) {
                    // console.log(response)
                    $('span[id="cartSubTotal"]').text('{{ $setting->currency }}' + response.cartTotal);
                    $('#cartQty').text(response.cartQty + " item ");
                    $('#cartQty1').text(response.cartQty1 + " item ");

                    var miniCart = ""

                    if (response.cartQty > 0) {
                        $.each(response.carts, function(key, value) {
                            miniCart += `<div class="element-list"> 
										<img src="{{ asset('public/backend/image/products/') }}/${value.options.thumbnail}" alt="">
										<div class="name-price">
											<a href="">${value.name}</a>
											<span>${value.qty} x {{ $setting->currency }}${value.price}</span>
										</div>
										<div class="cart-close">
											<a type="submit" id="${value.rowId}" onclick="miniCartRemove(this.id)"><i class="fa-solid fa-xmark"></i></a>
										</div>
									</div> `;
                        });
                    } else {
                        miniCart = '<p style="text-align:center; font-weight:600">Your cart is empty</p>';
                    }
                    $('#miniCart').html(miniCart);

                }

            })
        }
        miniCart();


        /// Mini Cart Remove Start 
        function miniCartRemove(rowId) {
            $.ajax({
                type: 'GET',
                url: '{{ url('/minicart/product/remove') }}/' + rowId,
                dataType: 'json',
                success: function(data) {
                    miniCart();
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }



            })
        }



        /// Mini Cart Remove End 
    </script>

    <!-- Start Wishlist Add ajax-->
    <script type="text/javascript">
        function addToWishList(product_id) {
            $.ajax({
                type: "POST",
                dataType: 'json',
                url: '{{ url('/add-to-wishlist') }}/' + product_id,

                success: function(data) {
                    wishlist();

                    if (data.success) {
                        iziToast.success({
                            message: '' + data.success,
                            position: 'topRight',
                            color: 'green',
                            progressBarColor: 'green',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    } else {
                        iziToast.error({
                            message: '' + data.error,
                            position: 'topRight',
                            color: 'red',
                            progressBarColor: 'red',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    }
                },

            });
        }
    </script>
    <!-- End Wishlist Add -->



    <!--  /// Start Load Wishlist Data -->
    <script type="text/javascript">
        function wishlist() {
            $.ajax({
                type: "GET",
                dataType: 'json',
                url: '{{ url('/get-wishlist-product/') }}',
                success: function(response) {
                    $('#wishQty').text(response.wishQty);

                    var rows = ""

                    if (response.wishQty > 0) {
                        $.each(response.wishlist, function(key, value) {
                            var truncutproduct = truncateText(value.product.name, 20);
                            rows += `<div class="heart-element">
				<img src="{{ asset('public/backend/image/products/') }}/${value.product.thumbnail}" alt="">
				<a href="">${truncutproduct}</a>

				<div class="cplus-remove"> 
				<a id="${value.product.id}" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="wishProductView(this.id)"><i class="fa-solid fa-cart-plus"></i></a>

				
				<a type="submit" id="${value.id}" onclick="wishlistRemove(this.id)"  ><i class="fa-solid fa-trash-can remove"></i></a></div>
												</div>`

                        });
                    } else {
                        // Display a message when wishlist is empty
                        rows = `<div class="heart-element">
												<p class="noitem_wish">No items in wishlist</p>
											</div>`
                    }

                    $('#wishlist_rows').html(rows);
                }
            });
        }

        wishlist();


        // / End Load Wishlist Data -->

        // Wishlist Remove Start 

        function wishlistRemove(id) {
            $.ajax({
                type: "GET",
                dataType: 'json',
                url: '{{ url('/wishlist-remove/') }}/' + id,

                success: function(data) {
                    wishlist();

                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })
        } // Wishlist Remove End
    </script>



    <!-- WishProduct View to Cart -->
    <script>
        function wishProductView(id) {
            //  alert(id)
            $.ajax({
                type: 'GET',
                url: '{{ url('/wish/product/view/modal/') }}/' + id,

                dataType: 'json',
                success: function(data) {
                    $('#wname').text(data.product.name);
                    $('#wprice').text(data.product.selling_price);
                    $('#wimage').attr('src', '{{ asset('public/backend/image/products/') }}/' + data.product
                        .thumbnail);

                    $('#wproduct_id').val(id);
                    $('#wseller_id').text(data.product.seller_id);

                    $('#wqty').val(1);
                    // multi image
                    var imageArea = $('#wimageArea');
                    imageArea.empty();
                    $.each(data.images, function(key, value) {
                        var imgElement = $('<img>').attr('src',
                            '{{ asset('public/backend/image/products/') }}/' + value);

                        imageArea.append(imgElement);
                    });
                    if (data.images.length === 0) {
                        imageArea.hide();
                    } else {
                        imageArea.show();
                    }
                    //end multi image

                    //img-click
                    $('.img-click img').click(function() {
                        var src = $(this).attr('src');
                        $('.img-viewer img').attr('src', src);
                    });
                    //End img-click


                    // pricing
                    if (data.product.discount_price == null) {
                        $('#wprice').text('');
                        $('#woldprice').text('');
                        $('#wprice').text('{{ $setting->currency }}' + data.product.selling_price);
                    } else {
                        $('#wprice').text('{{ $setting->currency }}' + data.product.discount_price);
                        $('#woldprice').text('{{ $setting->currency }}' + data.product.selling_price);
                    }


                    // Start Stock Option
                    if (data.product.stock_quantity > 0) {
                        $('#wavailable').text('available').show();
                        $('#wstockout').hide();
                        // Enable the "Add Cart" button
                        $('.modal-cart').prop('disabled', false);
                    } else {
                        $('#wstockout').text('stockout').show();
                        $('#wavailable').hide();
                        // Disable the "Add Cart" button
                        $('.modal-cart').prop('disabled', true);
                    }
                    // End Stock Option

                    $('select[name="size"]').empty();
                    $.each(data.size, function(key, value) {
                        $('select[name="size"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.size == "") {
                            $('#wsizeArea').hide();
                        } else {
                            $('#wsizeArea').show();
                        }
                    }) // end size


                    //Color 
                    $('select[name="color"]').empty();
                    $.each(data.color, function(key, value) {
                        $('select[name="color"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.color == "") {
                            $('#wcolorArea').hide();
                        } else {
                            $('#wcolorArea').show();
                        }
                    }) // end size

                    //description
                    var maxLength = 250;
                    var truncatedDescription = data.product.description.length > maxLength ?
                        data.product.description.substring(0, maxLength) + '...' :
                        data.product.description;
                    $('#wdescription').html(truncatedDescription);
                    // end description




                }
            })
        }

        // End Product View With Modal 



        ///From Wish Add To Cart Prodcut 

        function wishAddToCart() {

            var product_name = $('#wname').text();
            var id = $('#wproduct_id').val();
            var seller = $('#wseller_id').text();

            var color = $('#wcolor option:selected').text();
            var size = $('#wsize option:selected').text();
            var quantity = $('#wqty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                    seller: seller
                },
                url: '{{ url('wish/cart/data/store') }}/' + id,

                success: function(data) {
                    miniCart();
                    $('#wcloseModal').click();
                    //console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }

        /// End Add To Cart Product 
    </script>


    <!--  /// From  Add to  Compare-->
    <script type="text/javascript">
        function addToCompare(product_id) {
            $.ajax({
                type: "POST",
                dataType: 'json',
                url: '{{ url('/add-to-compare/') }}/' + product_id,
                success: function(data) {
                    compare();
                    if (data.success) {
                        iziToast.success({
                            message: '' + data.success,
                            position: 'topRight',
                            color: 'green',
                            progressBarColor: 'green',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    } else {
                        iziToast.error({
                            message: '' + data.error,
                            position: 'topRight',
                            color: 'red',
                            progressBarColor: 'red',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    }
                }
            })
        }
    </script>
    <!--  /// End Compare Add -->
    <!--  /// Start Compare Qty -->
    <script>
        function compare() {
            $.ajax({
                type: "GET",
                dataType: 'json',
                url: '{{ url('/get-compare-product/') }}',
                success: function(response) {
                    $('#compareQty').text(response.compareQty);

                }
            });
        }
        compare();
    </script>
    <!--  /// End Compare Qty -->


    <!-- CompareProduct View to Cart -->
    <script>
        function CompareProductView(id) {
            //  alert(id)
            $.ajax({
                type: 'GET',
                url: '{{ url('/compare/product/view/modal/') }}/' + id,

                dataType: 'json',
                success: function(data) {
                    $('#cname').text(data.product.name);
                    $('#cprice').text(data.product.selling_price);
                    $('#cimage').attr('src', '{{ asset('public/backend/image/products/') }}/' + data.product
                        .thumbnail);

                    $('#cproduct_id').val(id);
                    $('#cseller_id').text(data.product.seller_id);

                    $('#cqty').val(1);
                    // multi image
                    var imageArea = $('#cimageArea');
                    imageArea.empty();
                    $.each(data.images, function(key, value) {
                        var imgElement = $('<img>').attr('src',
                            '{{ asset('public/backend/image/products/') }}/' + value);

                        imageArea.append(imgElement);
                    });
                    if (data.images.length === 0) {
                        imageArea.hide();
                    } else {
                        imageArea.show();
                    }
                    //end multi image

                    //img-click
                    $('.img-click img').click(function() {
                        var src = $(this).attr('src');
                        $('.img-viewer img').attr('src', src);
                    });
                    //End img-click


                    // pricing
                    if (data.product.discount_price == null) {
                        $('#cprice').text('');
                        $('#coldprice').text('');
                        $('#cprice').text('{{ $setting->currency }}' + data.product.selling_price);
                    } else {
                        $('#cprice').text('{{ $setting->currency }}' + data.product.discount_price);
                        $('#coldprice').text('{{ $setting->currency }}' + data.product.selling_price);
                    }


                    // Start Stock Option
                    if (data.product.stock_quantity > 0) {
                        $('#cavailable').text('available').show();
                        $('#cstockout').hide();
                        // Enable the "Add Cart" button
                        $('.modal-cart').prop('disabled', false);
                    } else {
                        $('#cstockout').text('stockout').show();
                        $('#cavailable').hide();
                        // Disable the "Add Cart" button
                        $('.modal-cart').prop('disabled', true);
                    }
                    // End Stock Option

                    $('select[name="size"]').empty();
                    $.each(data.size, function(key, value) {
                        $('select[name="size"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.size == "") {
                            $('#csizeArea').hide();
                        } else {
                            $('#csizeArea').show();
                        }
                    }) // end size


                    //Color 
                    $('select[name="color"]').empty();
                    $.each(data.color, function(key, value) {
                        $('select[name="color"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.color == "") {
                            $('#ccolorArea').hide();
                        } else {
                            $('#ccolorArea').show();
                        }
                    }) // end size

                    //description
                    var maxLength = 250;
                    var truncatedDescription = data.product.description.length > maxLength ?
                        data.product.description.substring(0, maxLength) + '...' :
                        data.product.description;
                    $('#cdescription').html(truncatedDescription);
                    // end description




                }
            })
        }

        // End Product View With Modal 



        /// Compare Add To Cart Prodcut 

        function CompareAddToCart() {

            var product_name = $('#cname').text();
            var id = $('#cproduct_id').val();
            var seller = $('#cseller_id').text();

            var color = $('#ccolor option:selected').text();
            var size = $('#csize option:selected').text();
            var quantity = $('#cqty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                    seller: seller
                },
                url: '{{ url('/compare/cart/data/store') }}/' + id,

                success: function(data) {
                    miniCart();
                    $('#ccloseModal').click();
                    //console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }

        /// End Add To Cart Product 
    </script>




    <!--  // Start Load MY Cart // -->
    <script type="text/javascript">
        function truncateText(text, maxLength) {
            return text.length > maxLength ? text.slice(0, maxLength) + '...' : text;
        }

        function cart() {
            $.ajax({
                type: 'GET',
                url: '{{ url('/get-cart-product/') }}',
                dataType: 'json',
                success: function(response) {
                    // console.log(response)


                    var rows = ""

                    $.each(response.carts, function(key, value) {

                        var truncatedName = truncateText(value.name, 30);

                        rows += `<tr>
					
					<td data-label="Product" ><a href=""><img src="{{ asset('public/backend/image/products/') }}/${value.options.thumbnail}" alt=""></a></td>
                    <td data-label="Name">${truncatedName}</td>
					<td data-label="Price">{{ $setting->currency }}${value.price}</td>

					
					<td data-label="Size" >
						${value.options.size == null
						? `<span>.... </span>`
						: `<h6 class="text-body">${value.options.size} </h6>`
					} 
				    </td>
					

					<td data-label="Color">
					${value.options.color == null
					? `<span>.... </span>`
					: `<h6 class="text-body">${value.options.color} </h6>`
					} 
					</td>
				
					

					<td data-label="Qty">	
						<div class="qty-container">
						<button class="qtty-btn-minus" type="submit" id="${value.rowId}" onclick="cartDecrement(this.id)">
							<i class="fa-solid fa-minus"></i>
						</button>
						<input
							type="text"
							name="qty"
							min="1"
							class="input-qtty qty" 
						    value="${value.qty}"
							min="1"
							readonly
						/>
						<button class="qtty-btn-plus" type="submit" id="${value.rowId}" onclick="cartIncrement(this.id)">
							<i class="fa-solid fa-plus"></i>
						</button>
					    </div>
				    </td>
				    <td data-label="Total" >{{ $setting->currency }}${value.subtotal}</td>
                    <td data-label="Remove" >
                        <a type="submit"  id="${value.rowId}" onclick="cartRemove(this.id)"
                            ><i class="fa-solid fa-trash-can remove"></i
                        ></a>
                    </td>

			    </tr>
				`
                    });

                    $('#cartPage').html(rows);

                }

            })
        }
        cart();

        // Cart Remove Start 
        function cartRemove(id) {
            $.ajax({
                type: "GET",
                dataType: 'json',
                url: '{{ url('/cart-remove/') }}/' + id,

                success: function(data) {
                    cart();
                    miniCart();




                }
            })
        }
        // Cart Remove End 

        // Cart INCREMENT 

        function cartIncrement(rowId) {
            $.ajax({
                type: 'GET',
                url: '{{ url('/cart-increment/') }}/' + rowId,
                dataType: 'json',
                success: function(data) {
                    cart();
                    miniCart();

                }
            });
        }


        // Cart INCREMENT End 

        // Cart Decrement Start

        function cartDecrement(rowId) {
            $.ajax({
                type: 'GET',
                url: '{{ url('/cart-decrement/') }}/' + rowId,
                dataType: 'json',
                success: function(data) {
                    cart();
                    miniCart();

                }
            });
        }


        // Cart Decrement End 
    </script>
    <!--  // End Load MY Cart // -->

    <!--  ////////////// Start Apply Coupon ////////////// -->
    <script type="text/javascript">
        function applyCoupon() {
            var coupon_code = $('#coupon_code').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    coupon_code: coupon_code
                },

                url: '{{ url('/coupon-apply/') }}',

                success: function(data) {
                    couponCalculation();

                    if (data.validity == true) {
                        $('#couponField').hide();
                    }


                    if (data.success) {
                        iziToast.success({
                            message: '' + data.success,
                            position: 'topRight',
                            color: 'green',
                            progressBarColor: 'green',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    } else {
                        iziToast.error({
                            message: '' + data.error,
                            position: 'topRight',
                            color: 'red',
                            progressBarColor: 'red',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    }


                }
            })
        }
    </script>

    <!-- coupon calculation -->
    <script>
        function couponCalculation() {
            $.ajax({
                type: 'GET',
                url: '{{ url('/coupon-calculation/') }}',
                dataType: 'json',
                success: function(data) {
                    let shippingAmount = parseFloat($('#shippingAmount').text().replace(
                        '{{ $setting->currency }}', ''));

                    // let main_total = (parseFloat(data.total.replace(/[^0-9.-]/g, '')) + shippingAmount).toFixed(2);


                    if (data.total_amount) {

                        let totalAmount = (parseFloat(data.total_amount) + shippingAmount).toFixed(2);
                        $('#couponCalField').html(
                            `<div class="final-total">
					<p>SubTotal: <span class="cart_subtotal">{{ $setting->currency }}${data.subtotal}</span></p>
                    </div>
                    <div class="final-total">
                        <p>Coupon: <span class="">${data.coupon_code} <a type="submit" onclick="couponRemove()"><i class="fa-solid fa-trash-can remove"></i></a></span></p>
                        <p>Discount Amount: <span class="">{{ $setting->currency }}${data.discount_amount}</span></p>
                        <p>Shipping Amount: <span class="">{{ $setting->currency }}${shippingAmount}</span></p>
                        <p>Grand Total: <span class="cart_total_discount">{{ $setting->currency }}${totalAmount}</span></p>
                    </div>`
                        );




                    } else {
                        let main_total = (parseFloat(data.total.replace(/[^0-9.-]/g, '')) + shippingAmount)
                            .toFixed(2);

                        $('#couponCalField').html(


                            `<div class="final-total">
                        <p>SubTotal: <span class="cart_subtotal">{{ $setting->currency }}${data.total}</span></p>
                    </div>
                    <div class="final-total">
                        
                        <p>Shipping Amount: <span class="">{{ $setting->currency }}${shippingAmount}</span></p>

						<p>Grand Total: <span class="cart_total">{{ $setting->currency }}${main_total}</span></p>

                    </div>`
                        );
                    }
                },
            });
        }

        couponCalculation();

        $('#stateSel').on('change', function() {

            var selectedState = $(this).val();

            $.ajax({
                url: "{{ route('get.shipping.amount') }}",
                type: 'GET',
                data: {
                    state: selectedState
                },
                success: function(response) {
                    $('#shippingAmount').text('{{ $setting->currency }}' + response.shipping_amount);

                    couponCalculation();
                },

            });
        });
    </script>


    <script type="text/javascript">
        // Coupon Remove Start 
        function couponRemove() {
            $.ajax({
                type: "GET",
                dataType: 'json',
                url: '{{ url('/coupon-remove/') }}/',

                success: function(data) {
                    couponCalculation();
                    $('#couponField').show();


                    if (data.success) {
                        iziToast.success({
                            message: '' + data.success,
                            position: 'topRight',
                            color: 'green',
                            progressBarColor: 'green',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    } else {
                        iziToast.error({
                            message: '' + data.error,
                            position: 'topRight',
                            color: 'red',
                            progressBarColor: 'red',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    }


                }
            })
        }
        // Coupon Remove End 
    </script>

    <!-- campaign one product view ajax -->
    <script>
        function camp1productView(id) {
            //  alert(id)
            $.ajax({
                type: 'GET',
                url: '{{ url('/campaign/one/product/view/modal/') }}/' + id,

                dataType: 'json',
                success: function(data) {
                    $('#c1name').text(data.product.name);
                    $('#c1price').text(data.product.selling_price);
                    $('#c1image').attr('src', '{{ asset('public/backend/image/products/') }}/' + data.product
                        .thumbnail);

                    $('#c1product_id').val(id);
                    $('#c1seller_id').text(data.product.seller_id);
                    $('#c1qty').val(1);
                    // multi image
                    var imageArea = $('#c1imageArea');
                    imageArea.empty();
                    $.each(data.images, function(key, value) {
                        var imgElement = $('<img>').attr('src',
                            '{{ asset('public/backend/image/products/') }}/' + value);

                        imageArea.append(imgElement);
                    });
                    if (data.images.length === 0) {
                        imageArea.hide();
                    } else {
                        imageArea.show();
                    }
                    //end multi image

                    //img-click
                    $('.img-click img').click(function() {
                        var src = $(this).attr('src');
                        $('.img-viewer img').attr('src', src);
                    });
                    //End img-click

                    $('#c1price').text('{{ $setting->currency }}' + data.product.price);
                    $('#c1selling_price').text('{{ $setting->currency }}' + data.product.selling_price);



                    // Start Stock Option
                    if (data.product.stock_quantity > 0) {
                        $('#c1available').text('available').show();
                        $('#c1stockout').hide();
                        $('.modal-cart').prop('disabled', false);
                    } else {
                        $('#c1stockout').text('stockout').show();
                        $('#c1available').hide();
                        $('.modal-cart').prop('disabled', true);
                    }
                    // End Stock Option

                    $('select[name="size"]').empty();
                    $.each(data.size, function(key, value) {
                        $('select[name="size"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.size == "") {
                            $('#c1sizeArea').hide();
                        } else {
                            $('#c1sizeArea').show();
                        }
                    }) // end size


                    //Color 
                    $('select[name="color"]').empty();
                    $.each(data.color, function(key, value) {
                        $('select[name="color"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.color == "") {
                            $('#c1colorArea').hide();
                        } else {
                            $('#c1colorArea').show();
                        }
                    }) // end size

                    //description
                    var maxLength = 250;
                    var truncatedDescription = data.product.description.length > maxLength ?
                        data.product.description.substring(0, maxLength) + '...' :
                        data.product.description;
                    $('#c1description').html(truncatedDescription);
                    // end description




                }
            })
        }

        // End Product View With Modal 
        // campaign product add to cart
        function camp1AddToCart() {

            var product_name = $('#c1name').text();
            var id = $('#c1product_id').val();
            var seller = $('#c1seller_id').text();

            var color = $('#c1color option:selected').text();
            var size = $('#c1size option:selected').text();
            var quantity = $('#c1qty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                    seller: seller
                },
                url: '{{ url('/campaign/one/cart/data/store/') }}/' + id,

                success: function(data) {
                    miniCart();
                    $('#c1closeModal').click();
                    //console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }
        // campaign one add to cart details
        function Camp1addToCartDetails() {

            var product_name = $('#c1dname').text();
            var id = $('#c1dproduct_id').val();
            var color = $('#c1dcolor option:selected').text();
            var size = $('#c1dsize option:selected').text();
            var quantity = $('#c1dqty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                },
                url: '{{ url('/campaign/one/dcart/data/store/') }}/' + id,
                success: function(data) {
                    miniCart();

                    // console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }
    </script>

    <!-- campaign two product view -->
    <script>
        function camp2productView(id) {
            //  alert(id)
            $.ajax({
                type: 'GET',
                url: '{{ url('/campaign/two/product/view/modal/') }}/' + id,

                dataType: 'json',
                success: function(data) {
                    $('#c2name').text(data.product.name);
                    $('#c2price').text(data.product.selling_price);
                    $('#c2image').attr('src', '{{ asset('public/backend/image/products/') }}/' + data.product
                        .thumbnail);

                    $('#c2product_id').val(id);
                    $('#c2seller_id').text(data.product.seller_id);
                    $('#c2qty').val(1);
                    // multi image
                    var imageArea = $('#c2imageArea');
                    imageArea.empty();
                    $.each(data.images, function(key, value) {
                        var imgElement = $('<img>').attr('src',
                            '{{ asset('public/backend/image/products/') }}/' + value);

                        imageArea.append(imgElement);
                    });
                    if (data.images.length === 0) {
                        imageArea.hide();
                    } else {
                        imageArea.show();
                    }
                    //end multi image

                    //img-click
                    $('.img-click img').click(function() {
                        var src = $(this).attr('src');
                        $('.img-viewer img').attr('src', src);
                    });
                    //End img-click

                    $('#c2price').text('{{ $setting->currency }}' + data.product.price);
                    $('#c2selling_price').text('{{ $setting->currency }}' + data.product.selling_price);



                    // Start Stock Option
                    if (data.product.stock_quantity > 0) {
                        $('#c2available').text('available').show();
                        $('#c2stockout').hide();
                        $('.modal-cart').prop('disabled', false);
                    } else {
                        $('#c2stockout').text('stockout').show();
                        $('#c2available').hide();
                        $('.modal-cart').prop('disabled', true);
                    }
                    // End Stock Option

                    $('select[name="size"]').empty();
                    $.each(data.size, function(key, value) {
                        $('select[name="size"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.size == "") {
                            $('#c2sizeArea').hide();
                        } else {
                            $('#c2sizeArea').show();
                        }
                    }) // end size


                    //Color 
                    $('select[name="color"]').empty();
                    $.each(data.color, function(key, value) {
                        $('select[name="color"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.color == "") {
                            $('#c2colorArea').hide();
                        } else {
                            $('#c2colorArea').show();
                        }
                    }) // end size

                    //description
                    var maxLength = 250;
                    var truncatedDescription = data.product.description.length > maxLength ?
                        data.product.description.substring(0, maxLength) + '...' :
                        data.product.description;
                    $('#c2description').html(truncatedDescription);
                    // end description




                }
            })
        }

        // End Product View With Modal 

        // campaign product add to cart
        function camp2AddToCart() {

            var product_name = $('#c2name').text();
            var id = $('#c2product_id').val();
            var seller = $('#c2seller_id').text();
            var color = $('#c2color option:selected').text();
            var size = $('#c2size option:selected').text();
            var quantity = $('#c2qty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                    seller: seller
                },
                url: '{{ url('/campaign/two/cart/data/store/') }}/' + id,

                success: function(data) {
                    miniCart();
                    $('#c2closeModal').click();
                    //console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }
    </script>

    <!-- campaign three prodcut view -->
    <script>
        function camp3productView(id) {
            //  alert(id)
            $.ajax({
                type: 'GET',
                url: '{{ url('/campaign/three/product/view/modal/') }}/' + id,

                dataType: 'json',
                success: function(data) {
                    $('#c3name').text(data.product.name);
                    $('#c3price').text(data.product.selling_price);
                    $('#c3image').attr('src', '{{ asset('public/backend/image/products/') }}/' + data.product
                        .thumbnail);

                    $('#c3product_id').val(id);
                    $('#c3seller_id').text(data.product.seller_id);
                    $('#c3qty').val(1);
                    // multi image
                    var imageArea = $('#c3imageArea');
                    imageArea.empty();
                    $.each(data.images, function(key, value) {
                        var imgElement = $('<img>').attr('src',
                            '{{ asset('public/backend/image/products/') }}/' + value);

                        imageArea.append(imgElement);
                    });
                    if (data.images.length === 0) {
                        imageArea.hide();
                    } else {
                        imageArea.show();
                    }
                    //end multi image

                    //img-click
                    $('.img-click img').click(function() {
                        var src = $(this).attr('src');
                        $('.img-viewer img').attr('src', src);
                    });
                    //End img-click

                    $('#c3price').text('{{ $setting->currency }}' + data.product.price);
                    $('#c3selling_price').text('{{ $setting->currency }}' + data.product.selling_price);



                    // Start Stock Option
                    if (data.product.stock_quantity > 0) {
                        $('#c3available').text('available').show();
                        $('#c3stockout').hide();
                        $('.modal-cart').prop('disabled', false);
                    } else {
                        $('#c3stockout').text('stockout').show();
                        $('#c3available').hide();
                        $('.modal-cart').prop('disabled', true);
                    }
                    // End Stock Option

                    $('select[name="size"]').empty();
                    $.each(data.size, function(key, value) {
                        $('select[name="size"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.size == "") {
                            $('#c3sizeArea').hide();
                        } else {
                            $('#c3sizeArea').show();
                        }
                    }) // end size


                    //Color 
                    $('select[name="color"]').empty();
                    $.each(data.color, function(key, value) {
                        $('select[name="color"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.color == "") {
                            $('#c3colorArea').hide();
                        } else {
                            $('#c3colorArea').show();
                        }
                    }) // end size

                    //description
                    var maxLength = 250;
                    var truncatedDescription = data.product.description.length > maxLength ?
                        data.product.description.substring(0, maxLength) + '...' :
                        data.product.description;
                    $('#c3description').html(truncatedDescription);
                    // end description




                }
            })
        }

        // End Product View With Modal 
        //Campaign product add to cart
        function camp3AddToCart() {

            var product_name = $('#c3name').text();
            var id = $('#c3product_id').val();
            var seller = $('#c3seller_id').text();
            var color = $('#c3color option:selected').text();
            var size = $('#c3size option:selected').text();
            var quantity = $('#c3qty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                    seller: seller
                },
                url: '{{ url('/campaign/three/cart/data/store/') }}/' + id,

                success: function(data) {
                    miniCart();
                    $('#c3closeModal').click();
                    //console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }
    </script>

    <!-- campaign four product view  -->
    <script>
        function camp4productView(id) {
            //  alert(id)
            $.ajax({
                type: 'GET',
                url: '{{ url('/campaign/four/product/view/modal/') }}/' + id,

                dataType: 'json',
                success: function(data) {
                    $('#c4name').text(data.product.name);
                    $('#c4price').text(data.product.selling_price);
                    $('#c4image').attr('src', '{{ asset('public/backend/image/products/') }}/' + data.product
                        .thumbnail);

                    $('#c4product_id').val(id);
                    $('#c4seller_id').text(data.product.seller_id);
                    $('#c4qty').val(1);
                    // multi image
                    var imageArea = $('#c4imageArea');
                    imageArea.empty();
                    $.each(data.images, function(key, value) {
                        var imgElement = $('<img>').attr('src',
                            '{{ asset('public/backend/image/products/') }}/' + value);

                        imageArea.append(imgElement);
                    });
                    if (data.images.length === 0) {
                        imageArea.hide();
                    } else {
                        imageArea.show();
                    }
                    //end multi image

                    //img-click
                    $('.img-click img').click(function() {
                        var src = $(this).attr('src');
                        $('.img-viewer img').attr('src', src);
                    });
                    //End img-click

                    $('#c4price').text('{{ $setting->currency }}' + data.product.price);
                    $('#c4selling_price').text('{{ $setting->currency }}' + data.product.selling_price);



                    // Start Stock Option
                    if (data.product.stock_quantity > 0) {
                        $('#c4available').text('available').show();
                        $('#c4stockout').hide();
                        $('.modal-cart').prop('disabled', false);
                    } else {
                        $('#c4stockout').text('stockout').show();
                        $('#c4available').hide();
                        $('.modal-cart').prop('disabled', true);
                    }
                    // End Stock Option

                    $('select[name="size"]').empty();
                    $.each(data.size, function(key, value) {
                        $('select[name="size"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.size == "") {
                            $('#c4sizeArea').hide();
                        } else {
                            $('#c4sizeArea').show();
                        }
                    }) // end size


                    //Color 
                    $('select[name="color"]').empty();
                    $.each(data.color, function(key, value) {
                        $('select[name="color"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.color == "") {
                            $('#c4colorArea').hide();
                        } else {
                            $('#c4colorArea').show();
                        }
                    }) // end size

                    //description
                    var maxLength = 250;
                    var truncatedDescription = data.product.description.length > maxLength ?
                        data.product.description.substring(0, maxLength) + '...' :
                        data.product.description;
                    $('#c4description').html(truncatedDescription);
                    // end description




                }
            })
        }

        // End Product View With Modal 

        // campaign four add to cart
        function camp4AddToCart() {

            var product_name = $('#c4name').text();
            var id = $('#c4product_id').val();
            var seller = $('#c4seller_id').text();
            var color = $('#c4color option:selected').text();
            var size = $('#c4size option:selected').text();
            var quantity = $('#c4qty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                    seller: seller
                },
                url: '{{ url('/campaign/four/cart/data/store/') }}/' + id,

                success: function(data) {
                    miniCart();
                    $('#c4closeModal').click();
                    //console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }
    </script>


    <!--Flash product view  -->
    <script>
        function flashproductView(id) {
            //  alert(id)
            $.ajax({
                type: 'GET',
                url: '{{ url('/flash/product/view/modal/') }}/' + id,

                dataType: 'json',
                success: function(data) {
                    $('#fpname').text(data.product.name);
                    $('#fpprice').text(data.product.selling_price);
                    $('#fpimage').attr('src', '{{ asset('public/backend/image/products/') }}/' + data.product
                        .thumbnail);

                    $('#fpproduct_id').val(id);
                    $('#fpseller_id').text(data.product.seller_id);
                    $('#fpqty').val(1);
                    // multi image
                    var imageArea = $('#fpimageArea');
                    imageArea.empty();
                    $.each(data.images, function(key, value) {
                        var imgElement = $('<img>').attr('src',
                            '{{ asset('public/backend/image/products/') }}/' + value);

                        imageArea.append(imgElement);
                    });
                    if (data.images.length === 0) {
                        imageArea.hide();
                    } else {
                        imageArea.show();
                    }
                    //end multi image

                    //img-click
                    $('.img-click img').click(function() {
                        var src = $(this).attr('src');
                        $('.img-viewer img').attr('src', src);
                    });
                    //End img-click

                    $('#fpprice').text('{{ $setting->currency }}' + data.product.price);
                    $('#fpselling_price').text('{{ $setting->currency }}' + data.product.selling_price);



                    // Start Stock Option
                    if (data.product.stock_quantity > 0) {
                        $('#fpavailable').text('available').show();
                        $('#fpstockout').hide();
                        $('.modal-cart').prop('disabled', false);
                    } else {
                        $('#fpstockout').text('stockout').show();
                        $('#fpavailable').hide();
                        $('.modal-cart').prop('disabled', true);
                    }
                    // End Stock Option

                    $('select[name="size"]').empty();
                    $.each(data.size, function(key, value) {
                        $('select[name="size"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.size == "") {
                            $('#fpsizeArea').hide();
                        } else {
                            $('#fpsizeArea').show();
                        }
                    }) // end size


                    //Color 
                    $('select[name="color"]').empty();
                    $.each(data.color, function(key, value) {
                        $('select[name="color"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.color == "") {
                            $('#fpcolorArea').hide();
                        } else {
                            $('#fpcolorArea').show();
                        }
                    }) // end size

                    //description
                    var maxLength = 250;
                    var truncatedDescription = data.product.description.length > maxLength ?
                        data.product.description.substring(0, maxLength) + '...' :
                        data.product.description;
                    $('#fpdescription').html(truncatedDescription);
                    // end description




                }
            })
        }

        // End Product View With Modal 

        // flash product add to cart
        function flashAddToCart() {

            var product_name = $('#fpname').text();
            var id = $('#fpproduct_id').val();
            var seller = $('#fpseller_id').text();
            var color = $('#fpcolor option:selected').text();
            var size = $('#fpsize option:selected').text();
            var quantity = $('#fpqty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                    seller: seller
                },
                url: '{{ url('/flash/product/cart/data/store/') }}/' + id,

                success: function(data) {
                    miniCart();
                    $('#fpcloseModal').click();
                    //console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }
    </script>

    <!-- shop product view ajax -->
    <script>
        function shopproductView(id) {
            //  alert(id)
            $.ajax({
                type: 'GET',
                url: '{{ url('/shop/product/view/modal/') }}/' + id,

                dataType: 'json',
                success: function(data) {
                    $('#spname').text(data.product.name);
                    $('#spprice').text(data.product.selling_price);
                    $('#spimage').attr('src', '{{ asset('public/backend/image/products/') }}/' + data.product
                        .thumbnail);

                    $('#spproduct_id').val(id);
                    $('#spseller_id').text(data.product.seller_id);
                    $('#spqty').val(1);
                    // multi image
                    var imageArea = $('#spimageArea');
                    imageArea.empty();
                    $.each(data.images, function(key, value) {
                        var imgElement = $('<img>').attr('src',
                            '{{ asset('public/backend/image/products/') }}/' + value);

                        imageArea.append(imgElement);
                    });
                    if (data.images.length === 0) {
                        imageArea.hide();
                    } else {
                        imageArea.show();
                    }
                    //end multi image

                    //img-click
                    $('.img-click img').click(function() {
                        var src = $(this).attr('src');
                        $('.img-viewer img').attr('src', src);
                    });
                    //End img-click

                    $('#spprice').text('{{ $setting->currency }}' + data.product.price);
                    $('#spselling_price').text('{{ $setting->currency }}' + data.product.selling_price);



                    // Start Stock Option
                    if (data.product.stock_quantity > 0) {
                        $('#spavailable').text('available').show();
                        $('#spstockout').hide();
                        $('.modal-cart').prop('disabled', false);
                    } else {
                        $('#spstockout').text('stockout').show();
                        $('#spavailable').hide();
                        $('.modal-cart').prop('disabled', true);
                    }
                    // End Stock Option

                    $('select[name="size"]').empty();
                    $.each(data.size, function(key, value) {
                        $('select[name="size"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.size == "") {
                            $('#spsizeArea').hide();
                        } else {
                            $('#spsizeArea').show();
                        }
                    }) // end size


                    //Color 
                    $('select[name="color"]').empty();
                    $.each(data.color, function(key, value) {
                        $('select[name="color"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.color == "") {
                            $('#spcolorArea').hide();
                        } else {
                            $('#spcolorArea').show();
                        }
                    }) // end size

                    //description
                    var maxLength = 250;
                    var truncatedDescription = data.product.description.length > maxLength ?
                        data.product.description.substring(0, maxLength) + '...' :
                        data.product.description;
                    $('#spdescription').html(truncatedDescription);
                    // end description




                }
            })
        }

        // End Product View With Modal 

        // shop product add to cart
        function shopAddToCart() {

            var product_name = $('#spname').text();
            var id = $('#spproduct_id').val();
            var seller = $('#spseller_id').text();
            var color = $('#spcolor option:selected').text();
            var size = $('#spsize option:selected').text();
            var quantity = $('#spqty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                    seller: seller
                },
                url: '{{ url('/shop/product/cart/data/store/') }}/' + id,

                success: function(data) {
                    miniCart();
                    $('#spcloseModal').click();
                    //console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }
    </script>

    <!-- seller product view ajax -->
    <script>
        function sellerproductView(id) {
            //alert(id)
            $.ajax({
                type: 'GET',
                url: '{{ url('/seller/product/view/modal/') }}/' + id,

                dataType: 'json',
                success: function(data) {
                    $('#slrpname').text(data.product.name);
                    $('#slrpprice').text(data.product.selling_price);
                    $('#slrpimage').attr('src', '{{ asset('public/backend/image/products/') }}/' + data
                        .product.thumbnail);
                    $('#slrpproduct_id').val(id);
                    $('#slrpseller_id').text(data.product.seller_id);

                    $('#slrpqty').val(1);
                    // multi image
                    var imageArea = $('#slrpimageArea');
                    imageArea.empty();
                    $.each(data.images, function(key, value) {
                        var imgElement = $('<img>').attr('src',
                            '{{ asset('public/backend/image/products/') }}/' + value);
                        imageArea.append(imgElement);
                    });
                    if (data.images.length === 0) {
                        imageArea.hide();
                    } else {
                        imageArea.show();
                    }
                    //end multi image

                    //img-click
                    $('.img-click img').click(function() {
                        var src = $(this).attr('src');
                        $('.img-viewer img').attr('src', src);
                    });
                    //End img-click


                    // pricing
                    if (data.product.discount_price == null) {
                        $('#slrpprice').text('');
                        $('#slrpoldprice').text('');
                        $('#slrpprice').text('{{ $setting->currency }}' + data.product.selling_price);
                    } else {
                        $('#slrpprice').text('{{ $setting->currency }}' + data.product.discount_price);
                        $('#slrpoldprice').text('{{ $setting->currency }}' + data.product.selling_price);
                    }


                    // Start Stock Option
                    if (data.product.stock_quantity > 0) {
                        $('#slrpavailable').text('available').show();
                        $('#slrpstockout').hide();
                        // Enable the "Add Cart" button
                        $('.modal-cart').prop('disabled', false);
                    } else {
                        $('#slrpstockout').text('stockout').show();
                        $('#slrpavailable').hide();
                        // Disable the "Add Cart" button
                        $('.modal-cart').prop('disabled', true);
                    }
                    // End Stock Option

                    $('select[name="size"]').empty();
                    $.each(data.size, function(key, value) {
                        $('select[name="size"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.size == "") {
                            $('#slrpsizeArea').hide();
                        } else {
                            $('#slrpsizeArea').show();
                        }
                    }) // end size


                    //Color 
                    $('select[name="color"]').empty();
                    $.each(data.color, function(key, value) {
                        $('select[name="color"]').append('<option value="' + value + ' ">' + value +
                            '  </option')
                        if (data.color == "") {
                            $('#slrpcolorArea').hide();
                        } else {
                            $('#slrpcolorArea').show();
                        }
                    }) // end size

                    //description
                    var maxLength = 250;
                    var truncatedDescription = data.product.description.length > maxLength ?
                        data.product.description.substring(0, maxLength) + '...' :
                        data.product.description;
                    $('#slrpdescription').html(truncatedDescription);
                    // end description




                }
            })
        }

        // End Product View With Modal 



        /// seller Add To Cart Product ajax

        function selleraddToCart() {

            var product_name = $('#slrpname').text();
            var id = $('#slrpproduct_id').val();
            var seller = $('#slrpseller_id').text();

            var color = $('#slrpcolor option:selected').text();
            var size = $('#slrpsize option:selected').text();
            var quantity = $('#slrpqty').val();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                    seller: seller
                },
                url: '{{ url('/seller/product/cart/data/store/') }}/' + id,

                success: function(data) {
                    miniCart();
                    $('#slrpcloseModal').click();
                    //console.log(data)
                    iziToast.success({
                        message: '' + data.success,
                        position: 'topRight',
                        color: 'green',
                        progressBarColor: 'green',
                        transitionIn: 'bounceInLeft',
                        timeout: 3000,
                    });

                }
            })

        }

        /// End Add To Cart Product 
    </script>


    <!-- seller Wishlist Add -->
    <script type="text/javascript">
        function selleraddToWishList(product_id) {
            $.ajax({
                type: "POST",
                dataType: 'json',
                url: '{{ url('/seller-add-to-wishlist') }}/' + product_id,

                success: function(data) {
                    wishlist();

                    if (data.success) {
                        iziToast.success({
                            message: '' + data.success,
                            position: 'topRight',
                            color: 'green',
                            progressBarColor: 'green',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    } else {
                        iziToast.error({
                            message: '' + data.error,
                            position: 'topRight',
                            color: 'red',
                            progressBarColor: 'red',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    }
                },

            });
        }
    </script>
    <!-- End Wishlist Add -->


    <!--  /// seller product  Add  to compare-->
    <script type="text/javascript">
        function selleraddToCompare(product_id) {
            $.ajax({
                type: "POST",
                dataType: 'json',
                url: '{{ url('/seller-add-to-compare/') }}/' + product_id,
                success: function(data) {
                    compare();
                    if (data.success) {
                        iziToast.success({
                            message: '' + data.success,
                            position: 'topRight',
                            color: 'green',
                            progressBarColor: 'green',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    } else {
                        iziToast.error({
                            message: '' + data.error,
                            position: 'topRight',
                            color: 'red',
                            progressBarColor: 'red',
                            transitionIn: 'bounceInLeft',
                            timeout: 3000,
                        });
                    }
                }
            })
        }
    </script>
    <!--  /// End Compare Add -->

    <!-- right click, copy, cut, paste off code -->
    <script type="text/javascript">
        // $(document).ready(function () {
        // 	$("body").bind("cut copy paste", function (e) {
        // 		e.preventDefault();
        // 	});
        // 	$("body").on("contextmenu", function (e) {
        // 		return false;
        // 	});
        // });
    </script>
</body>

</html>
