<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
use App\Mail\RecievedMail;
use Mail;
use App\Models\Product;
use App\Models\Review;
use PDF;
class OrdersController extends Controller
{

    //order view by ajax
    public function Index(Request $request)
    {

        if ($request->ajax()) {

            $order = "";
            //$query=DB::table('orders')->orderBy('id','DESC');

            $query = DB::table('order_details')
                ->join('orders', 'order_details.order_id', '=', 'orders.id')
                ->whereNull('order_details.seller_id')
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

                        <a href="' . route('order.print', [$row->id]) . '" class="data-print"><i class="fa-solid fa-print"></i></a>


                        <a href="' . route('order.download', [$row->id]) . '" class="data-down"><i class="fa-solid fa-download"></i></a>

                        <a href="' . route('order.delete', [$row->id]) . '" class="data-delete" id="delete"><i class="fa-solid fa-trash-can"></i></a>';
                    return $actionbtn;
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        return view('admin.orders.index');
    }


    //order edit
    public function EditOrder($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        return view('admin.orders.edit', compact('order'));
    }



    //update status
    public function updateStatus(Request $request)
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
    public function ViewOrder($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        $order_details = DB::table('order_details')->where('order_id', $id)->whereNull('seller_id')->orderBy('created_at', 'desc')->get();
        return view('admin.orders.order_details', compact('order', 'order_details'));
    }


    public function OrderPrint($id)
    {

        $order = DB::table('orders')->where('id', $id)->first();
        $order_details = DB::table('order_details')->where('order_id', $id)->whereNull('seller_id')->orderBy('created_at', 'desc')->get();

        $pdf = PDF::loadView('admin.orders.print', compact('order', 'order_details'));
        return $pdf->stream('order_invoice_' . $id . '.pdf');



    }
    public function OrderDownload($id)
    {

        $order = DB::table('orders')->where('id', $id)->first();
        $order_details = DB::table('order_details')->where('order_id', $id)->whereNull('seller_id')->orderBy('created_at', 'desc')->get();

        $pdf = PDF::loadView('admin.orders.print', compact('order', 'order_details'));
        return $pdf->download('order_invoice_' . $id . '.pdf');



    }


    //delete
    public function delete($id)
    {
        $order = DB::table('orders')->where('id', $id)->delete();
        $order_details = DB::table('order_details')->where('order_id', $id)->delete();
        return redirect()->back()->with('success', 'Order Deleted Succesfully');

    }

    //seller data view
    public function SellerIndex(Request $request)
    {

        if ($request->ajax()) {

            $order = "";

            $query = DB::table('order_details')
                ->join('orders', 'order_details.order_id', '=', 'orders.id')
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

                            <a href="" class="data-print"><i class="fa-solid fa-print"></i></a>

                            <a href="' . route('order.delete', [$row->id]) . '" class="data-delete" id="delete"><i class="fa-solid fa-trash-can"></i></a>';
                    return $actionbtn;
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        return view('admin.sellers_order.index');
    }


    //seller order edit
    public function SellerEditOrder($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        return view('admin.sellers_order.edit', compact('order'));
    }



    //seller order update status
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
        $order_details = DB::table('order_details')->where('order_id', $id)->orderBy('created_at', 'desc')->get();
        return view('admin.sellers_order.order_details', compact('order', 'order_details'));
    }

    //delete
    public function Sellerdelete($id)
    {
        $order = DB::table('orders')->where('id', $id)->delete();
        $order_details = DB::table('order_details')->where('order_id', $id)->delete();
        return redirect()->back()->with('success', 'Order Deleted Succesfully');

    }

    //all review
    public function AdminReview()
    {

        $all_review = Review::join('products', 'reviews.product_id', '=', 'products.id')
            ->select('reviews.*')
            ->get();

        return view('admin.review.review_list', compact('all_review'));

    }



}
