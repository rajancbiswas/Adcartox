 @extends('layouts.seller')
 @section('seller-content')
     <main>
         <h6>Hey, {{ Auth::guard('seller')->user()->owner_name }}...</h6>
         @if (Session::has('error'))
             <strong style="color:green;">{{ session::get('error') }}</strong>
         @endif



         @php
             $id = Auth::guard('seller')->user()->id;
             $verdorId = DB::table('sellers')->find($id);
             $status = $verdorId->status;
         @endphp



         @if ($status == '1')
             <h5>Seller Account is <span class="text-success">Active</span> </h5>
         @else
             <h5>Seller Account is <span class="text-danger">Inactive</span> </h5>
             <p class="text-danger">Please wait admin will check as soon approve your account and you immediatly update
                 profile</p>
         @endif


         <h6 class="title">Seller Dashboard</h6>

         <div class="info-data">
             <div class="card1">
                 <div class="head">
                     <div>
                         <h2>{{ $setting->currency }}{{ $pending_sell }}</h2>
                         <p>Total Pending Sale</p>
                     </div>
                     <i class="fa-solid fa-arrow-trend-up icon"></i>

                 </div>
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                     <path fill="#3993cf" fill-opacity="1"
                         d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                     </path>
                 </svg>
             </div>

             <div class="card2">
                 <div class="head">
                     <div>
                         <h2>{{ $total_sell }}</h2>
                         <p>Total Completed Sale</p>
                     </div>
                     <i class="fa-solid fa-arrow-trend-up icon"></i>
                 </div>
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                     <path fill="#913cca" fill-opacity="1"
                         d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                     </path>
                 </svg>
             </div>


             <div class="card3">
                 <div class="head">
                     <div>
                         <h2>{{ $product }}</h2>
                         <p>Total Product</p>
                     </div>
                     <i class="fa-solid fa-arrow-trend-up icon"></i>
                 </div>
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                     <path fill="#ce32c1" fill-opacity="1"
                         d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                     </path>
                 </svg>
             </div>
             <div class="card4">
                 <div class="head">
                     <div>
                         <h2>{{ $order_recieved }}</h2>
                         <p>Order Recieved</p>
                     </div>
                     <i class="fa-solid fa-arrow-trend-up icon"></i>
                 </div>
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                     <path fill="#a0cc39" fill-opacity="1"
                         d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                     </path>
                 </svg>
             </div>
         </div>
         <div class="info-data">
             <div class="card5">
                 <div class="head">
                     <div>
                         <h2>{{ $order_pending }}</h2>
                         <p>Pending Order</p>
                     </div>
                     <i class="fa-solid fa-arrow-trend-up icon"></i>
                 </div>
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                     <path fill="#c99432" fill-opacity="1"
                         d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                     </path>
                 </svg>
             </div>

             <div class="card6">
                 <div class="head">
                     <div>
                         <h2>{{ $order_delivery }}</h2>
                         <p>Total Delivery</p>
                     </div>
                     <i class="fa-solid fa-arrow-trend-up icon"></i>
                 </div>
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                     <path fill="#bd4141" fill-opacity="1"
                         d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                     </path>
                 </svg>
             </div>
             <div class="card7">
                 <div class="head">
                     <div>
                         <h2>{{ $order_cancel }}</h2>
                         <p>Cancel Order</p>
                     </div>
                     <i class="fa-solid fa-arrow-trend-up icon"></i>
                 </div>
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                     <path fill="#28aa49" fill-opacity="1"
                         d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                     </path>
                 </svg>
             </div>
             <div class="card8">
                 <div class="head">
                     <div>
                         <h2>{{ $review }}</h2>
                         <p>Review</p>
                     </div>
                     <i class="fa-solid fa-arrow-trend-up icon"></i>
                 </div>
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                     <path fill="#b1bb2d" fill-opacity="1"
                         d="M0,224L48,224C96,224,192,224,288,202.7C384,181,480,139,576,101.3C672,64,768,32,864,64C960,96,1056,192,1152,240C1248,288,1344,288,1392,288L1440,288L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                     </path>
                 </svg>
             </div>
         </div>





         <div class="latest-most">
             <div class="latest-order">
                 <h6>Latest Orders</h6>
                 <table class="table">
                     <thead>
                         <tr>
                             <th scope="col">Name</th>
                             <th scope="col">Phone</th>
                             <th scope="col">Address</th>
                             <th scope="col">Total</th>
                             <th scope="col">Date</th>
                         </tr>
                     </thead>
                     <tbody>

                         @foreach ($latest_orders as $row)
                             <tr>
                                 <td>{{ Str::limit(strip_tags($row->c_first_name), 15) }}</td>
                                 <td>{{ Str::limit(strip_tags($row->c_phone), 15) }}</td>
                                 <td>{{ Str::limit(strip_tags($row->c_address), 15) }}</td>
                                 <td>{{ $setting->currency }}{{ $row->total }}</td>
                                 <td>{{ $row->date }}</td>
                             </tr>
                         @endforeach
                     </tbody>
                 </table>
             </div>
             <div class="most-product">
                 <h6>Most View Product</h6>
                 <div class="most-section">


                     <table class="table">
                         <thead>
                             <tr>
                                 <th scope="col">Image</th>
                                 <th scope="col">Name</th>
                                 <th scope="col">Price</th>
                                 <th scope="col">View</th>
                             </tr>
                         </thead>
                         <tbody>
                             @foreach ($most_view_product as $row)
                                 <tr>
                                     <td><img src="{{ asset('public/backend/image/products/' . $row->thumbnail) }}"
                                             height="42" width="42"></td>
                                     <td>{{ Str::limit(strip_tags($row->name), 15) }}</td>
                                     <td>{{ $setting->currency }}{{ $row->selling_price }}</td>
                                     <td>{{ $row->product_views }}</td>
                                 </tr>
                             @endforeach
                         </tbody>
                     </table>
                 </div>
             </div>

         </div>




         <div class="graphBox2">
             <div class="box4">
                 <h6>Monthly Sales</h6>
                 <div>
                     <canvas id="myChart4"></canvas>
                 </div>

             </div>
             <div class="box5">
                 <h6>Per Day Sales</h6>
                 <div>
                     <canvas id="myChart5"></canvas>
                 </div>

             </div>

         </div>
     </main>

     <!-- chart js -->
     <script src="{{ asset('public/seller') }}/main/js/chart.js"></script>
     <!-- monthly sale -->
     <script>
         const ctx4 = document.getElementById('myChart4');

         new Chart(ctx4, {
             type: 'bar',
             data: {
                 labels: @json($monthly_salesData->pluck('month')),
                 datasets: [{
                     label: 'Total Sales',
                     data: @json($monthly_salesData->pluck('total_sales')),
                     backgroundColor: [
                         'rgba(255, 99, 132, 1)',
                         'rgba(55, 19, 132, 1)',
                         'rgba(255, 49, 132, 1)',
                         'rgba(75, 192, 192, 1)',
                         'rgba(153, 102, 255, 1)',
                         'rgba(255, 205, 86, 1)',
                     ]
                 }]
             },
             options: {
                 responsive: true,
                 plugins: {
                     legend: {
                         display: false
                     }
                 }
             }
         });
     </script>

     <!-- perday sale -->
     <script>
         const ctx5 = document.getElementById('myChart5');

         new Chart(ctx5, {
             type: 'line',
             data: {
                 labels: @json($salesData->pluck('date')),
                 datasets: [{
                     label: 'Total Sales',
                     data: @json($salesData->pluck('total_sales')),
                     backgroundColor: [
                         'rgba(255, 99, 132, 1)',
                         'rgba(55, 19, 132, 1)',
                         'rgba(255, 49, 132, 1)',
                         'rgba(75, 192, 192, 1)',
                         'rgba(153, 102, 255, 1)',
                         'rgba(255, 205, 86, 1)',
                     ]
                 }]
             },
             options: {
                 responsive: true,
                 plugins: {
                     legend: {
                         display: false
                     }
                 }
             }
         });
     </script>
 @endsection
