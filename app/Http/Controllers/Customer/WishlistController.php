<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class WishlistController extends Controller
{

    // Ajax Wishlist
    public function AddToWishList(Request $request, $product_id)
    {

        if (Auth::guard('customer')->check()) {

            $customerId = Auth::guard('customer')->user()->id;
            $exists = Wishlist::where('customer_id', $customerId)->where('product_id', $product_id)->first();

            if (!$exists) {
                Wishlist::insert([
                    'customer_id' => $customerId,
                    'product_id' => $product_id,
                    'created_at' => Carbon::now('Asia/Dhaka')->format('Y-m-d H:i:s'),

                ]);
                return response()->json(['success' => 'Successfully Added On Your Wishlist']);
            } else {
                return response()->json(['error' => 'This Product Has Already on Your Wishlist']);

            }

        } else {
            return response()->json(['error' => 'At First Login Your Account']);
        }

    }
    //Seller Ajax Wishlist
    public function SellerAddToWishList(Request $request, $product_id)
    {

        if (Auth::guard('customer')->check()) {

            $customerId = Auth::guard('customer')->user()->id;
            $exists = Wishlist::where('customer_id', $customerId)->where('product_id', $product_id)->first();

            if (!$exists) {
                Wishlist::insert([
                    'customer_id' => $customerId,
                    'product_id' => $product_id,
                    'created_at' => Carbon::now('Asia/Dhaka')->format('Y-m-d H:i:s'),

                ]);
                return response()->json(['success' => 'Successfully Added On Your Wishlist']);
            } else {
                return response()->json(['error' => 'This Product Has Already on Your Wishlist']);

            }

        } else {
            return response()->json(['error' => 'At First Login Your Account']);
        }

    }

    public function GetWishlistProduct()
    {
        if (Auth::guard('customer')->check()) {
            $customerId = Auth::guard('customer')->user()->id;
            $wishlist = Wishlist::with('product')->where('customer_id', $customerId)->latest()->get();

            $wishQty = wishlist::where('customer_id', $customerId)->count();

            return response()->json(['wishlist' => $wishlist, 'wishQty' => $wishQty]);
        } else {
            // Handle the case when the user is not logged in
            return redirect()->back()->with('error', 'You need to be logged in to perform this action.');
        }
    }

    // Wishlist Delete With Ajax
    public function WishlistRemove($id)
    {
        $customerId = Auth::guard('customer')->user()->id;
        
        Wishlist::where('customer_id', $customerId)->where('id', $id)->delete();
        return response()->json(['success' => 'Successfully Product Remove']);

    
    } // End Method

    // Wishlist Customer Dashboard Delete Without Ajax
    public function WishlistRemoveItem($id)
    {
        DB::table('wishlists')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Wishlist remove this product');
    }

}
