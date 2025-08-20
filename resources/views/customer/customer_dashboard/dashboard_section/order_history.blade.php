@extends('customer.customer_dashboard.dashboard_main')
@section('customer-dashboard-content')
<!-- customer order history -->
<main>
		
<table id="example" class="display nowrap" style="width:100%">
        <thead>
            <tr>
                <th>SL</th>
                <th>Order Id</th>
                <th>Date</th>
                <th>Total</th>
                <th>Payment Type</th>
                <th>Status</th>
                <th>Action</th>
               
            </tr>
        </thead>
        <tbody>
        @foreach($orders as $key=>$order)
            <tr>
                <td>{{$key+1}}</td>
                <td><span class="badge badge-info">{{$order-> order_id}}</span></td>
                <td>{{ date('d F, Y', strtotime($order->date)) }}</td>

                <td> {{ $setting->currency }}{{$order->total}}</td>
                <td>
                    <span class="badge badge-pink">{{$order->payment_type}}</span>
                </td>
                <td>@if($order->status==0)
                        <span class="badge badge-danger">Order Pending</span>
                    @elseif($order->status==1)
                        <span class="badge badge-info">Order Recieved</span>
                    @elseif($order->status==2)
                        <span class="badge badge-primary">Order Shipped</span>
                    @elseif($order->status==3)
                        <span class="badge badge-success">Order Confirmed</span> 
                    @elseif($order->status==4)
                        <span class="badge badge-warning">Order Return</span>   
                    @elseif($order->status==5)  
                        <span class="badge badge-danger">Order Cancel</span>
                    @endif
                </td>
                <td><a href="{{ route('view.order',$order->id) }}" class="order-eye"><i class="fa-regular fa-eye"></i></a></td>
                
            </tr>
      @endforeach
        </tbody>
       
    </table>





</main>

@endsection