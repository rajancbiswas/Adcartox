<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use File;
use DB;
class SeoController extends Controller
{
    //seo update page
    public function SeoService()
    {
        $data = DB::table('seos')->first();
        return view('admin.seo.seo_service', compact('data'));
    }

    //seo data update
    public function SeoServiceUpdate(Request $request, $id)
    {

        $data = array();
        $data['meta_title'] = $request->meta_title;
        $data['meta_author'] = $request->meta_author;
        $data['meta_tag'] = $request->meta_tag;
        $data['meta_description'] = $request->meta_description;
        $data['meta_keyword'] = $request->meta_keyword;
        $data['google_verification'] = $request->google_verification;
        $data['google_analytics'] = $request->google_analytics;
        $data['alexa_verification'] = $request->alexa_verification;
        $data['google_adsense'] = $request->google_adsense;
        $data['product_seo'] = $request->product_seo;
        $data['website_seo'] = $request->website_seo;
        $data['canonical_seo'] = $request->canonical_seo;
        $data['robots_seo'] = $request->robots_seo;
        $data['seo_one'] = $request->seo_one;
        $data['seo_two'] = $request->seo_two;
        $data['seo_third'] = $request->seo_third;
        $data['seo_fourth'] = $request->seo_fourth;

        DB::table('seos')->where('id', $id)->update($data);
        return redirect()->back()->with('success', 'Seo Update Succesfully');
    }
}
