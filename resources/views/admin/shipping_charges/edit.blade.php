<form action="{{ route('shipping.charges.update') }}" method="post">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Shipping State</label><br />
            <input class="modal-input form_shadow" type="text" id="shipping_state" name="shipping_state"
                placeholder="Shipping State" value="{{ $data->shipping_state }}" />
            <small class="instructor">Country wise State add</small>
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">

        <div class="form-group pb-2">
            <label for="" class="pb-1">Shipping Amount</label><br />
            <input class="modal-input form_shadow" type="text" id="shipping_amount" name="shipping_amount"
                placeholder="Shipping Charge" value="{{ $data->shipping_amount }}" />
            <small class="instructor">Add shipping charges that will be added at time of order</small>
        </div>

        <div class="form-group pb-2">
            <label for="" class="pb-1 ">Status</label><br />
            <select class="modal-select form_shadow" name="status">
                <option value="1" @if ($data->status == 1) selected @endif>Active</option>
                <option value="0" @if ($data->status == 0) selected @endif>Inactive</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn bt-submit">Submit</button>
    </div>
</form>
