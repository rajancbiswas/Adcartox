<form action="{{ route('seller.id.product.update') }}" method="post">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Name</label><br />
            <input class="modal-input form_shadow" type="text" value="{{ $product->name }}" name="c_first_name"
                required />
        </div>
        <input type="hidden" name="id" value="{{ $product->id }}">


        <div class="form-group pb-2">
            <label for="" class="pb-1">Status</label><br />
            <select class="form-control form_shadow" name="status">
                <option value="0" @if ($product->status == 0) selected @endif>Inactive</option>
                <option value="1" @if ($product->status == 1) selected @endif>Active</option>

            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn bt-submit">Submit</button>
    </div>

</form>
