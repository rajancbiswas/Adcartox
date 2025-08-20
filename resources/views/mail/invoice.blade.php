<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

    <h1>Successfully Order Placed on Our Ecommerce</h1><br>
    <div class="order-details-invoice">
        <strong>Order Id (Tracking ID): {{ $order['order_id'] }}</strong><br>
        <strong>Order Date:{{ $order['date'] }} </strong><br>
        <strong>Total Amount: {{ $setting->currency }}{{ $order['total'] }}</strong><br>
        <hr>

        <strong>Name:{{ $order['c_first_name'] }}{{ $order['c_last_name'] }}</strong><br>
        <strong>Phone:{{ $order['c_phone'] }}</strong><br>
        <strong>Address:{{ $order['c_address'] }}</strong><br>
    </div>

</body>

</html>
