<form action="{{ route('pickup.point.update') }}" method="post" id="edit_form">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Pickup Point Name</label><br />
            <input class="modal-input form_shadow" type="text" name="pickup_point_name"
                value="{{ $data->pickup_point_name }}" required />
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Pickup Point Address</label><br />
            <input class="modal-input form_shadow" type="text" name="pickup_point_address"
                value="{{ $data->pickup_point_address }}" required />
        </div>
        <div class="form-group pb-2">
            <label for="" class="pb-1">Pickup Point Phone</label><br />
            <input class="modal-input form_shadow" type="text" name="pickup_point_phone"
                value="{{ $data->pickup_point_phone }}" required />
        </div>
        <div class="form-group pb-2">
            <label for="" class="pb-1">Pickup Point Phone 2</label><br />
            <input class="modal-input form_shadow" type="text" name="pickup_point_phone_two"
                value="{{ $data->pickup_point_phone_two }}" required />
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
