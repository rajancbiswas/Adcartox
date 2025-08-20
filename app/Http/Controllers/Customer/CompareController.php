<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Auth;
use Carbon\Carbon;
use App\Models\Product;
use App\Models\Compare;
class CompareController extends Controller
{
     //add to compare from product
     public function AddToCompare(Request $request, $product_id){


        if (Auth::guard('customer')->check()) {

            $customerId = Auth::guard('customer')->user()->id;
            $exists = Compare::where('customer_id', $customerId)->where('product_id',$product_id)->first();

            if (!$exists) {
                Compare::insert([
                'customer_id' =>  $customerId,
                'product_id' => $product_id,
                'created_at' =>  Carbon::now('Asia/Dhaka')->format('Y-m-d H:i:s'),

            ]);
            return response()->json(['success' => 'Successfully Added On Your Compare' ]);
            } 
            else{
                return response()->json(['error' => 'This Product Has Already on Your Compare' ]);

            } 

        }else{
            return response()->json(['error' => 'At First Login Your Account' ]);
        }

    } 
     //seller product to compare
     public function SellerAddToCompare(Request $request, $product_id){


        if (Auth::guard('customer')->check()) {

            $customerId = Auth::guard('customer')->user()->id;
            $exists = Compare::where('customer_id', $customerId)->where('product_id',$product_id)->first();

            if (!$exists) {
                Compare::insert([
                'customer_id' =>  $customerId,
                'product_id' => $product_id,
                'created_at' =>  Carbon::now('Asia/Dhaka')->format('Y-m-d H:i:s'),

            ]);
            return response()->json(['success' => 'Successfully Added On Your Compare' ]);
            } 
            else{
                return response()->json(['error' => 'This Product Has Already on Your Compare' ]);

            } 

        }else{
            return response()->json(['error' => 'At First Login Your Account' ]);
        }

    } 


      // Customer Dashboard Delete
      public function CompareRemoveItem($id)
      {
          DB::table('compares')->where('id',$id)->delete();
          return redirect()->back()->with('success', 'Wishlist remove this product');
      }

      
      public function GetCompareProduct(){
        if (Auth::guard('customer')->check()) {
        $customerId = Auth::guard('customer')->user()->id; 
        $compare = Compare::with('product')->where('customer_id',$customerId)->latest()->get();

        $compareQty = compare::where('customer_id',$customerId)->count(); 

        return response()->json(['compare'=> $compare, 'compareQty' => $compareQty]);
    } else {
        // Handle the case when the user is not logged in
        return redirect()->back()->with('error', 'You need to be logged in to perform this action.');
    }
    }


    //compare product view
    public function CompareProductViewAjax($id){

        $product = Product::with('category','brand')->findOrFail($id);
   
        //multi images decode
        $imagesArray=json_decode($product->images,true);
                    
        // Convert the JSON string to a PHP array
        $colorsArray = json_decode($product->color, true);
        $sizesArray = json_decode($product->size, true);

        // Extract the values using array_column
        $colorValues = array_column($colorsArray, 'value');
        $sizesValues = array_column($sizesArray, 'value');
        return response()->json(array(

         'product' => $product, 
         'images' => $imagesArray, 
         'color' => $colorValues,
         'size' => $sizesValues,
 
        ));
     }

}
