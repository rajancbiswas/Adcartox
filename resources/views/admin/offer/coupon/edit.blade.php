<form action="{{ route('coupon.update') }}" method="post" id="edit_form">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Coupon Code</label><br />
            <input class="modal-input form_shadow" type="text" name="coupon_code" value="{{ $data->coupon_code }}"
                required />
            <small class="instructor">Set coupon name</small>

        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Coupon Type</label><br />
            <select class="modal-select form_shadow" name="type" required>
                <option value="Fixed" @if ($data->type == 'Fixed') selected @endif>Fixed</option>
                <option value="Percentage" @if ($data->type == 'Percentage') selected @endif>Percentage</option>
            </select>
        </div>
        <div class="form-group pb-2">
            <label for="" class="pb-1">Coupon Amount</label><br />
            <input class="modal-input form_shadow" type="text" name="coupon_amount"
                value="{{ $data->coupon_amount }}" required />
            <small class="instructor">How much fixed amount discount to set it</small>

        </div>
        <div class="form-group pb-2">
            <label for="" class="pb-1">Coupon Date</label><br />
            <input class="modal-input form_shadow" type="date" name="valid_date" value="{{ $data->valid_date }}"
                required />
            <small class="instructor">Valid date set otherwise expired</small>

        </div>
        <label for="" class="pb-1">Coupon Status</label><br />
        <select class="modal-select form_shadow" name="status" required>
            <option value="Active" @if ($data->status == 'Active') selected @endif>Active</option>
            <option value="Inactive" @if ($data->status == 'Inactive') selected @endif>Inactive</option>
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
