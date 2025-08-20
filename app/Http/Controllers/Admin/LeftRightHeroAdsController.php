<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Str;
use File;
class LeftRightHeroAdsController extends Controller
{

    //left right hero ads view
    public function LeftRightHeroAds()
    {
        $data = DB::table('left_right_hero_ads')->first();
        return view('admin.left_right_hero_ads.index', compact('data'));
    }

    //update
    public function LeftRightHeroAdsUpdate(Request $request, $id)
    {


        $left_slug = Str::of($request->left_ads_name)->slug('-');
        $right_slug = Str::of($request->right_ads_name)->slug('-');

        $data = array();
        $data['left_ads_name'] = $request->left_ads_name;
        $data['left_ads_slug'] = Str::of($request->left_ads_name)->slug('-');
        $data['left_ads_link'] = $request->left_ads_link;
        $data['right_ads_name'] = $request->right_ads_name;
        $data['right_ads_slug'] = Str::of($request->right_ads_name)->slug('-');
        $data['right_ads_link'] = $request->right_ads_link;




        // left_ads_image
        if ($request->left_ads_image) {
            if (File::exists($request->old_left_ads_image)) {
                unlink($request->old_left_ads_image);
            }
            $logo = $request->left_ads_image;
            $logo_name = $left_slug . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/backend/image/left-ads-image/', $logo_name);
            $data['left_ads_image'] = 'public/backend/image/left-ads-image/' . $logo_name;
        } else {
            $data['left_ads_image'] = $request->old_left_ads_image;
        }
        // right_ads_image
        if ($request->right_ads_image) {
            if (File::exists($request->old_right_ads_image)) {
                unlink($request->old_right_ads_image);
            }
            $logo = $request->right_ads_image;
            $logo_name = $right_slug . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/backend/image/right-ads-image/', $logo_name);
            $data['right_ads_image'] = 'public/backend/image/right-ads-image/' . $logo_name;
        } else {
            $data['right_ads_image'] = $request->old_right_ads_image;
        }

        DB::table('left_right_hero_ads')->where('id', $id)->update($data);
        return redirect()->back()->with('success', 'Ads Updated Succesfully');

    }

}
