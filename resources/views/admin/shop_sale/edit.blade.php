<form action="{{ route('shop_sale.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">


        <div class="form-group pb-2">
            <label for="" class="pb-1">Title</label><br />
            <input class="modal-input form_shadow" type="text" name="title" value="{{ $data->title }}" required />
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">



        <div class="form-group pb-2">
            <label for="" class="pb-1">Image</label><br />
            <input class="modal-input form_shadow dropify" type="file" data-height="200" id="input-file-now"
                name="image" />
            <input type="hidden" name="old_image" value="{{ $data->image }}">
            <small class="instructor">This image size is 370px x 390px</small>

        </div>

        <div class="form-group pb-2">
            <label for="" class="pb-1">Discount (%)</label><br />
            <input class="modal-input form_shadow" type="number" name="discount" value="{{ $data->discount }}"
                required />
            <small class="instructor">How much percent discount to set it</small>

        </div>


        <div class="form-group pb-2">
            <label for="" class="pb-1">Status</label><br />
            <select class="modal-select form_shadow" name="status">
                <option value="1" @if ($data->status == 1) selected="" @endif>Active</option>
                <option value="0" @if ($data->status == 0) selected="" @endif>Inactive</option>
            </select>
        </div>

    </div>
    <div class="modal-footer">
        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn bt-submit">Update</button>
    </div>
</form>
