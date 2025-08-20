<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
use Illuminate\Support\Str;
use Image;
use File;
use App\Models\ShopSale;
class ShopSaleController extends Controller
{
    //shop sale data view by ajax
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('shop_sales')->orderBy('id', 'DESC')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('status', function ($row) {
                    if ($row->status == 1) {
                        return '<span style="color:green">Active</span>';
                    } else {
                        return '<span style="color:red">Inactive</span>';
                    }
                })

                ->addColumn('action', function ($row) {

                    $actionbtn = '<a href="#" class="data-edit edit" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                        <i class="fa-regular fa-pen-to-square"></i></a>

                        <a href="' . route('shop_sale.delete', [$row->id]) . '" class="data-delete" id="delete"><i class="fa-solid fa-trash-can"></i></a>

                        <a href="' . route('shop_sale.product', [$row->id]) . '" class="data-plus"><i class="fa-solid fa-plus"></i></a>';

                    return $actionbtn;

                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        return view('admin.shop_sale.index');
    }

    //data store
    public function Store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|unique:shop_sales|max:55',
            'image' => 'required',
            'discount' => 'required',
        ]);
        $slug = Str::of($request->title)->slug('-');
        $data = array();
        $data['title'] = $request->title;
        $data['title_slug'] = Str::of($request->title)->slug('-');
        $data['status'] = $request->status;
        $data['discount'] = $request->discount;


        // logo
        $logo = $request->image;
        $logo_name = $slug . '.' . $logo->getClientOriginalExtension();
        $logo->move('public/backend/image/shop-sale/', $logo_name);
        $data['image'] = 'public/backend/image/shop-sale/' . $logo_name;

        $data['status'] = $request->status;

        DB::table('shop_sales')->insert($data);
        return redirect()->back()->with('success', 'Shop Sale Inserted Succesfully');

    }

    //data delete
    public function Destroy($id)
    {
        // Query Builder
        $data = DB::table('shop_sales')->where('id', $id)->first();
        $image = $data->image;
        if (File::exists($image)) {
            unlink($image);
        }
        DB::table('shop_sales')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Shop Sale Deleted Succesfully');
    }

    public function Edit($id)
    {
        $data = DB::table('shop_sales')->where('id', $id)->first();
        return view('admin.shop_sale.edit', compact('data'));
    }

    //data update
    public function Update(Request $request)
    {

        $slug = Str::of($request->title)->slug('-');
        $data = array();
        $data['title'] = $request->title;
        $data['title_slug'] = Str::of($request->title)->slug('-');
        $data['status'] = $request->status;
        $data['discount'] = $request->discount;

        // logo
        if ($request->image) {
            if (File::exists($request->old_image)) {
                unlink($request->old_image);
            }
            $logo = $request->image;
            $logo_name = $slug . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/backend/image/shop-sale/', $logo_name);
            $data['image'] = 'public/backend/image/shop-sale/' . $logo_name;
            DB::table('shop_sales')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Shop Sale Update Succesfully');

        } else {
            $data['image'] = $request->old_image;
            DB::table('shop_sales')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Shop Sale Update Succesfully');
        }

    }



    //shop sale products all method
    public function ShopSaleProduct($shop_id)
    {
        $products = DB::table('products')->leftJoin('categories', 'products.category_id', 'categories.id')
            ->leftJoin('subcategories', 'products.subcategory_id', 'subcategories.id')
            ->leftJoin('brands', 'products.brand_id', 'brands.id')
            ->select('products.*', 'categories.category_name', 'subcategories.subcategory_name', 'brands.brand_name')
            ->where('products.shop_sale', '1')
            ->get();

        return view('admin.shop_sale_product.index', compact('products', 'shop_id'));
    }


    //add product to shopsale
    public function ProductAddToShopSale($id, $shop_id)
    {
        $campaign = DB::table('shop_sales')->where('id', $shop_id)->first();
        $product = DB::table('products')->where('id', $id)->first();

        $discount_amount = $product->selling_price / 100 * $campaign->discount;
        $discount_price = $product->selling_price - $discount_amount;

        $data = array();
        $data['product_id'] = $id;
        $data['shop_id'] = $shop_id;
        $data['price'] = $discount_price;
        DB::table('shop_sale_products')->insert($data);

        return redirect()->back()->with('success', 'Product added to Shop Sale!');

    }



    //shop sale product list
    public function ProductListShopSale($shop_id)
    {
        $products = DB::table('shop_sale_products')->leftJoin('products', 'shop_sale_products.product_id', 'products.id')
            ->select('products.name', 'products.code', 'products.thumbnail', 'shop_sale_products.*')
            ->where('shop_sale_products.shop_id', $shop_id)
            ->get();
        $campaign = DB::table('shop_sales')->where('id', $shop_id)->first();
        return view('admin.shop_sale_product.shop_sale_product_list', compact('products', 'campaign'));
    }




    // Product Remove Shop Sale
    public function ShopSaleRemoveProduct($id)
    {
        DB::table('shop_sale_products')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Product remove from Shop Sale!');

    }

}
