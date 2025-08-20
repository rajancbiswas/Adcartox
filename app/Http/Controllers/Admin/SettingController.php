<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use File;
class SettingController extends Controller
{

    //Website setup page
    public function WebSetting()
    {
        $data = DB::table('websettings')->first();
        return view('admin.websetting.index', compact('data'));
    }

    //website data update
    public function WebSettingUpdate(Request $request, $id)
    {
        $data = array();
        $data['currency'] = $request->currency;
        $data['language'] = $request->language;
        $data['ecommerce_name'] = $request->ecommerce_name;
        $data['top_title'] = $request->top_title;
        $data['phone_one'] = $request->phone_one;
        $data['phone_two'] = $request->phone_two;
        $data['main_email'] = $request->main_email;
        $data['support_email'] = $request->support_email;
        $data['description'] = $request->description;
        $data['location'] = $request->location;
        $data['address'] = $request->address;
        $data['facebook'] = $request->facebook;
        $data['twitter'] = $request->twitter;
        $data['instagram'] = $request->instagram;
        $data['linkedin'] = $request->linkedin;
        $data['youtube'] = $request->youtube;
        $data['whatsapp'] = $request->whatsapp;
        $data['copyright'] = $request->copyright;
        // dashboard logo
        if ($request->dashboard_logo) {
            if (File::exists($request->old_dashboard_logo)) {
                unlink($request->old_dashboard_logo);
            }
            $dashboard_logo = $request->dashboard_logo;
            $logo_name = uniqid() . '.' . $dashboard_logo->getClientOriginalExtension();
            $dashboard_logo->move('public/backend/image/dashboard-logo/', $logo_name);
            $data['dashboard_logo'] = 'public/backend/image/dashboard-logo/' . $logo_name;
        } else {
            $data['dashboard_logo'] = $request->old_dashboard_logo;
        }
        // main logo
        if ($request->logo) {
            if (File::exists($request->old_logo)) {
                unlink($request->old_logo);
            }
            $logo = $request->logo;
            $logo_name = uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/backend/image/logo/', $logo_name);
            $data['logo'] = 'public/backend/image/logo/' . $logo_name;
        } else {
            $data['logo'] = $request->old_logo;
        }

        // bottom white logo
        if ($request->white_logo) {
            if (File::exists($request->old_white_logo)) {
                unlink($request->old_white_logo);
            }
            $logo = $request->white_logo;
            $logo_name = uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/backend/image/white-logo/', $logo_name);
            $data['white_logo'] = 'public/backend/image/white-logo/' . $logo_name;
        } else {
            $data['white_logo'] = $request->old_white_logo;
        }


        // favicon logo
        if ($request->favicon) {
            if (File::exists($request->old_favicon)) {
                unlink($request->old_favicon);
            }
            $logo = $request->favicon;
            $logo_name = uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/backend/image/favicon/', $logo_name);
            $data['favicon'] = 'public/backend/image/favicon/' . $logo_name;
        } else {
            $data['favicon'] = $request->old_favicon;
        }
        // stamp logo
        if ($request->stamp) {
            if (File::exists($request->old_stamp)) {
                unlink($request->old_stamp);
            }
            $logo = $request->stamp;
            $logo_name = uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/backend/image/stamp/', $logo_name);
            $data['stamp'] = 'public/backend/image/stamp/' . $logo_name;
        } else {
            $data['stamp'] = $request->old_stamp;
        }
        // newsletter image
        if ($request->newsletter_image) {
            if (File::exists($request->old_newsletter_image)) {
                unlink($request->old_newsletter_image);
            }
            $logo = $request->newsletter_image;
            $logo_name = uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move('public/backend/image/newsletter-image/', $logo_name);
            $data['newsletter_image'] = 'public/backend/image/newsletter-image/' . $logo_name;
        } else {
            $data['newsletter_image'] = $request->old_newsletter_image;
        }

        DB::table('websettings')->where('id', $id)->update($data);
        return redirect()->back()->with('success', 'Web Setting Updated Succesfully');

    }




}
