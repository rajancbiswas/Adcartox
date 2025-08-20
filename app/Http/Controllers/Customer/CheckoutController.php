<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Cart;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\Customer;
use Auth;
use DB;
use Session;
use Carbon\Carbon;
use Mail;
use App\Mail\InvoiceMail;
use App\Models\Admin;
use App\Models\Seller;
use App\Notifications\OrderComplete;
use App\Notifications\SellerOrder;
use App\Notifications\CustomerOrder;
use Illuminate\Support\Facades\Notification;
use PDF;
use Illuminate\Support\Facades\View;

class CheckoutController extends Controller
{
    //payment process
    public function PaymentProcess()
    {

        return view('customer.cart.payment_process');
    }


    //payment check
    public function OrdersPayment(Request $request)
    {


        if ($request->payment_type == "Hand cash") {
            $validated = $request->validate(
                [

                    'c_country' => 'required',
                    'c_state' => 'required',
                    'c_city' => 'required',
                    'checkbox' => 'required|accepted',

                ],
                [

                    'c_country' => 'You Must Be Select Country',
                    'c_state' => 'You Must Be Select State',
                    'c_city' => 'You Must Be Select City',
                    'checkbox' => 'You must agree to the terms and conditions',

                ]
            );


            // shipping charge
            $shippingAmount = 0; // Default value if not set
            if (!empty($request->c_state)) {
                $shippingAmount = DB::table('shipping_charges')
                    ->where('shipping_state', $request->c_state)
                    ->value('shipping_amount');
            }
            $order = array();
            $order['customer_id'] = Auth::guard('customer')->user()->id;
            $order['c_first_name'] = $request->c_first_name;
            $order['c_last_name'] = $request->c_last_name;
            $order['c_email'] = $request->c_email;
            $order['c_phone'] = $request->c_phone;
            $order['c_address'] = $request->c_address;
            $order['c_country'] = $request->c_country;
            $order['c_area'] = $request->c_area;
            $order['c_state'] = $request->c_state;
            $order['c_zipcode'] = $request->c_zipcode;
            $order['c_city'] = $request->c_city;
            $order['point_score'] = $request->point_score;
            $order['tax'] = 0;
            $order['shipping_charge'] = $shippingAmount;
            $order['shipping_charge_two'] = 0;



            if (Session::has('coupon')) {
                $coupon = Session::get('coupon');

                // Remove comma from the subtotal string and convert to float
                $subtotal = (float) str_replace(',', '', Cart::subtotal());
                $discountAmount = (float) $coupon['discount_amount'];

                // Check if the values are numeric
                if (!is_numeric($subtotal) || !is_numeric($discountAmount)) {
                    dd('Non-numeric value encountered', $subtotal, $discountAmount);
                }

                // Calculate discounted subtotal
                $discountedSubtotal = $subtotal - $discountAmount;

                $order['subtotal'] = $discountedSubtotal;
                $order['coupon_code'] = $coupon['coupon_code'];
                $order['coupon_discount'] = $discountAmount;
                $order['after_discount'] = $discountedSubtotal;
                $order['total'] = $discountedSubtotal + $shippingAmount; // Update total with discount
            } else {
                // Remove comma from the subtotal string and convert to float
                $order['subtotal'] = (float) str_replace(',', '', Cart::subtotal());

                // Check if the value is numeric
                if (!is_numeric($order['subtotal'])) {
                    dd('Non-numeric value encountered', $order['subtotal']);
                }

                $order['total'] = $order['subtotal'] + $shippingAmount;
            }





            $order['order_id'] = 'MTX-' . rand(10000, 900000);
            $order['payment_type'] = $request->payment_type;

            $order['status'] = 0;
            $order['date'] = date('d-m-Y');
            $order['month'] = date('F');
            $order['year'] = date('Y');
            $order['time'] = Carbon::now('Asia/Dhaka')->format('g:i:s A');
            $order_id = DB::table('orders')->insertGetId($order);


            Session::put('order_data', $order);

            //dd($order);

            // Send to Customer Order Mail
           // Mail::to($request->c_email)->send(new InvoiceMail($order));

            //order details
            $content = Cart::content();

            $details = array();
            foreach ($content as $row) {
                $details['order_id'] = $order_id;
                $details['product_id'] = $row->id;
                $details['product_name'] = $row->name;
                $details['product_image'] = $row->options->thumbnail;
                $details['seller_id'] = $row->options->seller;
                $details['color'] = $row->options->color;
                $details['size'] = $row->options->size;
                $details['quantity'] = $row->qty;
                $details['single_price'] = $row->price;
                $details['subtotal_price'] = $row->price * $row->qty;
                $details['date'] = date('d-m-Y');
                $details['month'] = date('F');
                $details['year'] = date('Y');
                $details['created_at'] = Carbon::now('Asia/Dhaka');
                DB::table('order_details')->insert($details);
            }
            //dd($details);

            Session::put('cart_data', $content);

            Cart::destroy();
            if (Session::has('coupon')) {
                Session::forget('coupon');
            }

            $id = Auth::guard('customer')->user()->id;
            $admin = Admin::where('status', 0)->get();
            $customer = Customer::where('id', $id)->first();  // Assuming there's only one customer with this ID

            if (isset($details['seller_id'])) {
                // If seller_id is present, send notification to the seller
                $seller = Seller::where('id', $details['seller_id'])->where('status', 1)->get();
                Notification::send($seller, new SellerOrder($request->c_first_name, $order['order_id']));
            } else {
                // If seller_id is not present, send notification to the admin
                Notification::send($admin, new OrderComplete($request->c_first_name, $order['order_id']));
            }

            // Send notification to the customer
            Notification::send($customer, new CustomerOrder($request, $order['order_id']));


            return redirect()->route('cart.confirmation');
        }





        //Stripe Payment Gateway
        elseif ($request->payment_type == "Stripe") {

            $shippingAmount = 0; // Default value if not set
            if (!empty($request->c_state)) {
                $shippingAmount = DB::table('shipping_charges')
                    ->where('shipping_state', $request->c_state)
                    ->value('shipping_amount');
            }
            $order = array();
            $order['customer_id'] = Auth::guard('customer')->user()->id;
            $order['c_first_name'] = $request->c_first_name;
            $order['c_last_name'] = $request->c_last_name;
            $order['c_email'] = $request->c_email;
            $order['c_phone'] = $request->c_phone;
            $order['c_address'] = $request->c_address;
            $order['c_country'] = $request->c_country;
            $order['c_area'] = $request->c_area;
            $order['c_state'] = $request->c_state;
            $order['c_zipcode'] = $request->c_zipcode;
            $order['c_city'] = $request->c_city;
            $order['point_score'] = $request->point_score;
            $order['tax'] = 0;
            $order['shipping_charge'] = $shippingAmount;
            $order['shipping_charge_two'] = 0;

            if (Session::has('coupon')) {
                $coupon = Session::get('coupon');

                // Remove comma from the subtotal string and convert to float
                $subtotal = (float) str_replace(',', '', Cart::subtotal());
                $discountAmount = (float) $coupon['discount_amount'];

                // Check if the values are numeric
                if (!is_numeric($subtotal) || !is_numeric($discountAmount)) {
                    dd('Non-numeric value encountered', $subtotal, $discountAmount);
                }

                // Calculate discounted subtotal
                $discountedSubtotal = $subtotal - $discountAmount;

                $order['subtotal'] = $discountedSubtotal;
                $order['coupon_code'] = $coupon['coupon_code'];
                $order['coupon_discount'] = $discountAmount;
                $order['after_discount'] = $discountedSubtotal;
                $order['total'] = $discountedSubtotal + $shippingAmount; // Update total with discount
            } else {
                // Remove comma from the subtotal string and convert to float
                $order['subtotal'] = (float) str_replace(',', '', Cart::subtotal());

                // Check if the value is numeric
                if (!is_numeric($order['subtotal'])) {
                    dd('Non-numeric value encountered', $order['subtotal']);
                }

                $order['total'] = $order['subtotal'] + $shippingAmount;
            }



            $order['order_id'] = 'MTX-' . rand(10000, 900000);
            $order['payment_type'] = $request->payment_type;

            $order['status'] = 0;
            $order['date'] = date('d-m-Y');
            $order['month'] = date('F');
            $order['year'] = date('Y');
            $order['time'] = Carbon::now('Asia/Dhaka')->format('g:i:s A');

            Session::put('order_data', $order);
            return view('customer.cart.stripe', compact('order'));


        }






        //aamarpay payment gateway      
        elseif ($request->payment_type == "Aamarpay") {
            $shippingAmount = 0; // Default value if not set
            if (!empty($request->c_state)) {
                $shippingAmount = DB::table('shipping_charges')
                    ->where('shipping_state', $request->c_state)
                    ->value('shipping_amount');
            }

            $aamarpay = DB::table('payments_gateway')->first();
            if ($aamarpay->store_id == NULL) {
                return redirect()->back()->with('success', 'Please setting your payment gateway');

            } else {
                if ($aamarpay->status == 1) {
                    $url = 'https://secure.aamarpay.com/request.php'; // live url https://secure.aamarpay.com/request.php
                } else {
                    $url = 'https://sandbox.aamarpay.com/request.php';
                }

                $discountedSubtotal = 0;

                if (Session::has('coupon')) {
                    $coupon = Session::get('coupon');
                    $discountedSubtotal = Cart::subtotal() - $coupon['discount_amount'];
                }
                $total = (float) str_replace(',', '', Cart::total());

                $amount = Session::has('coupon') ? $discountedSubtotal + $shippingAmount : $total + $shippingAmount;

                $fields = array(
                    'store_id' => $aamarpay->store_id, //store id will be aamarpay,  contact integration@aamarpay.com for test/live id
                    'amount' => $amount, //transaction amount
                    'payment_type' => 'VISA', //no need to change
                    'currency' => 'BDT',  //currency will be USD/BDT
                    'tran_id' => rand(1111111, 9999999), //transaction id must be unique from your end

                    'cus_name' => $request->c_first_name,  //customer name
                    'opt_a' => $request->c_last_name,  //subtotal
                    'cus_email' => $request->c_email, //customer email address
                    'opt_b' => $request->c_state, //payment_type
                    'opt_c' => $request->payment_type,  //customer phone
                    'opt_d' => Auth::guard('customer')->user()->id,
                    'cus_phone' => $request->c_phone, //customer phone number

                    'cus_add1' => $request->c_area,  //customer address
                    'cus_add2' => $request->c_address, //customer address
                    'cus_city' => $request->c_city,  //customer city
                    'cus_state' => $request->c_zipcode,  //state //postcode or zipcode
                    'cus_country' => $request->c_country,  //country


                    'cus_postcode' => '9009',
                    'cus_fax' => 'Fax',  //fax
                    'ship_name' => 'ship name', //ship name
                    'ship_add1' => 'House B-121, Road 21',  //ship address
                    'ship_add2' => 'Dhaka',
                    'ship_city' => 'Dhaka',
                    'ship_state' => 'Dhaka',
                    'ship_postcode' => '1212',
                    'ship_country' => 'Bangladesh',
                    'desc' => 'payment description',
                    'success_url' => route('success'), //your success route
                    'fail_url' => route('fail'), //your fail route
                    'cancel_url' => route('cancel'), //your cancel url 
                    'signature_key' => $aamarpay->signature_key
                ); //signature key will provided aamarpay, contact integration@aamarpay.com for test/live signature key

                $fields_string = http_build_query($fields);

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_VERBOSE, true);
                curl_setopt($ch, CURLOPT_URL, $url);

                curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                $url_forward = str_replace('"', '', stripslashes(curl_exec($ch)));
                curl_close($ch);


                $this->redirect_to_merchant($url_forward);
            }

        }

    }


    function redirect_to_merchant($url)
    {

        ?>
        <html xmlns="http://www.w3.org/1999/xhtml">

        <head>
            <script type="text/javascript">
                function closethisasap() { document.forms["redirectpost"].submit(); } 
            </script>
        </head>

        <body onLoad="closethisasap();">

            <form name="redirectpost" method="post" action="<?php echo 'https://sandbox.aamarpay.com/' . $url; ?>"></form>
            <!-- for live url https://secure.aamarpay.com -->
        </body>

        </html>
        <?php
        exit;
    }


    //__paymentgateway extra method
    public function success(Request $request)
    {
        //     $order = Session::get('order_data');
        //    dd($order);

        $shippingAmount = 0; // Default value if not set
        if (!empty($request->c_state)) {
            $shippingAmount = DB::table('shipping_charges')
                ->where('shipping_state', $request->c_state)
                ->value('shipping_amount');
        }
        $order = array();
        $order['customer_id'] = $request->opt_d;
        $order['c_first_name'] = $request->cus_name;
        $order['c_last_name'] = $request->opt_a;
        $order['c_email'] = $request->cus_email;
        $order['c_phone'] = $request->cus_phone;
        $order['c_state'] = $request->opt_b;


        $order['c_area'] = $request->cus_add1;
        $order['c_address'] = $request->cus_add2;
        $order['c_city'] = $request->cus_city;
        $order['c_zipcode'] = $request->cus_state;
        $order['c_country'] = $request->cus_country;

        $order['tax'] = 0;
        $order['shipping_charge'] = 0;
        $order['shipping_charge_two'] = 0;

        if (Session::has('coupon')) {
            // Calculate discounted subtotal
            $discountedSubtotal = Cart::subtotal() - Session::get('coupon')['discount_amount'];

            $order['subtotal'] = $discountedSubtotal;
            $order['coupon_code'] = Session::get('coupon')['coupon_code'];
            $order['coupon_discount'] = Session::get('coupon')['discount_amount'];
            $order['after_discount'] = $discountedSubtotal;
            $order['total'] = $request->amount;// Update total with discount
        } else {
            $order['subtotal'] = Cart::subtotal();

            $order['total'] = $request->amount;

        }


        $order['order_id'] = 'MTX-' . rand(10000, 900000);
        $order['payment_type'] = $request->opt_c;

        $order['status'] = 0;
        $order['date'] = date('d-m-Y');
        $order['month'] = date('F');
        $order['year'] = date('Y');
        $order['time'] = Carbon::now('Asia/Dhaka')->format('g:i:s A');

        $order_id = DB::table('orders')->insertGetId($order);

        //dd($order);
        Session::put('order_data', $order);

        // Send to Customer Order Mail
      //  Mail::to($request->cus_email)->send(new InvoiceMail($order));

        //order details
        $content = Cart::content();

        $details = array();
        foreach ($content as $row) {
            $details['order_id'] = $order_id;
            $details['product_id'] = $row->id;
            $details['product_name'] = $row->name;
            $details['product_image'] = $row->options->thumbnail;
            $details['seller_id'] = $row->options->seller;
            $details['color'] = $row->options->color;
            $details['size'] = $row->options->size;
            $details['quantity'] = $row->qty;
            $details['single_price'] = $row->price;
            $details['subtotal_price'] = $row->price * $row->qty;
            $details['date'] = date('d-m-Y');
            $details['month'] = date('F');
            $details['year'] = date('Y');
            $details['created_at'] = Carbon::now('Asia/Dhaka');

            DB::table('order_details')->insert($details);
        }
        //dd($details);
        Session::put('cart_data', $content);

        Cart::destroy();
        if (Session::has('coupon')) {
            Session::forget('coupon');
        }


        $id = Auth::guard('customer')->user()->id;
        $admin = Admin::where('status', 0)->get();
        $customer = Customer::where('id', $id)->first();

        if (isset($details['seller_id'])) {
            $seller = Seller::where('id', $details['seller_id'])->where('status', 1)->get();
            Notification::send($seller, new SellerOrder($request->c_first_name, $order['order_id']));
        } else {
            Notification::send($admin, new OrderComplete($request->c_first_name, $order['order_id']));
        }

        Notification::send($customer, new CustomerOrder($request, $order['order_id']));

        return redirect()->route('cart.confirmation');

    }

    public function fail(Request $request)
    {
        return $request;
    }



    //order confirmation page
    public function Confirmation()
    {
        $order = Session::get('order_data');
        $content = Session::get('cart_data', collect());
        $order['time'] = Carbon::now('Asia/Dhaka')->format('g:i:s A');

        // dd($content);
        // Session::forget('cart_data');
        return view('customer.cart.confirmation', compact('order', 'content'));
    }

    //order invoice print
    public function InvoicePrint()
    {
        $order = Session::get('order_data');
        $content = Session::get('cart_data', collect());
        $order['time'] = Carbon::now('Asia/Dhaka')->format('g:i:s A');

        $pdf = PDF::loadView('customer.cart.invoice', compact('order', 'content'));
        return $pdf->download('order_invoice.pdf');
    }





    public function getShippingAmount(Request $request)
    {
        // Fetch the shipping amount based on the selected state
        $shippingAmount = DB::table('shipping_charges')
            ->where('shipping_state', $request->state)
            ->value('shipping_amount');

        // Return the shipping amount as JSON
        return response()->json(['shipping_amount' => $shippingAmount]);
    }
    //stripe payment page
    public function StripePayment()
    {
        $order = Session::get('order_data');
        $content = Session::get('cart_data', collect());
        $order['time'] = Carbon::now('Asia/Dhaka')->format('g:i:s A');

        // dd($content);
        // Session::forget('cart_data');
        return view('customer.cart.stripe', compact('order', 'content'));

    }
    public function SessionClear()
    {
        Session::flush();

        return view('customer.cart.stripe');

    }


    //stripe method
    public function StripeOrder(Request $request)
    {


        $shippingAmount = 0; // Default value if not set
        if (!empty($request->c_state)) {
            $shippingAmount = DB::table('shipping_charges')
                ->where('shipping_state', $request->c_state)
                ->value('shipping_amount');
        }



        $order = Session::get('order_data');

        //dd($order);

        if (Session::has('coupon')) {
            $amount = $order['total'];
        } else {
            $amount = $order['total'];
        }
        $c_first_name = $order['c_first_name'];
        $c_last_name = $order['c_last_name'];
        $c_email = $order['c_email'];
        $c_phone = $order['c_phone'];
        $c_address = $order['c_address'];
        $c_country = $order['c_country'];
        $c_area = $order['c_area'];
        $c_state = $order['c_state'];
        $c_zipcode = $order['c_zipcode'];
        $c_city = $order['c_city'];
        $point_score = $order['point_score'];
        $shippingAmount = $order['shipping_charge'];
        $shippingAmount = $order['shipping_charge'];
        $payment_type = $order['payment_type'];

        //dd($amount);
        $stripe_secrete = DB::table('payments_gateway')->first()->stripe_secret_key;

        \Stripe\Stripe::setApiKey($stripe_secrete);


        $token = $_POST['stripeToken'];

        $charge = \Stripe\Charge::create([
            'amount' => $amount * 100,
            'currency' => 'usd',
            'description' => 'MatrixAio',
            'source' => $token,
            'metadata' => ['order_id' => uniqid()],
        ]);

        //dd($charge);
        // Update the order data with payment information
        $order['payment_type'] = $charge->payment_method;
        $order['payment_method'] = 'Stripe';
        $order['transaction_id'] = $charge->balance_transaction;
        $order['currency'] = $charge->currency;
        $order['amount'] = $amount;
        $order['order_number'] = $charge->metadata->order_id;



        $order = Session::get('order_data');
        $order['customer_id'] = Auth::guard('customer')->user()->id;
        $order['c_first_name'] = $c_first_name;
        $order['c_last_name'] = $c_last_name;
        $order['c_email'] = $c_email;
        $order['c_phone'] = $c_phone;
        $order['c_address'] = $c_address;
        $order['c_country'] = $c_country;
        $order['c_area'] = $c_area;
        $order['c_state'] = $c_state;
        $order['c_zipcode'] = $c_zipcode;
        $order['c_city'] = $c_city;
        $order['point_score'] = $point_score;
        $order['tax'] = 0;
        $order['shipping_charge'] = $shippingAmount;
        $order['shipping_charge_two'] = 0;


        $order['payment_type'] = $payment_type;

        $order['status'] = 0;
        $order['date'] = date('d-m-Y');
        $order['month'] = date('F');
        $order['year'] = date('Y');
        $order['time'] = Carbon::now('Asia/Dhaka')->format('g:i:s A');
        $order_id = DB::table('orders')->insertGetId($order);



        // dd($order);

        // Send to Customer Order Mail
       // Mail::to($c_email)->send(new InvoiceMail($order));


        //order details
        $content = Cart::content();

        $details = array();
        foreach ($content as $row) {
            $details['order_id'] = $order_id;
            $details['product_id'] = $row->id;
            $details['product_name'] = $row->name;
            $details['product_image'] = $row->options->thumbnail;
            $details['seller_id'] = $row->options->seller;
            $details['color'] = $row->options->color;
            $details['size'] = $row->options->size;
            $details['quantity'] = $row->qty;
            $details['single_price'] = $row->price;
            $details['subtotal_price'] = $row->price * $row->qty;
            $details['date'] = date('d-m-Y');
            $details['month'] = date('F');
            $details['year'] = date('Y');
            $details['created_at'] = Carbon::now('Asia/Dhaka');
            DB::table('order_details')->insert($details);
        }
        //dd($details);

        Session::put('cart_data', $content);

        Cart::destroy();
        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $id = Auth::guard('customer')->user()->id;
        $admin = Admin::where('status', 0)->get();
        $customer = Customer::where('id', $id)->first();

        if (isset($details['seller_id'])) {
            $seller = Seller::where('id', $details['seller_id'])->where('status', 1)->get();
            Notification::send($seller, new SellerOrder($request->c_first_name, $order['order_id']));
        } else {
            Notification::send($admin, new OrderComplete($request->c_first_name, $order['order_id']));
        }

        Notification::send($customer, new CustomerOrder($request, $order['order_id']));

        return redirect()->route('cart.confirmation');


    }

}
