<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
use Illuminate\Support\Str;
use Image;
use File;
use App\Models\CampaignThree;
class CampaignThreeController extends Controller
{

    //campaign three view by ajax
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('campaign_threes')->orderBy('id', 'DESC')->get();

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

                        <a href="' . route('campaign_three.delete', [$row->id]) . '" class="data-delete" id="delete"><i class="fa-solid fa-trash-can"></i></a>

                        <a href="' . route('campaign_three.product', [$row->id]) . '" class="data-plus"><i class="fa-solid fa-plus"></i></a>';

                    return $actionbtn;

                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        return view('admin.offer.campaign_three.index');
    }

    //camaign store data
    public function Store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|unique:campaign_threes|max:55',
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
        $logo->move('public/backend/image/campaign-three/', $logo_name);
        $data['image'] = 'public/backend/image/campaign-three/' . $logo_name;

        $data['status'] = $request->status;

        DB::table('campaign_threes')->insert($data);
        return redirect()->back()->with('success', 'Campaign Three Inserted Succesfully');

    }
    //campaign delete
    public function Destroy($id)
    {
        $data = DB::table('campaign_threes')->where('id', $id)->first();
        $image = $data->image;
        if (File::exists($image)) {
            unlink($image);
        }
        DB::table('campaign_threes')->where('id', $id)->delete();
        return redirect()->back()->with('error', 'Campaign One Deleted Succesfully');
    }

    public function Edit($id)
    {
        $data = DB::table('campaign_threes')->where('id', $id)->first();
        return view('admin.offer.campaign_three.edit', compact('data'));
    }


    //campagin update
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
            $logo->move('public/backend/image/campaign-three/', $logo_name);
            $data['image'] = 'public/backend/image/campaign-three/' . $logo_name;
            DB::table('campaign_threes')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Campaign Update Succesfully');

        } else {
            $data['image'] = $request->old_image;
            DB::table('campaign_threes')->where('id', $request->id)->update($data);
            return redirect()->back()->with('success', 'Campaign Three Update Succesfully');
        }

    }



    //campaign products all method
    public function CampaignThreeProduct($campaign_id)
    {
        $products = DB::table('products')->leftJoin('categories', 'products.category_id', 'categories.id')
            ->leftJoin('subcategories', 'products.subcategory_id', 'subcategories.id')
            ->leftJoin('brands', 'products.brand_id', 'brands.id')
            ->select('products.*', 'categories.category_name', 'subcategories.subcategory_name', 'brands.brand_name')
            ->where('products.campaign_three', '1')
            ->get();

        return view('admin.offer.campaign_three_product.index', compact('products', 'campaign_id'));
    }


    //add product to campaign
    public function ProductAddToCampaignThree($id, $campaign_id)
    {
        $campaign = DB::table('campaign_threes')->where('id', $campaign_id)->first();
        $product = DB::table('products')->where('id', $id)->first();

        $discount_amount = $product->selling_price / 100 * $campaign->discount;
        $discount_price = $product->selling_price - $discount_amount;

        $data = array();
        $data['product_id'] = $id;
        $data['campaign_id'] = $campaign_id;
        $data['price'] = $discount_price;
        DB::table('campaign_three_products')->insert($data);

        return redirect()->back()->with('success', 'Product added to campaign!');

    }



    //product list
    public function ProductListCampaignThree($campaign_id)
    {
        $products = DB::table('campaign_three_products')->leftJoin('products', 'campaign_three_products.product_id', 'products.id')
            ->select('products.name', 'products.code', 'products.thumbnail', 'campaign_three_products.*')
            ->where('campaign_three_products.campaign_id', $campaign_id)
            ->get();
        $campaign = DB::table('campaign_threes')->where('id', $campaign_id)->first();
        return view('admin.offer.campaign_three_product.campaign_product_list', compact('products', 'campaign'));
    }




    //product rmove from campaign
    public function CampaignThreeRemoveProduct($id)
    {
        DB::table('campaign_three_products')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Product remove from campaign!');

    }


}
