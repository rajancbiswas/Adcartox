<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title></title>
    <style>
        h1 {
            text-align: center;
            color: red;
            font-size: 19px;
        }

        .order-details-invoice {
            text-align: center;
            border: 1px solid gray;
        }
    </style>
</head>

<body>

    <h1>Successfully Order Recieved</h1><br>
    <div class="order-details-invoice">
        <strong>Order Id (Tracking ID): {{ $order['order_id'] }}</strong><br>


        <strong>Name:{{ $order['c_first_name'] }}</strong><br>
        <strong>Phone:{{ $order['c_email'] }}</strong><br>
        <strong>Address:{{ $order['c_address'] }}</strong><br>
        @if ($order['status'] == 1)
            <strong>Status: Received</strong><br>
        @else
            <strong>Status: {{ $order['status'] }}</strong><br>
        @endif
    </div>

</body>

</html>
