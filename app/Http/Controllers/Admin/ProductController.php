<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Auth;
use Illuminate\Support\Str;
use Image;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Brand;
use File;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use App\Exports\ProductsExport;

class ProductController extends Controller
{

    //product view by ajax
    public function Index(Request $request)
    {
        if ($request->ajax()) {
            $imgurl = 'public/backend/image/products';

            $data = "";

            $query = DB::table('products')->leftJoin('categories', 'products.category_id', 'categories.id')
                ->leftJoin('subcategories', 'products.subcategory_id', 'subcategories.id')
                ->leftJoin('brands', 'products.brand_id', 'brands.id')
                ->where('products.admin_id', 1);

            //Filtering
            if ($request->category_id) {
                $query->where('products.category_id', $request->category_id);
            }

            if ($request->brand_id) {
                $query->where('products.brand_id', $request->brand_id);
            }

            if ($request->warehouse) {
                $query->where('products.warehouse', $request->warehouse);
            }

            if ($request->status == 1) {
                $query->where('products.status', 1);
            }
            if ($request->status == 0) {
                $query->where('products.status', 0);
            }

            $data = $query->select('products.*', 'categories.category_name', 'subcategories.subcategory_name', 'brands.brand_name')
                ->get();


            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('thumbnail', function ($row) use ($imgurl) {
                    return '<img src="' . $imgurl . '/' . $row->thumbnail . '"  height="60" width="50" object-fit="cover" >';
                })
                ->editColumn('hover', function ($row) use ($imgurl) {
                    return '<img src="' . $imgurl . '/' . $row->hover . '" height="60" width="50" object-fit="cover">';
                })
                ->editColumn('meta_image', function ($row) use ($imgurl) {
                    return '<img src="' . $imgurl . '/' . $row->meta_image . '"  height="60" width="50" object-fit="cover">';
                })

                ->editColumn('name', function ($row) {
                    return Str::limit($row->name, 5); // You can adjust the limit as needed
                })
                ->editColumn('category_name', function ($row) {
                    return Str::limit($row->category_name, 10); // You can adjust the limit as needed
                })
                ->editColumn('subcategory_name', function ($row) {
                    return Str::limit($row->subcategory_name, 10); // You can adjust the limit as needed
                })
                ->editColumn('brand_name', function ($row) {
                    return Str::limit($row->brand_name, 10); // You can adjust the limit as needed
                })
                //switch button
                ->editColumn('features_sale', function ($row) {
                    if ($row->features_sale == 1) {
                        return '<a href="#" data-id="' . $row->id . '" class="deactive_featurd"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Active</label>
                            <input class="form-check-input" type="checkbox" role="switch" checked></div></a>';
                    } else {
                        return '<a href="#" data-id="' . $row->id . '" class="active_featurd"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Inactive</label>
                            <input class="form-check-input" type="checkbox" role="switch" >
                          </div></a>';
                    }
                })
                ->editColumn('flash_sale', function ($row) {
                    if ($row->flash_sale == 1) {
                        return '<a href="#" data-id="' . $row->id . '" class="deactive_flash"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Active</label>
                            <input class="form-check-input" type="checkbox" role="switch" checked></div></a>';
                    } else {
                        return '<a href="#" data-id="' . $row->id . '" class="active_flash"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Inactive</label>
                            <input class="form-check-input" type="checkbox" role="switch" >
                          </div></a>';
                    }
                })
                ->editColumn('shop_sale', function ($row) {
                    if ($row->shop_sale == 1) {
                        return '<a href="#" data-id="' . $row->id . '" class="deactive_shop"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Active</label>
                            <input class="form-check-input" type="checkbox" role="switch" checked></div></a>';
                    } else {
                        return '<a href="#" data-id="' . $row->id . '" class="active_shop"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Inactive</label>
                            <input class="form-check-input" type="checkbox" role="switch" >
                          </div></a>';
                    }
                })
                ->editColumn('today_sale', function ($row) {
                    if ($row->today_sale == 1) {
                        return '<a href="#" data-id="' . $row->id . '" class="deactive_deal"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Active</label>
                            <input class="form-check-input" type="checkbox" role="switch" checked></div></a>';
                    } else {
                        return '<a href="#" data-id="' . $row->id . '" class="active_deal"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Inactive</label>
                            <input class="form-check-input" type="checkbox" role="switch"></div></a>';
                    }
                })
                ->editColumn('trendy_sale', function ($row) {
                    if ($row->trendy_sale == 1) {
                        return '<a href="#" data-id="' . $row->id . '" class="deactive_trendy"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Active</label>
                            <input class="form-check-input" type="checkbox" role="switch" checked></div></a>';
                    } else {
                        return '<a href="#" data-id="' . $row->id . '" class="active_trendy"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Inactive</label>
                            <input class="form-check-input" type="checkbox" role="switch"></div></a>';
                    }
                })
                ->editColumn('slider_sale', function ($row) {
                    if ($row->slider_sale == 1) {
                        return '<a href="#" data-id="' . $row->id . '" class="deactive_slider"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Active</label>
                            <input class="form-check-input" type="checkbox" role="switch" checked></div></a>';
                    } else {
                        return '<a href="#" data-id="' . $row->id . '" class="active_slider"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Inactive</label>
                            <input class="form-check-input" type="checkbox" role="switch"></div></a>';
                    }
                })
                ->editColumn('campaign_one', function ($row) {
                    if ($row->campaign_one == 1) {
                        return '<a href="#" data-id="' . $row->id . '" class="deactive_campaign_one"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Active</label>
                            <input class="form-check-input" type="checkbox" role="switch" checked></div></a>';
                    } else {
                        return '<a href="#" data-id="' . $row->id . '" class="active_campaign_one"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Inactive</label>
                            <input class="form-check-input" type="checkbox" role="switch"></div></a>';
                    }
                })
                ->editColumn('campaign_two', function ($row) {
                    if ($row->campaign_two == 1) {
                        return '<a href="#" data-id="' . $row->id . '" class="deactive_campaign_two"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Active</label>
                            <input class="form-check-input" type="checkbox" role="switch" checked></div></a>';
                    } else {
                        return '<a href="#" data-id="' . $row->id . '" class="active_campaign_two"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Inactive</label>
                            <input class="form-check-input" type="checkbox" role="switch"></div></a>';
                    }
                })
                ->editColumn('campaign_three', function ($row) {
                    if ($row->campaign_three == 1) {
                        return '<a href="#" data-id="' . $row->id . '" class="deactive_campaign_three"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Active</label>
                            <input class="form-check-input" type="checkbox" role="switch" checked></div></a>';
                    } else {
                        return '<a href="#" data-id="' . $row->id . '" class="active_campaign_three"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Inactive</label>
                            <input class="form-check-input" type="checkbox" role="switch"></div></a>';
                    }
                })
                ->editColumn('campaign_four', function ($row) {
                    if ($row->campaign_four == 1) {
                        return '<a href="#" data-id="' . $row->id . '" class="deactive_campaign_four"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Active</label>
                            <input class="form-check-input" type="checkbox" role="switch" checked></div></a>';
                    } else {
                        return '<a href="#" data-id="' . $row->id . '" class="active_campaign_four"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Inactive</label>
                            <input class="form-check-input" type="checkbox" role="switch"></div></a>';
                    }
                })



                ->editColumn('status', function ($row) {
                    if ($row->status == 1) {
                        return '<a href="#" data-id="' . $row->id . '" class="deactive_status"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Active</label>
                            <input class="form-check-input" type="checkbox" role="switch" checked></div></a>';
                    } else {
                        return '<a href="#" data-id="' . $row->id . '" class="active_status"><div class="form-check form-switch">
                            <label class="form-check-label" for="flexSwitchCheckDefault">Inactive</label>
                            <input class="form-check-input" type="checkbox" role="switch"></div></a>';
                    }
                })
                ->addColumn('action', function ($row) {
                    $actionbtn = '<a href="' . route('product.edit', [$row->id]) . '" class="data-edit edit"><i class="fa-regular fa-pen-to-square"></i></a>

                        <a href="#" class="data-view edit"><i class="fa-regular fa-eye"></i></a>

                         <a href="" class="data-delete" id="delete"><i class="fa-solid fa-trash-can"></i></a>';

                        //  ' . route('product.delete', [$row->id]) . '
                    return $actionbtn;
                })
                ->rawColumns(['name', 'category_name', 'subcategory_name', 'brand_name', 'action', 'category_name', 'subcategory_name', 'brand_name', 'thumbnail', 'hover', 'meta_image', 'images', 'features_sale', 'flash_sale', 'shop_sale', 'today_sale', 'trendy_sale', 'slider_sale', 'campaign_one', 'campaign_two', 'campaign_three', 'campaign_four', 'status'])
                ->make(true);
        }

        $category = DB::table('categories')->get();
        $brand = DB::table('brands')->get();
        $warehouses = DB::table('warehouses')->get();
        return view('admin.product.index', compact('category', 'brand', 'warehouses'));
    }





    // product create method
    public function Create()
    {
        $category = DB::table('categories')->get();  // Category::all();
        $brand = DB::table('brands')->get();          // Brand::all();
        $pickup_point = DB::table('pickup_points')->get();  // Pickuppoint::all();
        $warehouse = DB::table('warehouses')->get();  // Warehouse::all();

        return view('admin.product.create', compact('category', 'brand', 'pickup_point', 'warehouse'));
    }


    //product store method
    public function Store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'code' => 'required|unique:products|max:55',
            'subcategory_id' => 'required',
            'brand_id' => 'required',
            'unit' => 'required',
            'selling_price' => 'required',
            'color' => 'required',
            'description' => 'required',
        ]);

        $subcategory = DB::table('subcategories')->where('id', $request->subcategory_id)->first();
        $admin = DB::table('admins')->get();  // Category::all();

        $slug = Str::of($request->name)->slug('-');


        $data = array();
        $data['name'] = $request->name;
        $data['slug'] = Str::of($request->name)->slug('-');
        $data['code'] = $request->code;
        $data['category_id'] = $subcategory->category_id;
        $data['subcategory_id'] = $request->subcategory_id;
        $data['childcategory_id'] = $request->childcategory_id;
        $data['brand_id'] = $request->brand_id;
        $data['warehouse'] = $request->warehouse;
        $data['pickup_point_id'] = $request->pickup_point_id;
        $data['purchase_price'] = $request->purchase_price;
        $data['selling_price'] = $request->selling_price;
        $data['discount_price'] = $request->discount_price;
        $data['discount_percentage'] = $request->discount_percentage;
        $data['size'] = $request->size;
        $data['color'] = $request->color;
        $data['tags'] = $request->tags;
        $data['point_score'] = $request->point_score;
        $data['unit'] = $request->unit;
        $data['stock_quantity'] = $request->stock_quantity;
        $data['weight'] = $request->weight;
        $data['sku'] = $request->sku;
        $data['embed_video'] = $request->embed_video;
        $data['description'] = $request->description;
        $data['meta_title'] = $request->meta_title;
        $data['meta_description'] = $request->meta_description;
        $data['cash_on_delivery'] = $request->cash_on_delivery;
        $data['features_sale'] = $request->features_sale;
        $data['flash_sale'] = $request->flash_sale;
        $data['shop_sale'] = $request->shop_sale;
        $data['today_sale'] = $request->today_sale;
        $data['trendy_sale'] = $request->trendy_sale;
        $data['slider_sale'] = $request->slider_sale;
        $data['campaign_one'] = $request->campaign_one;
        $data['campaign_two'] = $request->campaign_two;
        $data['campaign_three'] = $request->campaign_three;
        $data['campaign_four'] = $request->campaign_four;
        $data['status'] = $request->status;
        $data['shipping_day'] = $request->shipping_day;
        $data['shipping_charge'] = $request->shipping_charge;
        $data['shipping_charge_two'] = $request->shipping_charge_two;
        $data['tax'] = $request->tax;
        $data['vat'] = $request->vat;
        $data['admin_id'] = Auth::guard('admin')->user()->id;
        $data['created_at'] = Carbon::now();

        // Meta Image
        if ($request->meta_image) {
            $meta_image = $request->meta_image;
            $photoname = uniqid() . '.' . $meta_image->getClientOriginalExtension();
            $meta_image->move('public/backend/image/products/', $photoname);
            $data['meta_image'] = $photoname;   // public/files/product/plus-point.jpg
        }

        //Thumbnail
        if ($request->thumbnail) {
            $thumbnail = $request->thumbnail;
            $photoname = $slug . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->move('public/backend/image/products/', $photoname);
            $data['thumbnail'] = $photoname;   // public/files/product/plus-point.jpg
        }
        //    Hover Image
        if ($request->hover) {
            $hover = $request->hover;
            $photoname = uniqid() . '.' . $hover->getClientOriginalExtension();
            $hover->move('public/backend/image/products/', $photoname);
            $data['hover'] = $photoname;   // public/files/product/plus-point.jpg
        }
        //multiple images
        $images = array();
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $imageName = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                $image->move('public/backend/image/products/', $imageName);
                array_push($images, $imageName);
            }
            $data['images'] = json_encode($images);
        }
        DB::table('products')->insert($data);
        return redirect()->back()->with('success', 'Product Inserted Succesfully');

    }

    //product edit
    public function Edit($id)
    {
        $product = DB::table('products')->where('id', $id)->first();
        $category = Category::all();
        $brand = Brand::all();
        $warehouse = DB::table('warehouses')->get();
        $pickup_point = DB::table('pickup_points')->get();
        $childcategory = DB::table('childcategories')->where('category_id', $product->category_id)->get();
        return view('admin.product.edit', compact('product', 'category', 'brand', 'warehouse', 'pickup_point', 'childcategory'));
    }
    //update product
    public function update(Request $request)
    {

        //subcategory call for category id
        $subcategory = DB::table('subcategories')->where('id', $request->subcategory_id)->first();

        $slug = Str::of($request->name)->slug('-');


        $data = array();
        $data['name'] = $request->name;
        $data['slug'] = Str::of($request->name)->slug('-');
        $data['code'] = $request->code;
        $data['category_id'] = $subcategory->category_id;
        $data['subcategory_id'] = $request->subcategory_id;
        $data['childcategory_id'] = $request->childcategory_id;
        $data['brand_id'] = $request->brand_id;
        $data['warehouse'] = $request->warehouse;
        $data['pickup_point_id'] = $request->pickup_point_id;
        $data['purchase_price'] = $request->purchase_price;
        $data['selling_price'] = $request->selling_price;
        $data['discount_price'] = $request->discount_price;
        $data['discount_percentage'] = $request->discount_percentage;
        $data['size'] = $request->size;
        $data['color'] = $request->color;
        $data['tags'] = $request->tags;
        $data['point_score'] = $request->point_score;
        $data['unit'] = $request->unit;
        $data['stock_quantity'] = $request->stock_quantity;
        $data['weight'] = $request->weight;
        $data['sku'] = $request->sku;
        $data['embed_video'] = $request->embed_video;
        $data['description'] = $request->description;
        $data['meta_title'] = $request->meta_title;
        $data['meta_description'] = $request->meta_description;
        $data['cash_on_delivery'] = $request->cash_on_delivery;
        $data['features_sale'] = $request->features_sale;
        $data['flash_sale'] = $request->flash_sale;
        $data['shop_sale'] = $request->shop_sale;
        $data['today_sale'] = $request->today_sale;
        $data['trendy_sale'] = $request->trendy_sale;
        $data['slider_sale'] = $request->slider_sale;
        $data['campaign_one'] = $request->campaign_one;
        $data['campaign_two'] = $request->campaign_two;
        $data['campaign_three'] = $request->campaign_three;
        $data['campaign_four'] = $request->campaign_four;
        $data['status'] = $request->status;
        $data['shipping_day'] = $request->shipping_day;
        $data['shipping_charge'] = $request->shipping_charge;
        $data['shipping_charge_two'] = $request->shipping_charge_two;
        $data['tax'] = $request->tax;
        $data['vat'] = $request->vat;
        $data['updated_at'] = Carbon::now();
        //__old thumbnail ase kina__ jodi thake new thumbnail insert korte hobe
        $meta_image = $request->file('meta_image');
        if ($meta_image) {

            $meta_image = $request->meta_image;
            $photoname = uniqid() . '.' . $meta_image->getClientOriginalExtension();
            $meta_image->move('public/backend/image/products/', $photoname);
            $data['meta_image'] = $photoname;   // public/files/product/plus-point.jpg
        }
        //__old thumbnail ase kina__ jodi thake new thumbnail insert korte hobe
        $thumbnail = $request->file('thumbnail');
        if ($thumbnail) {

            $thumbnail = $request->thumbnail;
            $photoname = $slug . '.' . $thumbnail->getClientOriginalExtension();
            $thumbnail->move('public/backend/image/products/', $photoname);
            $data['thumbnail'] = $photoname;   // public/files/product/plus-point.jpg
        }
        //__old thumbnail ase kina__ jodi thake new thumbnail insert korte hobe
        $hover = $request->file('hover');
        if ($hover) {

            $hover = $request->hover;
            $photoname = uniqid() . '.' . $hover->getClientOriginalExtension();
            $hover->move('public/backend/image/products/', $photoname);
            $data['hover'] = $photoname;   // public/files/product/plus-point.jpg
        }

        //__multiple image update__//

        $old_images = $request->has('old_images');
        if ($old_images) {
            $images = $request->old_images;
            $data['images'] = json_encode($images);
        } else {
            $images = array();
            $data['images'] = json_encode($images);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $imageName = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                $image->move('public/backend/image/products/', $imageName);

                array_push($images, $imageName);
            }
            $data['images'] = json_encode($images);
        }



        DB::table('products')->where('id', $request->id)->update($data);
        return redirect()->back()->with('success', 'Product Updated Succesfully');

    }


    //not featured
    public function notfeatured($id)
    {
        DB::table('products')->where('id', $id)->update(['features_sale' => 0]);
    }

    //active featured
    public function activefeatured($id)
    {
        DB::table('products')->where('id', $id)->update(['features_sale' => 1]);
    }

    //not Deal
    public function notdeal($id)
    {
        DB::table('products')->where('id', $id)->update(['today_sale' => 0]);
    }

    //active Deal
    public function activedeal($id)
    {
        DB::table('products')->where('id', $id)->update(['today_sale' => 1]);
    }

    //not shop
    public function notshop($id)
    {
        DB::table('products')->where('id', $id)->update(['shop_sale' => 0]);
    }

    //active shop
    public function activeshop($id)
    {
        DB::table('products')->where('id', $id)->update(['shop_sale' => 1]);
    }
    //not Slider
    public function notslider($id)
    {
        DB::table('products')->where('id', $id)->update(['slider_sale' => 0]);
    }

    //active Slider
    public function activeslider($id)
    {
        DB::table('products')->where('id', $id)->update(['slider_sale' => 1]);
    }
    //not Campaign 1
    public function notcampaignone($id)
    {
        DB::table('products')->where('id', $id)->update(['campaign_one' => 0]);
    }

    //active Campaign 1
    public function activecampaignone($id)
    {
        DB::table('products')->where('id', $id)->update(['campaign_one' => 1]);
    }
    //not Campaign 2
    public function notcampaigntwo($id)
    {
        DB::table('products')->where('id', $id)->update(['campaign_two' => 0]);
    }

    //active Campaign 2
    public function activecampaigntwo($id)
    {
        DB::table('products')->where('id', $id)->update(['campaign_two' => 1]);
    }
    //not Campaign 3
    public function notcampaignthree($id)
    {
        DB::table('products')->where('id', $id)->update(['campaign_three' => 0]);
    }

    //active Campaign 3
    public function activecampaignthree($id)
    {
        DB::table('products')->where('id', $id)->update(['campaign_three' => 1]);
    }
    //not Campaign 4
    public function notcampaignfour($id)
    {
        DB::table('products')->where('id', $id)->update(['campaign_four' => 0]);
    }

    //active Campaign 4
    public function activecampaignfour($id)
    {
        DB::table('products')->where('id', $id)->update(['campaign_four' => 1]);
    }

    //not status
    public function notstatus($id)
    {
        DB::table('products')->where('id', $id)->update(['status' => 0]);
    }

    //active staus
    public function activestatus($id)
    {
        DB::table('products')->where('id', $id)->update(['status' => 1]);
    }

    //product delete
    public function destroy($id)
    {

        $product = DB::table('products')->where('id', $id)->first();  //product data get
        if (File::exists('public/backend/image/products/' . $product->thumbnail)) {
            FIle::delete('public/backend/image/products/' . $product->thumbnail);
        }
        if (File::exists('public/backend/image/products/' . $product->hover)) {
            FIle::delete('public/backend/image/products/' . $product->hover);
        }
        if (File::exists('public/backend/image/products/' . $product->meta_image)) {
            FIle::delete('public/backend/image/products/' . $product->meta_image);
        }

        $images = json_decode($product->images, true);
        if (isset($images)) {
            foreach ($images as $key => $image) {
                if (File::exists('public/backend/image/products/' . $image)) {
                    FIle::delete('public/backend/image/products/' . $image);
                }
            }
        }

        DB::table('products')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Product Deleted Succesfully');

    }


    //bulk product
    public function BulkProduct()
    {

        return view('admin.product.bulk_upload_product');
    }

    //bulk product import
    public function BulkProductImport(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|mimes:xlsx,csv,xls',
            ]);

            Excel::import(new ProductsImport, request()->file('file'));

            return redirect()->back()->with('success', 'Products imported successfully');
        } catch (\Exception $e) {
            \Log::error('Error during bulk import: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong during the import. Please try again.');
        }
    }

    //bulk product export
    public function BulkProductExport(Request $request)
    {

        $format = $request->get('format', 'xlsx');

        switch ($format) {
            case 'xlsx':
                return Excel::download(new ProductsExport, 'products.xlsx');
            case 'csv':
                return Excel::download(new ProductsExport, 'products.csv', \Maatwebsite\Excel\Excel::CSV);
            case 'xls':
                return Excel::download(new ProductsExport, 'products.xls', \Maatwebsite\Excel\Excel::XLS);
            default:
                return response()->json(['error' => 'Invalid format'], 400);
        }
    }


}
