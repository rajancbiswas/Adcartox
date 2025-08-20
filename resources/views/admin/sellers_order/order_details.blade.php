<form action="{{ route('all.seller.update.order.status') }}" method="post" id="view_form">
    @csrf

    <input type="hidden" name="id" value="{{ $order->id }}">
    <input type="hidden" class="form-control" value="{{ $order->c_first_name }}" name="c_first_name">
    <input type="hidden" class="form-control" value="{{ $order->c_phone }}" name="c_phone">
    <input type="hidden" class="form-control" value="{{ $order->c_email }}" name="c_email">
    <input type="hidden" class="form-control" value="{{ $order->c_address }}" name="c_address">

    <div class="view_modal_body">
        <div class="view_modal_section">
            <div class="view_modal_order">
                <div class="vorder-info">
                    <p>Name : {{ $order->c_first_name }} {{ $order->c_last_name }}</p>
                    <p>Phone : {{ $order->c_phone }}</p>
                    <p>Email : {{ $order->c_email }}</p>
                    <p>Area : {{ $order->c_area }}</p>
                    <p>Address : {{ $order->c_address }}</p>
                    <p>City : {{ $order->c_city }}</p>
                    <p>Country : {{ $order->c_country }}</p>
                    <p>Zipcode : {{ $order->c_zipcode }}</p>
                </div>
                <div class="vorder-pay">
                    <p>OrderID : {{ $order->order_id }}</p>
                    <p>Payment Type : <span class="badge bg-primary">{{ $order->payment_type }}</span></p>
                    <p>Subtotal : {{ $setting->currency }}{{ $order->subtotal }} </p>
                    <p>Total : {{ $setting->currency }}{{ $order->total }} </p>
                    <p>Date : {{ $order->date }}</p>
                    <p>Time : {{ $order->time }}</p>
                </div>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Product</th>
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
                            <td>{{ $row->product_name }}</td>
                            <td><img src="{{ asset('public/backend/image/products/' . $row->product_image) }}"
                                    height="52" width="42"></td>
                            <td>{{ $row->size }}</td>
                            <td>{{ $row->color }}</td>
                            <td>{{ $row->quantity }} x {{ $setting->currency }}{{ $row->single_price }}</td>
                            <td>{{ $setting->currency }}{{ $row->subtotal_price }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>


            <div class="form-group mb-2">
                <label for="">Order Status</label>
                <select class="form-control form_shadow" name="status">
                    <option value="0" @if ($order->status == 0) selected @endif>Pending</option>
                    <option value="1" @if ($order->status == 1) selected @endif>Recieved</option>
                    <option value="2" @if ($order->status == 2) selected @endif>Shipped</option>
                    <option value="3" @if ($order->status == 3) selected @endif>Completed</option>
                    <option value="4" @if ($order->status == 4) selected @endif>Return</option>
                    <option value="5" @if ($order->status == 5) selected @endif>Cancel</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn bt-submit">Submit</button>
            </div>
        </div>
</form>

<script type="text/javascript">
    $('#view_form').submit(function(e) {
        e.preventDefault();
        var url = $(this).attr('action');
        var request = $(this).serialize();
        $.ajax({
            url: url,
            type: 'post',
            async: false,
            data: request,
            success: function(data) {
                iziToast.success({
                    message: 'Successfully Updated!',
                    position: 'topRight',
                    color: 'green',
                    progressBarColor: 'red',
                    transitionIn: 'bounceInLeft',
                    timeout: 3000,
                    icon: 'fa-regular fa-circle-check',
                });
                $('#view_form')[0].reset();
                $('#viewModal').modal('hide');
                $('#table').DataTable().ajax.reload();
            }
        });
    });
</script>
