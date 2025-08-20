<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
use Illuminate\Support\Str;
use Image;
use File;
use App\Models\FlashSale;
class FlashSaleController extends Controller
{
    // flash sale view by ajax
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('flash_sales')->orderBy('id', 'DESC')->get();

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

                        <a href="' . route('flash_sale.delete', [$row->id]) . '" class="data-delete" id="delete"><i class="fa-solid fa-trash-can"></i></a>

                        <a href="' . route('flash_sale.product', [$row->id]) . '" class="data-plus"><i class="fa-solid fa-plus"></i></a>';

                    return $actionbtn;

                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        return view('admin.offer.flash_sale.index');
    }


    //flash sale data store
    public function Store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|unique:flash_sales|max:55',
            'start_date' => 'required',
            'image' => 'required',
            'discount' => 'required',
        ]);
        $slug = Str::of($request->title)->slug('-');
        $data = array();
        $data['title'] = $request->title;
        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;
        $data['status'] = $request->status;
        $data['discount'] = $request->discount;
        $data['month'] = date('F');
        $data['year'] = date('Y');

        // logo
        $logo = $request->image;
        $logo_name = $slug . '.' . $logo->getClientOriginalExtension();
        $logo->move('public/backend/image/flash-sale/', $logo_name);
        $data['image'] = 'public/backend/image/flash-sale/' . $logo_name;

        $data['status'] = $request->status;

        DB::table('flash_sales')->insert($data);
        return redirect()->back()->with('success', 'Flash Sale Inserted Succesfully');

    }

    //flash sale delete
    public function Destroy($id)
    {
        // Query Builder
        $data = DB::table('flash_sales')->where('id', $id)->first();
        $image = $data->image;
        if (File::exists($image)) {
            unlink($image);
        }
        DB::table('flash_sales')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Flash Sale Deleted Succesfully');
    }

    public function Edit($id)
    {
        $data = DB::table('flash_sales')->where('id', $id)->first();
        return view('admin.offer.flash_sale.edit', compact('data'));
    }

    //flash sale update
    public function Update(Request $request)
    {

        $slug = Str::of($request->title)->slug('-');
        $data = array();
        $data['title'] = $request->title;
        $data['start_date'] = $request->start_date;
        $data['end_date'] = $request->end_date;
        $data['status'] = $request->status;
        $data['discount'] = $request->discount;
        $data['month'] = date('F');
        $data['year'] = date('Y');
        // logo
        if ($request->image) {
            if (File::exists($request->old_image)) {
                unlink($request->old_image);
            }
            $logo = $request->image;
            $logo_name = $slug . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/backend/image/flash-sale/', $logo_name);
            $data['image'] = 'public/backend/image/flash-sale/' . $logo_name;
            DB::table('flash_sales')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Flash Sale Update Succesfully');

        } else {
            $data['image'] = $request->old_image;
            DB::table('flash_sales')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Flash Sale Update Succesfully');
        }

    }



    //campaign products all method
    public function FlashSaleProduct($flash_id)
    {
        $products = DB::table('products')->leftJoin('categories', 'products.category_id', 'categories.id')
            ->leftJoin('subcategories', 'products.subcategory_id', 'subcategories.id')
            ->leftJoin('brands', 'products.brand_id', 'brands.id')
            ->select('products.*', 'categories.category_name', 'subcategories.subcategory_name', 'brands.brand_name')
            ->where('products.flash_sale', '1')
            ->get();

        return view('admin.offer.flash_sale_product.index', compact('products', 'flash_id'));
    }


    //add product to campaign
    public function ProductAddToFlashSale($id, $flash_id)
    {
        $campaign = DB::table('flash_sales')->where('id', $flash_id)->first();
        $product = DB::table('products')->where('id', $id)->first();

        $discount_amount = $product->selling_price / 100 * $campaign->discount;
        $discount_price = $product->selling_price - $discount_amount;

        $data = array();
        $data['product_id'] = $id;
        $data['flash_id'] = $flash_id;
        $data['price'] = $discount_price;
        DB::table('flash_sale_products')->insert($data);

        return redirect()->back()->with('success', 'Product added to Flash Sale!');

    }



    //product list
    public function ProductListFlashSale($flash_id)
    {
        $products = DB::table('flash_sale_products')->leftJoin('products', 'flash_sale_products.product_id', 'products.id')
            ->select('products.name', 'products.code', 'products.thumbnail', 'flash_sale_products.*')
            ->where('flash_sale_products.flash_id', $flash_id)
            ->get();
        $campaign = DB::table('flash_sales')->where('id', $flash_id)->first();
        return view('admin.offer.flash_sale_product.flash_sale_product_list', compact('products', 'campaign'));
    }




    // Product Remove Flash Sale
    public function FlashSaleRemoveProduct($id)
    {
        DB::table('flash_sale_products')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Product remove from Flash Sale!');

    }


}
