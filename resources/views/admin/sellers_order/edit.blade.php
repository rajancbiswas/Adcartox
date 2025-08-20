<form action="{{ route('all.seller.update.order.status') }}" method="post" id="edit_form">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Name</label><br />
            <input class="modal-input form_shadow" type="text" value="{{ $order->c_first_name }}" name="c_first_name"
                required />
        </div>
        <input type="hidden" name="id" value="{{ $order->id }}">

        <div class="form-group pb-2">
            <label for="" class="pb-1">Email</label><br />
            <input class="modal-input form_shadow" type="text" value="{{ $order->c_email }}" name="c_email"
                required />
        </div>
        <div class="form-group pb-2">
            <label for="" class="pb-1">Phone</label><br />
            <input class="modal-input form_shadow" type="text" value="{{ $order->c_phone }}" name="c_phone"
                required />
        </div>
        <div class="form-group pb-2">
            <label for="" class="pb-1">Status</label><br />
            <select class="form-control" name="status">
                <option value="0" @if ($order->status == 0) selected @endif>Pending</option>
                <option value="1" @if ($order->status == 1) selected @endif>Recieved</option>
                <option value="2" @if ($order->status == 2) selected @endif>Shipped</option>
                <option value="3" @if ($order->status == 3) selected @endif>Completed</option>
                <option value="4" @if ($order->status == 4) selected @endif>Return</option>
                <option value="5" @if ($order->status == 5) selected @endif>Cancel</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn bt-submit">Submit</button>
    </div>

</form>

<script type="text/javascript">
    $('#edit_form').submit(function(e) {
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
                $('#edit_form')[0].reset();
                $('#editModal').modal('hide');
                $('#table').DataTable().ajax.reload();
            }
        });
    });
</script>
