<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset($setting->favicon) }}" />

    <!-- bootstrap -->
    <link href="{{ asset('public/backend') }}/main/css/bootstrap/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('public/backend') }}/main/css/print.css" />

    <title>{{ $setting->top_title }}</title>
</head>

<body>
    <!-- order invoice  -->
    <div class="print-invoice">
        <div class="invoice-area">
            <div class="date-copy-time">
                <p> {{ $order->date }}</p>
                <p>Invoice Copy</p>
                <p> {{ $order->time }}</p>
                <p>Order-ID: {{ $order->order_id }}</p>
            </div>
            <div class="invoice-section">
                <div class="company-customer">
                    <div class="company-introduce">
                        <a href=""><img src="{{ asset($setting->logo) }}" alt="" /></a>

                    </div>
                    <div class="customer-introduce">

                        <h6>Delivery Address</h6>
                        <p>Mobile No: {{ $order->c_phone }}</p>
                        <p>{{ $order->c_city }}</p>
                        <p>{{ $order->c_state }}</p>
                    </div>
                </div>


            </div>
            <table class="table border table-width">
                <thead>
                    <tr>
                        <th scope="col ">Product Name</th>
                        <th scope="col">Image</th>
                        <th scope="col">Size</th>
                        <th scope="col">Color</th>
                        <th scope="col">QtyxPrice</th>
                        <th scope="col">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order_details as $row)
                        <tr>
                            <td>{{ Str::limit(strip_tags($row->product_name), 35) }}</td>
                            <td><img src="{{ asset('public/backend/image/products/' . $row->product_image) }}"
                                    height="52" width="42"></td>
                            <td>{{ $row->size }}</td>
                            <td>{{ $row->color }}</td>
                            <td>{{ $row->quantity }} x {{ $setting->currency }}{{ $row->single_price }} </td>
                            <td>{{ $setting->currency }}{{ $row->subtotal_price }} </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="stamp-summery">

                <div class="invoice-summery">
                    <hr />
                    <p>Total <span>{{ $setting->currency }}{{ $order->total }}</span></p>
                    <p>Paid <span>{{ $setting->currency }}{{ $order->total }}</span></p>
                    <p>Due <span>{{ $setting->currency }}0</span></p>
                </div>
            </div>
            <p style="padding-top: 50px; text-align: center">
                ***This is computer genereted invoice, no signature required***
            </p>
        </div>
    </div>



</body>

</html>
