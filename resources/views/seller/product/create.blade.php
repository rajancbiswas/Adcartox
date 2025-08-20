@extends('layouts.seller')
@section('seller-content')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/seller') }}/main/css/dropify.css">
    <!-- product create new -->
    <main>
        <h3 class="product-head">Add New Product</h3>

        <form action="{{ route('seller.product.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="product-row">
                <div class="product-info card border-white">
                    <h3 class="product-title">Product Information</h3>
                    <br />
                    <div class="form-group prodbox">
                        <label for="">Product Name<span>*</span></label>
                        <input class="form_shadow" type="text" name="name" value="{{ old('name') }}"
                            placeholder="Product Name" required />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Product Code<span>*</span></label>
                        <input class="form_shadow" type="text" name="code" value="{{ old('code') }}"
                            placeholder="Any type unique product code 5 character" maxlength="6" required />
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
                                    <option value="{{ $row->id }}">-{{ $row->subcategory_name }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Child Category<span>*</span></label>
                        <select class="form-control form_shadow form-select" name="childcategory_id" id="childcategory_id">
                        </select>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Brand<span>*</span></label>
                        <select class="form-control form_shadow form-select" name="brand_id">
                            @foreach ($brand as $row)
                                <option value="{{ $row->id }}">{{ $row->brand_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Wharehouse<span>*</span></label>
                        <select class="form-control form_shadow form-select" name="warehouse">
                            @foreach ($warehouse as $row)
                                <option value="{{ $row->id }}">{{ $row->warehouse_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Pickup Point<span>*</span></label>
                        <select class="form-control form_shadow form-select" name="pickup_point_id">
                            @foreach ($pickup_point as $row)
                                <option value="{{ $row->id }}">{{ $row->pickup_point_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Purchase Price<span>*</span></label>
                        <input class="form_shadow" type="text" name="purchase_price" value="{{ old('purchase_price') }}"
                            placeholder="Purchase price" required />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Selling Price<span>*</span></label>
                        <input class="form_shadow" type="text" name="selling_price" value="{{ old('selling_price') }}"
                            placeholder="Selling price" required />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Discount</label>
                        <input class="form_shadow" type="text" name="discount_price" value="{{ old('discount_price') }}"
                            placeholder="Discount Price" />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Discount (%)</label>
                        <input class="form_shadow" type="text" name="discount_percentage"
                            value="{{ old('discount_percentage') }}" placeholder="12%" />
                    </div>

                    <div class="form-group prodbox">
                        <label class="taglb" for="">Size<span>*</span></label>
                        <input class="form_shadow taginp" name='size' value="{{ old('size') }}"
                            placeholder="Type Size Example:M, L,XL..." />
                    </div>
                    <div class="form-group prodbox">
                        <label class="taglb" for="">Color<span>*</span></label>
                        <input class="form_shadow taginp" name='color' value="{{ old('color') }}"
                            placeholder="Type Color Example:Red, Green, Pink..." />
                    </div>
                    <div class="form-group prodbox">
                        <label class="taglb" for="">Tags<span>*</span></label>
                        <input class="form_shadow taginp" name='tags' value="{{ old('tags') }}"
                            placeholder="Type Tags Example:Tshirt, Shirt..." />
                    </div>

                    <div class="form-group prodbox">
                        <label for="">Point Score</label>
                        <input class="form_shadow" type="text" name="point_score" value="{{ old('point_score') }}"
                            placeholder="200" required />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Unit<span>*</span></label>
                        <input class="form_shadow" type="text" name="unit" value="{{ old('unit') }}"
                            placeholder="Unit (per kg)" required />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Stock Quantity</label>
                        <input class="form_shadow" type="text" name="stock_quantity"
                            value="{{ old('stock_quantity') }}" placeholder="1" required />
                    </div>

                    <div class="form-group prodbox">
                        <label for="">Weight (in kg)</label>
                        <input class="form_shadow" type="text" name="weight" value="{{ old('weight') }}"
                            placeholder="0.00" required />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">SKU</label>
                        <input class="form_shadow" type="text" name="sku" value="{{ old('sku') }}"
                            placeholder="Any type unique sku" required />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Video Link</label>
                        <input class="form_shadow" type="text" name="embed_video" value="{{ old('embed_video') }}"
                            placeholder="Youtube Video Embaded Code" required />
                    </div>
                    <div class="form-group text-summer prodbox">
                        <label for="">Description<span>*</span></label>
                        <textarea class="textarea sum-area" name="description" id="textarea" cols="0" rows="5">{{ old('description') }}</textarea>
                    </div>

                    <hr />
                    <div class="form-group prodbox">
                        <label for="">Meta Title</label>
                        <input class="form_shadow" type="text" name="meta_title" value="{{ old('meta_title') }}"
                            placeholder="Meta Title" required />
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Meta Description</label>
                        <textarea class="text-area metatex form_shadow" name="meta_description" id="" cols="59"
                            rows="5" placeholder="Meta Description">{{ old('meta_description') }}</textarea>
                    </div>
                    <div class="form-group prodbox">
                        <label for="">Meta Image</label>
                        <input class="form_shadow upload-image" type="file" name="meta_image" required />
                    </div>
                    <small class="instructor-float">Meta image size is 800px x 800px</small>

                </div>

                <div class="product-setting card border-white">
                    <h3 class="product-title">Product Key</h3>
                    <div class="form-group thumbnail-img">
                        <label for="">Thumbnail (Front Side)<span class="text-danger">*</span>
                        </label>
                        <input type="file" name="thumbnail" required="" accept="image/*"
                            class="dropify border-white" />
                        <small class="instructor">Thumbnail(Front Side) Transparent image size is 800px x 800px </small>

                    </div>
                    <div class="form-group thumbnail-img">
                        <label for="">Hover (Back Side)<span class="text-danger">*</span> </label>
                        <input type="file" name="hover" required="" accept="image/*"
                            class="dropify border-white" />
                        <small class="instructor">Hover(Back Side) Transparent image size is 800px x 800px</small>

                    </div>
                    <br />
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
                        </table>
                    </div>
                    <small class="instructor">Features status is on, This product is show same features</small>

                    <div class="switch-sale">
                        <h6>Cash on Delivery</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" name="cash_on_delivery" role="switch"
                                id="cod" value="1" checked />
                            <label class="form-check-label" for="cod">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Features Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="features_sale"
                                id="features" value="1" checked />
                            <label class="form-check-label" for="features">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Flash Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="flash_sale"
                                id="flash" value="1" checked />
                            <label class="form-check-label" for="flash">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Shop Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="shop_sale"
                                id="shop" value="1" checked />
                            <label class="form-check-label" for="Shop">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Today Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="today_sale"
                                id="today" value="1" checked />
                            <label class="form-check-label" for="today">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Trendy Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="trendy_sale"
                                id="trendy" value="1" checked />
                            <label class="form-check-label" for="trendy">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Slider Sale</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="slider_sale"
                                id="slider" value="1" checked />
                            <label class="form-check-label" for="slider">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Campaign 1</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="campaign_one"
                                id="campaign_one" value="1" checked />
                            <label class="form-check-label" for="campaign_one">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Campaign 2</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="campaign_two"
                                id="campaign_two" value="1" checked />
                            <label class="form-check-label" for="campaign_two">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Campaign 3</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="campaign_three"
                                id="campaign_three" value="1" checked />
                            <label class="form-check-label" for="campaign_three">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Campaign 4</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="campaign_four"
                                id="campaign_four" value="1" checked />
                            <label class="form-check-label" for="campaign_four">Status</label>
                        </div>
                    </div>
                    <div class="switch-sale">
                        <h6>Active Status</h6>
                        <div class="form-check form-switch switch-oon">
                            <input class="form-check-input" type="checkbox" role="switch" name="status"
                                id="status" value="1" checked />
                            <label class="form-check-label" for="status">Status</label>
                        </div>
                    </div>
                    <hr />
                    <div class="form-group delivery">
                        <label for="">Shipping Day</label>
                        <input class="form_shadow" type="text" name="shipping_day" value="{{ old('shipping_day') }}"
                            placeholder="5 - 7 day" required />
                    </div>
                    <div class="form-group delivery">
                        <label for="">Shipping Charge(Area)</label>
                        <input class="form_shadow" type="number" name="shipping_charge"
                            value="{{ old('shipping_charge') }}" placeholder="0" required />
                    </div>
                    <div class="form-group delivery">
                        <label for="">Shipping Charge(Outside Area)</label>
                        <input class="form_shadow" type="number" name="shipping_charge_two"
                            value="{{ old('shipping_charge_two') }}" placeholder="0" required />
                    </div>
                    <div class="form-group delivery">
                        <label for="">Tax<span>(percent)</span></label>
                        <input class="form_shadow" type="number" name="tax" value="{{ old('tax') }}"
                            placeholder="0%" required />
                    </div>
                    <div class="form-group delivery">
                        <label for="">Vat<span>(percent)</span></label>
                        <input class="form_shadow" type="number" name="vat" value="{{ old('vat') }}"
                            placeholder="0%" required />
                    </div>
                </div>
            </div>
            <button class="publish" type="submit">Save & Publish</button>
        </form>




    </main>
    <script src="{{ asset('public/seller') }}/main/js/jquery.min.js"></script>
    <script type="text/javascript" src="{{ asset('public/seller') }}/main/js/dropify.min.js"></script>

    <script>
        $('.dropify').dropify({
            messages: {
                'default': 'Upload',
                'replace': 'Drug',
            }
        });
    </script>
    <!-- childcategory -->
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
        // add more product image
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
            // more button remove
            $(document).on("click", ".btn_remove", function() {
                var button_id = $(this).attr("id");
                $("#row" + button_id + "").remove();
            });
        });
    </script>
@endsection
