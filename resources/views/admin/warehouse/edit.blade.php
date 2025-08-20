<form action="{{ route('warehouse.update') }}" method="post" id="add-form">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Warehouse Name</label><br />
            <input class="modal-input form_shadow" type="text" name="warehouse_name" value="{{ $data->warehouse_name }}"
                required />
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Warehouse Address</label><br />
            <input class="modal-input form_shadow" type="text" name="warehouse_address"
                value="{{ $data->warehouse_address }}" required />
        </div>
        <div class="form-group pb-2">
            <label for="" class="pb-1">Warehouse Phone</label><br />
            <input class="modal-input form_shadow" type="tel" name="warehouse_phone"
                value="{{ $data->warehouse_phone }}" required />
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn bt-submit">Submit</button>
    </div>

</form>
