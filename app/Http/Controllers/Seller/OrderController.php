<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
use App\Mail\RecievedMail;
use Mail;
use Auth;
use App\Models\Product;
use App\Models\Review;
use Carbon\Carbon;
use PDF;

class OrderController extends Controller
{
    // seller order view
    public function SellerIndex(Request $request)
    {

        if ($request->ajax()) {

            $order = "";
            $id = Auth::guard('seller')->user()->id;
            $query = DB::table('order_details')
                ->join('orders', 'order_details.order_id', '=', 'orders.id')
                ->where('order_details.seller_id', $id)
                ->whereNotNull('order_details.seller_id')
                ->orderByDesc('order_details.created_at')
                ->select('order_details.*', 'orders.*');

            if ($request->payment_type) {
                $query->where('payment_type', $request->payment_type);
            }

            if ($request->date) {
                $order_date = date('d-m-Y', strtotime($request->date));
                $query->where('order_details.date', $order_date);
            }

            if ($request->status == 0) {
                $query->where('status', 0);
            }
            if ($request->status == 1) {
                $query->where('status', 1);
            }
            if ($request->status == 2) {
                $query->where('status', 2);
            }
            if ($request->status == 3) {
                $query->where('status', 3);
            }
            if ($request->status == 4) {
                $query->where('status', 4);
            }
            if ($request->status == 5) {
                $query->where('status', 5);
            }


            $order = $query->get();
            return DataTables::of($order)
                ->addIndexColumn()
                ->editColumn('status', function ($row) {
                    if ($row->status == 0) {
                        return '<span class="badge badge-danger">Pending</span>';
                    } elseif ($row->status == 1) {
                        return '<span class="badge badge-primary">Recieved</span>';
                    } elseif ($row->status == 2) {
                        return '<span class="badge badge-info">Shipped</span>';
                    } elseif ($row->status == 3) {
                        return '<span class="badge badge-success">Completed</span>';
                    } elseif ($row->status == 4) {
                        return '<span class="badge badge-warning">Return</span>';
                    } elseif ($row->status == 5) {
                        return '<span class="badge badge-danger">Cancel</span>';
                    }
                })
                ->addColumn('action', function ($row) {
                    $actionbtn = '<a href="#" class="data-view view" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#viewModal"><i class="fa-regular fa-eye"></i></a>

                        <a href="#" class="data-edit edit" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal"><i class="fa-regular fa-pen-to-square"></i></a>


                        
                        <a href="' . route('seller.order.prints', [$row->id]) . '" class="data-print"><i class="fa-solid fa-print"></i></a>

                        <a href="' . route('order.delete', [$row->id]) . '" class="data-delete" id="delete"><i class="fa-solid fa-trash-can"></i></a>';
                    return $actionbtn;
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        return view('seller.sellers_order.index');
    }


    //order edit
    public function SellerEditOrder($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        return view('seller.sellers_order.edit', compact('order'));
    }



    //update status
    public function SellerUpdateStatus(Request $request)
    {
        $data = array();
        $data['order_id'] = $request->order_id;
        $data['c_first_name'] = $request->c_first_name;
        $data['c_email'] = $request->c_email;
        $data['c_address'] = $request->c_address;
        $data['status'] = $request->status;

        if ($request->status == '1') {
            Mail::to($request->c_email)->send(new RecievedMail($data));
        }

        DB::table('orders')->where('id', $request->id)->update($data);

    }


    //view Order
    public function SellerViewOrder($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();

        // Fetch order details only for the specified seller_id where seller_id is not null
        $order_details = DB::table('order_details')
            ->where('order_id', $id)
            ->whereNotNull('seller_id') // Filter out rows where seller_id is null
            ->orderBy('created_at', 'desc')
            ->get();

        return view('seller.sellers_order.order_details', compact('order', 'order_details'));
    }


    public function OrderPrints($id)
    {

        $order = DB::table('orders')->where('id', $id)->first();
        $order_details = DB::table('order_details')->where('order_id', $id)->whereNotNull('seller_id')->orderBy('created_at', 'desc')->get();

        $pdf = PDF::loadView('seller.sellers_order.prints', compact('order', 'order_details'));
        return $pdf->stream('order_invoice_' . $id . '.pdf');


    }

    //delete
    public function Sellerdelete($id)
    {
        $order = DB::table('orders')->where('id', $id)->delete();
        $order_details = DB::table('order_details')->where('order_id', $id)->delete();
        return redirect()->back()->with('success', 'Order Deleted Succesfully');
    }

    //seller review
    public function SellerReview()
    {
        $id = Auth::guard('seller')->user()->id;

        $all_review = Review::join('products', 'reviews.product_id', '=', 'products.id')
            ->where('products.seller_id', $id)
            ->select('reviews.*')
            ->get();

        return view('seller.review.review_list', compact('all_review'));

    }

    //seller bank info
    public function SellerBankIndex()
    {
        $id = Auth::guard('seller')->id();
        $data = DB::table('seller_bank_info')->where('seller_id', $id)->first();
        return view('seller.payout.seller_bank_info', compact('data'));

    }

    public function SellerBankCreate()
    {
        return view('seller.payout.seller_bank_create');

    }
    public function SellerBankStore(Request $request)
    {
        $id = Auth::guard('seller')->id();
        $data = array();
        $data['seller_id'] = $id;
        $data['bank_name'] = $request->bank_name;
        $data['branch_name'] = $request->branch_name;
        $data['beneficiary_name'] = $request->beneficiary_name;
        $data['account_number'] = $request->account_number;
        $data['branch_code'] = $request->branch_code;
        $data['swift_code'] = $request->swift_code;
        $data['routing_number'] = $request->routing_number;
        $data['mobile_banking'] = $request->mobile_banking;
        $data['created_at'] = Carbon::now();

        DB::table('seller_bank_info')->insert($data);

        return redirect()->back()->with('success', 'Bank Info Create Succesfully!');


    }

    public function SellerBankSetting()
    {
        $id = Auth::guard('seller')->id();
        $data = DB::table('seller_bank_info')->where('seller_id', $id)->first();

        return view('seller.payout.seller_bank_setting', compact('data'));

    }

    public function SellerUpdateBankSetting(Request $request)
    {
        $id = Auth::guard('seller')->id();
        $data = array();
        $data['seller_id'] = $id;
        $data['bank_name'] = $request->bank_name;
        $data['branch_name'] = $request->branch_name;
        $data['beneficiary_name'] = $request->beneficiary_name;
        $data['account_number'] = $request->account_number;
        $data['branch_code'] = $request->branch_code;
        $data['swift_code'] = $request->swift_code;
        $data['routing_number'] = $request->routing_number;
        $data['mobile_banking'] = $request->mobile_banking;
        $data['updated_at'] = Carbon::now();

        DB::table('seller_bank_info')->where('seller_id', $id)->update($data);

        return redirect()->back()->with('success', 'Bank Info Update Succesfully!');

    }


    //seller payout
    public function SellerPayoutList()
    {
        $id = Auth::guard('seller')->user()->id;

        $data = DB::table('withdrawals')->where('seller_id', $id)->get();
        return view('seller.payout.payout_list', compact('data'));
    }

    //seller payout request
    public function SellerPayoutRequest()
    {
        $id = Auth::guard('seller')->user()->id;

        $data = DB::table('sellers')->where('id', $id)->first();

        return view('seller.payout.edit', compact('data'));
    }

    //seller payout withdraw
    public function SellerPayoutWithdrawals(Request $request)
    {

        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $seller = Auth::guard('seller')->user();

        // Check if the seller has sufficient balance
        $currentBalance = DB::table('orders')
            ->join('order_details', 'orders.id', '=', 'order_details.order_id')
            ->where('order_details.seller_id', $seller->id)
            ->sum('orders.total') - DB::table('withdrawals')
                ->where('seller_id', $seller->id)
                ->where('status', 'accepted')
                ->sum('amount');

        $amount = $request->input('amount');

        if ($currentBalance >= $amount) {

            $data = array();
            $data['seller_id'] = $seller->id;
            $data['amount'] = $request->amount;
            $data['seller_description'] = $request->seller_description;
            $data['status'] = 'pending';
            $data['created_at'] = Carbon::now();
            //dd($data);
            DB::table('withdrawals')->insert($data);

            // Update the seller's current balance (subtract the withdrawn amount)
            DB::table('sellers')->where('id', $seller->id)->decrement('current_balance', $amount);

            return redirect()->back()->with('success', 'Withdrawal request submitted successfully.');
        } else {
            return back()->with('error', 'Insufficient balance for withdrawal.');
        }

    }


    //seller complete payout
    public function SellerPayoutComplete()
    {
        $id = Auth::guard('seller')->user()->id;

        $withdraw_review = DB::table('withdrawals')->where('seller_id', $id)->get();
        return view('seller.payout.payout_complete', compact('withdraw_review'));
    }



}
