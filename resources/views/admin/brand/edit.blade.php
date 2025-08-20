<form action="{{ route('brand.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">

        <div class="form-group pb-2">
            <label for="" class="pb-1">Brand Name</label><br />
            <input class="modal-input form_shadow" type="text" name="brand_name" value="{{ $data->brand_name }}"
                required />
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Brand Logo</label><br />
            <input class="modal-input form_shadow dropify" type="file" name="brand_logo" />
            <input type="hidden" name="old_logo" value="{{ $data->brand_logo }}">
            <small class="instructor">This image size is 300px x 300px</small>
        </div>

        <div class="form-group pb-2">
            <label for="" class="pb-1">Front Page</label><br />
            <select class="modal-select form_shadow" name="front_page">
                <option value="1" @if ($data->front_page == 1) selected="" @endif>Yes</option>
                <option value="0" @if ($data->front_page == 0) selected="" @endif>No</option>
            </select>
        </div>

    </div>
    <div class="modal-footer">
        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn bt-submit">Update</button>
    </div>
</form>
