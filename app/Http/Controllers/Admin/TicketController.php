<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DataTables;
use Image;
class TicketController extends Controller
{

    //all tickets
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $ticket = "";
            $query = DB::table('tickets')->leftJoin('customers', 'tickets.customer_id', 'customers.id');

            if ($request->date) {
                $query->where('tickets.date', $request->date);
            }

            if ($request->type == 'Technical') {
                $query->where('tickets.service', $request->type);
            }
            if ($request->type == 'Payment') {
                $query->where('tickets.service', $request->type);
            }
            if ($request->type == 'Affiliate') {
                $query->where('tickets.service', $request->type);
            }
            if ($request->type == 'Return') {
                $query->where('tickets.service', $request->type);
            }
            if ($request->type == 'Refund') {
                $query->where('tickets.service', $request->type);
            }

            if ($request->status == 1) {
                $query->where('tickets.status', 1);
            }

            if ($request->status == 0) {
                $query->where('tickets.status', 0);
            }

            if ($request->status == 2) {
                $query->where('tickets.status', 2);
            }

            $ticket = $query->select('tickets.*', 'customers.name')->get();
            return DataTables::of($ticket)
                ->addIndexColumn()
                ->editColumn('status', function ($row) {
                    if ($row->status == 1) {
                        return '<span class="data-view"> Running </span>';
                    } elseif ($row->status == 2) {
                        return '<span class="data-view"> Close </span>';
                    } else {
                        return '<span class="data-view"> Pending </span>';
                    }
                })
                ->editColumn('date', function ($row) {
                    return date('d F Y', strtotime($row->date));
                })
                ->addColumn('action', function ($row) {
                    $actionbtn = '

                        <a href="' . route('admin.ticket.show', [$row->id]) . '" class="data-view edit"><i class="fa-regular fa-eye"></i></a>

                        <a href="' . route('admin.ticket.delete', [$row->id]) . '" class="data-delete" id="delete_ticket"><i class="fa-solid fa-trash-can"></i></a>

                        ';
                    return $actionbtn;
                })
                ->rawColumns(['action', 'status', 'date'])
                ->make(true);
        }
        return view('admin.ticket.index');
    }


    //show method
    public function ShowTicket($id)
    {
        $ticket = DB::table('tickets')->leftJoin('customers', 'tickets.customer_id', 'customers.id')->select('tickets.*', 'customers.name')->where('tickets.id', $id)->first();

        // dd($ticket);
        return view('admin.ticket.view_ticket', compact('ticket'));

    }


    public function ReplyTicket(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required',
        ]);

        $data = array();
        $data['message'] = $request->message;
        $data['ticket_id'] = $request->ticket_id;
        $data['customer_id'] = 0;
        $data['reply_date'] = date('Y-m-d');

        if ($request->image) {
            //working with image
            $photo = $request->image;
            $photoname = uniqid() . '.' . $photo->getClientOriginalExtension();
            $photo->move('public/backend/image/tickets/', $photoname);

            $data['image'] = 'public/backend/image/tickets/' . $photoname;   // public/files/brand/plus-point.jpg
        }


        DB::table('replies')->insert($data);
        DB::table('tickets')->where('id', $request->ticket_id)->update(['status' => 1]);

        return redirect()->back()->with('success', 'Replied Succesfully');

    }

    public function CloseTicket($id)
    {
        DB::table('tickets')->where('id', $id)->update(['status' => 2]);

        return redirect()->route('admin.ticket.index')->with('success', 'Ticket Closed!');

    }

    public function destroy($id)
    {
        DB::table('tickets')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Deleted Succesfully');
    }

}
