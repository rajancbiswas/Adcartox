@extends('layouts.admin')
@section('admin-content')

    <link rel="stylesheet" type="text/css" href="{{ asset('public/backend') }}/main/css/dropify.css">
    <!-- Update product -->
    <main>
        <h3 class="product-head">Update Product</h3>

        <form action="{{ route('product.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $product->id }}">
            <div class="product-row">
                <div class="product-info card border-white">
                    <h3 class="product-title">Product Information</h3>
                    <br />
                    <div class="form-group prodbox">
                        <label for="">Product Name<span>*</span></label>
                        <input class="form_shadow" type="text" name="name" value="{{ $product->name }}"
                            placeholder="Product Name" />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Product Code<span>*</span></label>
                        <input class="form_shadow" type="text" name="code" value="{{ $product->code }}"
                            placeholder="Code" maxlength="6" />
                    </div>

                    <div class="form-group prodbox">
                        <label for="">Category/Sub<span>*</span></label>
                        <select class="form-control form_shadow form-select" name="subcategory_id" id="subcategory_id">
                            <option selected="" disabled="">Choose Category</option>
                            @foreach ($category as $row)
                                @php
                                    $subcategory = DB::table('subcategories')
                                        ->where('category_id', $row->id)
                                        ->get();
                                @endphp
                                <option style="color:blue;" disabled="">{{ $row->category_name }}</option>
                                @foreach ($subcategory as $row)
                                    <option value="{{ $row->id }}" @if ($row->id == $product->subcategory_id) selected @endif>
                                        -{{ $row->subcategory_name }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Child Category<span>*</span></label>
                        <select class="form-control form_shadow form-select" name="childcategory_id" id="childcategory_id">
                            @foreach ($childcategory as $row)
                                <option value="{{ $row->id }}" @if ($row->id == $product->childcategory_id) selected @endif>
                                    {{ $row->childcategory_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Brand<span>*</span></label>
                        <select class="form-control form_shadow form-select" name="brand_id">
                            @foreach ($brand as $row)
                                <option value="{{ $row->id }}" @if ($row->id == $product->brand_id) selected @endif>
                                    {{ $row->brand_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Wharehouse<span>*</span></label>
                        <select class="form-control form_shadow form-select" name="warehouse">
                            @foreach ($warehouse as $row)
                                <option value="{{ $row->id }}" @if ($row->id == $product->warehouse) selected @endif>
                                    {{ $row->warehouse_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Pickup Point<span>*</span></label>
                        <select class="form-control form_shadow form-select" name="pickup_point_id">
                            @foreach ($pickup_point as $row)
                                <option value="{{ $row->id }}" @if ($row->id == $product->warehouse) selected @endif>
                                    {{ $row->pickup_point_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Purchase Price<span>*</span></label>
                        <input class="form_shadow" type="number" name="purchase_price"
                            value="{{ $product->purchase_price }}" placeholder="Purchase price" />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Selling Price<span>*</span></label>
                        <input class="form_shadow" type="number" name="selling_price"
                            value="{{ $product->selling_price }}" placeholder="Selling price" />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Discount Price(Flat)</label>
                        <input class="form_shadow" type="number" name="discount_price"
                            value="{{ $product->discount_price }}" placeholder="Discount Price" />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Discount (%)</label>
                        <input class="form_shadow" type="number" name="discount_percentage"
                            value="{{ $product->discount_percentage }}" placeholder="12%" />
                    </div>
                    <div class="form-group prodbox">
                        <label class="taglb" for="">Size<span>*</span></label>
                        <input class="form_shadow taginp" name='size' value="{{ $product->size }}" />
                    </div>
                    <div class="form-group prodbox">
                        <label class="taglb" for="">Color<span>*</span></label>
                        <input class="form_shadow taginp" name='color' value="{{ $product->color }}" />
                    </div>
                    <div class="form-group prodbox">
                        <label class="taglb" for="">Tags<span>*</span></label>
                        <input class="form_shadow taginp" name='tags' value="{{ $product->tags }}" />
                    </div>


                    <div class="form-group prodbox">
                        <label for="">Point Score</label>
                        <input class="form_shadow" type="text" name="point_score"
                            value="{{ $product->point_score }}" placeholder="200" />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Unit<span>*</span></label>
                        <input class="form_shadow" type="text" name="unit" value="{{ $product->unit }}"
                            placeholder="Unit (per kg)" />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Stock Quantity</label>
                        <input class="form_shadow" type="text" name="stock_quantity"
                            value="{{ $product->stock_quantity }}" placeholder="1" />
                    </div>

                    <div class="form-group prodbox">
                        <label for="">Weight (in kg)</label>
                        <input class="form_shadow" type="text" name="weight" value="{{ $product->weight }}"
                            placeholder="0.00" />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">SKU</label>
                        <input class="form_shadow" type="text" name="sku" value="{{ $product->sku }}"
                            placeholder="SKU" />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Video Link</label>
                        <input class="form_shadow" type="text" name="embed_video"
                            value="{{ $product->embed_video }}" placeholder="Youtube Video Embaded Code" />
                    </div>
                    <div class="form-group text-summer prodbox">
                        <label for="">Description<span>*</span></label>
                        <textarea class="textarea sum-area" name="description" id="textarea" cols="0" rows="5">{{ $product->description }}</textarea>
                    </div>

                    <hr />
                    <div class="form-group prodbox">
                        <label for="">Meta Title</label>
                        <input class="form_shadow" type="text" name="meta_title" value="{{ $product->meta_title }}"
                            placeholder="Meta Title" />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Meta Description</label>
                        <textarea class="text-area metatex form_shadow" name="meta_description" id="" cols="59"
                            rows="5" placeholder="Meta Description">{{ $product->meta_description }}</textarea>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Meta Image</label>
                        <div class="meta-col ">
                            <input class="form_shadow upload-image dropify" type="file" name="meta_image" />
                            <small class="instructor-float">Meta image size is 800px x 800px</small>

                            <span style="font-size:12px; padding:10px 0">Preview:<img
                                    src="{{ asset('public/backend/image/products/' . $product->meta_image) }}"
                                    style="width: 60px; height: 80px; object-fit:cover; border:1px solid #ddd"></span>
                        </div>

                    </div>


                </div>

                <div class="product-setting card border-white">
                    <h3 class="product-title">Product Key</h3>
                    <div class="form-group thumbnail-img">

                        <label for="">Thumbnail (Front Side)<span class="text-danger">*</span>
                        </label>
                        <span style="font-size:12px; padding:10px 0">Preview:<img
                                src="{{ asset('public/backend/image/products/' . $product->thumbnail) }}"
                                style="width: 60px; height: 80px; object-fit:cover; border:1px solid #ddd"></span>
                        <input type="file" name="thumbnail" accept="image/*" class="dropify border-white" />
                        <input type="hidden" name="old_thumbnail" value="{{ $product->thumbnail }}">
                        <small class="instructor">Thumbnail(Front Side) Transparent image size is 800px x 800px</small>

                    </div>
                    <div class="form-group thumbnail-img">
                        <label for="">Hover (Back Side)<span class="text-danger">*</span> </label>
                        <span style="font-size:12px; padding:10px 0">Preview:<img
                                src="{{ asset('public/backend/image/products/' . $product->hover) }}"
                                style="width: 60px; height: 80px; object-fit:cover; border:1px solid #ddd"></span>

                        <input type="file" name="hover" accept="image/*" class="dropify border-white" />
                        <small class="instructor">Hover(Back Side) Transparent image size is 800px x 800px</small>

                    </div>

                    <div class="form-group">
                        <table class="table table-bordered" id="dynamic_field">
                            <div class="card-header">
                                <h6 class="more-title">
                                    Gallery Images (Click Add For More Image)
                                </h6>
                                <small class="instructor">(Gallery Transparent Image Max 5 images size is 800px x
                                    800px)</small>

                            </div>
                            <tr>
                                <td>
                                    <input type="file" accept="image/*" name="images[]"
                                        class="name_list upload-box" />
                                </td>
                                <td>
                                    <button type="button" name="add" id="add" class="btn add-btn">
                                        Add
                                    </button>
                                </td>
                            </tr>

                            @php
                                $images = json_decode($product->images, true);
                            @endphp
                            @if (!$images)
                            @else
                                <div class="row">
                                    @foreach ($images as $key => $image)
                                        <div class="col-sm-4">

                                            <input type="hidden" name="old_images[]" value="{{ $image }}">
                                            <button type="button" class="remove-files"
                                                style=" width: 20px; height: 20px; border: none; color:red;">X</button>
                                            <img alt=""
                                                src="{{ asset('public/backend/image/products/' . $image) }}"
                                                style="width: 60px; height: 80px; object-fit:cover; border:1px solid #ddd" />
                                        </div>
                                    @endforeach
                                </div>
                            @endif



                        </table>
                    </div>

                    <small class="instructor">Features status is on, This product is show same features</small>

                    <div class="switch-sale">
                        <h6>Cash on Delivery</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" name="cash_on_delivery" role="switch"
                                id="cod" value="1" @if ($product->cash_on_delivery == 1) checked @endif />
                            <label class="form-check-label" for="cod">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Features Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="features_sale"
                                id="features" value="1" @if ($product->features_sale == 1) checked @endif />
                            <label class="form-check-label" for="features">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Flash Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="flash_sale"
                                id="flash" value="1" @if ($product->flash_sale == 1) checked @endif />
                            <label class="form-check-label" for="flash">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Shop Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="shop_sale"
                                id="shop" value="1" @if ($product->shop_sale == 1) checked @endif />
                            <label class="form-check-label" for="shop">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Today Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="today_sale"
                                id="today" value="1" @if ($product->today_sale == 1) checked @endif />
                            <label class="form-check-label" for="today">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Trendy Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="trendy_sale"
                                id="trendy" value="1" @if ($product->trendy_sale == 1) checked @endif />
                            <label class="form-check-label" for="trendy">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Slider Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="slider_sale"
                                id="slider" value="1" @if ($product->slider_sale == 1) checked @endif />
                            <label class="form-check-label" for="slider">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Campaign 1</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="campaign_one"
                                id="campaign_one" value="1" @if ($product->campaign_one == 1) checked @endif />
                            <label class="form-check-label" for="campaign_one">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Campaign 1</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="campaign_one"
                                id="campaign_one" value="1" @if ($product->campaign_one == 1) checked @endif />
                            <label class="form-check-label" for="campaign_one">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Campaign 2</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="campaign_two"
                                id="campaign_two" value="1" @if ($product->campaign_two == 1) checked @endif />
                            <label class="form-check-label" for="campaign_two">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Campaign 3</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="campaign_three"
                                id="campaign_three" value="1" @if ($product->campaign_two == 1) checked @endif />
                            <label class="form-check-label" for="campaign_three">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Campaign 4</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="campaign_four"
                                id="campaign_four" value="1" @if ($product->campaign_four == 1) checked @endif />
                            <label class="form-check-label" for="campaign_four">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Active Status</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="status"
                                id="status" value="1" @if ($product->status == 1) checked @endif />
                            <label class="form-check-label" for="status">Status</label>
                        </div>
                    </div>
                    <hr />
                    <div class="form-group delivery">
                        <label for="">Shipping Day</label>
                        <input class="form_shadow" type="text" name="shipping_day"
                            value="{{ $product->shipping_day }}" placeholder="5 - 7 day" />
                    </div>
                    <div class="form-group delivery">
                        <label for="">Shipping Charge(Area)</label>
                        <input class="form_shadow" type="number" name="shipping_charge"
                            value="{{ $product->shipping_charge }}" placeholder="0" />
                    </div>
                    <div class="form-group delivery">
                        <label for="">Shipping Charge(Outside Area)</label>
                        <input class="form_shadow" type="number" name="shipping_charge_two"
                            value="{{ $product->shipping_charge_two }}" placeholder="0" />
                    </div>
                    <div class="form-group delivery">
                        <label for="">Tax<span>(percent)</span></label>
                        <input class="form_shadow" type="number" name="tax" value="{{ $product->tax }}"
                            placeholder="12%" />
                    </div>
                    <div class="form-group delivery">
                        <label for="">Vat<span>(percent)</span></label>
                        <input class="form_shadow" type="number" name="vat" value="{{ $product->vat }}"
                            placeholder="12%" />
                    </div>
                </div>
            </div>
            <button class="publish" type="submit">Save & Publish</button>
        </form>




    </main>

    <script src="{{ asset('public/backend') }}/main/js/jquery.min.js"></script>
    <script type="text/javascript" src="{{ asset('public/backend') }}/main/js/dropify.min.js"></script>
    <!-- dropify -->
    <script>
        $('.dropify').dropify({
            messages: {
                'default': 'upload',
                'replace': 'Drug',
            }
        });
    </script>
    <!-- childcategory get -->
    <script type="text/javascript">
        $("input[data-bootstrap-switch]").each(function() {
            $(this).bootstrapSwitch("state", $(this).prop("checked"));
        });

        //ajax request send for collect childcategory
        $("#subcategory_id").change(function() {
            var id = $(this).val();
            $.ajax({
                url: "{{ url('/get-child-category/') }}/" + id,
                type: 'get',
                success: function(data) {
                    $('select[name="childcategory_id"]').empty();
                    $.each(data, function(key, data) {
                        $('select[name="childcategory_id"]').append('<option value="' + data
                            .id + '">' + data.childcategory_name + '</option>');
                    });
                }
            });
        });
        // more image add
        $(document).ready(function() {
            var postURL = "<?php echo url('addmore'); ?>";
            var i = 1;

            $("#add").click(function() {
                i++;
                $("#dynamic_field").append(
                    '<tr id="row' +
                    i +
                    '" class="dynamic-added"><td><input type="file" accept="image/*" name="images[]" class=" name_list upload-box" /></td><td><button type="button" name="remove" id="' +
                    i +
                    '" class="btn btn-danger close-btn btn_remove">x</button></td></tr>'
                );
            });

            $(document).on("click", ".btn_remove", function() {
                var button_id = $(this).attr("id");
                $("#row" + button_id + "").remove();
            });
        });



        //edit product image remove by cros btn
        $('.remove-files').on('click', function() {
            $(this).parents(".col-sm-4").remove();
        });
    </script>




@endsection
