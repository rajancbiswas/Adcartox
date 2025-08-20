<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="icon" href="{{asset($setting->favicon)}}" />

		<title>{{$setting->top_title}}</title>

		<link
			href="{{asset('public/customer')}}/css/bootstrap 5.3.0/bootstrap.min.css"
			rel="stylesheet"
		/>
		<link rel="stylesheet" href="{{asset('public/customer')}}/css/print.css" />

	</head> 

	<body>
		<!-- order invoice  -->
		<div class="print-invoice">
			<div class="invoice-area">
				
				<div class="invoice-section">
					<div class="company-customer">
					<div class="invoice-Product">
						<div class="invoice-info">
							<h1>Invoice</h1>
							<p>Matrix-{{ $order['order_id'] }}</p>
							<p>Date: {{ $order['date'] }}</p>
							<p>Time: {{ $order['time'] }}</p>
						</div>
						
					</div>
						<div class="company-introduce">
							<a href="{{route('customer.ecommerce')}}"><img src="{{asset($setting->logo)}}" alt="" /></a>
							
					
						</div>
						<div class="customer-introduce">
							<h6>Bill From</h6>
							<p>{{ $order['c_first_name'] }} {{ $order['c_last_name'] }}</p>
							<p>Mobile No: {{ $order['c_phone'] }}</p>
							<h6>Delivery Address</h6>
							<p>Mobile No: {{ $order['c_phone'] }}</p>
							<p>{{ $order['c_city'] }}</p>
							<p>{{ $order['c_state'] }}</p>
						</div>
					</div>

					
				</div>
				<table class="table border table-width">
					<thead>
						<tr>
							<th scope="col ">Product</th>
							<th scope="col">Name</th>
							<th scope="col">Price</th>
							<th scope="col">Size</th>
							<th scope="col">Color</th>
							<th scope="col">Quantity</th>
						</tr>
					</thead>
					<tbody>
                    @foreach ($content as $item)
						<tr>
							<td class="">
								<img
									src="{{asset('public/backend/image/products/' .$item->options['thumbnail'])}}"
									alt=""
									height="52"
									width="42"
								/>
							</td>

							<td>
								<a href="">{{Str::limit(strip_tags($item->name),35)}}</a>
								
							</td>
							<td>{{$setting->currency}}{{ $item->price }}</td>
							<td>{{ $item->options['size'] }}</td>
							<td>{{ $item->options['color'] }}</td>
							<td>{{ $item->qty }}</td>
						</tr>
                        @endforeach
					</tbody>
				</table>

				<div class="stamp-summery">
					<div class="invoice-stamp">
						<!-- <img src="{{asset($setting->stamp)}}" alt="" /> -->
					</div>
					<div class="invoice-summery">
						<hr />
						<p>Total <span>{{$setting->currency}}{{ $order['total'] }}</span></p>
						<p>Paid <span>{{$setting->currency}}{{ $order['total'] }}</span></p>
						<p>Due <span>{{$setting->currency}}0</span></p>
					</div>
				</div>
				<p style="padding-top: 50px; text-align: center">
					***This is computer genereted invoice, no signature required***
				</p>
			</div>
		</div> 
		
		

	</body>
</html>
